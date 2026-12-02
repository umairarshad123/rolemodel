<?php

namespace App\Jobs;

use App\Models\TrackingEvent;
use App\Services\Tracking\MetaTracker;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SendMetaEvent implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable;

    public int $tries = 5;

    public int $timeout = 30;

    public function __construct(public int $trackingEventId)
    {
    }

    public function backoff(): array
    {
        return [60, 300, 900, 3600];
    }

    public function handle(MetaTracker $tracker): void
    {
        $event = TrackingEvent::find($this->trackingEventId);

        if (! $event || ! $event->meta_payload || $event->meta_status === 'sent') {
            return;
        }

        // Settings may have been switched off after the event was queued.
        if (! $tracker->serverActive() || ! $tracker->allowed($event->event_name)) {
            $event->update(['meta_status' => 'disabled']);

            return;
        }

        // The token travels in the body, never in the URL, so it cannot end up in access logs.
        $body = ['data' => [$event->meta_payload], 'access_token' => config('meta.access_token')];

        if (config('meta.test_event_code')) {
            $body['test_event_code'] = config('meta.test_event_code');
        }

        try {
            $response = Http::timeout(10)->asJson()->post(
                'https://graph.facebook.com/'.config('meta.graph_version').'/'.config('meta.pixel_id').'/events',
                $body
            );
        } catch (\Throwable $e) {
            $this->retry($event, 'connection error');

            return;
        }

        if ($response->successful()) {
            $event->update([
                'meta_status' => 'sent',
                'meta_sent_at' => now(),
                'meta_response' => mb_substr($response->body(), 0, 500),
                'meta_payload' => null,
            ]);

            return;
        }

        $error = 'HTTP '.$response->status().' code '.$response->json('error.code').': '
            .mb_substr((string) ($response->json('error.error_user_msg') ?: $response->json('error.message')), 0, 300);

        Log::channel('tracking')->error('Meta rejected an event', [
            'event' => $event->event_name,
            'event_id' => $event->event_id,
            'error' => $error,
        ]);

        if ($response->serverError() || $response->status() === 429) {
            $this->retry($event, $error);

            return;
        }

        $event->update(['meta_status' => 'rejected', 'meta_response' => $error]);
    }

    private function retry(TrackingEvent $event, string $reason): void
    {
        $canRetry = $this->job
            && ! in_array(config('meta.queue_connection'), ['sync', 'after_response'], true)
            && $this->attempts() < $this->tries;

        $event->update(['meta_status' => $canRetry ? 'retrying' : 'failed', 'meta_response' => $reason]);

        if ($canRetry) {
            $this->release($this->backoff()[$this->attempts() - 1] ?? 3600);

            return;
        }

        Log::channel('tracking')->error('Meta event not delivered', ['event_id' => $event->event_id, 'error' => $reason]);
    }
}
