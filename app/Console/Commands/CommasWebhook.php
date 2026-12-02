<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class CommasWebhook extends Command
{
    protected $signature = 'commas:webhook {action : list or register}';

    protected $description = 'List or register the Commas payment webhook (needs COMMAS_API_KEY)';

    private const EVENTS = ['payment.succeeded', 'subscription.created', 'subscription.renewed', 'refund.created'];

    public function handle(): int
    {
        if (! config('meta.commas.api_key')) {
            $this->error('COMMAS_API_KEY is not set.');

            return self::FAILURE;
        }

        $http = Http::timeout(20)->acceptJson()->withHeaders(['x-api-key' => config('meta.commas.api_key')]);
        $url = rtrim((string) config('meta.commas.base_url'), '/').'/public-api/webhook-subscriptions';
        $target = rtrim((string) config('app.url'), '/').'/api/webhooks/commas';

        if ($this->argument('action') === 'register') {
            $response = $http->post($url, ['webhook_url' => $target, 'event_types' => self::EVENTS]);

            if (! $response->successful()) {
                $this->error('HTTP '.$response->status().' '.$response->body());

                return self::FAILURE;
            }

            $this->info("Registered {$target}");
            $this->line('Add this to .env (keep it private):');
            $this->line('COMMAS_WEBHOOK_SECRET='.$response->json('data.secret_key'));

            return self::SUCCESS;
        }

        if ($this->argument('action') !== 'list') {
            $this->error('Action must be list or register.');

            return self::FAILURE;
        }

        $response = $http->get($url);

        foreach ((array) $response->json('data') as $hook) {
            if (is_array($hook)) {
                $this->line(($hook['id'] ?? '?').'  '.($hook['webhook_url'] ?? '').'  '.implode(',', (array) ($hook['event_types'] ?? [])));
            }
        }

        $this->line('HTTP '.$response->status());

        return $response->successful() ? self::SUCCESS : self::FAILURE;
    }
}
