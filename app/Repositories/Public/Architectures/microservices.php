<?php

return [
    'slug' => 'microservices',
    'path' => '/architecture/microservices',
    'name' => 'Microservices',
    'topic' => 'Independent services',
    'level' => 'Expert',
    'heading' => 'Microservices architecture for booking, payment, notification, and analytics',
    'excerpt' => 'Microservices architecture splits a product into independently deployed services. A Laravel booking service, a Laravel payment service, a Node.js notification service, and a Python analytics service each own their runtime and their data.',
    'use_summary' => 'Lets a service deploy, scale, and fail on its own when one Laravel app can no longer carry every runtime.',
    'fit_summary' => 'Products with separate teams, different runtimes, or a real need to release payment without releasing booking.',
    'updated_at' => '2026-12-19',
    'seo_title' => 'Microservices Architecture | Libin K K',
    'seo_description' => 'Microservices architecture guide for Laravel booking and payment, Node notifications, and Python analytics. See the use, fit, plan, and working cycle.',
    'primary_phrase' => 'Microservices architecture',
    'related_slugs' => ['modular-monolith', 'hexagonal-architecture', 'domain-driven-design'],
    'toc' => [
        ['id' => 'use', 'label' => 'Use'],
        ['id' => 'fit', 'label' => 'Project fit'],
        ['id' => 'plan', 'label' => 'Plan'],
        ['id' => 'cycle', 'label' => 'Working cycle'],
        ['id' => 'work', 'label' => 'How it works'],
    ],
    'use_heading' => 'What microservices architecture is for',
    'use_intro' => 'The use of microservices is independent deploy and independent failure. Each service owns its data. Other services call it over the network. That freedom is expensive, so I treat it as a last split, not a starting style.',
    'uses' => [
        [
            'title' => 'A runtime can match the job',
            'copy' => 'Laravel can own booking and payment. Node.js can fan out notifications. Python can run analytics. One PHP process does not have to pretend it is the best tool for every job.',
        ],
        [
            'title' => 'A release does not freeze the whole product',
            'copy' => 'Payment can ship a webhook fix without waiting for a booking UI change, if the contract between them stays stable.',
        ],
        [
            'title' => 'Failure can stay local',
            'copy' => 'If analytics is down, a guest can still confirm a stay. The booking service should not share a process with a heavy report.',
        ],
        [
            'title' => 'A team can own a service',
            'copy' => 'This only works when someone is on call for that service. A microservice with no owner is a distributed monolith.',
        ],
    ],
    'fit_heading' => 'Which projects fit microservices',
    'fit_intro' => 'I recommend this split only after the modular monolith boundaries are already honest.',
    'fits' => [
        [
            'title' => 'Notification load that should not block booking',
            'copy' => 'A Node.js notification service can consume events and talk to Twilio, FCM, or mail while Laravel stays on the stay.',
        ],
        [
            'title' => 'Analytics that needs another stack',
            'copy' => 'Python is a fair home for reporting jobs. Booking should publish events, not run those jobs inline.',
        ],
        [
            'title' => 'Payment with its own compliance clock',
            'copy' => 'A Laravel payment service can keep webhook verification and refund rules on a tighter release path than the catalog.',
        ],
        [
            'title' => 'More than one team with a stable contract',
            'copy' => 'If two teams already own booking and payment, separate deploys can match that ownership.',
        ],
    ],
    'unfit_heading' => 'When microservices will hurt',
    'unfit_intro' => 'Most Laravel products I see do not need this yet. A network hop is not architecture.',
    'unfits' => [
        [
            'title' => 'One team and one deploy is still enough',
            'copy' => 'A modular monolith gives module boundaries without distributed tracing, partial failure, and duplicate auth.',
        ],
        [
            'title' => 'Shared database across services',
            'copy' => 'If booking and payment both write the same tables, you paid for services and kept the monolith coupling.',
        ],
        [
            'title' => 'No plan for a failed call',
            'copy' => 'Payment can succeed and notification can time out. If the product has no retry or compensating action, the split is unsafe.',
        ],
    ],
    'plan_heading' => 'How I plan microservices architecture',
    'plan_intro' => 'I plan the split from ownership and failure, then from technology. Laravel stays where the booking rules already live.',
    'plan_steps' => [
        [
            'title' => 'Start from a modular monolith',
            'copy' => 'If Booking and Payment cannot talk through a module API, they will not talk cleanly over HTTP either.',
        ],
        [
            'title' => 'Give each service its own data',
            'copy' => 'Laravel booking service owns bookings. Laravel payment service owns captures. No shared write tables.',
        ],
        [
            'title' => 'Write the contract before the repo',
            'copy' => 'Confirm booking, capture payment, send notification. Include timeouts, retries, and the idempotency key.',
        ],
        [
            'title' => 'Choose the runtime for the job',
            'copy' => 'Laravel for booking and payment. Node.js for notification fan-out. Python for analytics. Do not split only to collect languages.',
        ],
        [
            'title' => 'Plan observability on day one',
            'copy' => 'Request ids, logs, and a way to see a failed hop. Without that, a production bug becomes archaeology across four services.',
        ],
    ],
    'cycle_heading' => 'Microservices working cycle',
    'cycle_intro' => 'A confirmed stay crosses the network. Each box is a deployable service. Follow the cycle, including the return path when a later service is slow.',
    'diagram' => [
        'layout' => 'cycle',
        'caption' => 'Microservices working cycle: the API gateway calls the Laravel booking service, booking calls Laravel payment, then Node.js notification and Python analytics consume the result.',
        'return_label' => 'Booking returns the voucher even if analytics is still catching up',
        'steps' => [
            [
                'number' => '01',
                'label' => 'Client',
                'detail' => 'The guest or partner calls the public API.',
            ],
            [
                'number' => '02',
                'label' => 'API gateway',
                'detail' => 'Auth, request id, and routing. No booking rule here.',
            ],
            [
                'number' => '03',
                'label' => 'Laravel booking',
                'detail' => 'Owns the stay, the hold, and the booking database.',
            ],
            [
                'number' => '04',
                'label' => 'Laravel payment',
                'detail' => 'Captures money and owns payment state.',
            ],
            [
                'number' => '05',
                'label' => 'Node notification',
                'detail' => 'Sends mail, SMS, or push after BookingConfirmed.',
            ],
            [
                'number' => '06',
                'label' => 'Python analytics',
                'detail' => 'Records the event for reports. Booking does not wait on this.',
            ],
        ],
    ],
    'work_heading' => 'How microservices work',
    'work_intro' => 'The happy path is easy to draw. The real work is the failed hop.',
    'work_blocks' => [
        [
            'type' => 'p',
            'text' => 'The gateway sends confirm to the Laravel booking service. Booking asks the Laravel payment service to capture. Payment returns success. Booking stores the stay and publishes BookingConfirmed. Node.js notification sends the mail. Python analytics stores the event. The guest already has a voucher before analytics finishes.',
        ],
        [
            'type' => 'p',
            'text' => 'If payment times out, booking must not confirm. If notification fails, booking stays confirmed and the notification service retries. Those two failures are different. The plan has to say so.',
        ],
        [
            'type' => 'ul',
            'items' => [
                'Laravel booking service: stays, holds, vouchers.',
                'Laravel payment service: captures, refunds, webhooks.',
                'Node.js notification service: mail, SMS, push.',
                'Python analytics service: events and reports.',
            ],
        ],
        [
            'type' => 'note',
            'text' => 'I still lead with Laravel on booking and payment. NestJS or Node can sit on notification when that service needs a different runtime. The architecture is the boundary, not a fashion for many languages.',
        ],
        [
            'type' => 'p',
            'text' => 'If you are not ready for separate databases and retries, stay on the modular monolith page. Extract one edge service first, usually notification or analytics, and leave booking in Laravel.',
        ],
    ],
];
