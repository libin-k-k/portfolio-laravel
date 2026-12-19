<?php

return [
    'slug' => 'api-starter',
    'path' => '/api-starter',
    'package' => 'libinkk/api-starter',
    'github' => 'https://github.com/libin-k-k/api-starter',
    'topic' => 'APIs',
    'heading' => 'Laravel API starter tutorial for responses, filters, and request IDs',
    'excerpt' => 'A Laravel API starter should give every endpoint the same envelope, the same filters, and a request ID support can search. This tutorial installs libinkk/api-starter and builds a user list that paginates without leaking password.',
    'updated_at' => '2026-12-19',
    'seo_title' => 'Laravel API Starter Tutorial | Libin K K',
    'seo_description' => 'Laravel API starter tutorial for libinkk/api-starter: install, JSON responses, filters, pagination, sparse fields, versioning, and request IDs you can copy.',
    'primary_phrase' => 'Laravel API starter',
    'problems_heading' => 'Problems this Laravel API starter solves',
    'problems_intro' => 'A mobile app, a vendor portal, and an admin table should not each invent a JSON shape. Support should not hunt a failed checkout without a request ID. libinkk/api-starter gives Laravel APIs one envelope, one allowlisted query, and one way to version a route.',
    'problems' => [
        [
            'title' => 'Every controller invents its own JSON',
            'copy' => 'One endpoint returns data, another returns user, a third returns a bare 500 page. Api::success() and the exception handler keep success, status, message, data, errors, and request_id on every JSON call.',
        ],
        [
            'title' => 'List screens that accept any query key',
            'copy' => 'A client that can filter on password or include an unlisted relation will eventually do it. ApiQuery runs only the filters, sorts, fields, and includes you listed. Unknown keys are ignored.',
        ],
        [
            'title' => 'A failed request nobody can find in the logs',
            'copy' => 'X-Request-ID and request_id travel with the response. Support can search the same ID the mobile app showed after a checkout error.',
        ],
        [
            'title' => 'Error text that breaks the client branch',
            'copy' => 'VALIDATION_FAILED, MODEL_NOT_FOUND, and UNAUTHENTICATED stay stable when the English message changes. The app can branch on the code.',
        ],
        [
            'title' => 'v1 and v2 colliding on one path',
            'copy' => 'Version comes from X-API-Version, api_version, or /api/v2. An unsupported version returns 400 with UNSUPPORTED_API_VERSION instead of silently running the wrong controller.',
        ],
        [
            'title' => 'A user payload that leaks password',
            'copy' => 'Sparse fields keep the primary key and drop anything you did not allow. password stays off the allowlist, so a fields= query cannot pull it.',
        ],
    ],
    'related_slugs' => ['oneauth', 'modular', 'permission'],
    'features' => [
        [
            'title' => 'One response envelope',
            'copy' => 'Success and error bodies share success, status, message, data, errors, and request_id so mobile clients stop guessing.',
        ],
        [
            'title' => 'Allowlisted ApiQuery',
            'copy' => 'Filters, search, sorts, fields, and includes run only when you listed them. Unknown keys are ignored.',
        ],
        [
            'title' => 'Request IDs and timing',
            'copy' => 'X-Request-ID and X-Response-Time make a failed checkout searchable in the logs.',
        ],
        [
            'title' => 'Stable error codes',
            'copy' => 'VALIDATION_FAILED, MODEL_NOT_FOUND, and UNSUPPORTED_API_VERSION give the client a branch that does not depend on English copy.',
        ],
        [
            'title' => 'Versioning',
            'copy' => 'Resolve v1 or v2 from X-API-Version, api_version, or the /api/v2 path. Unsupported versions return 400.',
        ],
        [
            'title' => 'Artisan generators',
            'copy' => 'api-starter:make-filter, make-sort, and make-transformer keep custom query pieces in named classes.',
        ],
    ],
    'toc' => [
        ['id' => 'problems', 'label' => 'Problems'],
        ['id' => 'features', 'label' => 'Features'],
        ['id' => 'install', 'label' => 'Install'],
        ['id' => 'envelope', 'label' => 'Response envelope'],
        ['id' => 'query', 'label' => 'ApiQuery'],
        ['id' => 'controller', 'label' => 'User controller'],
        ['id' => 'errors', 'label' => 'Errors and IDs'],
        ['id' => 'commands', 'label' => 'Artisan commands'],
    ],
    'howto_steps' => [
        ['name' => 'Install the package', 'text' => 'Run composer require libinkk/api-starter, then php artisan api-starter:install.'],
        ['name' => 'Register API middleware', 'text' => 'Prepend api.performance and append request ID, locale, and version middleware on the api group.'],
        ['name' => 'Return the envelope', 'text' => 'Use Api::success() and Api::created() instead of a custom JSON shape per controller.'],
        ['name' => 'Allowlist the query', 'text' => 'Call ApiQuery or the ApiQueryable trait with the filters, sorts, fields, and includes the endpoint actually supports.'],
    ],
    'commands' => [
        ['label' => 'Install', 'code' => "composer require libinkk/api-starter\nphp artisan api-starter:install"],
        ['label' => 'Doctor', 'code' => 'php artisan api-starter:doctor'],
        ['label' => 'Publish', 'code' => "php artisan api-starter:publish\nphp artisan vendor:publish --tag=api-starter-lang"],
        ['label' => 'Make a filter', 'code' => 'php artisan api-starter:make-filter StatusFilter'],
        ['label' => 'Make a sort', 'code' => 'php artisan api-starter:make-sort NameSort'],
        ['label' => 'Make a transformer', 'code' => 'php artisan api-starter:make-transformer UserTransformer'],
    ],
    'sections' => [
        [
            'id' => 'install',
            'heading' => 'Install the Laravel API starter and register middleware',
            'blocks' => [
                [
                    'type' => 'p',
                    'text' => 'libinkk/api-starter supports PHP 8.1 and Laravel 9 through 13. It extends Laravel. It does not replace routing, validation, or Eloquent. After install, run the doctor, then register the API middleware so request IDs and timing wrap the whole call. Auth, payments, uploads, and queues stay outside this package.',
                ],
                [
                    'type' => 'command',
                    'label' => 'Install and diagnose',
                    'code' => "composer require libinkk/api-starter\nphp artisan api-starter:install\nphp artisan api-starter:doctor",
                ],
                [
                    'type' => 'code',
                    'label' => 'Laravel 11+ middleware in bootstrap/app.php',
                    'language' => 'php',
                    'code' => <<<'PHP'
$middleware->prependToGroup('api', [
    \Libinkk\ApiStarter\Http\Middleware\MeasurePerformance::class,
]);

$middleware->appendToGroup('api', [
    \Libinkk\ApiStarter\Http\Middleware\AssignRequestId::class,
    \Libinkk\ApiStarter\Http\Middleware\SetLocale::class,
    \Libinkk\ApiStarter\Http\Middleware\SetApiVersion::class,
]);
PHP,
                ],
                [
                    'type' => 'code',
                    'label' => 'Or apply aliases on a route group',
                    'language' => 'php',
                    'code' => <<<'PHP'
Route::middleware(['api.performance', 'api.request-id', 'api.locale', 'api.version'])
    ->prefix('api')
    ->group(function () {
        //
    });
PHP,
                ],
            ],
        ],
        [
            'id' => 'envelope',
            'heading' => 'Return one JSON envelope from every endpoint',
            'blocks' => [
                [
                    'type' => 'p',
                    'text' => 'A successful user fetch and a validation failure should not invent two unrelated shapes. The facade helpers cover created, updated, deleted, validation, and generic errors. Paginated results fill meta and links.',
                ],
                [
                    'type' => 'code',
                    'label' => 'Success envelope',
                    'language' => 'json',
                    'code' => <<<'JSON'
{
  "success": true,
  "status": 200,
  "message": "User fetched successfully",
  "data": {},
  "meta": {},
  "errors": [],
  "links": {},
  "request_id": "REQ-ABC12345"
}
JSON,
                ],
                [
                    'type' => 'code',
                    'label' => 'Facade helpers',
                    'language' => 'php',
                    'code' => <<<'PHP'
use Libinkk\ApiStarter\Facades\Api;

Api::success($data, 'OK');
Api::created($data, 'Created');
Api::updated($data, 'Updated');
Api::deleted('Deleted');
Api::validation($errors, 'Validation failed');
Api::error('Something went wrong', 400, [], [], 'ERR_001');
PHP,
                ],
                [
                    'type' => 'note',
                    'text' => 'API exception handling applies when the request accepts JSON or the path is under /api. Turn features.exceptions off only if the host app already owns that envelope.',
                ],
            ],
        ],
        [
            'id' => 'query',
            'heading' => 'Filter, search, sort, and paginate with an allowlist',
            'blocks' => [
                [
                    'type' => 'p',
                    'text' => 'ApiQuery is the piece I reach for when a list screen grows query strings. The client may ask for status, search, and sort. The client may not ask for password or an unlisted relation. per_page is capped by pagination.max_per_page, default 100, so a single call cannot dump the users table.',
                ],
                [
                    'type' => 'code',
                    'label' => 'Allowlisted user query',
                    'language' => 'php',
                    'code' => <<<'PHP'
use Libinkk\ApiStarter\Filters\AllowedFilter;
use Libinkk\ApiStarter\Support\ApiQuery;
use App\Models\User;

$users = ApiQuery::for(User::class)
    ->allowedFilters([
        'status',
        AllowedFilter::partial('name'),
    ])
    ->allowedSearch(['name', 'email'])
    ->allowedSorts(['name', 'created_at'])
    ->allowedFields(['id', 'name', 'email', 'status'])
    ->allowedIncludes(['posts'])
    ->defaultSort('-created_at')
    ->paginate();
PHP,
                ],
                [
                    'type' => 'command',
                    'label' => 'Example list request',
                    'code' => 'GET /api/users?status=active&search=john&sort=-created_at&fields=id,name,email&include=posts&page=1&per_page=15',
                ],
                [
                    'type' => 'ul',
                    'items' => [
                        'per_page is capped by pagination.max_per_page, default 100.',
                        'Sparse fields always keep the primary key when fields are requested.',
                        'Disallowed fields such as password are ignored.',
                        'Includes eager-load only relations you listed.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'controller',
            'heading' => 'Wire a user controller to the same contract',
            'blocks' => [
                [
                    'type' => 'p',
                    'text' => 'Put ApiQueryable on the model if you want User::apiQuery(). Keep the controller thin. The form request still validates. The facade still shapes the response.',
                ],
                [
                    'type' => 'code',
                    'label' => 'Index and store',
                    'language' => 'php',
                    'code' => <<<'PHP'
use App\Http\Requests\StoreUserRequest;
use App\Models\User;
use Libinkk\ApiStarter\Facades\Api;
use Libinkk\ApiStarter\Filters\AllowedFilter;

public function index()
{
    $users = User::apiQuery()
        ->allowedFilters([
            'status',
            AllowedFilter::partial('name'),
            AllowedFilter::boolean('is_active'),
        ])
        ->allowedSearch(['name', 'email'])
        ->allowedSorts(['name', 'created_at', 'email'])
        ->allowedFields(['id', 'name', 'email', 'status', 'created_at'])
        ->allowedIncludes(['posts'])
        ->defaultSort('-created_at')
        ->paginate();

    return Api::success($users, 'Users fetched successfully');
}

public function store(StoreUserRequest $request)
{
    $user = User::create($request->validated());

    return Api::created($user);
}
PHP,
                ],
                [
                    'type' => 'code',
                    'label' => 'Versioned route groups',
                    'language' => 'php',
                    'code' => <<<'PHP'
Route::prefix('api/v1')->middleware(['api.version'])->group(base_path('routes/api_v1.php'));
Route::prefix('api/v2')->middleware(['api.version'])->group(base_path('routes/api_v2.php'));
PHP,
                ],
            ],
        ],
        [
            'id' => 'errors',
            'heading' => 'Map exceptions, keep the request ID, and stay in scope',
            'blocks' => [
                [
                    'type' => 'p',
                    'text' => 'When features.exceptions is on, JSON requests and /api paths get the same envelope for validation, missing models, auth failures, and uncaught errors. A custom ApiException can return 402 with PAYMENT_REQUIRED when a checkout still needs a charge.',
                ],
                [
                    'type' => 'ul',
                    'items' => [
                        'ValidationException becomes 422 and VALIDATION_FAILED.',
                        'ModelNotFoundException becomes 404 and MODEL_NOT_FOUND.',
                        'AuthenticationException becomes 401 and UNAUTHENTICATED.',
                        'AuthorizationException becomes 403 and FORBIDDEN.',
                        'QueryException becomes 500 and QUERY_EXCEPTION.',
                    ],
                ],
                [
                    'type' => 'code',
                    'label' => 'Throw a typed API exception',
                    'language' => 'php',
                    'code' => <<<'PHP'
use Libinkk\ApiStarter\Exceptions\ApiException;

throw new ApiException(
    message: 'Payment required',
    status: 402,
    errors: [],
    errorCode: 'PAYMENT_REQUIRED'
);
PHP,
                ],
                [
                    'type' => 'p',
                    'text' => 'api.request-id keeps an incoming X-Request-ID or generates one with the REQ- prefix. The same value lands on the response header and in request_id. api.performance adds X-Response-Time so a slow user list is visible without opening the profiler first.',
                ],
                [
                    'type' => 'note',
                    'text' => 'This package does not do authentication, RBAC, payments, uploads, notifications, queues, or admin panels. Keep those in libinkk/oneauth, libinkk/permission, or the host app.',
                ],
            ],
        ],
    ],
];
