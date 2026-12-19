<?php

return [
    'slug' => 'hexagonal-architecture',
    'path' => '/architecture/hexagonal-architecture',
    'name' => 'Hexagonal',
    'topic' => 'Ports and adapters',
    'level' => 'Advanced',
    'heading' => 'Hexagonal architecture with ports and adapters for MySQL and Razorpay',
    'excerpt' => 'Hexagonal architecture keeps MySQL, Redis, Razorpay, and supplier APIs outside the booking core. Ports name what the core needs. Adapters plug a real vendor into that port.',
    'use_summary' => 'Stops external systems from leaking into booking rules. Swap or fake a vendor without rewriting the core.',
    'fit_summary' => 'Payment, cache, SMS, and supplier-heavy products: travel booking, finance, and SaaS integrations.',
    'updated_at' => '2026-12-19',
    'seo_title' => 'Hexagonal Architecture Guide | Libin K K',
    'seo_description' => 'Hexagonal architecture guide for ports and adapters around MySQL, Redis, Razorpay, and APIs. See the use, project fit, planning steps, and working cycle.',
    'primary_phrase' => 'Hexagonal architecture',
    'related_slugs' => ['clean-architecture', 'repository-pattern', 'microservices'],
    'toc' => [
        ['id' => 'use', 'label' => 'Use'],
        ['id' => 'fit', 'label' => 'Project fit'],
        ['id' => 'plan', 'label' => 'Plan'],
        ['id' => 'cycle', 'label' => 'Working cycle'],
        ['id' => 'work', 'label' => 'How it works'],
    ],
    'use_heading' => 'What hexagonal architecture is for',
    'use_intro' => 'Hexagonal architecture is also called ports and adapters. The use is a core that speaks only to ports. MySQL, Redis, Razorpay, and a hotel supplier API become adapters on the outside.',
    'uses' => [
        [
            'title' => 'The core does not import the vendor',
            'copy' => 'Booking confirmation depends on PaymentGateway, not on a Razorpay client class. The Razorpay adapter implements PaymentGateway.',
        ],
        [
            'title' => 'Inbound and outbound stay distinct',
            'copy' => 'A web controller and a webhook are inbound adapters. MySQL and Redis are outbound adapters. Both sides talk through ports.',
        ],
        [
            'title' => 'Tests can fake the outside',
            'copy' => 'A fake payment adapter can decline a charge. I do not need a live Razorpay key to prove the booking stays unpaid.',
        ],
        [
            'title' => 'A vendor change stays local',
            'copy' => 'If a client moves from one payment provider to another, I write a new adapter. ConfirmBooking should not be opened for that job.',
        ],
    ],
    'fit_heading' => 'Which projects fit hexagonal architecture',
    'fit_intro' => 'I use ports and adapters when the product is only as stable as its integrations.',
    'fits' => [
        [
            'title' => 'Travel and ticket booking with suppliers',
            'copy' => 'Hotel availability may come from a supplier API today and a local allotment table tomorrow. The search use case should not care.',
        ],
        [
            'title' => 'Payments, SMS, and push',
            'copy' => 'Razorpay, Twilio, and FCM are adapters. I have shipped those integrations. The booking rule still needs a stable port.',
        ],
        [
            'title' => 'SaaS with Redis and queues',
            'copy' => 'A hold lock in Redis is an outbound adapter. The booking core asks for a lock. It does not call Redis commands.',
        ],
        [
            'title' => 'A Laravel app that must stay testable',
            'copy' => 'Feature tests still hit HTTP. Domain tests hit the core with fake adapters. Both have a place.',
        ],
    ],
    'unfit_heading' => 'When hexagonal architecture is early',
    'unfit_intro' => 'Ports for every Eloquent call will bury a small app. I add a port when the outside system is a real risk.',
    'unfits' => [
        [
            'title' => 'One database and no vendor',
            'copy' => 'A repository is enough. A port named UserStore that only wraps Eloquent can wait.',
        ],
        [
            'title' => 'Adapters that still leak SDK types',
            'copy' => 'If the core catches a Razorpay exception class, the hexagon is drawn on a slide and missing in the code.',
        ],
        [
            'title' => 'A port for every private method',
            'copy' => 'Ports are for boundaries. Internal helpers inside the core do not need an interface each.',
        ],
    ],
    'plan_heading' => 'How I plan hexagonal architecture',
    'plan_intro' => 'I plan the hexagon from the conversations the core must have, not from the list of Composer packages.',
    'plan_steps' => [
        [
            'title' => 'Name the inbound conversations',
            'copy' => 'Confirm a booking, handle a Razorpay webhook, expire a hold. Each one is an inbound port the adapters will call.',
        ],
        [
            'title' => 'Name the outbound conversations',
            'copy' => 'Load a booking, capture a payment, lock a room, notify a guest. Each one is an outbound port.',
        ],
        [
            'title' => 'Write the core against those ports only',
            'copy' => 'No Eloquent, no Http facade, no Razorpay SDK inside the core. Constructor injection of the port interfaces.',
        ],
        [
            'title' => 'Implement one adapter per vendor',
            'copy' => 'MysqlBookingStore, RedisHoldLock, RazorpayPaymentGateway, SupplierAvailabilityClient.',
        ],
        [
            'title' => 'Bind ports in the Laravel container',
            'copy' => 'The service provider is allowed to know the concrete adapter. The core is not. Tests bind fakes the same way.',
        ],
    ],
    'cycle_heading' => 'Hexagonal working cycle',
    'cycle_intro' => 'The domain sits in the center. Inbound adapters start the work. Outbound adapters talk to MySQL, Redis, Razorpay, and APIs. Follow the numbered cycle under the diagram.',
    'diagram' => [
        'layout' => 'hex',
        'caption' => 'Hexagonal working cycle: inbound adapters enter the booking core through ports, the core calls outbound ports, and adapters talk to MySQL, Redis, Razorpay, and supplier APIs.',
        'return_label' => 'The inbound adapter returns the core result to the caller',
        'inbound' => [
            [
                'label' => 'Web controller',
                'detail' => 'Staff confirm a hold',
            ],
            [
                'label' => 'Partner API',
                'detail' => 'A DMC posts a booking',
            ],
            [
                'label' => 'Razorpay webhook',
                'detail' => 'Payment captured event',
            ],
        ],
        'center' => [
            'label' => 'Booking core',
            'detail' => 'Rules and use cases. No vendor SDK.',
        ],
        'outbound' => [
            [
                'label' => 'MySQL',
                'detail' => 'Booking rows',
            ],
            [
                'label' => 'Redis',
                'detail' => 'Hold locks',
            ],
            [
                'label' => 'Razorpay',
                'detail' => 'Capture and refund',
            ],
            [
                'label' => 'Supplier API',
                'detail' => 'Live availability',
            ],
        ],
        'steps' => [
            [
                'number' => '01',
                'label' => 'Inbound adapter',
                'detail' => 'The controller or webhook receives the outside event.',
            ],
            [
                'number' => '02',
                'label' => 'Inbound port',
                'detail' => 'The adapter calls ConfirmBooking or ApplyPayment.',
            ],
            [
                'number' => '03',
                'label' => 'Booking core',
                'detail' => 'The use case applies the hold, payment, and inventory rules.',
            ],
            [
                'number' => '04',
                'label' => 'Outbound port',
                'detail' => 'The core asks PaymentGateway and BookingStore. It does not name Razorpay.',
            ],
            [
                'number' => '05',
                'label' => 'Outbound adapter',
                'detail' => 'Razorpay, Redis, MySQL, or the supplier API does the real call.',
            ],
            [
                'number' => '06',
                'label' => 'Result returns',
                'detail' => 'The core returns a result. The inbound adapter writes HTTP or acks the webhook.',
            ],
        ],
    ],
    'work_heading' => 'How hexagonal architecture works',
    'work_intro' => 'Picture a hexagon only as a reminder. The code is interfaces, adapters, and a container binding.',
    'work_blocks' => [
        [
            'type' => 'p',
            'text' => 'A guest pays. Razorpay calls the webhook adapter. The adapter verifies the signature, then calls the inbound port ApplyPayment. The core marks the booking paid and asks BookingStore to save. MysqlBookingStore writes the row. The webhook adapter returns 200.',
        ],
        [
            'type' => 'code',
            'label' => 'Port and Razorpay adapter',
            'language' => 'php',
            'code' => "interface PaymentGateway\n{\n    public function capture(string \$bookingId, int \$amountPaise): PaymentResult;\n}\n\nfinal class RazorpayPaymentGateway implements PaymentGateway\n{\n    public function capture(string \$bookingId, int \$amountPaise): PaymentResult\n    {\n        // Call Razorpay here. Map the SDK result to PaymentResult.\n    }\n}",
        ],
        [
            'type' => 'ul',
            'items' => [
                'Inbound adapters: HTTP controllers, webhooks, Artisan commands, queue workers.',
                'Core: booking and payment use cases.',
                'Outbound adapters: MySQL, Redis, Razorpay, supplier APIs, mail.',
            ],
        ],
        [
            'type' => 'note',
            'text' => 'A repository is often the outbound adapter for MySQL. Hexagonal architecture does not replace the repository pattern. It gives the repository a port the core can depend on.',
        ],
        [
            'type' => 'p',
            'text' => 'When several cores appear, booking, payment, and notification, you may still keep them in one Laravel app as a modular monolith, or split them into services. Those pages cover the next decision.',
        ],
    ],
];
