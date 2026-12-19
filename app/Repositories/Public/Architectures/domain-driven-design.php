<?php

return [
    'slug' => 'domain-driven-design',
    'path' => '/architecture/domain-driven-design',
    'name' => 'Domain-driven design',
    'topic' => 'Business domains',
    'level' => 'Advanced',
    'heading' => 'Domain-driven design for Booking, Inventory, Payment, and Customer',
    'excerpt' => 'Domain-driven design splits a Laravel product by business language: Booking, Inventory, Payment, and Customer. Each domain owns its words, rules, and data, and talks to the others through a clear boundary.',
    'use_summary' => 'Stops one shared model from meaning four different things. Each domain keeps its own language.',
    'fit_summary' => 'Travel operations, marketplaces, hospital systems, and any product where booking is not the same word as payment.',
    'updated_at' => '2026-12-19',
    'seo_title' => 'Domain-Driven Design in Laravel | Libin K K',
    'seo_description' => 'Domain-driven design for Laravel products with Booking, Inventory, Payment, and Customer domains. See the use, project fit, planning steps, and working cycle.',
    'primary_phrase' => 'Domain-driven design',
    'related_slugs' => ['modular-monolith', 'clean-architecture', 'microservices'],
    'toc' => [
        ['id' => 'use', 'label' => 'Use'],
        ['id' => 'fit', 'label' => 'Project fit'],
        ['id' => 'plan', 'label' => 'Plan'],
        ['id' => 'cycle', 'label' => 'Working cycle'],
        ['id' => 'work', 'label' => 'How it works'],
    ],
    'use_heading' => 'What domain-driven design is for',
    'use_intro' => 'Domain-driven design is for products where the hard part is the business language. A booking hold is not a payment. A customer is not a staff user. DDD gives those words separate homes.',
    'uses' => [
        [
            'title' => 'The model matches how operators talk',
            'copy' => 'A DMC desk says allotment, hold, voucher, and supplier confirmation. The booking domain uses those words. It does not flatten them into a generic Order.',
        ],
        [
            'title' => 'Each domain owns its rules',
            'copy' => 'Inventory decides whether a room can be held. Payment decides whether money moved. Booking decides whether the stay is confirmed. One class should not do all three.',
        ],
        [
            'title' => 'Boundaries stop accidental coupling',
            'copy' => 'Payment can hear that a booking was confirmed. It does not reach into booking tables to invent a refund rule.',
        ],
        [
            'title' => 'The team can split work by domain',
            'copy' => 'One engineer can deepen inventory while another hardens payment, as long as the contract between them is written down.',
        ],
    ],
    'fit_heading' => 'Which projects fit domain-driven design',
    'fit_intro' => 'I use DDD when a wrong word in the model already causes production bugs.',
    'fits' => [
        [
            'title' => 'DMC, travel, and ticket booking',
            'copy' => 'Booking, inventory, payment, and customer support each have their own calendar and their own failures.',
        ],
        [
            'title' => 'Vendor marketplaces',
            'copy' => 'Catalog, order, payout, and vendor onboarding are different domains. A payout is not an order status with a new label.',
        ],
        [
            'title' => 'Hospital and real estate operations',
            'copy' => 'A ward booking, a billing account, and a patient record should not share one overloaded Patient model.',
        ],
        [
            'title' => 'SaaS with billing and tenancy',
            'copy' => 'Tenant identity, subscription payment, and product usage can grow into separate domains once the language splits.',
        ],
    ],
    'unfit_heading' => 'When domain-driven design is too heavy',
    'unfit_intro' => 'DDD is not a folder named Domain. If the product has one language, keep one model and move on.',
    'unfits' => [
        [
            'title' => 'A CRUD tool with one vocabulary',
            'copy' => 'A simple CRM that stores contacts does not need four bounded contexts.',
        ],
        [
            'title' => 'Contexts copied from a textbook',
            'copy' => 'If nobody on the product says Inventory, do not invent that domain to look advanced.',
        ],
        [
            'title' => 'Shared tables with no owner',
            'copy' => 'Calling a folder Payment while every domain writes the payments table is not DDD.',
        ],
    ],
    'plan_heading' => 'How I plan domain-driven design',
    'plan_intro' => 'I plan DDD with the people who run the operation, then with the schema. The language comes first.',
    'plan_steps' => [
        [
            'title' => 'Collect the words operators already use',
            'copy' => 'Hold, allotment, voucher, capture, refund, no-show. Write them down. If two teams use the same word for different things, that is a boundary.',
        ],
        [
            'title' => 'Draw bounded contexts',
            'copy' => 'Booking, Inventory, Payment, Customer. Each context gets its own model. A booking id can travel. A booking table should not be edited by Payment.',
        ],
        [
            'title' => 'Pick aggregates that stay consistent',
            'copy' => 'A Booking aggregate owns its guests and its hold expiry. Inventory owns room counts. Do not lock the whole hotel graph for one guest name change.',
        ],
        [
            'title' => 'Define how contexts talk',
            'copy' => 'A domain event such as BookingConfirmed, or an application service that calls a published API. No hidden cross-table updates.',
        ],
        [
            'title' => 'Map contexts to Laravel modules',
            'copy' => 'On one Laravel app, each context can be a module. That is how DDD usually lands before anyone needs microservices.',
        ],
    ],
    'cycle_heading' => 'Domain-driven design working cycle',
    'cycle_intro' => 'A confirmed stay crosses domains. Booking starts. Inventory and payment answer. Customer records the guest. No domain writes another domain table.',
    'diagram' => [
        'layout' => 'cycle',
        'caption' => 'Domain-driven design working cycle: a customer request enters Booking, Inventory holds the room, Payment captures money, and Booking confirms the stay.',
        'return_label' => 'Customer sees the confirmed stay',
        'steps' => [
            [
                'number' => '01',
                'label' => 'Customer domain',
                'detail' => 'The guest is identified and the request is accepted.',
            ],
            [
                'number' => '02',
                'label' => 'Booking domain',
                'detail' => 'A hold is opened with dates, hotel, and expiry.',
            ],
            [
                'number' => '03',
                'label' => 'Inventory domain',
                'detail' => 'The room count is reserved. A stop-sell rejects the hold.',
            ],
            [
                'number' => '04',
                'label' => 'Payment domain',
                'detail' => 'Capture runs only for a live hold. Failure releases inventory.',
            ],
            [
                'number' => '05',
                'label' => 'Booking confirms',
                'detail' => 'BookingConfirmed is published. The stay now has a voucher.',
            ],
            [
                'number' => '06',
                'label' => 'Customer notified',
                'detail' => 'The customer domain stores the confirmation the guest will see.',
            ],
        ],
    ],
    'work_heading' => 'How domain-driven design works',
    'work_intro' => 'DDD fails when it stays a workshop sticky note. It works when a write has one domain owner.',
    'work_blocks' => [
        [
            'type' => 'p',
            'text' => 'Inventory does not mark a booking paid. Payment does not decrement rooms. Booking asks inventory to hold, asks payment to capture, then confirms. If capture fails, booking asks inventory to release. That conversation is the architecture.',
        ],
        [
            'type' => 'ul',
            'items' => [
                'Booking domain: holds, stays, vouchers, cancellations.',
                'Inventory domain: rooms, allotments, stop-sell dates.',
                'Payment domain: captures, refunds, webhook state.',
                'Customer domain: guest profile, contact, and stay history the guest can see.',
            ],
        ],
        [
            'type' => 'note',
            'text' => 'A Laravel modular monolith is a practical home for these domains. libinkk/modular can keep module folders separate. The architecture decision is the domain split. The package is one way to host it.',
        ],
        [
            'type' => 'p',
            'text' => 'If each domain later needs its own deploy cycle, that is a microservices conversation. Most products I see still want one Laravel deploy and clear domain modules.',
        ],
    ],
];
