<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

class CommasWebhook extends Command
{
    protected $signature = 'commas:webhook {action : list, register, check or prune}';

    protected $description = 'Manage and test the Commas payment webhook (needs COMMAS_API_KEY)';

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

        if (in_array($this->argument('action'), ['check', 'prune'], true)) {
            return $this->check($http, $url, $target, $this->argument('action') === 'prune');
        }

        if ($this->argument('action') !== 'list') {
            $this->error('Action must be list, register, check or prune.');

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

    /**
     * Asks Commas to send a signed test delivery to every subscription pointing at
     * this site. Only the one matching COMMAS_WEBHOOK_SECRET is accepted. Test
     * deliveries are never recorded as sales. "prune" removes the others.
     */
    private function check(PendingRequest $http, string $url, string $target, bool $prune): int
    {
        $list = $http->get($url);

        if (! $list->successful()) {
            $this->error('HTTP '.$list->status().' '.$list->body());

            return self::FAILURE;
        }

        $results = [];

        foreach ((array) $list->json('data') as $hook) {
            if (! is_array($hook) || ($hook['webhook_url'] ?? '') !== $target) {
                continue;
            }

            $test = $http->post("{$url}/{$hook['id']}/test", ['event_type' => 'payment.succeeded']);
            $status = (int) $test->json('data.response_status');
            $passed = $test->successful() && $status >= 200 && $status < 300;
            $results[$hook['id']] = $passed;

            $this->line(sprintf(
                '%s  created %s  %s (Commas HTTP %d, site replied %s)',
                $hook['id'],
                $hook['created_at'] ?? '?',
                $passed ? 'WORKING' : 'FAILED',
                $test->status(),
                $status ?: 'nothing'
            ));
        }

        $working = count(array_filter($results));
        $this->line(count($results)." subscription(s) point at {$target}; {$working} working.");

        if ($working === 0) {
            $this->error('None accepted the test. Nothing was deleted.');

            return self::FAILURE;
        }

        if ($prune) {
            foreach (array_keys(array_filter($results, fn ($passed) => ! $passed)) as $id) {
                $deleted = $http->delete("{$url}/{$id}");
                $this->line("Delete {$id}: HTTP ".$deleted->status());
            }
        }

        return self::SUCCESS;
    }
}
