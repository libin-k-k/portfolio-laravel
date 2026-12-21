<?php

return [
    'path' => '/industries',
    'kind' => 'industry',
    'breadcrumb' => 'Industries',
    'eyebrow' => 'Industries',
    'heading' => 'Industry software development for booking, healthcare, marketplaces, and operations',
    'intro' => 'Libin K K builds industry software development systems in Laravel, NestJS, React.js, Vue.js, MySQL, and Flutter for businesses in Australia, Europe, and Kerala. Freelance projects are delivered with a separate freelance team using an agency-style workflow.',
    'seo_title' => 'Industry Software Development | Libin K K',
    'seo_description' => 'Industry software development by Libin K K. Travel and DMC booking, cab booking, hospital management, e-commerce marketplaces, and CRM or ERP systems.',
    'primary_phrase' => 'Industry software development',
    'service_type' => 'Industry software development',
    'sections' => [
        [
            'heading' => 'Travel, DMC, and cab booking systems',
            'paragraphs' => [
                'Booking platforms fail when schedules, pricing rules, and trip states drift out of sync. I have built travel operations software for DMC booking management and currently work on a Laravel cab booking backend at Safix.',
                'Both domains rely on clean MySQL schemas, explicit status transitions, REST APIs for web and mobile apps, and reliable reporting for operations staff.',
            ],
            'items' => [
                'DMC and travel booking workflows',
                'Cab booking dispatch, trip status, and fare rules',
                'Ticket booking and customer enquiry tracking',
                'Web and Flutter mobile app APIs',
            ],
        ],
        [
            'heading' => 'Hospital management and real estate software',
            'paragraphs' => [
                'Healthcare clinics and property businesses share a need for strict role-based access, searchable records, and dependable daily admin screens. Staff permissions are structured so front-desk, doctors, agents, and administrators only see what belongs to their role.',
                'Systems are designed around clean audit trails, appointment or viewing schedules, and fast MySQL queries that stay responsive as records grow.',
            ],
            'items' => [
                'Hospital management software for appointments, wards, and staff roles',
                'Clinic scheduling and patient record workflows',
                'Real estate listing search, enquiries, and property management',
                'Role-based admin panels with audit history',
            ],
        ],
        [
            'heading' => 'E-commerce marketplaces, CRM, and ERP admin panels',
            'paragraphs' => [
                'Multi-vendor marketplaces and internal management tools depend on clear financial records, inventory rules, and permission boundaries. I build catalog, order, payout, and reporting backends in Laravel and NestJS.',
                'Projects can start with a focused first release that fits a practical budget while keeping senior-level architecture and clean code handover.',
            ],
            'items' => [
                'Multi-vendor e-commerce catalogs, orders, and payouts',
                'Custom CRM pipelines and customer tracking',
                'ERP modules, inventory, and operations reporting',
                'Multi-tenant SaaS backends with MySQL optimization',
            ],
        ],
    ],
    'links' => [
        ['label' => 'Travel booking software', 'url' => '/industries/travel-booking'],
        ['label' => 'Cab booking software', 'url' => '/industries/cab-booking'],
        ['label' => 'Hospital management software', 'url' => '/industries/hospital-management'],
        ['label' => 'Hospital and real estate software', 'url' => '/industries/hospital-real-estate'],
        ['label' => 'E-commerce marketplace development', 'url' => '/industries/ecommerce'],
        ['label' => 'CRM and ERP development', 'url' => '/industries/crm-erp'],
        ['label' => 'Start a freelance project', 'url' => '/contact?intent=freelance'],
    ],
];
