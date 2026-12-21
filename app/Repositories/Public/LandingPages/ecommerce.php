<?php

return [
    'path' => '/industries/ecommerce',
    'kind' => 'industry',
    'breadcrumb' => 'E-commerce and vendor marketplace',
    'eyebrow' => 'Industry',
    'heading' => 'E-commerce and vendor marketplace development',
    'intro' => 'E-commerce and vendor marketplace backends have to keep the catalog, the order, the vendor share, and the payment status consistent. I build those modules on Laravel, with clear API boundaries between catalog, orders, and payouts.',
    'seo_title' => 'E-commerce Marketplace Development | Libin K K',
    'seo_description' => 'E-commerce and vendor marketplace development by Libin K K. Multi-vendor catalogs, orders, payouts, and payment workflows built with Laravel and MySQL.',
    'primary_phrase' => 'E-commerce and vendor marketplace',
    'service_type' => 'E-commerce and vendor marketplace development',
    'sections' => [
        [
            'heading' => 'Multi-vendor orders',
            'paragraphs' => [
                'In a multi-vendor marketplace, one customer order can contain items from more than one vendor. The backend has to split that order, record which vendor owns each line, and keep the customer payment tied to those lines.',
                'Vendor access needs its own permission boundary. A vendor should see their products, orders, and payout records, and should not see another vendor\'s sales.',
            ],
            'items' => [
                'Product catalog and vendor ownership',
                'Orders split across vendors',
                'Vendor accounts with scoped permissions',
                'Payout records calculated from order lines',
                'Payment status updated from verified webhooks',
            ],
        ],
        [
            'heading' => 'Payments and catalog queries',
            'paragraphs' => [
                'Payment work I have shipped includes Razorpay checkout, webhooks, and signature verification, on TalkNest plans and on financial services management software. Marketplace payments use the same care: the provider event and the local order must end on the same status.',
                'Catalog lists and vendor order screens read from MySQL. Indexing and query shape decide whether those lists stay usable as products and orders increase.',
            ],
            'items' => [],
        ],
        [
            'heading' => 'Where to begin',
            'paragraphs' => [
                'Tell me whether vendors already exist, how an order splits, and where payouts are calculated today. The storefront theme can wait until the order boundary is clear.',
            ],
            'items' => [],
        ],
    ],
    'links' => [
        ['label' => 'CRM and ERP development', 'url' => '/industries/crm-erp'],
        ['label' => 'Laravel backend development', 'url' => '/services/laravel'],
        ['label' => 'E-commerce vendor marketplace notes', 'url' => '/blog/ecommerce-vendor-marketplace'],
        ['label' => 'Payments and integrations notes', 'url' => '/blog/payments-and-integrations'],
        ['label' => 'Start a freelance brief', 'url' => '/contact?intent=freelance&industry=ecommerce'],
    ],
];
