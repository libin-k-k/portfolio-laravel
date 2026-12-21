<?php

return [
    'slug' => 'laravel-architecture-foundations',
    'topic' => 'Architecture',
    'heading' => 'Laravel architecture foundations that new modules can reuse',
    'excerpt' => 'Laravel architecture foundations cover RBAC, modular structure, API shape, and auth packages so a new module does not restart from a blank app.',
    'published_at' => '2026-12-19',
    'updated_at' => '2026-12-19',
    'seo_title' => 'Laravel Architecture Foundations | Libin K K',
    'seo_description' => 'Notes from Libin K K on Laravel architecture foundations: tenant-scoped RBAC, modular apps, API contracts, and Session, Sanctum, and JWT auth packages.',
    'primary_phrase' => 'Laravel architecture foundations',
    'service_label' => 'Architecture and package foundations',
    'service_url' => '/architecture',
    'related_slugs' => [
        'laravel-product-backends',
        'multi-tenant-saas',
        'nestjs-services-and-jobs',
    ],
    'body' => [
        [
            'type' => 'p',
            'text' => 'Laravel architecture foundations are the reusable pieces I maintain so a new module does not start from a blank application every time. Authorization, module discovery, API response shape, and authentication are the four that keep showing up. If those are improvised on each project, the product grows a different rule in every folder.',
        ],
        [
            'type' => 'p',
            'text' => 'I published that work as open-source packages: libinkk/permission, libinkk/modular, libinkk/api-starter, and libinkk/oneauth. The packages are not a substitute for product judgment. They are a way to stop rewriting the same boundary. On client and company work I still decide where the tenant wall sits and which role may cross it.',
        ],
        [
            'type' => 'h2',
            'text' => 'RBAC and ABAC with a tenant in the decision',
        ],
        [
            'type' => 'p',
            'text' => 'A permission check that only asks whether a user is an admin is too coarse for SaaS. The same person can be an owner in one organization and a guest in another. libinkk/permission covers RBAC, ABAC, and tenant-scoped permissions, with decisions that can be explained and cached. The explainable part matters. When a staff user is blocked, support should be able to see why, not guess.',
        ],
        [
            'type' => 'ul',
            'items' => [
                'RBAC and ABAC with tenant-scoped decisions',
                'Modular app structure with auto discovery for providers, routes, migrations, and views',
                'API response shape, filtering, sorting, pagination, and versioning',
                'API-first auth for Session, Sanctum, and JWT, with OTP, 2FA, and audit controls',
            ],
        ],
        [
            'type' => 'h2',
            'text' => 'Modules should be discoverable, not a private convention',
        ],
        [
            'type' => 'p',
            'text' => 'libinkk/modular exists because Laravel apps grow sideways. A booking module, a billing module, and a reporting module should be able to register their own routes, migrations, and providers without a single service provider becoming a junk drawer. Auto discovery is useful only if the module boundary is real. I still keep shared models and shared rules in one place when two modules would otherwise copy the same tenant check.',
        ],
        [
            'type' => 'p',
            'parts' => [
                ['text' => 'This is the same instinct as the '],
                ['text' => 'Laravel product backend', 'path' => '/blog/laravel-product-backends'],
                ['text' => ' work. Feature delivery gets cheaper when the next engineer can find the rule. Architecture that only looks tidy in a slide does not help a production fix at 11pm.'],
            ],
        ],
        [
            'type' => 'h2',
            'text' => 'API shape is part of architecture',
        ],
        [
            'type' => 'p',
            'text' => 'Mobile clients and admin panels both suffer when every endpoint invents its own error body. libinkk/api-starter standardises responses, filtering, sorting, pagination, sparse fields, versioning, and request IDs. A request ID is a small thing until a customer reports a failure and nobody can find the log line. I would rather make that boring and consistent.',
        ],
        [
            'type' => 'p',
            'text' => 'Filtering belongs on indexed columns. Pagination belongs on every list that can grow. Versioning belongs on any API a phone app cannot update overnight. Those are product decisions dressed as architecture. Skipping them is how a Laravel backend becomes a pile of special cases.',
        ],
        [
            'type' => 'h2',
            'text' => 'Auth packages should match the clients you actually have',
        ],
        [
            'type' => 'p',
            'text' => 'Some products need a session for the admin panel and a token for the mobile app. Some need OTP. Some need 2FA. libinkk/oneauth is modular and API-first for Session, Sanctum, and JWT, with social login and audit controls. I still treat auth as product work. A package can issue a token. It cannot decide whether a driver, a dispatcher, and a customer should share the same ability.',
        ],
        [
            'type' => 'h2',
            'text' => 'Where NestJS fits in this foundation',
        ],
        [
            'type' => 'p',
            'parts' => [
                ['text' => 'A second runtime does not excuse a messy Laravel core. If API keys, tenants, and subscriptions live in Laravel, the NestJS worker should consume that contract rather than copy it. The notes on '],
                ['text' => 'NestJS services and jobs', 'path' => '/blog/nestjs-services-and-jobs'],
                ['text' => ' describe that split. Foundations first. Workers second.'],
            ],
        ],
        [
            'type' => 'h2',
            'text' => 'Who asks for this work',
        ],
        [
            'type' => 'p',
            'text' => 'Employers usually ask when a Laravel codebase has grown faster than its rules. Freelance clients in Australia and Europe usually ask when a new admin panel or SaaS module should not reinvent permissions. I work remote from Kochi in English. A useful brief names the modules you already have and the rule that currently lives only in someone\'s memory.',
        ],
        [
            'type' => 'p',
            'parts' => [
                ['text' => 'If the product is a shared application for many organizations, continue with the notes on '],
                ['text' => 'multi-tenant SaaS', 'path' => '/blog/multi-tenant-saas'],
                ['text' => '. Architecture foundations are what make that tenancy hold after the third module ships.'],
            ],
        ],
    ],
];
