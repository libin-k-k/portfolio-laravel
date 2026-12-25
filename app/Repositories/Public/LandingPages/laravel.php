<?php

return [
    'path' => '/services/laravel',
    'kind' => 'service',
    'breadcrumb' => 'Laravel backend development',
    'eyebrow' => 'Freelance service',
    'heading' => 'Laravel backend development for SaaS and operations products',
    'intro' => 'Laravel backend development is one of the freelance services available for SaaS products, multi-tenant systems, booking backends, REST APIs, and MySQL-backed operations software. Freelance work also covers full stack web development and Flutter mobile apps.',
    'seo_title' => 'Laravel Backend Development | Libin K K',
    'seo_description' => 'Laravel backend development by Libin K K for SaaS, multi-tenant systems, booking APIs, and MySQL optimization. Freelance builds for clients in Australia and Europe.',
    'primary_phrase' => 'Laravel backend development',
    'service_type' => 'Laravel backend development',
    'sections' => [
        [
            'heading' => 'What I build in Laravel',
            'paragraphs' => [
                'A Laravel product backend holds the domain rules, the database, the permissions, and the APIs. I take that layer for products where a booking status, a tenant boundary, or a payment record has to stay accurate after launch.',
                'The work includes multi-tenant data isolation, REST APIs for web and mobile clients, and production debugging. Payment flows can include Razorpay checkout, webhooks, and signature checks.',
            ],
            'items' => [
                'SaaS applications with organizations, subscriptions, and API keys',
                'Multi-tenant isolation and role-based permissions',
                'Booking workflows for travel, DMC, and cab products',
                'MySQL schema design, indexing, and slow query cleanup',
                'Integrations with Razorpay, Twilio, FCM, Pusher, OpenAI, and Anthropic Claude',
            ],
        ],
        [
            'heading' => 'Proof from products already built',
            'paragraphs' => [
                'TraceSync AI has a Laravel control plane for tenants, authentication, projects, API keys, permissions, and subscriptions. TalkNest uses Laravel for real-time messaging, privacy settings, and Razorpay plans.',
                'PayFlow keeps the financial core in Laravel: merchants, payments, refunds, ledger postings, and settlements. Go sits beside it for routing and webhooks. The write-up is the PayFlow payment gateway architecture case study.',
                'Company work includes financial services management software with Razorpay and SQL performance work, and travel operations management software for DMC booking and customer workflows.',
            ],
            'items' => [],
        ],
        [
            'heading' => 'How a freelance Laravel build starts',
            'paragraphs' => [
                'Send the system you have and the point where it fails. A tenant that can see another organization\'s records, a webhook that does not update the payment, or a report query that takes too long is enough to begin.',
                'The scope is written in English before the build starts. Freelance projects are delivered with a separate freelance team, using an agency-style workflow. Local clients in Kanyakumari, Thiruvananthapuram, and Kochi can also discuss the work in Tamil or Malayalam.',
            ],
            'items' => [],
        ],
    ],
    'links' => [
        ['label' => 'All freelance services', 'url' => '/services'],
        ['label' => 'Full stack web development', 'url' => '/services/full-stack'],
        ['label' => 'Flutter mobile app development', 'url' => '/services/flutter'],
        ['label' => 'NestJS backend development', 'url' => '/services/nestjs'],
        ['label' => 'SaaS and multi-tenant architecture', 'url' => '/mysql-saas-architecture'],
        ['label' => 'Travel booking software', 'url' => '/industries/travel-booking'],
        ['label' => 'PayFlow payment gateway architecture', 'url' => '/work/payflow'],
        ['label' => 'Laravel product backend notes', 'url' => '/blog/laravel-product-backends'],
        ['label' => 'Start a freelance brief', 'url' => '/contact?intent=freelance'],
    ],
];
