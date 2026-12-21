<?php

return [
    'path' => '/industries/hospital-real-estate',
    'kind' => 'industry',
    'breadcrumb' => 'Hospital and real estate software',
    'eyebrow' => 'Industry',
    'heading' => 'Hospital and real estate software for staff and client records',
    'intro' => 'Hospital and real estate software needs admin panels where staff can find the right record, see only what their role allows, and trust the status on screen. I build those management backends on Laravel, including clinic systems and property management workflows.',
    'seo_title' => 'Hospital and Real Estate Software | Libin K K',
    'seo_description' => 'Hospital and real estate software by Libin K K: clinic system admin, property management, staff roles, and operational records on Laravel for freelance clients.',
    'primary_phrase' => 'Hospital and real estate software',
    'service_type' => 'Hospital and real estate software',
    'sections' => [
        [
            'heading' => 'Clinic system administration',
            'paragraphs' => [
                'A clinic system stores patient and staff records, appointments, and the status of work moving through the day. The backend decides which staff role can open a record and which list shows a stale status.',
                'I build the admin side of that flow: permissions, record lookup, and APIs that return the fields the screen needs. Business operations software at Savior Soft Solutions used the same kind of management workflow, database design, and production fixes.',
            ],
            'items' => [
                'Staff roles and permission checks',
                'Clinic admin lists and record search',
                'Appointment and operational status',
                'Audit-friendly changes to sensitive records',
            ],
        ],
        [
            'heading' => 'Property management and listings',
            'paragraphs' => [
                'Property management software tracks listings, enquiries, owners, and the people assigned to follow them. Listing search and status updates depend on MySQL queries that stay quick as records grow.',
                'Permissions matter here too. An agent, an administrator, and a client should not receive the same fields from the same listing record.',
            ],
            'items' => [
                'Property listings and enquiry records',
                'Role-based access for staff and clients',
                'Search and filters backed by indexed MySQL queries',
                'Management reports for operational follow-up',
            ],
        ],
        [
            'heading' => 'A brief I can work from',
            'paragraphs' => [
                'Name the staff role, the record they cannot find, and the status that goes stale. Freelance clients in Australia and Europe can send that in English. The useful brief names the operational record and who is allowed to change it.',
            ],
            'items' => [],
        ],
    ],
    'links' => [
        ['label' => 'CRM and ERP development', 'url' => '/industries/crm-erp'],
        ['label' => 'Laravel backend development', 'url' => '/services/laravel'],
        ['label' => 'Hospital and real estate notes', 'url' => '/blog/hospital-real-estate-software'],
        ['label' => 'Laravel RBAC permission tutorial', 'url' => '/permission'],
        ['label' => 'Start a freelance brief', 'url' => '/contact?intent=freelance&industry=hospital-real-estate'],
    ],
];
