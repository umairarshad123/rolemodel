# Meta Pixel and Conversions API

Dataset / Pixel ID: `1856751802336849`. Tracking ships **switched off**.

## What is tracked

| Event | Trigger | Path |
|---|---|---|
| PageView | Every page | Pixel + server |
| ViewContent | Community page | Pixel + server |
| PricingViewed (custom) | Pricing section scrolled into view | Pixel + server |
| ReviewButtonClick, CTAClick, BookingStarted (custom) | Buttons | Pixel + server |
| FormStarted (custom) | Review form focused or quiz started | Pixel + server |
| Contact | Phone or email link clicked | Pixel + server |
| InitiateCheckout | Gold, Platinum or Skool link clicked | Pixel + server |
| ScrollDepth (25/50/75/90), VideoProgress (custom) | Scrolling, video playback | Pixel + server |
| Lead | Form accepted by GoHighLevel | Pixel + server, same event id |
| Schedule | GoHighLevel booking webhook | Server |
| Purchase | Commas `payment.succeeded`, one-time, actual amount paid | Server |
| Subscribe | Commas `subscription.created` (not free trials) | Server |
| Renewal, Refund, FreeTrial | Commas | Recorded internally only |

A checkout click is never reported as a purchase.

## Privacy rules built in

- Never sent: credit score range, negative items, goal, timeline, message text, product titles, card data.
- Meta's automatic event detection is turned off (`autoConfig` false). Also leave **Automatic advanced matching** off in Events Manager.
- Nothing is sent without consent. `Sec-GPC` / Global Privacy Control counts as a decline.
- Hashed email, phone and name are sent only if `META_SEND_CONTACT_MATCH=true`.
- No `<noscript>` pixel image, because it cannot respect consent.
- IP address, user agent and Meta cookies are stored for `TRACKING_RETENTION_DAYS` to match later bookings and payments.

## Before switching on

1. Events Manager > the dataset > **Settings**: check the data source category and any restrictions. Credit repair may be classed as financial services, which can block Lead, Schedule or Purchase. Remove blocked events from `META_ALLOWED_EVENTS`. Do not rename them to get around a restriction.
2. Turn off Automatic advanced matching.
3. Update the Privacy Policy (`/terms#privacy`) to describe cookies, Meta Pixel and server-side sharing, and how to opt out. The current text does not.

## Deploy

1. In cPanel, create a MySQL database and user (all privileges) and put them in `.env`.
2. Add the variables from `.env.example` to `.env`.
3. Git Version Control: **Update from Remote**, then **Deploy HEAD Commit**.
4. In cPanel Terminal:

```bash
cd /home2/rolemode/public_html
php -v
php artisan config:clear
php artisan migrate --force
php artisan migrate:status
```

5. cPanel > Cron Jobs, both every minute (`* * * * *`):

```bash
cd /home2/rolemode/public_html && /opt/cpanel/ea-php81/root/usr/bin/php artisan queue:work database --queue=meta --stop-when-empty --max-time=55 >/dev/null 2>&1
cd /home2/rolemode/public_html && /opt/cpanel/ea-php81/root/usr/bin/php artisan schedule:run >/dev/null 2>&1
```

Do **not** run `php artisan config:cache`: the contact forms read the GoHighLevel webhook with `env()`.

If cron is unavailable, set `META_QUEUE_CONNECTION=after_response` (sends after the page responds, without retries).

## Commas

1. Commas dashboard > Account > API Keys: create a key with the `webhooks` scope. Put it in `COMMAS_API_KEY`.
2. `php artisan commas:webhook register`, then copy the printed `COMMAS_WEBHOOK_SECRET` into `.env`.
3. `php artisan commas:webhook check` sends a signed test to each connection (never recorded as a sale). `commas:webhook prune` removes connections to this site that fail, if at least one works. Endpoint: `https://rolemodelsolutions.com/api/webhooks/commas`. Run `register` only once.
4. Other checkout links: add `id:code` pairs to `COMMAS_PRODUCT_MAP`.

Limits:
- Commas **never retries** a failed delivery. A payment made while the site is down is not recorded. Reconcile against Commas transactions; automatic reconciliation is not built.
- The site links to static checkout pages, so a payment is tied to a website visitor only when the buyer uses the same email as their form submission. Other buyers are recorded as `no_consent` unless `META_SEND_UNMATCHED_CONVERSIONS=true`.
- Commas' own test webhook is a different format and is deliberately ignored.

## GoHighLevel bookings

Create a workflow: trigger **Customer booked appointment** (calendars 1 on 1 Consultation and Credit Repair Consultation), action **Webhook**:

- Method POST, URL `https://rolemodelsolutions.com/api/webhooks/ghl/appointment`
- Custom data: key `secret`, value = `GHL_BOOKING_WEBHOOK_SECRET`

Test with one booking, then check `php artisan tracking:report` for a `Schedule` row. A 422 in `storage/logs/tracking-*.log` means the payload had no appointment id; add custom data `appointment_id`.

## Skool

Preferred: Skool group settings > Plugins > Meta Pixel (Skool tracks page views, membership requests and purchases). Leave `META_SKOOL_SERVER_EVENTS=false`.

Alternative (Skool Pro plan + Zapier): trigger **New paid member**, then POST to `https://rolemodelsolutions.com/api/webhooks/skool` with header `X-Webhook-Secret` and fields `transaction_id`, `email`, `first_name`, `last_name` (optional `amount`, `currency`). Set `META_SKOOL_SERVER_EVENTS=true` only if the Skool plugin is off, otherwise joins count twice. Skool's Zapier trigger does not document an amount.

## Verify in Events Manager

1. Events Manager > dataset > **Test events**: copy the code (`TESTxxxxx`).
2. `php artisan meta:test TESTxxxxx` should print `HTTP 200 {"events_received":1,...}`.
3. Put the code in `META_TEST_EVENT_CODE`, open the site, accept cookies, submit a test lead. Each event should show **Browser** and **Server**, with one marked deduplicated.
4. **Remove `META_TEST_EVENT_CODE`** when finished.
5. After a day or two, check **Overview**, **Diagnostics** and Event Match Quality.

## Day to day

```bash
php artisan tracking:report --days=7      # counts, values, delivery status
php artisan tracking:maintain --retry     # re-queue failed sends from the last 7 days
```

| Status | Meaning |
|---|---|
| sent | Accepted by Meta |
| queued / retrying | Waiting for the cron worker |
| rejected / failed | See `storage/logs/tracking-*.log` |
| no_consent | Visitor did not accept, or unknown buyer |
| event_not_allowed | Removed from `META_ALLOWED_EVENTS` |
| internal_only | Never sent by design |
| insufficient_match_data | Nothing to match on; usually contact matching is off |
| disabled | A switch or the token is missing |

To switch everything off: `META_TRACKING_ENABLED=false`.
