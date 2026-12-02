<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class MetaTest extends Command
{
    protected $signature = 'meta:test {code : Test event code from Events Manager > Test events}';

    protected $description = 'Send one server test event to Meta and show the reply';

    public function handle(): int
    {
        if (! config('meta.access_token')) {
            $this->error('META_CAPI_ACCESS_TOKEN is not set.');

            return self::FAILURE;
        }

        $response = Http::timeout(15)->post(
            'https://graph.facebook.com/'.config('meta.graph_version').'/'.config('meta.pixel_id').'/events',
            [
                'access_token' => config('meta.access_token'),
                'test_event_code' => $this->argument('code'),
                'data' => [[
                    'event_name' => 'PageView',
                    'event_time' => time(),
                    'event_id' => 'test_'.Str::uuid(),
                    'action_source' => 'website',
                    'event_source_url' => config('app.url'),
                    'user_data' => ['client_ip_address' => '203.0.113.1', 'client_user_agent' => 'Mozilla/5.0 (server test)'],
                ]],
            ]
        );

        $this->line('HTTP '.$response->status().' '.$response->body());

        return $response->successful() ? self::SUCCESS : self::FAILURE;
    }
}
