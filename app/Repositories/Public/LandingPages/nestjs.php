<?php

return [
    'path' => '/services/nestjs',
    'kind' => 'service',
    'breadcrumb' => 'NestJS backend development',
    'eyebrow' => 'Freelance service',
    'heading' => 'NestJS backend development for APIs and background jobs',
    'intro' => 'NestJS backend development is the second service I offer, beside Laravel. I use NestJS and TypeScript for APIs, event ingestion, and Redis and BullMQ job pipelines when a SaaS product needs a service that runs apart from the main request.',
    'seo_title' => 'NestJS Backend Development | Libin K K',
    'seo_description' => 'NestJS backend development by Libin K K for APIs, SaaS ingestion, Redis, and BullMQ jobs. Freelance service work for clients in Australia and Europe, alongside Laravel.',
    'primary_phrase' => 'NestJS backend development',
    'service_type' => 'NestJS backend development',
    'sections' => [
        [
            'heading' => 'Where NestJS fits beside Laravel',
            'paragraphs' => [
                'If the product is a booking flow, a SaaS admin, or a payment workflow, Laravel is usually where tenants, permissions, and billing live. NestJS is useful when events arrive faster than that request should process them, or when a TypeScript worker needs its own boundary.',
                'TraceSync AI shows that arrangement. Laravel owns tenants, auth, projects, API keys, permissions, and subscriptions. The NestJS ingestion service processes application errors asynchronously with Redis and BullMQ.',
            ],
            'items' => [
                'NestJS APIs with a clear contract to the Laravel application',
                'Redis and BullMQ pipelines for queued work',
                'Event ingestion that retries without blocking the user request',
                'Docker-friendly service layouts',
                'Failed jobs that an operator can see',
            ],
        ],
        [
            'heading' => 'SaaS services and job ownership',
            'paragraphs' => [
                'A background job still belongs to a tenant and a record. I define which service writes the result, how a failed job is retried, and which Laravel table remains the source of truth for billing and access.',
                'Freelance clients in Australia and Europe can bring a NestJS service that needs this boundary drawn, or a Laravel product that needs an ingestion worker added.',
            ],
            'items' => [],
        ],
        [
            'heading' => 'What to send in the brief',
            'paragraphs' => [
                'Tell me what arrives faster than the current request can handle, which system owns tenants and billing, and whether failed jobs are visible. That is enough to decide if NestJS should own the worker.',
            ],
            'items' => [],
        ],
    ],
    'links' => [
        ['label' => 'Laravel backend development', 'url' => '/services/laravel'],
        ['label' => 'SaaS and multi-tenant architecture', 'url' => '/mysql-saas-architecture'],
        ['label' => 'NestJS services and jobs notes', 'url' => '/blog/nestjs-services-and-jobs'],
        ['label' => 'TraceSync AI and other work', 'url' => '/work'],
        ['label' => 'Start a freelance brief', 'url' => '/contact?intent=freelance'],
    ],
];
