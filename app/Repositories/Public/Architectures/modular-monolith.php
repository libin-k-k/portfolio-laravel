<?php

return [
    'slug' => 'modular-monolith',
    'path' => '/architecture/modular-monolith',
    'name' => 'Modular monolith',
    'topic' => 'One app, many modules',
    'level' => 'Advanced',
    'heading' => 'Modular monolith architecture in one Laravel app with clear modules',
    'excerpt' => 'Modular monolith architecture keeps a single Laravel application and still splits Booking, Hotel, Finance, and User into modules. I use it when the product needs boundaries without the cost of separate deploys.',
    'use_summary' => 'One deploy, one database cluster, and modules that cannot freely edit each other tables.',
    'fit_summary' => 'Growing Laravel products with several domains and one team that still wants a single release.',
    'updated_at' => '2026-12-19',
    'seo_title' => 'Modular Monolith Architecture | Libin K K',
    'seo_description' => 'Modular monolith architecture for one Laravel app with Booking, Hotel, Finance, and User modules. See the use, project fit, planning steps, and working cycle.',
    'primary_phrase' => 'Modular monolith architecture',
    'related_slugs' => ['domain-driven-design', 'service-layer', 'microservices'],
    'toc' => [
        ['id' => 'use', 'label' => 'Use'],
        ['id' => 'fit', 'label' => 'Project fit'],
        ['id' => 'plan', 'label' => 'Plan'],
        ['id' => 'cycle', 'label' => 'Working cycle'],
        ['id' => 'work', 'label' => 'How it works'],
    ],
    'use_heading' => 'What modular monolith architecture is for',
    'use_intro' => 'A modular monolith is still one application. The use is internal independence. Booking can ship a rule change without opening Finance files, and the product still deploys as one Laravel app.',
    'uses' => [
        [
            'title' => 'Modules own their routes and models',
            'copy' => 'Booking Module holds booking controllers, services, and migrations. Hotel Module holds property data. User Module holds accounts.',
        ],
        [
            'title' => 'A public module API beats a hidden join',
            'copy' => 'Finance asks Booking for a payable amount through a module service. It does not query booking tables from a finance repository.',
        ],
        [
            'title' => 'You can disable a feature without a new service',
            'copy' => 'A hotel catalog can be turned off in the same deploy unit. That is cheaper than extracting a hotel microservice on day one.',
        ],
        [
            'title' => 'The team keeps one pipeline',
            'copy' => 'One test suite, one migrate, one release. Boundaries exist in code. Operations stay simple.',
        ],
    ],
    'fit_heading' => 'Which projects fit a modular monolith',
    'fit_intro' => 'This is my default for a Laravel product that has outgrown a flat app folder and has not earned microservices.',
    'fits' => [
        [
            'title' => 'Travel operations with several desks',
            'copy' => 'Booking, hotel, finance, and user modules match how the business already talks.',
        ],
        [
            'title' => 'SaaS with billing and product features',
            'copy' => 'Identity, billing, and the core product can be modules inside one tenant-aware Laravel app.',
        ],
        [
            'title' => 'CRM or ERP that grew sideways',
            'copy' => 'Contacts, invoices, and inventory stop sharing one app/Models pile.',
        ],
        [
            'title' => 'A team using libinkk/modular',
            'copy' => 'The package tutorial shows install, discovery, and disable. This page is the architecture: why the modules exist and how a request crosses them.',
        ],
    ],
    'unfit_heading' => 'When a modular monolith is the wrong label',
    'unfit_intro' => 'Folders named Modules do not make a monolith modular. The boundary has to be real.',
    'unfits' => [
        [
            'title' => 'Modules that share every model',
            'copy' => 'If Finance imports Booking\\Models\\Booking and writes its status, you have folders, not a modular monolith.',
        ],
        [
            'title' => 'A tiny CRUD app',
            'copy' => 'Four modules for a contact form is ceremony. MVC or a service layer is enough.',
        ],
        [
            'title' => 'Teams that must deploy on different clocks',
            'copy' => 'If payment must release without booking, that is a later microservices decision, not a module rename.',
        ],
    ],
    'plan_heading' => 'How I plan modular monolith architecture',
    'plan_intro' => 'I plan modules around business capabilities, then I write the allowed calls between them.',
    'plan_steps' => [
        [
            'title' => 'List the capabilities, not the tables',
            'copy' => 'Booking, Hotel, Finance, User. A table belongs to the module that is allowed to write it.',
        ],
        [
            'title' => 'Give each module a public surface',
            'copy' => 'A service or a set of actions other modules may call. Everything else stays private.',
        ],
        [
            'title' => 'Keep one database, with owned tables',
            'copy' => 'Shared MySQL is fine. Cross-module writes are not. Reads go through the owner, or through a published read model.',
        ],
        [
            'title' => 'Register modules on boot',
            'copy' => 'Providers, routes, migrations, and views load with the module. libinkk/modular can discover that layout. A hand-written provider map can too.',
        ],
        [
            'title' => 'Write the extraction test',
            'copy' => 'If a module cannot be tested with the others stubbed, the boundary is fake. Fix that before talking about microservices.',
        ],
    ],
    'cycle_heading' => 'Modular monolith working cycle',
    'cycle_intro' => 'The HTTP request enters one Laravel app. It lands in one module. That module may call another module through a public service. The response still leaves from the same deploy.',
    'diagram' => [
        'layout' => 'cycle',
        'caption' => 'Modular monolith working cycle: one Laravel app routes the request into the Booking module, Booking asks Hotel and Finance through public module services, then the same app returns the response.',
        'return_label' => 'One Laravel deploy returns the response',
        'steps' => [
            [
                'number' => '01',
                'label' => 'Laravel app',
                'detail' => 'One process, one router, one release.',
            ],
            [
                'number' => '02',
                'label' => 'Booking module',
                'detail' => 'Owns the confirm route and the booking rule.',
            ],
            [
                'number' => '03',
                'label' => 'Hotel module',
                'detail' => 'Public service holds or releases the room.',
            ],
            [
                'number' => '04',
                'label' => 'Finance module',
                'detail' => 'Public service captures or records the payable amount.',
            ],
            [
                'number' => '05',
                'label' => 'User module',
                'detail' => 'Supplies the actor and the tenant. It does not confirm stays.',
            ],
            [
                'number' => '06',
                'label' => 'Response',
                'detail' => 'Booking returns the voucher. The other modules stay behind their APIs.',
            ],
        ],
    ],
    'work_heading' => 'How a modular monolith works',
    'work_intro' => 'From the outside it is still one Laravel URL. From the inside, a request has a module owner.',
    'work_blocks' => [
        [
            'type' => 'p',
            'text' => 'POST /bookings hits the Booking module. BookingService confirms the stay. It calls HotelAvailability::hold and FinancePayments::capture. Those are public module services. Booking does not open Hotel room tables.',
        ],
        [
            'type' => 'ul',
            'items' => [
                'Booking module: holds, stays, vouchers.',
                'Hotel module: properties, rooms, stop-sell.',
                'Finance module: captures, refunds, invoices.',
                'User module: staff, guests, roles, tenant membership.',
            ],
        ],
        [
            'type' => 'note',
            'text' => 'This architecture page is not the libinkk/modular install guide. Read the modular package tutorial for commands, discovery, and disable. Come back here for module boundaries and the request cycle.',
        ],
        [
            'type' => 'p',
            'text' => 'If notification or analytics later need a different runtime, Node or Python, that edge can leave the monolith first. The booking core can stay modular until a real deploy split is worth the cost.',
        ],
    ],
];
