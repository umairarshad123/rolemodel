<?php

namespace App\Http\Controllers;

use App\Services\Tracking\MetaTracker;
use Illuminate\Http\Request;

/** Server copy of browser events, sharing the pixel's event id so Meta deduplicates them. */
class TrackingController extends Controller
{
    // Conversions (Lead, Schedule, Purchase, Subscribe) are deliberately absent:
    // only the server may report those.
    private const BROWSER_EVENTS = [
        'PageView', 'ViewContent', 'PricingViewed', 'ReviewButtonClick', 'CTAClick', 'FormStarted',
        'BookingStarted', 'Contact', 'ScrollDepth', 'VideoProgress', 'InitiateCheckout',
    ];

    public function store(Request $request, MetaTracker $tracker)
    {
        if (! $tracker->collecting() || ! $tracker->hasConsent($request)) {
            return response()->noContent();
        }

        $data = $request->validate([
            'event' => 'required|string|in:'.implode(',', self::BROWSER_EVENTS),
            'event_id' => ['required', 'string', 'regex:/^b_[A-Za-z0-9\-]{8,60}$/'],
            'params' => 'nullable|array|max:12',
        ]);

        try {
            $tracker->record([
                'event_id' => $data['event_id'],
                'event_name' => $data['event'],
                'source' => 'browser',
                'params' => $data['params'] ?? [],
                'context' => $tracker->context($request),
                'attribution' => $tracker->attribution($request),
                'consent' => true,
            ]);
        } catch (\Throwable $e) {
            $tracker->logFailure('browser event', $e);
        }

        return response()->noContent();
    }
}
