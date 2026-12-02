<?php

namespace App\Console\Commands;

use App\Models\TrackingEvent;
use Illuminate\Console\Command;

class TrackingReport extends Command
{
    protected $signature = 'tracking:report {--days=7}';

    protected $description = 'Show recorded events, values and Meta delivery status';

    public function handle(): int
    {
        $rows = TrackingEvent::where('occurred_at', '>=', now()->subDays((int) $this->option('days')))
            ->selectRaw('event_name, source, meta_status, count(*) as total, sum(value) as amount')
            ->groupBy('event_name', 'source', 'meta_status')
            ->orderBy('event_name')
            ->get()
            ->map(fn ($row) => [$row->event_name, $row->source, $row->meta_status, $row->total, $row->amount])
            ->all();

        $this->table(['Event', 'Source', 'Meta status', 'Count', 'Value'], $rows);

        return self::SUCCESS;
    }
}
