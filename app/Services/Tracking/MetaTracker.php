<?php

namespace App\Services\Tracking;

use App\Jobs\SendMetaEvent;
use App\Models\TrackingContact;
use App\Models\TrackingEvent;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Records business events internally and forwards the permitted ones to Meta.
 *
 * Only the parameters listed in cleanParams() can ever leave the site. Form
 * answers (credit score range, goals, negative items, messages) are never read.
 */
class MetaTracker
{
    private const CONSENT_COOKIE = 'rms_consent';

    private const ATTRIBUTION_KEYS = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term', 'landing', 'referrer'];

    public function collecting(): bool
    {
        return (bool) config('meta.enabled');
    }

    public function browserActive(): bool
    {
        return $this->collecting() && config('meta.privacy_verified') && config('meta.pixel_id');
    }

    public function serverActive(): bool
    {
        return $this->browserActive() && config('meta.access_token');
    }

    public function hasConsent(Request $request): bool
    {
        if ($request->headers->get('Sec-GPC') === '1') {
            return false;
        }

        $choice = $request->cookie(self::CONSENT_COOKIE);

        return config('meta.consent_mode') === 'opt_out' ? $choice !== 'denied' : $choice === 'granted';
    }

    /** Browser identifiers used by Meta to match an event. */
    public function context(Request $request): array
    {
        $cookie = static function (string $name) use ($request): ?string {
            $value = $request->cookie($name);

            return is_string($value) && preg_match('/^fb\.[0-9]\.[0-9]+\.[A-Za-z0-9_\-]{1,500}$/', $value) ? $value : null;
        };

        return array_filter([
            'client_ip_address' => $request->ip(),
            'client_user_agent' => Str::limit((string) $request->userAgent(), 500, ''),
            'fbp' => $cookie('_fbp'),
            'fbc' => $cookie('_fbc'),
            'url' => $this->cleanUrl($request->headers->get('referer')),
        ]);
    }

    public function attribution(Request $request): array
    {
        $data = json_decode((string) $request->cookie('rms_attr'), true);
        $clean = [];

        foreach (self::ATTRIBUTION_KEYS as $key) {
            $value = is_array($data) ? ($data[$key] ?? null) : null;

            if (is_string($value) && $value !== '' && ! str_contains($value, '@')) {
                $clean[$key] = mb_substr($value, 0, 150);
            }
        }

        return $clean;
    }

    /**
     * A successful on-site form submission. Returns the data the browser pixel
     * needs to send the matching (deduplicated) event, or null. Never throws.
     */
    public function lead(Request $request, array $person, string $form): ?array
    {
        if (! $this->collecting()) {
            return null;
        }

        try {
            $consent = $this->hasConsent($request);
            $context = $consent ? $this->context($request) : [];
            $attribution = $consent ? $this->attribution($request) : [];
            $hash = $this->contactHash($person['email'] ?? null);

            if ($hash) {
                TrackingContact::updateOrCreate(
                    ['contact_hash' => $hash],
                    ['consent' => $consent, 'context' => $context ?: null, 'attribution' => $attribution ?: null]
                );
            }

            $event = $this->record([
                'event_id' => 'lead_'.Str::uuid(),
                'event_name' => 'Lead',
                'source' => 'form',
                'params' => ['content_name' => $form],
                'person' => $person,
                'context' => $context,
                'attribution' => $attribution,
                'consent' => $consent,
            ]);

            if (! $event || ! $consent || ! $this->browserActive() || ! $this->allowed('Lead')) {
                return null;
            }

            return ['event' => 'Lead', 'event_id' => $event->event_id, 'params' => $event->params ?? []];
        } catch (\Throwable $e) {
            $this->logFailure('lead', $e);

            return null;
        }
    }

    /** A conversion reported by a verified webhook (Commas, GoHighLevel, Skool). */
    public function conversion(array $data): ?TrackingEvent
    {
        $hash = $this->contactHash($data['person']['email'] ?? null);
        $contact = $hash ? TrackingContact::where('contact_hash', $hash)->first() : null;

        $consent = $contact
            ? $contact->consent
            : (config('meta.consent_mode') === 'opt_out' || config('meta.send_unmatched'));

        return $this->record($data + [
            'context' => $contact && $consent ? (array) $contact->context : [],
            'attribution' => $contact ? (array) $contact->attribution : [],
            'consent' => $consent,
        ]);
    }

