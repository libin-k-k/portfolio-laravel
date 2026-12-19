<?php

return [
    'slug' => 'modular',
    'path' => '/modular',
    'package' => 'libinkk/modular',
    'github' => 'https://github.com/libin-k-k/modular',
    'topic' => 'Architecture',
    'heading' => 'Laravel modular architecture tutorial for modules, CRUD, and safe disable',
    'excerpt' => 'Laravel modular architecture keeps a booking feature, a billing feature, and a catalog feature in separate folders. This tutorial installs libinkk/modular, generates a module, and shows how to turn that module off without deleting the code.',
    'updated_at' => '2026-12-19',
    'seo_title' => 'Laravel Modular Architecture Guide | Libin K K',
    'seo_description' => 'Use this Laravel modular architecture tutorial for libinkk/modular: install, discover modules, generate CRUD, and disable a feature without deleting the code.',
    'primary_phrase' => 'Laravel modular architecture',
    'problems_heading' => 'Problems this Laravel modular architecture solves',
    'problems_intro' => 'A Laravel app that started as a booking tool often grows billing, catalog, and admin screens in the same app folder. After a year nobody can turn one feature off, and every new developer asks where a route lives. libinkk/modular keeps each business domain in its own module.',
    'problems' => [
        [
            'title' => 'A flat app folder that mixes every feature',
            'copy' => 'Booking, billing, and catalog files sit under one app tree. A module folder under Modules/ keeps the Post model, routes, and migrations next to the feature that owns them.',
        ],
        [
            'title' => 'Providers and routes registered by hand',
            'copy' => 'Each new feature used to mean another provider entry and another route include. Enabled modules register providers, routes, migrations, views, lang, and config on boot.',
        ],
        [
            'title' => 'Fat controllers that hold the business rules',
            'copy' => 'modular:crud writes the form request, DTO, action, service, repository, policy, and API resource. The controller stays a thin handoff.',
        ],
        [
            'title' => 'No clean way to turn a feature off',
            'copy' => 'modular:disable Catalog leaves the files on disk and skips that module until you enable it again. You do not delete the feature to take it out of boot.',
        ],
        [
            'title' => 'Every project invents its own layout',
            'copy' => 'Onboarding slows down when Blog and Catalog follow different folder rules. One module layout means a developer who learned Blog can read Catalog on the first day.',
        ],
        [
            'title' => 'A missing module that only fails on deploy',
            'copy' => 'module.json dependencies and modular:doctor catch a missing or disabled dependency before the app boots into a half-registered feature.',
        ],
    ],
    'related_slugs' => ['api-starter', 'permission', 'oneauth'],
    'features' => [
        [
            'title' => 'Discovery instead of manual providers',
            'copy' => 'Enabled modules under Modules/ register providers, routes, migrations, views, lang, and config on boot.',
        ],
        [
            'title' => 'CRUD that stays layered',
            'copy' => 'modular:crud writes the request, DTO, action, service, repository, policy, and API resource instead of one fat controller.',
        ],
        [
            'title' => 'Enable and disable',
            'copy' => 'modular:disable Catalog leaves the files on disk and skips that module until you turn it back on.',
        ],
        [
            'title' => 'Doctor and dependency checks',
            'copy' => 'modular:doctor and module.json dependencies catch a missing module before a deploy does.',
        ],
        [
            'title' => 'Production module cache',
            'copy' => 'prefer_cache and modular:cache keep boot from scanning every module folder on each request.',
        ],
        [
            'title' => 'Generators for the next class',
            'copy' => 'Need only a job, policy, or nested admin controller? Generate that file inside the module namespace.',
        ],
    ],
    'toc' => [
        ['id' => 'problems', 'label' => 'Problems'],
        ['id' => 'features', 'label' => 'Features'],
        ['id' => 'install', 'label' => 'Install'],
        ['id' => 'blog-api', 'label' => 'Blog Post API'],
        ['id' => 'catalog', 'label' => 'Catalog module'],
        ['id' => 'lifecycle', 'label' => 'Enable and disable'],
        ['id' => 'checks', 'label' => 'Checks'],
        ['id' => 'commands', 'label' => 'Artisan commands'],
    ],
    'howto_steps' => [
        ['name' => 'Install the package', 'text' => 'Run composer require libinkk/modular, then php artisan modular:install.'],
        ['name' => 'Create a module', 'text' => 'Run php artisan modular:make Blog and confirm it with modular:list.'],
        ['name' => 'Generate CRUD', 'text' => 'Run php artisan modular:crud Blog Post --api and migrate.'],
        ['name' => 'Check module health', 'text' => 'Run modular:info Blog and modular:doctor before you write business rules.'],
    ],
    'commands' => [
        ['label' => 'Install', 'code' => "composer require libinkk/modular\nphp artisan modular:install"],
        ['label' => 'Create a module', 'code' => 'php artisan modular:make Catalog'],
        ['label' => 'Generate API CRUD', 'code' => 'php artisan modular:crud Catalog Product --api'],
        ['label' => 'List and diagnose', 'code' => "php artisan modular:list\nphp artisan modular:status\nphp artisan modular:doctor"],
        ['label' => 'Disable a module', 'code' => "php artisan modular:disable Catalog\nphp artisan modular:enable Catalog"],
        ['label' => 'Cache for production', 'code' => "php artisan modular:cache\nphp artisan modular:clear"],
    ],
    'sections' => [
        [
            'id' => 'install',
            'heading' => 'Install Laravel modular architecture and create the Modules folder',
            'blocks' => [
                [
                    'type' => 'p',
                    'text' => 'libinkk/modular supports PHP 8.1 and Laravel 10 through 13. Laravel 13 still needs the PHP version that Laravel itself requires. The install command creates Modules/, publishes config/modular.php, writes the module cache, and adds the Modules PSR-4 entry unless you pass --no-composer. I run modular:doctor once after install so a missing autoload entry shows up before the first module.',
                ],
                [
                    'type' => 'command',
                    'label' => 'Require and install',
                    'code' => "composer require libinkk/modular\nphp artisan modular:install",
                ],
                [
                    'type' => 'command',
                    'label' => 'Optional install flags',
                    'code' => "php artisan modular:install --no-composer\nphp artisan modular:install --no-dump\nphp artisan modular:install --force",
                ],
                [
                    'type' => 'command',
                    'label' => 'Create the first module and verify',
                    'code' => "php artisan modular:make User\nphp artisan modular:list\nphp artisan modular:status\nphp artisan modular:doctor",
                ],
            ],
        ],
        [
            'id' => 'blog-api',
            'heading' => 'Build a Blog module with a Post API',
            'blocks' => [
                [
                    'type' => 'p',
                    'text' => 'This is the first useful slice. Create Modules/Blog, scaffold Post CRUD for the API, migrate, then put business rules in the service and action, not in the controller. A booking hold or a catalog price belongs in the same kind of layer, not in a route closure.',
                ],
                [
                    'type' => 'command',
                    'label' => 'Create Blog and generate Post CRUD',
                    'code' => "php artisan modular:make Blog\nphp artisan modular:crud Blog Post --api\nphp artisan migrate",
                ],
                [
                    'type' => 'p',
                    'text' => 'The same CRUD command also accepts modular:crud Post --module=Blog --api. After generate you should see the model, migration, repository, service, form requests, DTO, actions, API resource, policy, routes, and a CRUD test inside Modules/Blog.',
                ],
                [
                    'type' => 'command',
                    'label' => 'Inspect the new module',
                    'code' => "php artisan modular:list\nphp artisan modular:info Blog\nphp artisan modular:doctor",
                ],
                [
                    'type' => 'ul',
                    'items' => [
                        'Validation stays in StorePostRequest and UpdatePostRequest.',
                        'Create, update, and delete use cases live in Actions.',
                        'PostService holds the business rules.',
                        'PostRepository talks to Eloquent.',
                        'Routes/api.php registers the API resource. No manual provider entry is required.',
                    ],
                ],
                [
                    'type' => 'code',
                    'label' => 'Load a module view and translation',
                    'language' => 'php',
                    'code' => <<<'PHP'
return view('blog::index');

__('blog::messages.module');
PHP,
                ],
            ],
        ],
        [
            'id' => 'catalog',
            'heading' => 'Scaffold a Catalog product feature and add only the next class',
            'blocks' => [
                [
                    'type' => 'p',
                    'text' => 'A catalog product request hits ProductController, then StoreProductRequest, then ProductData, then CreateProduct, then ProductService, then ProductRepository. You can change one layer without rewriting the feature.',
                ],
                [
                    'type' => 'command',
                    'label' => 'Create Catalog and Product CRUD',
                    'code' => "php artisan modular:make Catalog\nphp artisan modular:crud Catalog Product --api",
                ],
                [
                    'type' => 'command',
                    'label' => 'Add a nested admin controller',
                    'code' => 'php artisan modular:controller Catalog API/Admin/ProductController',
                ],
                [
                    'type' => 'command',
                    'label' => 'Generate the next Catalog classes',
                    'code' => "php artisan modular:service Catalog PricingService\nphp artisan modular:action Catalog ApplyDiscount\nphp artisan modular:dto Catalog DiscountData\nphp artisan modular:job Catalog SyncProductStockJob\nphp artisan modular:test Catalog ProductPricingTest",
                ],
                [
                    'type' => 'code',
                    'label' => 'Type-hint a generated repository interface',
                    'language' => 'php',
                    'code' => <<<'PHP'
public function __construct(
    private ItemRepositoryInterface $items
) {}
PHP,
                ],
            ],
        ],
        [
            'id' => 'lifecycle',
            'heading' => 'Turn a module off without deleting it',
            'blocks' => [
                [
                    'type' => 'p',
                    'text' => 'Disable is the emergency switch. Catalog providers, routes, and discovery stop loading. The files stay on disk. Rename and delete exist too. Use --force only when you mean it. After a disable I run modular:list so I can see Catalog marked off before I tell a client the storefront is quiet.',
                ],
                [
                    'type' => 'command',
                    'label' => 'Disable, then enable Catalog',
                    'code' => "php artisan modular:disable Catalog\nphp artisan modular:enable Catalog\nphp artisan modular:list",
                ],
                [
                    'type' => 'command',
                    'label' => 'Rename or delete when the feature is retired',
                    'code' => "php artisan modular:rename User Customer\nphp artisan modular:delete User",
                ],
                [
                    'type' => 'code',
                    'label' => 'Keep module cache on in production',
                    'language' => 'php',
                    'code' => <<<'PHP'
// config/modular.php
'prefer_cache' => true,
'auto_refresh_cache' => true,
PHP,
                ],
                [
                    'type' => 'note',
                    'text' => 'If a class under Modules\\ is not found, run modular:install or add the PSR-4 entry and composer dump-autoload. If the cache is stale after a manual edit, run modular:clear and then modular:cache.',
                ],
            ],
        ],
        [
            'id' => 'checks',
            'heading' => 'Check discovery, cache, and module health',
            'blocks' => [
                [
                    'type' => 'p',
                    'text' => 'When a module route 404s, I do not start in the controller. I list modules, read modular:info, and run modular:doctor. A disabled flag, a missing dependency, or a stale cache is the usual cause.',
                ],
                [
                    'type' => 'command',
                    'label' => 'List, inspect, and diagnose',
                    'code' => "php artisan modular:list\nphp artisan modular:status\nphp artisan modular:info Blog\nphp artisan modular:doctor",
                ],
                [
                    'type' => 'ul',
                    'items' => [
                        'prefer_cache keeps production boot from scanning every module folder on each request.',
                        'auto_refresh_cache rebuilds that cache when module files change.',
                        'Views load as blog::index. Translations load as blog::messages.module.',
                        'A nested admin controller still belongs in the Catalog namespace, not in a shared app/Http pile.',
                    ],
                ],
                [
                    'type' => 'note',
                    'text' => 'modular:delete removes a module. Use it when the feature is retired, not when you only need it quiet for a release.',
                ],
            ],
        ],
    ],
];
