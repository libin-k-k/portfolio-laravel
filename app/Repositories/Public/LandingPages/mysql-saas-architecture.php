<?php

return [
    'path' => '/mysql-saas-architecture',
    'kind' => 'architecture',
    'breadcrumb' => 'SaaS and multi-tenant architecture',
    'eyebrow' => 'Architecture',
    'heading' => 'SaaS multi-tenant backend architecture and MySQL optimization',
    'intro' => 'SaaS multi-tenant backend architecture decides how organizations share one application without sharing each other\'s data. I design that boundary in Laravel, and I tune the MySQL queries, indexes, and schemas that the tenant features depend on.',
    'seo_title' => 'SaaS and Multi-Tenant Architecture | Libin K K',
    'seo_description' => 'SaaS multi-tenant backend architecture by Libin K K, with Laravel tenancy, permissions, API keys, and MySQL optimization for employers and freelance clients.',
    'primary_phrase' => 'SaaS multi-tenant backend architecture',
    'sections' => [
        [
            'heading' => 'Tenant boundaries in a shared Laravel application',
            'paragraphs' => [
                'At Nexel Infotech I added multi-tenant features so multiple organizations could share one application safely. The application used Laravel, PHP, Vue.js, and MySQL, with authentication, RBAC, and third-party integrations.',
                'Tenancy touches queries, permissions, subscriptions, and API keys. A request has to carry the organization it belongs to, and every read of tenant data has to respect that organization.',
            ],
            'items' => [
                'Organization ownership on tenant records',
                'Tenant-scoped RBAC decisions',
                'Subscriptions and plan access',
                'API keys tied to a project and a tenant',
                'Background jobs that keep the tenant identity',
            ],
        ],
        [
            'heading' => 'MySQL optimization for SaaS data',
            'paragraphs' => [
                'Multi-tenant lists often filter by organization and then by status, date, or owner. If the index does not match that filter, the list slows down as rows accumulate.',
                'On financial services management software, SQL gains came from restructuring queries, adding indexes, and retrieving only the data the response needed. REST API cleanup also cut unnecessary queries.',
            ],
            'items' => [],
        ],
        [
            'heading' => 'A control plane and its workers',
            'paragraphs' => [
                'TraceSync AI keeps tenants, auth, projects, API keys, permissions, and subscriptions in a Laravel control plane. NestJS receives error events and processes them with Redis and BullMQ. OpenAI and Anthropic Claude are used for error analysis and suggested fixes.',
                'Employers hiring backend ownership and freelance clients building a shared product can use this page to see how I separate tenant data, permissions, and asynchronous work.',
            ],
            'items' => [],
        ],
    ],
    'links' => [
        ['label' => 'Laravel backend architecture', 'url' => '/architecture'],
        ['label' => 'Laravel backend development', 'url' => '/services/laravel'],
        ['label' => 'Multi-tenant SaaS notes', 'url' => '/blog/multi-tenant-saas'],
        ['label' => 'Senior backend engineer', 'url' => '/senior-backend-engineer'],
        ['label' => 'Discuss the architecture', 'url' => '/contact'],
    ],
];
