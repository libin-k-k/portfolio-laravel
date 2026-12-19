<?php

return [
    'slug' => 'oneauth',
    'path' => '/oneauth',
    'package' => 'libinkk/oneauth',
    'github' => 'https://github.com/libin-k-k/oneauth',
    'topic' => 'Authentication',
    'heading' => 'Laravel authentication package tutorial for session, Sanctum, JWT, and OTP',
    'excerpt' => 'A Laravel authentication package should let the host app keep its User model and UI. This tutorial installs libinkk/oneauth, picks a driver, and walks through register, login, OTP, and token refresh.',
    'updated_at' => '2026-12-19',
    'seo_title' => 'Laravel Authentication Package | Libin K K',
    'seo_description' => 'Laravel authentication package tutorial for libinkk/oneauth: install, session, Sanctum, JWT, OTP login, 2FA, and the doctor command before production.',
    'primary_phrase' => 'Laravel authentication package',
    'problems_heading' => 'Problems this Laravel authentication package solves',
    'problems_intro' => 'Laravel apps often collect one package for sessions, another for Sanctum, another for JWT, and a fourth for OTP. The User model gets rewritten along the way. OneAuth keeps one facade and lets the host app keep its model, guards, and UI. OneAuth 1.x is still under active development, so read the status notes before a production login.',
    'problems' => [
        [
            'title' => 'Session, Sanctum, JWT, and OTP live in separate packages',
            'copy' => 'ONEAUTH_DRIVER switches session, sanctum, or jwt without rewriting register and login. Email OTP send, cooldown, expiry, and attempt limits sit behind the same facade.',
        ],
        [
            'title' => 'A package that forces a frontend or a User model',
            'copy' => 'OneAuth does not install Blade, Vue, or React, and it does not replace your authenticatable model. HasOneAuth is optional if you want session and device relations.',
        ],
        [
            'title' => 'Login that only accepts email',
            'copy' => 'Identifier lookup can use email, username, phone, or a generic identifier key, as long as that column exists on the users table.',
        ],
        [
            'title' => 'A stolen session on another phone',
            'copy' => 'Each login writes a session row and a device row. You can list them, revoke one session, log out other devices, and mark a fingerprint trusted.',
        ],
        [
            'title' => 'Password reuse and a login with no second step',
            'copy' => 'Password history rejects a reused hash. TOTP or email OTP can challenge a login. Recovery codes are single use. Trusted devices can skip 2FA when that setting is on.',
        ],
        [
            'title' => 'SMS and WhatsApp treated as finished delivery',
            'copy' => 'Email OTP is implemented. SMS and WhatsApp stay stubs until you bind a provider. Doctor fails if a stub is selected, so a missing SMS vendor does not look like a working login.',
        ],
    ],
    'related_slugs' => ['permission', 'api-starter', 'modular'],
    'features' => [
        [
            'title' => 'One facade, three drivers',
            'copy' => 'ONEAUTH_DRIVER can be session, sanctum, or jwt. The host app still owns guards and the User model.',
        ],
        [
            'title' => 'OTP login',
            'copy' => 'Email OTP send, cooldown, expiry, and attempt limits are built in. SMS and WhatsApp stay extension stubs until you bind a provider.',
        ],
        [
            'title' => '2FA and recovery codes',
            'copy' => 'TOTP, email OTP, and SMS OTP can challenge a login. SMS still needs a custom provider. Trusted devices can skip 2FA when that setting is on.',
        ],
        [
            'title' => 'Sessions and devices',
            'copy' => 'List sessions, revoke one, log out other devices, and mark a fingerprint trusted.',
        ],
        [
            'title' => 'Locks and audit',
            'copy' => 'Account locks, IP and country rules, suspicious login events, and audit rows are config-driven.',
        ],
        [
            'title' => 'No forced frontend',
            'copy' => 'OneAuth does not install Blade, Vue, or React. Package routes live under /oneauth unless you turn them off.',
        ],
    ],
    'toc' => [
        ['id' => 'problems', 'label' => 'Problems'],
        ['id' => 'features', 'label' => 'Features'],
        ['id' => 'install', 'label' => 'Install'],
        ['id' => 'setup', 'label' => 'User model and driver'],
        ['id' => 'facade', 'label' => 'Facade login'],
        ['id' => 'http', 'label' => 'HTTP API'],
        ['id' => 'sessions', 'label' => 'Sessions and passwords'],
        ['id' => 'status', 'label' => 'Status'],
        ['id' => 'commands', 'label' => 'Artisan commands'],
    ],
    'howto_steps' => [
        ['name' => 'Install the package', 'text' => 'Run composer require libinkk/oneauth, then php artisan oneauth:install --migrate.'],
        ['name' => 'Prepare the user model', 'text' => 'Keep your authenticatable model, hide the password, and add HasOneAuth if you want session and device relations.'],
        ['name' => 'Choose a driver', 'text' => 'Set ONEAUTH_DRIVER to session, sanctum, or jwt, and wire the matching guard or middleware.'],
        ['name' => 'Run the doctor', 'text' => 'php artisan oneauth:doctor must report every OneAuth table as present before you open the routes.'],
    ],
    'commands' => [
        ['label' => 'Install', 'code' => "composer require libinkk/oneauth\nphp artisan oneauth:install --migrate"],
        ['label' => 'Doctor', 'code' => 'php artisan oneauth:doctor'],
        ['label' => 'Publish again', 'code' => "php artisan oneauth:publish\nphp artisan oneauth:install --force"],
        ['label' => 'Cleanup expired rows', 'code' => 'php artisan oneauth:cleanup'],
        ['label' => 'JWT secret', 'code' => 'php -r "echo bin2hex(random_bytes(32)), PHP_EOL;"'],
        ['label' => 'Sanctum', 'code' => "composer require laravel/sanctum\nphp artisan vendor:publish --provider=\"Laravel\\Sanctum\\SanctumServiceProvider\"\nphp artisan migrate"],
    ],
    'sections' => [
        [
            'id' => 'install',
            'heading' => 'Install the Laravel authentication package and run the doctor',
            'blocks' => [
                [
                    'type' => 'p',
                    'text' => 'OneAuth 1.x is still under active development. Read that status before you put it on a production login. The package supports Laravel 9 through 13, needs a database, and does not rewrite your User model. Install is safe to run again: existing config, published migrations, and tables are skipped. I still run oneauth:doctor after every install, because a missing table is cheaper to find now than on the first login.',
                ],
                [
                    'type' => 'command',
                    'label' => 'Install and migrate',
                    'code' => "composer require libinkk/oneauth\nphp artisan oneauth:install --migrate\nphp artisan oneauth:doctor",
                ],
                [
                    'type' => 'note',
                    'text' => 'Doctor reports each OneAuth table as exists or missing and exits with a failure code when a table is missing. Use --force only when you intend to overwrite published files.',
                ],
            ],
        ],
        [
            'id' => 'setup',
            'heading' => 'Keep the User model, then choose session, Sanctum, or JWT',
            'blocks' => [
                [
                    'type' => 'p',
                    'text' => 'The model must be authenticatable, have a password, and have at least one identifier field that actually exists on the table. Leaving username or phone in identifier_fields when the column is missing can break login lookup.',
                ],
                [
                    'type' => 'code',
                    'label' => 'Optional HasOneAuth trait',
                    'language' => 'php',
                    'code' => <<<'PHP'
use Illuminate\Foundation\Auth\User as Authenticatable;
use Libinkk\OneAuth\Traits\HasOneAuth;

class User extends Authenticatable
{
    use HasOneAuth;

    protected $fillable = [
        'name',
        'email',
        'username',
        'phone',
        'password',
        'email_verified_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}
PHP,
                ],
                [
                    'type' => 'code',
                    'label' => 'Driver and route prefix',
                    'language' => 'env',
                    'code' => <<<'ENV'
ONEAUTH_DRIVER=session
ONEAUTH_ROUTES_ENABLED=true
ONEAUTH_ROUTE_PREFIX=oneauth
ENV,
                ],
                [
                    'type' => 'p',
                    'text' => 'Session routes need web middleware because the default package route group is api. Sanctum needs laravel/sanctum and HasApiTokens. JWT needs ONEAUTH_JWT_SECRET. Refresh tokens are stored as SHA-256 hashes and rotate after use.',
                ],
                [
                    'type' => 'code',
                    'label' => 'JWT settings',
                    'language' => 'env',
                    'code' => <<<'ENV'
ONEAUTH_DRIVER=jwt
ONEAUTH_JWT_SECRET=replace-with-a-long-random-secret
ONEAUTH_JWT_TTL=60
ONEAUTH_JWT_REFRESH_TTL=10080
ENV,
                ],
            ],
        ],
        [
            'id' => 'facade',
            'heading' => 'Register, log in, and send an OTP from the facade',
            'blocks' => [
                [
                    'type' => 'p',
                    'text' => 'Registration does not log the user in. The default password policy wants eight characters, mixed case, and a number. Login accepts email, username, phone, or a generic identifier key. The result shape depends on the driver. Account locks, IP rules, and suspicious-login events run from config when those checks are enabled.',
                ],
                [
                    'type' => 'code',
                    'label' => 'Register and login',
                    'language' => 'php',
                    'code' => <<<'PHP'
use Libinkk\OneAuth\Facades\OneAuth;

$result = OneAuth::register([
    'name' => 'Taylor Doe',
    'email' => 'taylor@example.com',
    'password' => 'Password123',
]);

$result = OneAuth::login([
    'email' => 'taylor@example.com',
    'password' => 'Password123',
]);
PHP,
                ],
                [
                    'type' => 'code',
                    'label' => 'OTP login',
                    'language' => 'php',
                    'code' => <<<'PHP'
OneAuth::sendOtp([
    'email' => 'taylor@example.com',
    'purpose' => 'login',
    'channel' => 'email',
    'target' => 'taylor@example.com',
]);

$result = OneAuth::loginWithOtp([
    'email' => 'taylor@example.com',
    'target' => 'taylor@example.com',
    'code' => '123456',
]);
PHP,
                ],
                [
                    'type' => 'code',
                    'label' => 'Two-factor challenge',
                    'language' => 'php',
                    'code' => <<<'PHP'
$setup = OneAuth::enableTwoFactor(['method' => 'totp']);
OneAuth::verifyTwoFactor(['code' => $code]);

try {
    $result = OneAuth::login($credentials);
} catch (\Libinkk\OneAuth\Exceptions\TwoFactorRequiredException $e) {
    $result = OneAuth::completeTwoFactorLogin([
        'challenge_token' => $e->getChallengeToken(),
        'code' => $code,
    ]);
}
PHP,
                ],
            ],
        ],
        [
            'id' => 'http',
            'heading' => 'Call the JSON routes under /oneauth',
            'blocks' => [
                [
                    'type' => 'p',
                    'text' => 'Send Accept and Content-Type as application/json. Public routes cover register, login, OTP, refresh, social login, and password reset. Protected routes use oneauth.auth for logout, current user, 2FA, sessions, devices, and password change.',
                ],
                [
                    'type' => 'command',
                    'label' => 'Register',
                    'code' => <<<'BASH'
curl -X POST http://localhost/oneauth/register \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Taylor Doe",
    "email": "taylor@example.com",
    "password": "Password123"
  }'
BASH,
                ],
                [
                    'type' => 'command',
                    'label' => 'Login',
                    'code' => <<<'BASH'
curl -X POST http://localhost/oneauth/login \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{
    "email": "taylor@example.com",
    "password": "Password123"
  }'
BASH,
                ],
                [
                    'type' => 'command',
                    'label' => 'Current user',
                    'code' => <<<'BASH'
curl http://localhost/oneauth/user \
  -H "Accept: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN"
BASH,
                ],
                [
                    'type' => 'note',
                    'text' => 'Bearer auth works only after the selected guard or host middleware puts the token user into Laravel Auth. Social login needs Socialite and provider credentials. SMS OTP needs your own provider. Password reset still needs Laravel mail and the password broker.',
                ],
            ],
        ],
        [
            'id' => 'sessions',
            'heading' => 'Review sessions, devices, and password history',
            'blocks' => [
                [
                    'type' => 'p',
                    'text' => 'A successful login writes a session row, a device row, and a successful attempt. Device fingerprints and IP data are signals only. They are not proof of identity. Session expiry follows ONEAUTH_IDLE_TIMEOUT.',
                ],
                [
                    'type' => 'code',
                    'label' => 'Sessions, devices, and logout others',
                    'language' => 'php',
                    'code' => <<<'PHP'
use Libinkk\OneAuth\Facades\OneAuth;

$sessions = OneAuth::sessions();
$devices = OneAuth::devices();

OneAuth::trustDevice($fingerprint, true);
OneAuth::revokeSession($sessionId);
OneAuth::logoutOtherSessions();
PHP,
                ],
                [
                    'type' => 'p',
                    'text' => 'Forgot password, reset, and change all go through the facade. A reset or change stores the new hash in oneauth_password_history, rejects reuse against history_limit, and revokes OneAuth sessions plus Sanctum or JWT credentials.',
                ],
                [
                    'type' => 'code',
                    'label' => 'Reset and change a password',
                    'language' => 'php',
                    'code' => <<<'PHP'
OneAuth::forgotPassword(['email' => 'taylor@example.com']);

OneAuth::resetPassword([
    'email' => 'taylor@example.com',
    'token' => $token,
    'password' => 'NewPassword123',
]);

OneAuth::changePassword([
    'current_password' => 'Password123',
    'new_password' => 'NewPassword123',
]);
PHP,
                ],
                [
                    'type' => 'note',
                    'text' => 'Password reset still needs Laravel mail, the password broker, and the user provider. oneauth:cleanup removes expired OTP, session, and token rows.',
                ],
            ],
        ],
        [
            'id' => 'status',
            'heading' => 'Read the OneAuth 1.x status before production',
            'blocks' => [
                [
                    'type' => 'p',
                    'text' => 'I keep this list on the tutorial because a login package that overclaims is worse than a short one. Email OTP and OTP login work. SMS and WhatsApp remain stubs. Doctor fails if those stubs are selected.',
                ],
                [
                    'type' => 'ul',
                    'items' => [
                        'Session, Sanctum, and JWT drivers issue credentials with Bearer auth, refresh, and revoke flows.',
                        'TOTP uses base32 secrets and an otpauth URI. Email 2FA uses package OTP. SMS 2FA needs a custom provider.',
                        'Trusted devices can skip 2FA when ONEAUTH_2FA_SKIP_TRUSTED_DEVICE is true.',
                        'Anonymous login stays off until ONEAUTH_ANONYMOUS_LOGIN is enabled.',
                        'Social login uses Socialite for Google, Apple, GitHub, Facebook, Microsoft, LinkedIn, Twitter, and Discord.',
                        'Audit logs write when ONEAUTH_AUDIT_LOG_ENABLED is true.',
                    ],
                ],
                [
                    'type' => 'command',
                    'label' => 'Confirm tables and stub providers',
                    'code' => "php artisan oneauth:doctor\nphp artisan oneauth:cleanup",
                ],
            ],
        ],
    ],
];
