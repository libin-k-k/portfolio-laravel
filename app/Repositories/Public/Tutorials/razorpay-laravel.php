<?php

return [
    'slug' => 'razorpay-laravel',
    'path' => '/razorpay-laravel',
    'package' => 'razorpay/razorpay',
    'github' => 'https://github.com/libin-k-k',
    'topic' => 'Payments & Security',
    'heading' => 'Razorpay Laravel integration tutorial: secure checkout, cross-check, and webhooks',
    'excerpt' => 'A beginner-friendly, production-grade Razorpay and Laravel guide. Learn server-side order creation, HMAC SHA-256 verification, Razorpay API cross-checking, idempotent webhooks, and database locking.',
    'updated_at' => '2026-12-21',
    'seo_title' => 'Razorpay Laravel Integration Tutorial | Libin K K',
    'seo_description' => 'Step-by-step secure Razorpay integration in Laravel: server-side orders, HMAC signature verification, API cross-check, idempotent webhooks, and support from Libin K K.',
    'primary_phrase' => 'Razorpay Laravel integration tutorial',
    'problems_heading' => 'Why basic Razorpay tutorials break in production',
    'problems_intro' => 'Most starter tutorials only open the Razorpay checkout popup and mark an order paid when the browser posts back a payment ID. In real production apps, that pattern leads to tampered amounts, lost orders when users close the tab, and duplicate fulfillments when webhooks retry.',
    'problems' => [
        [
            'title' => 'Trusting the amount sent from the browser',
            'copy' => 'If your controller accepts an amount from the frontend form, a user can inspect the request and pay 1 INR for a 5000 INR order. Always calculate the amount in paise from your database on the server.',
        ],
        [
            'title' => 'Marking orders paid without HMAC signature verification',
            'copy' => 'Anyone can POST a fake razorpay_payment_id to your callback URL. You must compute the HMAC SHA-256 signature with your key secret and compare it using hash_equals().',
        ],
        [
            'title' => 'Skipping the server-side Razorpay API cross-check',
            'copy' => 'Signature verification proves the payload came from Razorpay, but cross-checking the payment via Razorpay API confirms the payment is actually captured and matches your exact order ID, amount, and currency.',
        ],
        [
            'title' => 'User closes the browser right after paying',
            'copy' => 'On mobile networks or UPI apps, users frequently close the tab before the frontend callback reaches Laravel. Without a verified Razorpay webhook, money is deducted but the order stays pending.',
        ],
        [
            'title' => 'Duplicate webhooks triggering double fulfillment',
            'copy' => 'Razorpay retries webhooks if your server times out. Without an idempotency check and database row lock (lockForUpdate), the same payment can trigger two invoices, two bookings, or two wallet credits.',
        ],
        [
            'title' => 'Exposing secrets or forgetting CSRF exemption on webhooks',
            'copy' => 'RAZORPAY_KEY_SECRET and RAZORPAY_WEBHOOK_SECRET must never enter Blade or JavaScript, while the webhook route must be excluded from CSRF middleware and verified strictly via X-Razorpay-Signature.',
        ],
    ],
    'related_slugs' => ['api-starter', 'oneauth', 'permission'],
    'features' => [
        [
            'title' => 'Server-side order creation',
            'copy' => 'Prices are calculated from your database in integer paise (never floats) and locked to a Razorpay order_id before checkout opens.',
        ],
        [
            'title' => 'Timing-safe HMAC verification',
            'copy' => 'Both checkout callbacks and webhooks use hash_hmac("sha256", ...) with hash_equals() to prevent signature forgery and timing attacks.',
        ],
        [
            'title' => 'Razorpay API cross-check',
            'copy' => 'Laravel fetches the payment directly from Razorpay to verify status, order_id, amount, and currency before marking any order paid.',
        ],
        [
            'title' => 'Idempotent webhook handler',
            'copy' => 'Stores X-Razorpay-Event-Id and uses DB::transaction() with lockForUpdate() so retried webhooks never process the same payment twice.',
        ],
        [
            'title' => 'Clean state transitions',
            'copy' => 'Orders move cleanly across pending, paid, failed, and refunded states without race conditions between browser callback and webhook.',
        ],
        [
            'title' => 'Direct implementation support',
            'copy' => 'If you need help integrating or auditing Razorpay in your Laravel app, Libin K K provides direct freelance implementation support.',
        ],
    ],
    'toc' => [
        ['id' => 'install', 'label' => '1. Install & config'],
        ['id' => 'database', 'label' => '2. Database schema'],
        ['id' => 'create-order', 'label' => '3. Create order'],
        ['id' => 'verify', 'label' => '4. Verify & cross-check'],
        ['id' => 'webhook', 'label' => '5. Secure webhook'],
        ['id' => 'checklist', 'label' => '6. Go-live checklist'],
        ['id' => 'support', 'label' => '7. Need support?'],
    ],
    'howto_steps' => [
        ['name' => 'Install Razorpay PHP SDK and store secrets', 'text' => 'Run composer require razorpay/razorpay, set RAZORPAY_KEY_ID, RAZORPAY_KEY_SECRET, and RAZORPAY_WEBHOOK_SECRET in .env, and map them in config/services.php.'],
        ['name' => 'Create orders and webhook event tables', 'text' => 'Store amounts as integer paise, save razorpay_order_id and razorpay_payment_id, and create a unique webhook_event_id column for idempotency.'],
        ['name' => 'Create the Razorpay order on the server', 'text' => 'Compute the total from your database, call the Razorpay Orders API, save the pending order, and send only order_id and key_id to checkout.'],
        ['name' => 'Verify signature and cross-check via API', 'text' => 'Verify the HMAC SHA-256 signature with hash_equals(), then fetch the payment from Razorpay API to cross-check amount, currency, order_id, and captured status.'],
        ['name' => 'Connect and verify the Razorpay webhook', 'text' => 'Exclude the webhook endpoint from CSRF, verify X-Razorpay-Signature against the raw request body, and update order status inside a locked database transaction.'],
    ],
    'commands' => [
        ['label' => 'Install Razorpay SDK', 'code' => 'composer require razorpay/razorpay'],
        ['label' => 'Create migrations', 'code' => "php artisan make:migration create_payment_orders_table\nphp artisan make:migration create_razorpay_webhook_events_table"],
        ['label' => 'Run migrations', 'code' => 'php artisan migrate'],
        ['label' => 'Clear config cache after .env changes', 'code' => 'php artisan config:clear'],
    ],
    'sections' => [
        [
            'id' => 'install',
            'heading' => 'Step 1: Install the Razorpay SDK and configure secrets safely',
            'blocks' => [
                [
                    'type' => 'p',
                    'text' => 'Start by installing the official Razorpay PHP SDK. Keep all credentials in .env and read them through config/services.php so config caching works in production. Only RAZORPAY_KEY_ID is safe to pass to the browser; RAZORPAY_KEY_SECRET and RAZORPAY_WEBHOOK_SECRET must stay strictly on the server.',
                ],
                [
                    'type' => 'command',
                    'label' => 'Install SDK',
                    'code' => 'composer require razorpay/razorpay',
                ],
                [
                    'type' => 'code',
                    'label' => '.env and config/services.php',
                    'language' => 'php',
                    'code' => <<<'PHP'
// .env
RAZORPAY_KEY_ID=rzp_test_xxxxxxxxxxxx
RAZORPAY_KEY_SECRET=your_key_secret_here
RAZORPAY_WEBHOOK_SECRET=your_webhook_secret_here

// config/services.php
'razorpay' => [
    'key_id' => env('RAZORPAY_KEY_ID'),
    'key_secret' => env('RAZORPAY_KEY_SECRET'),
    'webhook_secret' => env('RAZORPAY_WEBHOOK_SECRET'),
],
PHP,
                ],
                [
                    'type' => 'note',
                    'text' => 'Never call env() directly inside controllers or services. Always use config("services.razorpay.key_secret") so php artisan config:cache does not return null in production.',
                ],
            ],
        ],
        [
            'id' => 'database',
            'heading' => 'Step 2: Design a safe database schema for orders and webhooks',
            'blocks' => [
                [
                    'type' => 'p',
                    'text' => 'Store money in the smallest currency unit (paise for INR, cents for AUD or EUR) using an unsigned big integer. Floating point columns cause rounding bugs. Also create a dedicated webhook events table with a unique event_id column so duplicate Razorpay webhook deliveries are ignored cleanly.',
                ],
                [
                    'type' => 'code',
                    'label' => 'Migrations for payment_orders and razorpay_webhook_events',
                    'language' => 'php',
                    'code' => <<<'PHP'
Schema::create('payment_orders', function (Blueprint $table): void {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->string('receipt')->unique();
    $table->string('razorpay_order_id')->unique();
    $table->string('razorpay_payment_id')->nullable()->unique();
    $table->unsignedBigInteger('amount_paise');
    $table->string('currency', 3)->default('INR');
    $table->string('status', 20)->default('pending'); // pending, paid, failed, refunded
    $table->timestamp('paid_at')->nullable();
    $table->timestamps();
});

Schema::create('razorpay_webhook_events', function (Blueprint $table): void {
    $table->id();
    $table->string('event_id')->unique();
    $table->string('event_type');
    $table->string('razorpay_payment_id')->nullable()->index();
    $table->timestamp('processed_at');
    $table->timestamps();
});
PHP,
                ],
            ],
        ],
        [
            'id' => 'create-order',
            'heading' => 'Step 3: Create the Razorpay order strictly on the server',
            'blocks' => [
                [
                    'type' => 'p',
                    'text' => 'When the user clicks Pay, your Laravel backend looks up the product or plan price from the database, converts it to paise, creates a Razorpay Order via the SDK, and saves a pending row in payment_orders. The frontend only receives the razorpay_order_id, key_id, and display details.',
                ],
                [
                    'type' => 'code',
                    'label' => 'RazorpayPaymentService::createOrder()',
                    'language' => 'php',
                    'code' => <<<'PHP'
use App\Models\PaymentOrder;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Support\Str;
use Razorpay\Api\Api;

class RazorpayPaymentService
{
    public function client(): Api
    {
        return new Api(
            (string) config('services.razorpay.key_id'),
            (string) config('services.razorpay.key_secret'),
        );
    }

    public function createOrder(User $user, Plan $plan): PaymentOrder
    {
        $amountPaise = (int) $plan->price_paise; // Always from DB, never from Request
        $receipt = 'rcpt_'.Str::ulid();

        $rzpOrder = $this->client()->order->create([
            'receipt' => $receipt,
            'amount' => $amountPaise,
            'currency' => 'INR',
            'payment_capture' => 1, // Auto-capture payment
            'notes' => [
                'user_id' => (string) $user->id,
                'plan_id' => (string) $plan->id,
            ],
        ]);

        return PaymentOrder::create([
            'user_id' => $user->id,
            'receipt' => $receipt,
            'razorpay_order_id' => $rzpOrder['id'],
            'amount_paise' => $amountPaise,
            'currency' => 'INR',
            'status' => 'pending',
        ]);
    }
}
PHP,
                ],
            ],
        ],
        [
            'id' => 'verify',
            'heading' => 'Step 4: Verify HMAC signature and cross-check via Razorpay API',
            'blocks' => [
                [
                    'type' => 'p',
                    'text' => 'After Razorpay Checkout succeeds in the browser, it returns razorpay_order_id, razorpay_payment_id, and razorpay_signature. Post those three values to your Laravel verify endpoint. First verify the HMAC SHA-256 signature with hash_equals(). Next, cross-check the payment directly with Razorpay API to confirm it is captured and that order_id, amount, and currency match your local database row.',
                ],
                [
                    'type' => 'code',
                    'label' => 'Signature verification + server-side API cross-check',
                    'language' => 'php',
                    'code' => <<<'PHP'
use App\Models\PaymentOrder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

public function verifyAndCapture(string $orderId, string $paymentId, string $signature): PaymentOrder
{
    $secret = (string) config('services.razorpay.key_secret');
    $expectedSignature = hash_hmac('sha256', $orderId.'|'.$paymentId, $secret);

    if (! hash_equals($expectedSignature, $signature)) {
        throw new RuntimeException('Invalid Razorpay payment signature.');
    }

    // Cross-check directly with Razorpay API (never trust browser callback alone)
    $payment = $this->client()->payment->fetch($paymentId);

    return DB::transaction(function () use ($orderId, $paymentId, $payment): PaymentOrder {
        $order = PaymentOrder::query()
            ->where('razorpay_order_id', $orderId)
            ->lockForUpdate()
            ->firstOrFail();

        if ($order->status === 'paid') {
            return $order; // Already fulfilled by webhook or previous call
        }

        $isValid = ($payment['status'] ?? null) === 'captured'
            && ($payment['order_id'] ?? null) === $order->razorpay_order_id
            && (int) ($payment['amount'] ?? 0) === (int) $order->amount_paise
            && ($payment['currency'] ?? null) === $order->currency;

        if (! $isValid) {
            throw new RuntimeException('Razorpay payment cross-check mismatch.');
        }

        $order->update([
            'razorpay_payment_id' => $paymentId,
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        // Trigger fulfillment (activate plan, send receipt, etc.) here

        return $order;
    });
}
PHP,
                ],
                [
                    'type' => 'note',
                    'text' => 'Using lockForUpdate() inside DB::transaction() prevents a race condition when the browser callback and the Razorpay webhook arrive at the exact same millisecond.',
                ],
            ],
        ],
        [
            'id' => 'webhook',
            'heading' => 'Step 5: Connect a secure, idempotent Razorpay webhook',
            'blocks' => [
                [
                    'type' => 'p',
                    'text' => 'Webhooks are your source of truth. In the Razorpay Dashboard (Settings -> Webhooks), add your HTTPS endpoint such as https://yourdomain.com/webhooks/razorpay, set a strong webhook secret, and subscribe to payment.captured, payment.failed, and refund.processed. Exclude the webhook URI from CSRF verification in bootstrap/app.php.',
                ],
                [
                    'type' => 'code',
                    'label' => 'CSRF exclusion in bootstrap/app.php',
                    'language' => 'php',
                    'code' => <<<'PHP'
->withMiddleware(function (Middleware $middleware): void {
    $middleware->validateCsrfTokens(except: [
        'webhooks/razorpay',
    ]);
})
PHP,
                ],
                [
                    'type' => 'code',
                    'label' => 'Idempotent RazorpayWebhookController',
                    'language' => 'php',
                    'code' => <<<'PHP'
use App\Models\PaymentOrder;
use App\Models\RazorpayWebhookEvent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RazorpayWebhookController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $rawPayload = $request->getContent();
        $signature = (string) $request->header('X-Razorpay-Signature', '');
        $eventId = (string) $request->header('X-Razorpay-Event-Id', '');
        $secret = (string) config('services.razorpay.webhook_secret');

        $expected = hash_hmac('sha256', $rawPayload, $secret);

        if ($signature === '' || ! hash_equals($expected, $signature)) {
            return response()->json(['message' => 'Invalid signature'], 400);
        }

        if ($eventId !== '' && RazorpayWebhookEvent::where('event_id', $eventId)->exists()) {
            return response()->json(['status' => 'duplicate_ignored']);
        }

        $payload = $request->json()->all();
        $event = (string) ($payload['event'] ?? '');
        $paymentEntity = $payload['payload']['payment']['entity'] ?? [];

        DB::transaction(function () use ($eventId, $event, $paymentEntity): void {
            if ($eventId !== '') {
                RazorpayWebhookEvent::create([
                    'event_id' => $eventId,
                    'event_type' => $event,
                    'razorpay_payment_id' => $paymentEntity['id'] ?? null,
                    'processed_at' => now(),
                ]);
            }

            $orderId = $paymentEntity['order_id'] ?? null;

            if (! is_string($orderId) || $orderId === '') {
                return;
            }

            $order = PaymentOrder::query()
                ->where('razorpay_order_id', $orderId)
                ->lockForUpdate()
                ->first();

            if ($order === null) {
                return;
            }

            if ($event === 'payment.captured' && $order->status !== 'paid') {
                $amountMatches = (int) ($paymentEntity['amount'] ?? 0) === (int) $order->amount_paise;
                $currencyMatches = ($paymentEntity['currency'] ?? null) === $order->currency;

                if ($amountMatches && $currencyMatches) {
                    $order->update([
                        'razorpay_payment_id' => $paymentEntity['id'] ?? null,
                        'status' => 'paid',
                        'paid_at' => now(),
                    ]);
                }
            }

            if ($event === 'payment.failed' && $order->status === 'pending') {
                $order->update(['status' => 'failed']);
            }
        });

        return response()->json(['status' => 'ok']);
    }
}
PHP,
                ],
                [
                    'type' => 'note',
                    'text' => 'Always verify X-Razorpay-Signature against $request->getContent() (the raw JSON string), never against re-encoded JSON. Return HTTP 200 quickly so Razorpay does not mark the webhook as timed out.',
                ],
            ],
        ],
        [
            'id' => 'checklist',
            'heading' => 'Step 6: Production go-live checklist before switching to live keys',
            'blocks' => [
                [
                    'type' => 'p',
                    'text' => 'Before swapping rzp_test_ keys for rzp_live_ keys, run through these checks on staging: test a successful UPI or card payment where you close the browser tab immediately after paying to confirm the webhook marks the order paid; replay the same webhook payload twice to confirm idempotency; test a tampered signature and confirm Laravel rejects it with HTTP 400; and confirm php artisan config:cache works cleanly with your services.razorpay config.',
                ],
            ],
        ],
        [
            'id' => 'support',
            'heading' => 'Step 7: Need help implementing Razorpay in your Laravel app?',
            'blocks' => [
                [
                    'type' => 'p',
                    'text' => 'If you are stuck on webhook signature mismatches, subscription billing, multi-vendor payouts, or want a senior Laravel engineer to implement or audit your Razorpay payment flow, reach out directly. I work with clients in Australia, Europe, Kanyakumari, Thiruvananthapuram, and Kochi.',
                ],
                [
                    'type' => 'note',
                    'text' => 'Direct support from Libin K K: Email libinkk1999@gmail.com | Phone / WhatsApp +91 7708782197 | Project enquiry form at https://www.libinkk.in/contact?intent=freelance',
                ],
            ],
        ],
    ],
];
