<?php

return [
    'slug' => 'repository-pattern',
    'path' => '/architecture/repository-pattern',
    'name' => 'Repository',
    'topic' => 'Data access',
    'level' => 'Intermediate',
    'heading' => 'Laravel repository pattern for User, Booking, and Hotel queries',
    'excerpt' => 'The Laravel repository pattern keeps database access in UserRepository, BookingRepository, and HotelRepository. Services ask for bookings. They do not rebuild the same Eloquent query in every class.',
    'use_summary' => 'Puts reads and writes for one model group behind a repository so web, API, and jobs share one query.',
    'fit_summary' => 'Products with repeated booking, hotel, or user queries, and Laravel apps that already use a service layer.',
    'updated_at' => '2026-12-19',
    'seo_title' => 'Laravel Repository Pattern | Libin K K',
    'seo_description' => 'Laravel repository pattern guide for BookingRepository and HotelRepository. See the use, project fit, planning steps, and how the query working cycle runs.',
    'primary_phrase' => 'Laravel repository pattern',
    'related_slugs' => ['service-layer', 'hexagonal-architecture', 'mvc'],
    'toc' => [
        ['id' => 'use', 'label' => 'Use'],
        ['id' => 'fit', 'label' => 'Project fit'],
        ['id' => 'plan', 'label' => 'Plan'],
        ['id' => 'cycle', 'label' => 'Working cycle'],
        ['id' => 'work', 'label' => 'How it works'],
    ],
    'use_heading' => 'What the Laravel repository pattern is for',
    'use_intro' => 'The use of a repository is a single door to MySQL for one model group. BookingService asks BookingRepository for upcoming stays. It does not know whether the query used a scope, a join, or a later read replica.',
    'uses' => [
        [
            'title' => 'The query lives once',
            'copy' => 'upcomingForHotel($hotelId, $date) sits in BookingRepository. The staff list, the API, and the expire-hold job all call it.',
        ],
        [
            'title' => 'Services stay about rules',
            'copy' => 'PaymentService decides whether a refund is allowed. BookingRepository loads the booking and saves the new status. The service does not carry a 20 line with() chain.',
        ],
        [
            'title' => 'A model group has an owner',
            'copy' => 'UserRepository, BookingRepository, HotelRepository. If a query joins hotels and bookings, I still pick one owner and keep the join there.',
        ],
        [
            'title' => 'This site already works that way',
            'copy' => 'Tutorial and architecture pages are loaded by repositories from PHP files. Controllers never require those files. The same habit applies when the source is MySQL.',
        ],
    ],
    'fit_heading' => 'Which projects fit a repository',
    'fit_intro' => 'I add repositories when a query has a name in the business, or when a second caller needs the same rows.',
    'fits' => [
        [
            'title' => 'Booking and hotel operations',
            'copy' => 'Search by date, city, and occupancy is not a one-off. HotelRepository and BookingRepository keep that search honest.',
        ],
        [
            'title' => 'SaaS with tenant scoped reads',
            'copy' => 'Every user list must include the tenant. A repository method is harder to forget than a raw User::query() in a controller.',
        ],
        [
            'title' => 'APIs with filters and pagination',
            'copy' => 'Filter, sort, and page belong next to the query. The API controller should not rebuild that chain for every resource.',
        ],
        [
            'title' => 'Jobs that must match the website',
            'copy' => 'A reminder job and the staff dashboard should see the same upcoming bookings. One repository method keeps those lists aligned.',
        ],
    ],
    'unfit_heading' => 'When a repository is extra weight',
    'unfit_intro' => 'Laravel Eloquent is already a data mapper. A repository that only wraps find() is noise.',
    'unfits' => [
        [
            'title' => 'A pass-through find and save',
            'copy' => 'If BookingRepository::find($id) is Booking::find($id), skip it until a real query appears.',
        ],
        [
            'title' => 'A repository that returns views or JSON',
            'copy' => 'Repositories return models, collections, or plain arrays. Formatting for Blade or an API resource is not their job.',
        ],
        [
            'title' => 'A BaseRepository with every Eloquent method',
            'copy' => 'That recreates the query builder with extra files. Write the methods the product actually calls.',
        ],
    ],
    'plan_heading' => 'How I plan a Laravel repository pattern',
    'plan_intro' => 'I plan repositories after the services, or at the same time if I already know the queries. I do not generate a repository for every table on day one.',
    'plan_steps' => [
        [
            'title' => 'Group tables by the model that owns them',
            'copy' => 'Bookings and booking guests can share BookingRepository. Hotels and room types can share HotelRepository. Users stay in UserRepository.',
        ],
        [
            'title' => 'Name methods after the question',
            'copy' => 'upcomingForHotel, findByReference, lockForConfirm. findAll is a last resort.',
        ],
        [
            'title' => 'Keep HTTP and business rules out',
            'copy' => 'The repository does not read the request and does not decide a refund. It reads and writes.',
        ],
        [
            'title' => 'Return types the service can trust',
            'copy' => 'A missing booking is null or a not-found exception, chosen once. Callers should not guess.',
        ],
        [
            'title' => 'Leave a seam for a later adapter',
            'copy' => 'If MySQL might be joined by Redis later, the service already depends on BookingRepository. Hexagonal ports can grow from that seam.',
        ],
    ],
    'cycle_heading' => 'Repository working cycle',
    'cycle_intro' => 'The service still owns the rule. The repository is the step that touches storage. Watch the query leave the service and come back as data.',
    'diagram' => [
        'layout' => 'cycle',
        'caption' => 'Repository working cycle: BookingService asks BookingRepository, the repository runs Eloquent against MySQL, and the service continues with the loaded booking.',
        'return_label' => 'The service finishes the rule with that data',
        'steps' => [
            [
                'number' => '01',
                'label' => 'Controller',
                'detail' => 'Asks BookingService to confirm reference BK-2041.',
            ],
            [
                'number' => '02',
                'label' => 'BookingService',
                'detail' => 'Needs the booking, the hotel, and the current hold.',
            ],
            [
                'number' => '03',
                'label' => 'BookingRepository',
                'detail' => 'Runs findByReference and locks the row for update.',
            ],
            [
                'number' => '04',
                'label' => 'Eloquent model',
                'detail' => 'Booking maps the table, casts, and relationships.',
            ],
            [
                'number' => '05',
                'label' => 'MySQL',
                'detail' => 'Returns the row. The repository hands the model back.',
            ],
            [
                'number' => '06',
                'label' => 'Service result',
                'detail' => 'BookingService applies the rule and asks the repository to save.',
            ],
        ],
    ],
    'work_heading' => 'How a repository works in Laravel',
    'work_intro' => 'On this portfolio the repository reads PHP files. On a booking product it reads MySQL. The duty is the same.',
    'work_blocks' => [
        [
            'type' => 'p',
            'text' => 'BookingService::confirm does not write Booking::query(). It asks BookingRepository::lockByReference. Inside that method I can add lockForUpdate, tenant scope, and the guest relation without touching the service.',
        ],
        [
            'type' => 'code',
            'label' => 'A named booking read',
            'language' => 'php',
            'code' => "public function lockByReference(string \$reference): ?Booking\n{\n    return Booking::query()\n        ->with(['hotel', 'guest'])\n        ->where('reference', \$reference)\n        ->lockForUpdate()\n        ->first();\n}",
        ],
        [
            'type' => 'ul',
            'items' => [
                'UserRepository: staff, guests, and tenant membership.',
                'BookingRepository: holds, stays, and status changes.',
                'HotelRepository: property records, rooms, and stop-sell dates.',
            ],
        ],
        [
            'type' => 'note',
            'text' => 'A repository is not a place to hide N+1 queries. If the staff list needs hotel names, the repository method that serves that list eager loads hotel. The controller should not discover missing relations.',
        ],
        [
            'type' => 'p',
            'text' => 'When the product must swap MySQL, Redis, or Razorpay without rewriting BookingService, the repository idea grows into ports and adapters. That is hexagonal architecture.',
        ],
    ],
];
