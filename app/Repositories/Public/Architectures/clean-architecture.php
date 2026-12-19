<?php

return [
    'slug' => 'clean-architecture',
    'path' => '/architecture/clean-architecture',
    'name' => 'Clean architecture',
    'topic' => 'Independent rules',
    'level' => 'Advanced',
    'heading' => 'Laravel clean architecture that keeps use cases off the framework',
    'excerpt' => 'Laravel clean architecture keeps booking rules independent of the framework and the database. Entities, use cases, interface adapters, and frameworks sit in layers, and the inner layers do not import Laravel.',
    'use_summary' => 'Protects booking and payment rules so Laravel, MySQL, or a queue can change without rewriting the use case.',
    'fit_summary' => 'Long-lived products with web, API, and jobs, where the business rule must outlive one framework version.',
    'updated_at' => '2026-12-19',
    'seo_title' => 'Laravel Clean Architecture | Libin K K',
    'seo_description' => 'Laravel clean architecture guide: entities, use cases, adapters, and drivers. See the use, project fit, planning steps, and the layered working cycle.',
    'primary_phrase' => 'Laravel clean architecture',
    'related_slugs' => ['hexagonal-architecture', 'domain-driven-design', 'service-layer'],
    'toc' => [
        ['id' => 'use', 'label' => 'Use'],
        ['id' => 'fit', 'label' => 'Project fit'],
        ['id' => 'plan', 'label' => 'Plan'],
        ['id' => 'cycle', 'label' => 'Working cycle'],
        ['id' => 'work', 'label' => 'How it works'],
    ],
    'use_heading' => 'What Laravel clean architecture is for',
    'use_intro' => 'The use of clean architecture is direction. Dependencies point inward. A booking use case can be tested with a fake booking store. It does not boot Laravel to prove that a hold expires.',
    'uses' => [
        [
            'title' => 'Entities hold the business meaning',
            'copy' => 'A Booking entity knows it cannot confirm after the hold expires. That rule is not a controller if-statement and not a MySQL trigger.',
        ],
        [
            'title' => 'Use cases are the application',
            'copy' => 'ConfirmBooking, CancelBooking, CapturePayment. Each use case orchestrates entities and ports. It is the service layer with a stricter boundary.',
        ],
        [
            'title' => 'Adapters translate the outside world',
            'copy' => 'A Laravel controller, a console command, and a queue job are adapters. They turn HTTP or a payload into a use case call, then turn the result back.',
        ],
        [
            'title' => 'Frameworks and drivers stay replaceable',
            'copy' => 'Laravel, MySQL, Redis, and Razorpay sit on the outside. They are details. Important details, but still details.',
        ],
    ],
    'fit_heading' => 'Which projects fit clean architecture',
    'fit_intro' => 'I reach for this when the product will live long enough that Laravel upgrades, extra channels, or a second database become real work.',
    'fits' => [
        [
            'title' => 'A booking product with web, API, and jobs',
            'copy' => 'The same ConfirmBooking use case serves the staff panel, the partner API, and the expire-hold worker.',
        ],
        [
            'title' => 'SaaS that may change storage later',
            'copy' => 'Tenant billing rules should not be rewritten because a report moved to a read replica.',
        ],
        [
            'title' => 'A team that needs tests around money rules',
            'copy' => 'Refund windows and fee math can run without HTTP. That is the practical win, more than the diagram.',
        ],
        [
            'title' => 'A rewrite risk you can already see',
            'copy' => 'If the current app is a pile of controllers and the client wants a second channel next quarter, clean layers are cheaper than another fat rewrite.',
        ],
    ],
    'unfit_heading' => 'When clean architecture is too much',
    'unfit_intro' => 'Four layers on a CRUD admin is a tax. I do not put a folder religion on a product that only lists hotels.',
    'unfits' => [
        [
            'title' => 'A marketing site or a thin admin',
            'copy' => 'MVC plus a service is enough. Use cases named ListHotels do not pay rent.',
        ],
        [
            'title' => 'A team that will not keep the boundary',
            'copy' => 'If every use case still type-hints a Laravel Request, you paid for folders and kept the coupling.',
        ],
        [
            'title' => 'A prototype that may be thrown away',
            'copy' => 'Prove the booking flow first. Harden the layers when the product is staying.',
        ],
    ],
    'plan_heading' => 'How I plan Laravel clean architecture',
    'plan_intro' => 'I plan from the inside out. First the booking words, then the use cases, then the adapters. Folders come last.',
    'plan_steps' => [
        [
            'title' => 'Write the entities and their invariants',
            'copy' => 'Booking, Stay, Money. Write the rules that must always be true: a confirmed booking has a payment reference, a hold has an expiry.',
        ],
        [
            'title' => 'Name the use cases',
            'copy' => 'ConfirmBooking, CancelBooking, SearchAvailability. One use case is one user intention, not one table.',
        ],
        [
            'title' => 'Define the ports the use case needs',
            'copy' => 'BookingStore, PaymentGateway, Clock. The use case depends on those names, not on Eloquent or the Razorpay SDK.',
        ],
        [
            'title' => 'Put Laravel on the outside',
            'copy' => 'Controllers, form requests, Eloquent models, and jobs become adapters and drivers. They may use the framework freely.',
        ],
        [
            'title' => 'Add the layers only where a use case exists',
            'copy' => 'I do not invent an entity for a settings row that has no rule. Clean architecture is for the core, not for every table.',
        ],
    ],
    'cycle_heading' => 'Clean architecture working cycle',
    'cycle_intro' => 'A request crosses the layers toward the center, then back out. The inner layers never call Laravel. Read the stack from the outside in, then follow the numbered return path.',
    'diagram' => [
        'layout' => 'layers',
        'caption' => 'Clean architecture layers: frameworks and drivers on the outside, then adapters, then use cases, then entities. A request travels in and the result travels out.',
        'return_label' => 'The adapter turns the use case result into HTTP, a job ack, or a console line',
        'bands' => [
            [
                'label' => 'Frameworks and drivers',
                'detail' => 'Laravel, MySQL, Redis, Razorpay, mail',
            ],
            [
                'label' => 'Interface adapters',
                'detail' => 'Controllers, presenters, Eloquent repositories, webhook handlers',
            ],
            [
                'label' => 'Use cases',
                'detail' => 'ConfirmBooking, CancelBooking, CapturePayment',
            ],
            [
                'label' => 'Entities',
                'detail' => 'Booking, Stay, Money, and the rules that must stay true',
            ],
        ],
        'steps' => [
            [
                'number' => '01',
                'label' => 'Driver receives',
                'detail' => 'Laravel accepts the HTTP request or the queue payload.',
            ],
            [
                'number' => '02',
                'label' => 'Adapter translates',
                'detail' => 'The controller builds a ConfirmBooking input. No pricing yet.',
            ],
            [
                'number' => '03',
                'label' => 'Use case runs',
                'detail' => 'ConfirmBooking loads the booking through a port and applies the rule.',
            ],
            [
                'number' => '04',
                'label' => 'Entity decides',
                'detail' => 'Booking refuses an expired hold. The rule does not know about MySQL.',
            ],
            [
                'number' => '05',
                'label' => 'Port persists',
                'detail' => 'The use case asks BookingStore to save. The adapter writes MySQL.',
            ],
            [
                'number' => '06',
                'label' => 'Adapter replies',
                'detail' => 'The controller returns JSON or a redirect. The entity never saw HTTP.',
            ],
        ],
    ],
    'work_heading' => 'How clean architecture works',
    'work_intro' => 'The working rule is the dependency rule. Source code in an inner layer does not mention a class from an outer layer.',
    'work_blocks' => [
        [
            'type' => 'p',
            'text' => 'ConfirmBooking receives a booking id and an actor. It asks BookingStore for the booking. The entity confirms or rejects. The use case asks PaymentGateway to capture. Then it saves. Laravel is only the thing that constructed those objects.',
        ],
        [
            'type' => 'ul',
            'items' => [
                'Entities: booking invariants, no framework imports.',
                'Use cases: application steps, depend on ports.',
                'Interface adapters: controllers, repositories, presenters.',
                'Frameworks and drivers: Laravel, MySQL, Redis, Razorpay.',
            ],
        ],
        [
            'type' => 'code',
            'label' => 'Use case depends on a port',
            'language' => 'php',
            'code' => "final class ConfirmBooking\n{\n    public function __construct(\n        private BookingStore \$bookings,\n        private PaymentGateway \$payments,\n    ) {}\n\n    public function handle(string \$bookingId): Booking\n    {\n        \$booking = \$this->bookings->get(\$bookingId);\n        \$booking->confirm();\n        \$this->payments->capture(\$booking->amount());\n        \$this->bookings->save(\$booking);\n\n        return \$booking;\n    }\n}",
        ],
        [
            'type' => 'note',
            'text' => 'Clean architecture and hexagonal architecture solve a similar fear: the business core should not import the vendor SDK. Clean architecture talks in layers. Hexagonal architecture talks in ports and adapters. I often use both words on the same Laravel product.',
        ],
        [
            'type' => 'p',
            'text' => 'If the hard part is swapping Razorpay, Redis, or a supplier API, read the hexagonal page next. If the hard part is booking language versus payment language, read domain-driven design.',
        ],
    ],
];
