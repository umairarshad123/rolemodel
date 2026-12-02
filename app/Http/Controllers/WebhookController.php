<?php

namespace App\Http\Controllers;

use App\Services\Tracking\MetaTracker;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    public function __construct(private MetaTracker $tracker)
    {
    }

    /**
     * Commas (formerly Fanbasis). Signature: hex HMAC-SHA256 of the raw body in
     * x-webhook-signature. Commas never retries a failed delivery.
     */
    public function commas(Request $request)
    {
        $secret = (string) config('meta.commas.webhook_secret');

        if ($secret === '') {
            return response()->json(['error' => 'not configured'], 503);
        }

        $expected = hash_hmac('sha256', $request->getContent(), $secret);

        if (! hash_equals($expected, (string) $request->header('x-webhook-signature'))) {
            Log::channel('tracking')->warning('Commas webhook with bad signature', ['ip' => $request->ip()]);

            return response()->json(['error' => 'invalid signature'], 401);
        }

        $body = json_decode($request->getContent(), true);

        // Commas test deliveries are flat (no envelope) and must never count as sales.
        if (! is_array($body) || ! isset($body['id'], $body['type']) || ! is_array($body['data'] ?? null)) {
            return response()->json(['status' => 'ignored_test_or_unknown_format']);
        }

        $data = $body['data'];
        $type = $body['type'];
        $isSubscription = str_starts_with((string) ($data['payment_type'] ?? ''), 'subscription');

        // [event name, keep internal only]
        $event = match ($type) {
            // Subscription charges also raise subscription.* events, which are counted instead.
            'payment.succeeded' => $isSubscription ? null : ['Purchase', false],
            'subscription.created' => ($data['subscription']['is_free_trial'] ?? false) ? ['FreeTrial', true] : ['Subscribe', false],
            'subscription.renewed' => config('meta.commas.send_renewals') ? ['Purchase', false] : ['Renewal', true],
            'refund.created' => ['Refund', true],
            default => null,
        };

        if (! $event) {
            return response()->json(['status' => 'ignored']);
        }

        [$name, $internalOnly] = $event;
        $paymentId = $data['payment_id'] ?? null;
        $key = $type === 'refund.created'
            ? 'refund_'.($data['refund_id'] ?? $body['id'])
            : ($paymentId ?: $body['id']);
        $names = preg_split('/\s+/', trim((string) ($data['buyer']['name'] ?? '')), 2);

        try {
            $this->tracker->conversion([
                'event_id' => 'commas_'.$key,
                'event_name' => $name,
                'source' => 'commas',
                'internal_only' => $internalOnly,
                'params' => [
                    // The amount Commas says was actually paid, never a list price.
                    'value' => $name === 'FreeTrial' ? null : ($data['amount'] ?? null),
                    'currency' => $data['currency'] ?? ($type === 'refund.created' ? 'USD' : null),
                    // Neutral code only; product titles are never forwarded.
                    'content_ids' => [$this->productCode((string) ($data['item']['id'] ?? ''))],
                    'content_type' => 'product',
                    'order_id' => $paymentId,
                ],
                'person' => [
                    'email' => $data['buyer']['email'] ?? null,
                    'phone' => $data['buyer']['phone'] ?? null,
                    'first_name' => $names[0] ?? null,
                    'last_name' => $names[1] ?? null,
                ],
                'occurred_at' => $this->time($body['created_at'] ?? null),
            ]);
        } catch (\Throwable $e) {
            $this->tracker->logFailure('commas webhook '.$key, $e);

            return response()->json(['error' => 'not recorded'], 500);
        }

        return response()->json(['status' => 'ok']);
    }

    /** GoHighLevel workflow "Webhook" action on appointment booked. */
    public function ghlAppointment(Request $request)
    {
        if ($error = $this->checkSecret($request, (string) config('meta.ghl.webhook_secret'))) {
            return $error;
        }

        $field = static fn (string ...$keys) => collect($keys)
            ->map(fn ($key) => $request->input($key))
            ->first(fn ($value) => is_string($value) && $value !== '');

        $calendar = $field('calendar.id', 'customData.calendar_id', 'calendar_id');
        $allowed = (array) config('meta.ghl.calendar_ids');

        if ($calendar && $allowed && ! in_array($calendar, $allowed, true)) {
            return response()->json(['status' => 'ignored_calendar']);
        }

        $status = strtolower((string) $field('calendar.appoinmentStatus', 'calendar.status', 'customData.status', 'status'));

        if (in_array($status, ['cancelled', 'canceled', 'noshow', 'no_show', 'invalid'], true)) {
            return response()->json(['status' => 'ignored_status']);
        }

        $appointment = $field('calendar.appointmentId', 'customData.appointment_id', 'appointment_id');

        if (! $appointment) {
            $contact = $field('contact_id', 'customData.contact_id');
            $start = $field('calendar.startTime', 'customData.start_time', 'start_time');
            $appointment = $contact && $start ? substr(hash('sha256', $contact.'|'.$start), 0, 32) : null;
        }

        if (! $appointment) {
            Log::channel('tracking')->warning('GHL booking webhook had no appointment id, or contact id and start time');

            return response()->json(['error' => 'appointment id missing'], 422);
        }

        // Only these fields are read; the rest of the GHL contact payload is discarded.
        return $this->store([
            'event_id' => 'ghl_appt_'.mb_substr($appointment, 0, 80),
            'event_name' => 'Schedule',
            'source' => 'ghl',
            'params' => ['content_name' => 'consultation'],
            'person' => [
                'email' => $field('email', 'customData.email'),
                'phone' => $field('phone', 'customData.phone'),
                'first_name' => $field('first_name', 'customData.first_name'),
                'last_name' => $field('last_name', 'customData.last_name'),
            ],
        ]);
    }

    /** Zapier "New paid member" (Skool) forwarded to this endpoint. */
    public function skool(Request $request)
    {
        if ($error = $this->checkSecret($request, (string) config('meta.skool.webhook_secret'))) {
            return $error;
        }

        $data = $request->validate([
            'transaction_id' => 'required|string|max:80',
            'email' => 'required|email|max:200',
            'first_name' => 'nullable|string|max:100',
            'last_name' => 'nullable|string|max:100',
            'amount' => 'nullable|numeric|min:0',
            'currency' => 'nullable|string|size:3',
        ]);

        return $this->store([
            'event_id' => 'skool_'.$data['transaction_id'],
            'event_name' => 'Subscribe',
            'source' => 'skool',
            'internal_only' => ! config('meta.skool.send_to_meta'),
            'params' => [
                'content_ids' => ['community'],
                'content_type' => 'product',
                'value' => $data['amount'] ?? null,
                'currency' => $data['currency'] ?? 'USD',
            ],
            'person' => $data,
        ]);
    }

    private function store(array $data)
    {
        try {
            $this->tracker->conversion($data);
        } catch (\Throwable $e) {
            $this->tracker->logFailure($data['source'].' webhook', $e);

            return response()->json(['error' => 'not recorded'], 500);
        }

        return response()->json(['status' => 'ok']);
    }

    private function checkSecret(Request $request, string $secret)
    {
        if ($secret === '') {
            return response()->json(['error' => 'not configured'], 503);
        }

        $given = $request->header('X-Webhook-Secret') ?: $request->input('customData.secret') ?: $request->input('secret');

        if (! is_string($given) || ! hash_equals($secret, $given)) {
            Log::channel('tracking')->warning('Webhook with wrong secret', ['path' => $request->path(), 'ip' => $request->ip()]);

            return response()->json(['error' => 'unauthorized'], 401);
        }

        return null;
    }

    private function productCode(string $itemId): string
    {
        foreach ((array) config('meta.commas.products') as $pair) {
            [$id, $code] = array_pad(explode(':', $pair, 2), 2, null);

            if ($id === $itemId && $code) {
                return $code;
            }
        }

        return $itemId !== '' ? $itemId : 'unknown';
    }

    private function time(?string $value): Carbon
    {
        try {
            return $value ? Carbon::parse($value)->setTimezone(config('app.timezone')) : now();
        } catch (\Throwable) {
            return now();
        }
    }
}
