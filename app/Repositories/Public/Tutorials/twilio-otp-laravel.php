<?php

return [
    'slug' => 'twilio-otp-laravel',
    'path' => '/twilio-otp-laravel',
    'package' => 'twilio/sdk',
    'github' => 'https://github.com/libin-k-k',
    'topic' => 'Authentication & SMS',
    'heading' => 'Twilio SMS OTP Laravel tutorial: rate limits, hashed codes, and delivery callbacks',
    'excerpt' => 'A beginner-friendly, production-grade Twilio SMS OTP guide for Laravel. Learn E.164 phone normalization, hashed OTP storage, rate limiting against SMS pumping, locked verification, and Twilio signature validation.',
    'updated_at' => '2026-12-21',
    'seo_title' => 'Twilio SMS OTP Laravel Tutorial | Libin K K',
    'seo_description' => 'Step-by-step secure Twilio SMS OTP implementation in Laravel: hashed OTPs, rate limiting, queue delivery, locked verification, webhook validation, and support from Libin K K.',
    'primary_phrase' => 'Twilio SMS OTP Laravel tutorial',
    'problems_heading' => 'Why basic SMS OTP tutorials get abused in production',
    'problems_intro' => 'A starter tutorial usually generates a 6-digit number, stores it in plain text, and calls Twilio directly inside the controller. Once live, bots exploit that endpoint for SMS pumping, users brute-force 6-digit codes, and slow SMS requests tie up PHP workers.',
    'problems' => [
        [
            'title' => 'SMS pumping and unexpected Twilio bills',
            'copy' => 'Without strict per-phone and per-IP rate limits plus a resend cooldown, automated bots can trigger thousands of international SMS messages in minutes.',
        ],
        [
            'title' => 'Storing OTP codes in plain text',
            'copy' => 'If an OTP table is exposed in a backup or log, plain-text codes can be used to hijack active logins. Always hash the 6-digit code with Hash::make() before saving.',
        ],
        [
            'title' => 'Unlimited verification guesses',
            'copy' => 'A 6-digit OTP only has 1,000,000 combinations. Without a strict max_attempts limit (such as 5 tries) and short expiry (5 minutes), attackers can brute-force a valid code.',
        ],
        [
            'title' => 'Reusing the same OTP twice via race conditions',
            'copy' => 'Two concurrent requests submitting the same valid OTP can both pass if you do not lock the row inside DB::transaction() with lockForUpdate() and mark consumed_at.',
        ],
        [
            'title' => 'Blocking HTTP requests while waiting for Twilio',
            'copy' => 'Calling the Twilio REST API synchronously inside a web controller slows down the response. Dispatching a queued job keeps the API fast and lets Laravel retry transient network errors.',
        ],
        [
            'title' => 'Unverified delivery status webhooks',
            'copy' => 'If you expose a Twilio status callback URL without validating X-Twilio-Signature using Twilio RequestValidator, anyone can forge fake delivery statuses.',
        ],
    ],
    'related_slugs' => ['oneauth', 'razorpay-laravel', 'api-starter'],
    'features' => [
        [
            'title' => 'Hashed OTP storage',
            'copy' => 'Generates codes with cryptographically secure random_int() and stores only a bcrypt/argon hash alongside expiry and attempt counters.',
        ],
        [
            'title' => 'Multi-layer rate limiting',
            'copy' => 'Enforces resend cooldowns, per-phone hourly caps, and per-IP throttling to stop SMS pumping before it hits Twilio.',
        ],
        [
            'title' => 'Queued SMS delivery',
            'copy' => 'Sends SMS messages asynchronously through a Laravel job so user requests return immediately.',
        ],
        [
            'title' => 'Atomic single-use verification',
            'copy' => 'Uses DB::transaction() with lockForUpdate() to check expiry, attempt count, and Hash::check() before marking the OTP consumed.',
        ],
        [
            'title' => 'Signed Twilio status callbacks',
            'copy' => 'Validates X-Twilio-Signature with Twilio RequestValidator so delivery logs and failure alerts stay authentic.',
        ],
        [
            'title' => 'Direct implementation support',
            'copy' => 'Need help wiring Twilio into Laravel or libinkk/oneauth? Libin K K provides direct freelance implementation and security review support.',
        ],
    ],
    'toc' => [
        ['id' => 'install', 'label' => '1. Install & config'],
        ['id' => 'database', 'label' => '2. Database schema'],
        ['id' => 'send-otp', 'label' => '3. Send OTP & rate limits'],
        ['id' => 'verify-otp', 'label' => '4. Verify OTP safely'],
        ['id' => 'webhook', 'label' => '5. Delivery callback'],
        ['id' => 'checklist', 'label' => '6. Go-live checklist'],
        ['id' => 'support', 'label' => '7. Need support?'],
    ],
    'howto_steps' => [
        ['name' => 'Install Twilio PHP SDK and configure secrets', 'text' => 'Run composer require twilio/sdk, set TWILIO_ACCOUNT_SID, TWILIO_AUTH_TOKEN, and TWILIO_FROM in .env, and map them in config/services.php.'],
        ['name' => 'Create the otp_challenges table', 'text' => 'Store phone_e164, code_hash, expires_at, attempts, max_attempts, and consumed_at instead of plain-text codes.'],
        ['name' => 'Rate-limit and queue OTP delivery', 'text' => 'Normalize phone numbers to E.164, enforce per-phone and per-IP rate limits, hash the random_int() code, and dispatch a queued Twilio job.'],
        ['name' => 'Verify OTP inside a locked transaction', 'text' => 'Lock the latest active challenge row with lockForUpdate(), check expiry and attempt limits, verify with Hash::check(), and set consumed_at.'],
        ['name' => 'Validate Twilio status callback signatures', 'text' => 'Exclude the callback route from CSRF and verify X-Twilio-Signature with Twilio RequestValidator before logging delivery status.'],
    ],
    'commands' => [
        ['label' => 'Install Twilio SDK', 'code' => 'composer require twilio/sdk'],
        ['label' => 'Create migration and job', 'code' => "php artisan make:migration create_otp_challenges_table\nphp artisan make:job SendTwilioOtpJob"],
        ['label' => 'Run migrations', 'code' => 'php artisan migrate'],
        ['label' => 'Run queue worker', 'code' => 'php artisan queue:work --tries=3'],
    ],
    'sections' => [
        [
            'id' => 'install',
            'heading' => 'Step 1: Install the Twilio PHP SDK and configure credentials',
            'blocks' => [
                [
                    'type' => 'p',
                    'text' => 'Install the official twilio/sdk package and store your Account SID, Auth Token, and sender number (or Messaging Service SID) in .env. Always read them via config/services.php so config caching works reliably in production.',
                ],
                [
                    'type' => 'command',
                    'label' => 'Install Twilio SDK',
                    'code' => 'composer require twilio/sdk',
                ],
                [
                    'type' => 'code',
                    'label' => '.env and config/services.php',
                    'language' => 'php',
                    'code' => <<<'PHP'
// .env
TWILIO_ACCOUNT_SID=ACxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
TWILIO_AUTH_TOKEN=your_auth_token_here
TWILIO_FROM=+15551234567

// config/services.php
'twilio' => [
    'sid' => env('TWILIO_ACCOUNT_SID'),
    'token' => env('TWILIO_AUTH_TOKEN'),
    'from' => env('TWILIO_FROM'),
],
PHP,
                ],
            ],
        ],
        [
            'id' => 'database',
            'heading' => 'Step 2: Create the otp_challenges table (no plain-text codes)',
            'blocks' => [
                [
                    'type' => 'p',
                    'text' => 'Keep OTP challenges in their own table with an index on phone_e164. Storing code_hash instead of the raw digits protects users if database backups are ever leaked, and consumed_at guarantees each code works exactly once.',
                ],
                [
                    'type' => 'code',
                    'label' => 'Migration for otp_challenges',
                    'language' => 'php',
                    'code' => <<<'PHP'
Schema::create('otp_challenges', function (Blueprint $table): void {
    $table->id();
    $table->string('phone_e164', 20)->index();
    $table->string('code_hash');
    $table->unsignedTinyInteger('attempts')->default(0);
    $table->unsignedTinyInteger('max_attempts')->default(5);
    $table->timestamp('expires_at');
    $table->timestamp('consumed_at')->nullable();
    $table->string('ip_address', 45)->nullable();
    $table->timestamps();
});
PHP,
                ],
            ],
        ],
        [
            'id' => 'send-otp',
            'heading' => 'Step 3: Send OTP with rate limits, cooldown, and a queued job',
            'blocks' => [
                [
                    'type' => 'p',
                    'text' => 'Before sending an SMS, normalize the phone number to E.164 format (for example +919876543210 or +61412345678), enforce a 60-second resend cooldown plus hourly per-phone and per-IP limits, hash the 6-digit code generated with random_int(), and hand off the Twilio API call to a queued job.',
                ],
                [
                    'type' => 'code',
                    'label' => 'TwilioOtpService::send() and SendTwilioOtpJob',
                    'language' => 'php',
                    'code' => <<<'PHP'
use App\Jobs\SendTwilioOtpJob;
use App\Models\OtpChallenge;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use RuntimeException;

class TwilioOtpService
{
    public function send(string $phoneE164, string $ipAddress): void
    {
        $cooldownKey = 'otp:cooldown:'.$phoneE164;
        $hourlyPhoneKey = 'otp:phone:'.$phoneE164;
        $hourlyIpKey = 'otp:ip:'.$ipAddress;

        if (RateLimiter::tooManyAttempts($cooldownKey, 1)) {
            throw new RuntimeException('Please wait 60 seconds before requesting another OTP.');
        }

        if (RateLimiter::tooManyAttempts($hourlyPhoneKey, 5) || RateLimiter::tooManyAttempts($hourlyIpKey, 15)) {
            throw new RuntimeException('Too many OTP requests. Try again later.');
        }

        RateLimiter::hit($cooldownKey, 60);
        RateLimiter::hit($hourlyPhoneKey, 3600);
        RateLimiter::hit($hourlyIpKey, 3600);

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Invalidate any previous unused OTP for this phone
        OtpChallenge::query()
            ->where('phone_e164', $phoneE164)
            ->whereNull('consumed_at')
            ->update(['consumed_at' => now()]);

        OtpChallenge::create([
            'phone_e164' => $phoneE164,
            'code_hash' => Hash::make($code),
            'expires_at' => now()->addMinutes(5),
            'ip_address' => $ipAddress,
        ]);

        SendTwilioOtpJob::dispatch($phoneE164, $code);
    }
}
PHP,
                ],
                [
                    'type' => 'code',
                    'label' => 'SendTwilioOtpJob::handle()',
                    'language' => 'php',
                    'code' => <<<'PHP'
use Twilio\Rest\Client;

public function handle(): void
{
    $twilio = new Client(
        (string) config('services.twilio.sid'),
        (string) config('services.twilio.token'),
    );

    $twilio->messages->create($this->phoneE164, [
        'from' => (string) config('services.twilio.from'),
        'body' => "Your verification code is {$this->code}. It expires in 5 minutes.",
        'statusCallback' => url('/webhooks/twilio/status'),
    ]);
}
PHP,
                ],
            ],
        ],
        [
            'id' => 'verify-otp',
            'heading' => 'Step 4: Verify OTP atomically with row locking',
            'blocks' => [
                [
                    'type' => 'p',
                    'text' => 'During verification, wrap the lookup in DB::transaction() with lockForUpdate() so two concurrent requests cannot consume the same OTP. Increment attempts on every wrong guess, and reject the code once attempts reach max_attempts or expires_at has passed.',
                ],
                [
                    'type' => 'code',
                    'label' => 'TwilioOtpService::verify()',
                    'language' => 'php',
                    'code' => <<<'PHP'
use App\Models\OtpChallenge;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

public function verify(string $phoneE164, string $code): bool
{
    return DB::transaction(function () use ($phoneE164, $code): bool {
        $challenge = OtpChallenge::query()
            ->where('phone_e164', $phoneE164)
            ->whereNull('consumed_at')
            ->latest('id')
            ->lockForUpdate()
            ->first();

        if ($challenge === null || $challenge->expires_at->isPast()) {
            return false;
        }

        if ($challenge->attempts >= $challenge->max_attempts) {
            return false;
        }

        if (! Hash::check($code, $challenge->code_hash)) {
            $challenge->increment('attempts');

            return false;
        }

        $challenge->update(['consumed_at' => now()]);

        return true;
    });
}
PHP,
                ],
            ],
        ],
        [
            'id' => 'webhook',
            'heading' => 'Step 5: Verify Twilio delivery status callbacks',
            'blocks' => [
                [
                    'type' => 'p',
                    'text' => 'When you pass statusCallback to Twilio, Twilio posts delivery updates (queued, sent, delivered, undelivered, failed) to your endpoint. Exclude webhooks/twilio/status from CSRF in bootstrap/app.php and verify the X-Twilio-Signature header using Twilio RequestValidator.',
                ],
                [
                    'type' => 'code',
                    'label' => 'TwilioStatusWebhookController',
                    'language' => 'php',
                    'code' => <<<'PHP'
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Twilio\Security\RequestValidator;

class TwilioStatusWebhookController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $validator = new RequestValidator((string) config('services.twilio.token'));
        $signature = (string) $request->header('X-Twilio-Signature', '');

        if (! $validator->validate($signature, $request->fullUrl(), $request->post())) {
            return response('Invalid signature', 403);
        }

        $status = (string) $request->input('MessageStatus', '');

        if (in_array($status, ['failed', 'undelivered'], true)) {
            Log::warning('Twilio OTP delivery failed', [
                'sid' => $request->input('MessageSid'),
                'status' => $status,
                'error_code' => $request->input('ErrorCode'),
            ]);
        }

        return response('OK', 200);
    }
}
PHP,
                ],
                [
                    'type' => 'note',
                    'text' => 'Never log the OTP code itself in Laravel logs. Log only MessageSid, MessageStatus, and ErrorCode when troubleshooting delivery issues.',
                ],
            ],
        ],
        [
            'id' => 'checklist',
            'heading' => 'Step 6: Production go-live checklist',
            'blocks' => [
                [
                    'type' => 'p',
                    'text' => 'Before opening OTP login to real users: restrict SMS Geo Permissions in your Twilio Console to only the countries you serve; enable Twilio Fraud Guard; complete India DLT registration if sending to Indian numbers; schedule a daily cleanup command to prune expired otp_challenges rows; and confirm your queue worker is supervised by Supervisor or systemd.',
                ],
            ],
        ],
        [
            'id' => 'support',
            'heading' => 'Step 7: Need help implementing Twilio OTP in your Laravel app?',
            'blocks' => [
                [
                    'type' => 'p',
                    'text' => 'If you need help connecting Twilio SMS OTP to Laravel, integrating it as a custom provider for libinkk/oneauth, or locking down an existing OTP flow against SMS pumping, reach out directly. I work with clients in Australia, Europe, Kanyakumari, Thiruvananthapuram, and Kochi.',
                ],
                [
                    'type' => 'note',
                    'text' => 'Direct support from Libin K K: Email libinkk1999@gmail.com | Phone / WhatsApp +91 7708782197 | Project enquiry form at https://www.libinkk.in/contact?intent=freelance',
                ],
            ],
        ],
    ],
];
