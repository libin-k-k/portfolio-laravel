<?php

return [
    'path' => '/industries/crm-erp',
    'kind' => 'industry',
    'breadcrumb' => 'CRM and ERP development',
    'eyebrow' => 'Industry',
    'heading' => 'CRM and ERP development for admin panels and management tools',
    'intro' => 'CRM and ERP development is about the records staff use every day: customers, orders, permissions, and reports. I build admin panels and management tools on Laravel so each role sees the records it is allowed to change.',
    'seo_title' => 'CRM and ERP Development | Libin K K',
    'seo_description' => 'CRM and ERP development by Libin K K, covering admin panels, management tools, permissions, staff workflows, and reports on Laravel and MySQL.',
    'primary_phrase' => 'CRM and ERP development',
    'service_type' => 'CRM and ERP development',
    'sections' => [
        [
            'heading' => 'Admin panels staff can rely on',
            'paragraphs' => [
                'A CRM holds contacts, follow-ups, and the history of a customer. An ERP or management tool adds operational records such as stock, invoices, jobs, and approvals. Both fail in the same way when a role sees too much, or when the report reads a status the workflow no longer uses.',
                'At Savior Soft Solutions I built Laravel applications for business operations and management workflows, with database design, REST APIs, and production fixes. That is the base I use for admin panels and management tools.',
            ],
            'items' => [
                'Customer and operational records',
                'Staff workflows and approval status',
                'RBAC and tenant-scoped permissions',
                'Reports operators use for daily follow-up',
                'Websites connected to the same management backend',
            ],
        ],
        [
            'heading' => 'Permissions across modules',
            'paragraphs' => [
                'The libinkk/permission package covers Laravel authorization with RBAC, ABAC, and tenant-scoped permissions. The libinkk/modular package organizes a Laravel app into modules, which suits a CRM or ERP that grows by adding finance, customers, or inventory.',
                'Multi-tenant SaaS work adds another boundary. If several organizations share the management tool, one organization must not open another organization\'s records.',
            ],
            'items' => [],
        ],
        [
            'heading' => 'Describe the record your staff use',
            'paragraphs' => [
                'Send the record your staff live in, the role that sees too much or too little, and the report that takes too long. Freelance clients in Australia and Europe can write that brief in English.',
            ],
            'items' => [],
        ],
    ],
    'links' => [
        ['label' => 'Hospital and real estate software', 'url' => '/industries/hospital-real-estate'],
        ['label' => 'E-commerce and vendor marketplace', 'url' => '/industries/ecommerce'],
        ['label' => 'CRM and ERP admin panel notes', 'url' => '/blog/crm-erp-admin-panels'],
        ['label' => 'Senior full stack engineer', 'url' => '/senior-full-stack-engineer'],
        ['label' => 'Start a freelance brief', 'url' => '/contact?intent=freelance&industry=crm-erp'],
    ],
];
