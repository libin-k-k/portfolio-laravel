<?php

return [
    'path' => '/senior-backend-engineer',
    'kind' => 'role',
    'breadcrumb' => 'Senior backend engineer',
    'eyebrow' => 'Employment',
    'heading' => 'Senior backend engineer for hire',
    'intro' => 'I am a senior backend engineer for hire, with Laravel as my main stack and 4 years on SaaS, multi-tenant architecture, booking APIs, and MySQL optimization. Product teams can bring me in to own the data model, the queues, and the rules behind the screens.',
    'seo_title' => 'Senior Backend Engineer | Libin K K',
    'seo_description' => 'Hire Libin K K as a senior backend engineer for Laravel, MySQL, SaaS, and multi-tenant architecture. Remote ownership of APIs, tenancy, queues, and production fixes.',
    'primary_phrase' => 'Senior backend engineer for hire',
    'sections' => [
        [
            'heading' => 'What a product team gets from this role',
            'paragraphs' => [
                'A senior backend engineer on a SaaS or booking product has to know where one customer\'s data stops and another customer\'s data starts. I have built multi-tenant features so several organizations could share one Laravel application.',
                'The same ownership covers REST APIs for web and mobile clients, authentication, RBAC, and integrations such as Twilio, FCM, Redis, payments, and AI APIs. When a list is slow, I look at the MySQL query and the index before adding another layer.',
            ],
            'items' => [
                'Multi-tenant data boundaries and tenant-scoped permissions',
                'REST APIs with authentication for web and mobile clients',
                'MySQL schema design, indexing, and query cleanup',
                'Production fixes that start from the status or query that is wrong',
            ],
        ],
        [
            'heading' => 'Laravel depth, with NestJS where a service needs it',
            'paragraphs' => [
                'Laravel and PHP carry most of the product backends I have shipped. On TraceSync AI, the Laravel control plane holds tenants, auth, projects, API keys, permissions, and subscriptions. A NestJS ingestion service takes events through Redis and BullMQ.',
                'PayFlow is the payment version of that split. Laravel owns the ledger, refunds, and settlements in MySQL. Go handles provider routing, webhook retries, and risk scoring. A timeout is recorded as UNKNOWN, then inquired. The project is a simulation with fake providers.',
                'That split is useful when a hiring team has a Laravel product and a worker that should not block the request. I can keep the boundary clear and write down which system owns the tenant and the billing record.',
            ],
            'items' => [],
        ],
        [
            'heading' => 'Systems behind the experience',
            'paragraphs' => [
                'At Safix I work on a Laravel cab booking backend, including booking workflows, business rules, and APIs. At Nexel Infotech I built SaaS products with Laravel, Vue.js, and MySQL. At Savior Soft Solutions in Kanyakumari I built business operations software and REST APIs.',
                'Open-source packages show the same concerns in reusable form: permission for RBAC and tenant-scoped authorization, modular for module structure, api-starter for API responses, and oneauth for authentication.',
            ],
            'items' => [],
        ],
    ],
    'links' => [
        ['label' => 'About Libin K K', 'url' => '/about'],
        ['label' => 'Senior full stack engineer', 'url' => '/senior-full-stack-engineer'],
        ['label' => 'SaaS and multi-tenant architecture', 'url' => '/mysql-saas-architecture'],
        ['label' => 'PayFlow payment gateway architecture', 'url' => '/work/payflow'],
        ['label' => 'Selected backend work', 'url' => '/work'],
        ['label' => 'Talk about a role', 'url' => '/contact?intent=employment'],
    ],
];
