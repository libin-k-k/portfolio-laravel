<?php

return [
    'slug' => 'multi-tenant-saas',
    'topic' => 'SaaS',
    'heading' => 'Multi-tenant SaaS backends that keep organizations apart',
    'excerpt' => 'Multi-tenant SaaS only works if every list, key, and permission respects the organization wall. A shared app is not the same as a shared dataset.',
    'published_at' => '2026-12-19',
    'updated_at' => '2026-12-19',
    'seo_title' => 'Multi-Tenant SaaS Backend Notes | Libin K K',
    'seo_description' => 'Libin K K writes about multi-tenant SaaS backends on Laravel: organization isolation, RBAC, subscriptions, API keys, and MySQL care for shared products.',
    'primary_phrase' => 'Multi-tenant SaaS',
    'service_label' => 'Multi-tenant SaaS',
    'service_url' => '/mysql-saas-architecture',
    'related_slugs' => [
        'laravel-product-backends',
        'laravel-architecture-foundations',
        'nestjs-services-and-jobs',
    ],
    'body' => [
        [
            'type' => 'p',
            'text' => 'Multi-tenant SaaS is the product shape I trust least when the tenant wall is only a comment in the code. Several organizations share one application. They must not share each other\'s rows, files, invoices, or API traffic. I built that kind of Laravel SaaS at Nexel Infotech, including roles, REST APIs, and third-party integrations.',
        ],
        [
            'type' => 'p',
            'text' => 'The first version of tenancy is easy to demo. Add an organization, attach a user, filter a list. The later version is where products get hurt. An export forgets the scope. A webhook writes to the wrong account. An admin search returns a customer from another company because the query was written for a single-tenant admin panel.',
        ],
        [
            'type' => 'h2',
            'text' => 'The organization wall has to survive every path',
        ],
        [
            'type' => 'p',
            'text' => 'I scope reads and writes to the organization that owns the record. Background jobs count as well as HTTP requests. A queued report that runs as a system user still needs the tenant id that started it. If the job cannot name its tenant, it should fail, not guess.',
        ],
        [
            'type' => 'ul',
            'items' => [
                'Tenant isolation on lists, details, exports, and jobs',
                'RBAC that is meaningful inside one organization',
                'Subscriptions and plan limits stored as product state',
                'API keys scoped to a tenant or a project, never to the whole app',
            ],
        ],
        [
            'type' => 'h2',
            'text' => 'Roles are not global badges',
        ],
        [
            'type' => 'p',
            'parts' => [
                ['text' => 'A user can belong to more than one organization. The role in each one can differ. I check permission in that context. libinkk/permission exists for RBAC, ABAC, and tenant-scoped decisions. The package helps. The product still has to decide which abilities exist. More of that foundation work is in the notes on '],
                ['text' => 'Laravel architecture', 'path' => '/blog/laravel-architecture-foundations'],
                ['text' => '.'],
            ],
        ],
        [
            'type' => 'h2',
            'text' => 'Subscriptions and API keys are tenant data',
        ],
        [
            'type' => 'p',
            'text' => 'TalkNest uses plan-based access with Razorpay. TraceSync AI issues API keys per project and keeps subscriptions on the Laravel control plane. Those are SaaS facts. A plan change has to land on the right organization. An API key has to identify the project that sent the event. If either check is loose, billing and observability both become fiction.',
        ],
        [
            'type' => 'p',
            'text' => 'I store the provider reference, verify the payment event, and update the plan on the tenant that paid. A browser returning from checkout is not proof that a feature should open. The same caution applies to keys. A key that can read every project is not a project key.',
        ],
        [
            'type' => 'h2',
            'text' => 'MySQL still decides whether the shared app feels shared',
        ],
        [
            'type' => 'p',
            'text' => 'Tenant filters belong on indexed columns. A list that scans every organization and then filters in PHP will slow down as the product grows, and it is one missed where clause away from a leak. I tune queries with the tenant predicate in mind. Performance and isolation are the same conversation on a shared database.',
        ],
        [
            'type' => 'h2',
            'text' => 'When a worker joins the SaaS',
        ],
        [
            'type' => 'p',
            'parts' => [
                ['text' => 'TraceSync AI sends events to a NestJS ingestion service. The worker still has to know which project the event belongs to. Multi-tenant SaaS does not stop at the Laravel request. If you need that split, read the notes on '],
                ['text' => 'NestJS services and jobs', 'path' => '/blog/nestjs-services-and-jobs'],
                ['text' => '. The tenant wall travels with the event.'],
            ],
        ],
        [
            'type' => 'h2',
            'text' => 'Who this is written for',
        ],
        [
            'type' => 'p',
            'parts' => [
                ['text' => 'Employers hiring a senior backend engineer usually want proof that tenancy is more than a slogan. Freelance clients in Australia and Europe usually want a shared product that will not mix two customers. The day-to-day Laravel habits sit in the notes on '],
                ['text' => 'Laravel product backends', 'path' => '/blog/laravel-product-backends'],
                ['text' => '. I work remote from Kochi in English. The useful brief names the organization boundary and the screen where it currently fails.'],
            ],
        ],
    ],
];
