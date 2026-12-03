<?php

namespace Tests\Feature;

use App\Models\TrackingContact;
use App\Models\TrackingEvent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MetaTrackingTest extends TestCase
{
    use RefreshDatabase;

    private const SECRET = 'whsk_test';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'app.url' => 'https://rolemodelsolutions.com',
            'meta.enabled' => true,
            'meta.privacy_verified' => true,
            'meta.access_token' => 'test-token',
            'meta.consent_mode' => 'opt_in',
            'meta.send_contact_match' => false,
            'meta.send_unmatched' => false,
            'meta.queue_connection' => 'sync',
            'meta.test_event_code' => null,
            'meta.commas.webhook_secret' => self::SECRET,
            'meta.commas.send_renewals' => false,
            'meta.ghl.webhook_secret' => 'ghl-secret',
            'meta.skool.webhook_secret' => 'skool-secret',
            'meta.skool.send_to_meta' => false,
        ]);

        putenv('GHL_WEBHOOK_URL=https://ghl.test/hook');
        $_ENV['GHL_WEBHOOK_URL'] = $_SERVER['GHL_WEBHOOK_URL'] = 'https://ghl.test/hook';
        $_ENV['GHL_POPUP_WEBHOOK_URL'] = $_SERVER['GHL_POPUP_WEBHOOK_URL'] = 'https://ghl.test/popup';

        Http::fake([
            'graph.facebook.com/*' => Http::response(['events_received' => 1]),
            'ghl.test/*' => Http::response('ok'),
        ]);
    }

    private function lead(array $extra = []): array
    {
        return $extra + [
            'first_name' => 'Jane', 'last_name' => 'Doe', 'email' => 'Jane@Example.com', 'phone' => '(205) 555-0100',
            'credit_score_range' => 'below_500', 'goal' => 'buy_home',
        ];
    }

    private function consenting(): static
    {
        return $this->withUnencryptedCookies([
            'rms_consent' => 'granted',
            '_fbp' => 'fb.1.1700000000000.123456789',
            'rms_attr' => json_encode(['utm_source' => 'facebook', 'utm_campaign' => 'spring']),
        ])->withCredentials();
    }

    private function metaRequests(): array
    {
        return Http::recorded(fn ($request) => str_contains($request->url(), 'graph.facebook.com'))
            ->map(fn ($pair) => $pair[0])->values()->all();
    }

    private function commas(array $body, ?string $secret = self::SECRET)
    {
        $raw = json_encode($body);

        return $this->call('POST', '/api/webhooks/commas', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_ACCEPT' => 'application/json',
            'HTTP_X_WEBHOOK_SIGNATURE' => hash_hmac('sha256', $raw, (string) $secret),
        ], $raw);
    }

    private function payment(string $type = 'payment.succeeded', array $data = [], string $id = 'evt-1'): array
    {
        return ['id' => $id, 'type' => $type, 'created_at' => now()->toIso8601String(), 'data' => $data + [
            'payment_id' => 'ORD-1', 'amount' => 825.5, 'currency' => 'USD', 'payment_type' => 'onetime',
            'buyer' => ['email' => 'jane@example.com', 'name' => 'Jane Doe', 'phone' => '+12055550100'],
            'item' => ['id' => 'k50QX', 'title' => 'Credit Repair Gold', 'type' => 'onetime'],
        ]];
    }

    public function test_disabled_by_default_renders_no_pixel_and_stores_nothing(): void
    {
        config(['meta.enabled' => false, 'meta.privacy_verified' => false]);

        $this->get('/')->assertOk()->assertDontSee('fbevents.js')->assertDontSee('rmsCookiePreferences');
        $this->consenting()->postJson('/contact/lead', $this->lead())->assertOk()->assertExactJson(['success' => true]);

        $this->assertSame(0, TrackingEvent::count());
        $this->assertSame([], $this->metaRequests());
    }

    public function test_enabled_without_privacy_verification_sends_nothing_to_meta(): void
    {
        config(['meta.privacy_verified' => false]);

        $this->get('/')->assertOk()->assertDontSee('fbevents.js');
        $this->consenting()->postJson('/contact/lead', $this->lead())->assertOk()->assertExactJson(['success' => true]);

        $this->assertSame('disabled', TrackingEvent::sole()->meta_status);
        $this->assertSame([], $this->metaRequests());
    }

    public function test_pixel_renders_on_every_page_when_active(): void
    {
        foreach (['/', '/about', '/community', '/appointments', '/terms'] as $page) {
            $this->get($page)->assertOk()->assertSee('fbevents.js', false)->assertSee('1856751802336849');
        }
    }

    public function test_lead_is_deduplicable_and_carries_no_financial_data(): void
    {
        config(['meta.send_contact_match' => true]);

        $response = $this->consenting()->postJson('/contact/lead', $this->lead())->assertOk();
        $id = $response->json('tracking.event_id');

        $requests = $this->metaRequests();
        $this->assertCount(1, $requests);
        $sent = $requests[0]['data'][0];
        $this->assertSame('Lead', $sent['event_name']);
        $this->assertSame($id, $sent['event_id']);
        $this->assertSame(['content_name' => 'review_form'], $sent['custom_data']);
        $this->assertSame(hash('sha256', 'jane@example.com'), $sent['user_data']['em'][0]);
        $this->assertSame(hash('sha256', '12055550100'), $sent['user_data']['ph'][0]);
        $this->assertSame('fb.1.1700000000000.123456789', $sent['user_data']['fbp']);

        $body = $requests[0]->body();
        foreach (['below_500', 'buy_home', 'Jane', 'Example.com', '555-0100'] as $forbidden) {
            $this->assertStringNotContainsString($forbidden, $body);
        }
        $this->assertStringNotContainsString('test-token', $requests[0]->url());
        $this->assertSame('sent', TrackingEvent::sole()->meta_status);
        $this->assertSame('facebook', TrackingEvent::sole()->attribution['utm_source']);
    }

    public function test_the_original_ghl_payload_is_unchanged(): void
    {
        $this->consenting()->postJson('/popup/lead', $this->lead(['timeline' => 'asap']))->assertOk();

        Http::assertSent(fn ($r) => $r->url() === 'https://ghl.test/popup'
            && $r['credit_score_range'] === 'below_500' && $r['source'] === 'credit_popup' && ! isset($r['tracking']));
    }

    public function test_no_consent_means_no_meta_event(): void
    {
        $this->postJson('/contact/lead', $this->lead())->assertOk()->assertExactJson(['success' => true]);

        $this->assertSame('no_consent', TrackingEvent::sole()->meta_status);
        $this->assertNull(TrackingContact::sole()->context);
        $this->assertSame([], $this->metaRequests());
    }

    public function test_global_privacy_control_overrides_consent(): void
    {
        $this->consenting()->withHeaders(['Sec-GPC' => '1'])->postJson('/contact/lead', $this->lead())->assertOk();

        $this->assertSame([], $this->metaRequests());
    }

    public function test_rejected_ghl_delivery_is_not_a_lead(): void
    {
        Http::swap(new \Illuminate\Http\Client\Factory);
        Http::fake(['ghl.test/*' => Http::response('no', 500)]);

        $this->consenting()->postJson('/contact/lead', $this->lead())->assertOk()->assertExactJson(['success' => true]);

        $this->assertSame(0, TrackingEvent::count());
    }

    public function test_tracking_failure_never_breaks_the_form(): void
    {
        \Illuminate\Support\Facades\Schema::drop('tracking_contacts');

        $this->consenting()->postJson('/contact/lead', $this->lead())->assertOk()->assertExactJson(['success' => true]);
    }

    public function test_browser_events_are_filtered_and_cannot_claim_conversions(): void
    {
        $this->consenting()->postJson('/t/event', ['event' => 'Purchase', 'event_id' => 'b_12345678abc'])->assertStatus(422);

        $this->consenting()->postJson('/t/event', [
            'event' => 'InitiateCheckout', 'event_id' => 'b_12345678abc',
            'params' => ['content_ids' => ['gold'], 'credit_score' => '500', 'content_name' => 'has spaces and 500'],
        ])->assertNoContent();

        $this->assertSame(['content_ids' => ['gold']], $this->metaRequests()[0]['data'][0]['custom_data']);
    }

    public function test_commas_rejects_bad_signatures(): void
    {
        $this->commas($this->payment(), 'wrong')->assertStatus(401);
        $this->assertSame(0, TrackingEvent::count());
    }

    public function test_commas_purchase_uses_paid_amount_once_and_matches_the_lead(): void
    {
        $this->consenting()->postJson('/contact/lead', $this->lead())->assertOk();

        $this->commas($this->payment())->assertOk();
        $this->commas($this->payment())->assertOk();

        $purchase = TrackingEvent::where('event_name', 'Purchase')->sole();
        $this->assertSame(825.5, $purchase->value);
        $this->assertSame('sent', $purchase->meta_status);

        $requests = $this->metaRequests();
        $this->assertCount(2, $requests);
        $this->assertSame(
            ['content_type' => 'product', 'order_id' => 'ORD-1', 'content_ids' => ['gold'], 'value' => 825.5, 'currency' => 'USD'],
            $requests[1]['data'][0]['custom_data']
        );
        $this->assertStringNotContainsString('Credit Repair', $requests[1]->body());
    }

    public function test_unknown_buyer_is_recorded_but_not_sent_in_opt_in_mode(): void
    {
        $this->commas($this->payment())->assertOk();

        $this->assertSame('no_consent', TrackingEvent::sole()->meta_status);
        $this->assertSame([], $this->metaRequests());
    }

    public function test_flat_test_payload_is_never_a_sale(): void
    {
        $this->commas($this->payment()['data'])->assertOk();
        $this->assertSame(0, TrackingEvent::count());
    }

    public function test_subscription_charge_counts_once_and_renewals_and_refunds_stay_internal(): void
    {
        config(['meta.send_unmatched' => true, 'meta.send_contact_match' => true]);

        $this->commas($this->payment('payment.succeeded', ['payment_type' => 'subscription'], 'a'))->assertOk();
        $this->commas($this->payment('subscription.created', [], 'b'))->assertOk();
        $this->commas($this->payment('subscription.renewed', ['payment_id' => 'ORD-2'], 'c'))->assertOk();
        $this->commas($this->payment('refund.created', ['refund_id' => 'r1'], 'd'))->assertOk();
        $this->commas($this->payment('payment.failed', [], 'e'))->assertOk();

        $this->assertSame(['Subscribe', 'Renewal', 'Refund'], TrackingEvent::orderBy('id')->pluck('event_name')->all());
        $requests = $this->metaRequests();
        $this->assertCount(1, $requests);
        $this->assertSame('system_generated', $requests[0]['data'][0]['action_source']);
    }

    public function test_ghl_booking_needs_the_secret_and_is_deduplicated(): void
    {
        $this->consenting()->postJson('/contact/lead', $this->lead())->assertOk();
        $body = ['email' => 'jane@example.com', 'calendar' => ['id' => 'wkArzIZSWT7z9ivLTCCT', 'appointmentId' => 'A1'], 'customData' => ['secret' => 'ghl-secret']];

        $this->postJson('/api/webhooks/ghl/appointment', ['customData' => ['secret' => 'nope']] + $body)->assertStatus(401);
        $this->postJson('/api/webhooks/ghl/appointment', $body)->assertOk();
        $this->postJson('/api/webhooks/ghl/appointment', $body)->assertOk();
        $this->postJson('/api/webhooks/ghl/appointment', ['calendar' => ['id' => 'other', 'appointmentId' => 'A2']] + $body)
            ->assertJson(['status' => 'ignored_calendar']);

        $this->assertSame(1, TrackingEvent::where('event_name', 'Schedule')->count());
        $this->assertCount(2, $this->metaRequests());
    }

    public function test_skool_stays_internal_unless_switched_on(): void
    {
        $this->postJson('/api/webhooks/skool', ['transaction_id' => 't1', 'email' => 'a@b.com'], ['X-Webhook-Secret' => 'skool-secret'])->assertOk();

        $this->assertSame('internal_only', TrackingEvent::sole()->meta_status);
    }

    public function test_meta_rejection_is_recorded(): void
    {
        Http::swap(new \Illuminate\Http\Client\Factory);
        Http::fake([
            'graph.facebook.com/*' => Http::response(['error' => ['code' => 100, 'message' => 'bad']], 400),
            'ghl.test/*' => Http::response('ok'),
        ]);

        $this->consenting()->postJson('/contact/lead', $this->lead())->assertOk();

        $this->assertSame('rejected', TrackingEvent::sole()->meta_status);
    }

    public function test_database_queue_defers_delivery_until_the_worker_runs(): void
    {
        config(['meta.queue_connection' => 'database']);

        $this->consenting()->postJson('/contact/lead', $this->lead())->assertOk();
        $this->assertSame([], $this->metaRequests());
        $this->assertSame('queued', TrackingEvent::sole()->meta_status);

        $this->artisan('queue:work', ['connection' => 'database', '--queue' => 'meta', '--stop-when-empty' => true])->assertSuccessful();

        $this->assertSame('sent', TrackingEvent::sole()->meta_status);
    }

    public function test_commas_prune_removes_only_own_subscriptions_that_fail(): void
    {
        config(['meta.commas.api_key' => 'k', 'meta.commas.base_url' => 'https://commas.test', 'app.url' => 'https://site.test']);

        $own = 'https://site.test/api/webhooks/commas';
        Http::fake([
            'commas.test/public-api/webhook-subscriptions/1/test' => Http::response(['data' => ['response_status' => 401]]),
            'commas.test/public-api/webhook-subscriptions/2/test' => Http::response(['data' => ['response_status' => 200]]),
            'commas.test/public-api/webhook-subscriptions/1' => Http::response([]),
            'commas.test/public-api/webhook-subscriptions' => Http::response(['data' => [
                ['id' => '1', 'webhook_url' => $own],
                ['id' => '2', 'webhook_url' => $own],
                ['id' => '3', 'webhook_url' => 'https://elsewhere.test/hook'],
            ]]),
        ]);

        $this->artisan('commas:webhook', ['action' => 'prune'])->assertSuccessful();

        $deleted = Http::recorded(fn ($request) => $request->method() === 'DELETE')->map(fn ($pair) => $pair[0]->url())->values()->all();
        $this->assertSame(['https://commas.test/public-api/webhook-subscriptions/1'], $deleted);
        Http::assertNotSent(fn ($request) => str_contains($request->url(), '/3'));
    }
}

