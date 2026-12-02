<?php

namespace App\Console\Commands;

use App\Models\TrackingContact;
use App\Models\TrackingEvent;
use App\Services\Tracking\MetaTracker;
use Illuminate\Console\Command;

class TrackingMaintain extends Command
{
    protected $signature = 'tracking:maintain {--retry : Re-queue failed events from the last 7 days}';

    protected $description = 'Delete old tracking data and optionally retry failed Meta deliveries';

    public function handle(MetaTracker $tracker): int
    {
        $days = max(1, (int) config('meta.retention_days'));

        // Browser identifiers (IP, user agent) are only kept for the retention period.
        $contacts = TrackingContact::where('updated_at', '<', now()->subDays($days))->delete();
        // Meta does not accept events older than 7 days.
        TrackingEvent::where('occurred_at', '<', now()->subDays(7))->whereNotNull('meta_payload')->update(['meta_payload' => null]);
        $events = TrackingEvent::where('source', 'browser')->where('occurred_at', '<', now()->subDays($days))->delete();

        $this->info("Removed {$contacts} contact records and {$events} browser events older than {$days} days.");

        if ($this->option('retry')) {
            $failed = TrackingEvent::whereIn('meta_status', ['failed', 'dispatch_failed'])
                ->where('occurred_at', '>=', now()->subDays(7))
                ->whereNotNull('meta_payload')
                ->get();

            foreach ($failed as $event) {
                $event->update(['meta_status' => 'queued']);
                $tracker->dispatch($event);
            }

            $this->info('Re-queued '.$failed->count().' events.');
        }

        return self::SUCCESS;
    }
}
