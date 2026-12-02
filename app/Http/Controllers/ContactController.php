<?php

namespace App\Http\Controllers;

use App\Services\Tracking\MetaTracker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    /**
     * Handle lead capture form (Section 3 on homepage) → GHL Webhook
     */
    public function submitLead(Request $request)
    {
        $validated = $request->validate([
            'first_name'         => 'required|string|max:100',
            'last_name'          => 'required|string|max:100',
            'email'              => 'required|email|max:200',
            'phone'              => 'required|string|max:30',
            'credit_score_range' => 'nullable|string',
            'goal'               => 'nullable|string',
        ]);

        $delivered = false;
        $webhookUrl = env('GHL_WEBHOOK_URL');

        if ($webhookUrl) {
            try {
                $delivered = Http::timeout(10)->post($webhookUrl, [
                    'first_name'         => $validated['first_name'],
                    'last_name'          => $validated['last_name'],
                    'full_name'          => $validated['first_name'] . ' ' . $validated['last_name'],
                    'email'              => $validated['email'],
                    'phone'              => $validated['phone'],
                    'credit_score_range' => $validated['credit_score_range'] ?? '',
                    'goal'               => $validated['goal'] ?? '',
                    'source'             => 'homepage_lead_form',
                    'submitted_at'       => now()->toISOString(),
                ])->successful();
            } catch (\Exception $e) {
                Log::error('GHL webhook failed: ' . $e->getMessage());
            }
        }

        return response()->json(array_filter([
            'success'  => true,
            'tracking' => $delivered ? app(MetaTracker::class)->lead($request, $validated, 'review_form') : null,
        ]), 200);
    }

    /**
     * Handle general contact form messages
     */
    public function submitMessage(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'email'      => 'required|email|max:200',
            'phone'      => 'nullable|string|max:30',
            'message'    => 'required|string|max:2000',
        ]);

        $delivered = false;
        $webhookUrl = env('GHL_WEBHOOK_URL');

        if ($webhookUrl) {
            try {
                $delivered = Http::timeout(10)->post($webhookUrl, [
                    'first_name'   => $validated['first_name'],
                    'last_name'    => $validated['last_name'],
                    'full_name'    => $validated['first_name'] . ' ' . $validated['last_name'],
                    'email'        => $validated['email'],
                    'phone'        => $validated['phone'] ?? '',
                    'message'      => $validated['message'],
                    'source'       => 'contact_form',
                    'submitted_at' => now()->toISOString(),
                ])->successful();
            } catch (\Exception $e) {
                Log::error('GHL contact webhook failed: ' . $e->getMessage());
            }
        }

        return response()->json(array_filter([
            'success'  => true,
            'tracking' => $delivered ? app(MetaTracker::class)->lead($request, $validated, 'contact_form') : null,
        ]), 200);
    }

    /**
     * Handle the 5-step credit quiz popup (homepage) -> GHL Webhook
     */
    public function submitPopupLead(Request $request)
    {
        $validated = $request->validate([
            'first_name'         => 'required|string|max:100',
            'last_name'          => 'required|string|max:100',
            'email'              => 'required|email|max:200',
            'phone'              => 'required|string|max:30',
            'credit_score_range' => 'nullable|string|max:50',
            'negative_items'     => 'nullable|string|max:50',
            'goal'               => 'nullable|string|max:50',
            'timeline'           => 'nullable|string|max:50',
            'sms_consent'        => 'nullable',
        ]);

        // Dedicated popup webhook, falling back to the site-wide one.
        $delivered = false;
        $webhookUrl = env('GHL_POPUP_WEBHOOK_URL') ?: env('GHL_WEBHOOK_URL');

        if ($webhookUrl) {
            try {
                $response = Http::timeout(10)->post($webhookUrl, [
                    'first_name'         => $validated['first_name'],
                    'last_name'          => $validated['last_name'],
                    'full_name'          => $validated['first_name'] . ' ' . $validated['last_name'],
                    'email'              => $validated['email'],
                    'phone'              => $validated['phone'],
                    'credit_score_range' => $validated['credit_score_range'] ?? '',
                    'negative_items'     => $validated['negative_items'] ?? '',
                    'goal'               => $validated['goal'] ?? '',
                    'timeline'           => $validated['timeline'] ?? '',
                    'sms_consent'        => $request->boolean('sms_consent') ? 'yes' : 'no',
                    'source'             => 'credit_popup',
                    'page_url'           => $request->headers->get('referer', url('/')),
                    'submitted_at'       => now()->toISOString(),
                ]);

                // Http::post does NOT throw on 4xx/5xx — check explicitly so a
                // broken webhook can never lose leads silently.
                $delivered = $response->successful();

                if ($delivered) {
                    Log::info('GHL popup lead delivered', [
                        'email'  => $validated['email'],
                        'status' => $response->status(),
                    ]);
                } else {
                    Log::error('GHL popup webhook rejected the lead', [
                        'status' => $response->status(),
                        'body'   => mb_substr($response->body(), 0, 500),
                        'lead'   => $validated,
                    ]);
                }
            } catch (\Exception $e) {
                Log::error('GHL popup webhook failed: ' . $e->getMessage());
            }
        } else {
            Log::warning('Credit popup lead received but no GHL webhook URL is configured.');
        }

        return response()->json(array_filter([
            'success'  => true,
            'tracking' => $delivered ? app(MetaTracker::class)->lead($request, $validated, 'popup_form') : null,
        ]), 200);
    }
}