    /**
     * Store one event (unique by event_id) and queue it for Meta if eligible.
     * Returns null when the event id was already recorded.
     */
    public function record(array $data): ?TrackingEvent
    {
        $name = $data['event_name'];
        $params = $this->cleanParams($data['params'] ?? []);
        $occurred = $data['occurred_at'] ?? now();
        $userData = $this->userData($data['context'] ?? [], $data['person'] ?? []);

        $status = match (true) {
            (bool) ($data['internal_only'] ?? false) => 'internal_only',
            ! $this->serverActive() => 'disabled',
            ! $this->allowed($name) => 'event_not_allowed',
            ! ($data['consent'] ?? false) => 'no_consent',
            $userData === [] => 'insufficient_match_data',
            default => 'queued',
        };

        $payload = null;

        if ($status === 'queued') {
            $onWeb = isset($userData['client_user_agent']);
            $url = $data['context']['url'] ?? rtrim((string) config('app.url'), '/').'/';

            $payload = array_filter([
                'event_name' => $name,
                'event_time' => $occurred->getTimestamp(),
                'event_id' => $data['event_id'],
                'action_source' => $onWeb ? 'website' : 'system_generated',
                'event_source_url' => $onWeb ? $url : null,
                'user_data' => $userData,
                'custom_data' => $params ?: null,
            ]);
        }

        try {
            $event = TrackingEvent::create([
                'event_id' => $data['event_id'],
                'event_name' => $name,
                'source' => $data['source'],
                'value' => $params['value'] ?? null,
                'currency' => $params['currency'] ?? null,
                'params' => $params ?: null,
                'attribution' => ($data['attribution'] ?? []) ?: null,
                'contact_hash' => $this->contactHash($data['person']['email'] ?? null),
                'meta_status' => $status,
                'meta_payload' => $payload,
                'occurred_at' => $occurred,
            ]);
        } catch (QueryException $e) {
            if (TrackingEvent::where('event_id', $data['event_id'])->exists()) {
                return null;
            }

            throw $e;
        }

        if ($status === 'queued') {
            $this->dispatch($event);
        }

        return $event;
    }

    public function dispatch(TrackingEvent $event): void
    {
        try {
            $connection = config('meta.queue_connection');

            if ($connection === 'after_response') {
                SendMetaEvent::dispatchAfterResponse($event->id);

                return;
            }

            // The push happens when the pending dispatch is destroyed, inside this try.
            SendMetaEvent::dispatch($event->id)->onConnection($connection)->onQueue(config('meta.queue'));
        } catch (\Throwable $e) {
            $event->update(['meta_status' => 'dispatch_failed']);
            $this->logFailure('dispatch', $e);
        }
    }

    public function allowed(string $event): bool
    {
        return in_array($event, (array) config('meta.allowed_events'), true);
    }

    /** Strict allowlist: anything not listed here is dropped. */
    public function cleanParams(array $params): array
    {
        $clean = [];

        foreach (['content_name', 'content_type', 'location', 'method', 'video', 'order_id'] as $key) {
            if ($this->safeToken($params[$key] ?? null)) {
                $clean[$key] = $params[$key];
            }
        }

        $ids = array_values(array_filter((array) ($params['content_ids'] ?? []), fn ($id) => $this->safeToken($id)));

        if ($ids) {
            $clean['content_ids'] = array_slice($ids, 0, 10);
        }

        if (isset($params['percent']) && is_numeric($params['percent'])) {
            $clean['percent'] = max(0, min(100, (int) $params['percent']));
        }

        if (isset($params['value'], $params['currency']) && is_numeric($params['value']) && preg_match('/^[A-Za-z]{3}$/', (string) $params['currency'])) {
            $clean['value'] = round((float) $params['value'], 2);
            $clean['currency'] = strtoupper($params['currency']);
        }

        return $clean;
    }

    public function contactHash(?string $email): ?string
    {
        $email = strtolower(trim((string) $email));

        return $email === '' ? null : hash('sha256', $email);
    }

    /** Own-site URLs only, with query string and fragment removed. */
    public function cleanUrl(?string $url): ?string
    {
        $parts = parse_url((string) $url);
        $own = (string) parse_url((string) config('app.url'), PHP_URL_HOST);
        $bare = static fn (string $host) => preg_replace('/^www\./', '', strtolower($host));

        if (empty($parts['host']) || ($own !== '' && $bare($parts['host']) !== $bare($own))) {
            return null;
        }

        return ($parts['scheme'] ?? 'https').'://'.$parts['host'].($parts['path'] ?? '/');
    }

    public function logFailure(string $stage, \Throwable $e): void
    {
        // Query exceptions embed bound values in their message, so it is not logged.
        Log::channel('tracking')->error("Tracking {$stage} failed", [
            'exception' => get_class($e),
            'code' => $e->getCode(),
            'message' => $e instanceof QueryException ? 'database error' : mb_substr($e->getMessage(), 0, 300),
        ]);
    }

    private function userData(array $context, array $person): array
    {
        $data = array_intersect_key($context, array_flip(['client_ip_address', 'client_user_agent', 'fbp', 'fbc']));

        if (config('meta.send_contact_match')) {
            $phone = preg_replace('/\D/', '', (string) ($person['phone'] ?? ''));

            if (strlen($phone) === 10) {
                $phone = '1'.$phone;
            }

            $fields = [
                'em' => $person['email'] ?? '',
                'ph' => strlen($phone) >= 11 ? $phone : '',
                'fn' => $person['first_name'] ?? '',
                'ln' => $person['last_name'] ?? '',
            ];

            foreach ($fields as $key => $value) {
                $value = mb_strtolower(trim((string) $value));

                if ($value !== '') {
                    $data[$key] = [hash('sha256', $value)];
                }
            }
        }

        return array_filter($data);
    }

    private function safeToken(mixed $value): bool
    {
        return is_string($value) && preg_match('#^[A-Za-z0-9_\-/.]{1,80}$#', $value) === 1;
    }
}
