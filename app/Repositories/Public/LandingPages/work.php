<?php

return [
    'path' => '/work',
    'kind' => 'work',
    'breadcrumb' => 'Selected work',
    'eyebrow' => 'Selected work',
    'heading' => 'Laravel and NestJS case studies from backend work',
    'intro' => 'These Laravel and NestJS case studies show how I use the stack on observability, messaging SaaS, financial services, and travel operations. Each one names the problem the backend had to hold, the architecture, and the stack.',
    'seo_title' => 'Selected Backend Work | Libin K K',
    'seo_description' => 'Laravel and NestJS case studies from Libin K K: TraceSync AI, TalkNest, financial services software, and travel operations for DMC booking. See the stack and backend design.',
    'primary_phrase' => 'Laravel and NestJS case studies',
    'projects' => [
        [
            'name' => 'TraceSync AI',
            'type' => 'Observability platform',
            'stack' => 'Laravel, NestJS, React, MySQL, Redis, BullMQ, Socket.IO, Docker',
            'url' => 'https://github.com/libin-k-k/tracesync-ai',
            'problem' => 'Application errors from several projects need to be collected and monitored without mixing tenants or blocking ingestion.',
            'architecture' => 'A Laravel control plane owns tenants, auth, projects, API keys, permissions, and subscriptions. A NestJS ingestion service processes events through Redis and BullMQ. OpenAI and Anthropic Claude support error analysis and suggested fixes.',
            'outcome' => 'The control plane and the ingestion path have separate responsibilities, so tenant administration and asynchronous event processing do not sit in one request.',
            'links' => [
                ['label' => 'SaaS and multi-tenant architecture', 'url' => '/mysql-saas-architecture'],
                ['label' => 'NestJS backend development', 'url' => '/services/nestjs'],
            ],
        ],
        [
            'name' => 'TalkNest',
            'type' => 'Messaging SaaS',
            'stack' => 'Laravel 12, Vue 3, Inertia.js, Pusher, MySQL, Razorpay',
            'url' => 'https://github.com/libin-k-k/TalkNest',
            'problem' => 'A messaging product needs real-time delivery and presence, while paid plans decide which access a user has.',
            'architecture' => 'Laravel Echo and Pusher carry delivery, typing indicators, read receipts, and online status. Razorpay handles Free, Pro, and Business plans with webhook and signature verification. Laravel also covers auth, email verification, profiles, and privacy settings.',
            'outcome' => 'Chat state and subscription state are both recorded by the Laravel application, and plan changes depend on verified payment events.',
            'links' => [
                ['label' => 'Laravel backend development', 'url' => '/services/laravel'],
                ['label' => 'Payments and integrations notes', 'url' => '/blog/payments-and-integrations'],
            ],
        ],
        [
            'name' => 'Financial services management software',
            'type' => 'Company system',
            'stack' => 'Laravel, PHP, MySQL, Razorpay',
            'url' => null,
            'problem' => 'Banking-related workflows and payment operations need transaction records that match the payment provider, and lists that do not run extra queries.',
            'architecture' => 'Laravel and MySQL hold the operational records. Razorpay handles online payments and transaction flows. API responses were tightened by removing unnecessary queries, and SQL was restructured and indexed.',
            'outcome' => 'Payment flows and data retrieval were handled in the same backend, with query work aimed at the SQL that the APIs actually ran.',
            'links' => [
                ['label' => 'Financial services software notes', 'url' => '/blog/financial-services-software'],
            ],
        ],
        [
            'name' => 'Travel operations management software',
            'type' => 'DMC operations',
            'stack' => 'Laravel, React.js, MySQL, REST APIs',
            'url' => null,
            'problem' => 'DMC operations need booking management and customer workflows that staff can follow through reports.',
            'architecture' => 'Laravel backend modules and REST APIs serve operations and reporting. Business logic for travel operational data lives in the database-driven backend. React components call those Laravel APIs.',
            'outcome' => 'Booking operations and customer workflows share one Laravel backend, with the React interface reading from its APIs.',
            'links' => [
                ['label' => 'Travel booking software', 'url' => '/industries/travel-booking'],
                ['label' => 'Travel booking software notes', 'url' => '/blog/travel-booking-software'],
            ],
        ],
    ],
    'sections' => [
        [
            'heading' => 'Open-source Laravel packages',
            'paragraphs' => [
                'Alongside product work, I maintain four Laravel packages: permission, modular, api-starter, and oneauth. They cover authorization, modular structure, API responses, and authentication.',
            ],
            'items' => [],
        ],
    ],
    'links' => [
        ['label' => 'Laravel package tutorials', 'url' => '/tutorials'],
        ['label' => 'Laravel backend architecture', 'url' => '/architecture'],
        ['label' => 'About Libin K K', 'url' => '/about'],
        ['label' => 'Discuss a project', 'url' => '/contact?intent=freelance'],
    ],
];
