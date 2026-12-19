<?php

return [
    'slug' => 'service-layer',
    'path' => '/architecture/service-layer',
    'name' => 'Service layer',
    'topic' => 'Business rules',
    'level' => 'Intermediate',
    'heading' => 'Laravel service layer architecture for booking and payment rules',
    'excerpt' => 'Laravel service layer architecture keeps BookingService, PaymentService, and HotelService in charge of the rules. The controller stays a handoff. I use this when a product has real decisions beyond CRUD.',
    'use_summary' => 'Moves pricing, availability, refunds, and hotel rules out of the controller and into named service classes.',
    'fit_summary' => 'Booking platforms, payment flows, SaaS products, and any Laravel app where one action has more than a save.',
    'updated_at' => '2026-12-19',
    'seo_title' => 'Laravel Service Layer Architecture | Libin K K',
    'seo_description' => 'Laravel service layer architecture keeps booking and payment rules in services. See the use, project fit, planning steps, and the request working cycle.',
    'primary_phrase' => 'Laravel service layer architecture',
    'related_slugs' => ['mvc', 'repository-pattern', 'clean-architecture'],
    'toc' => [
        ['id' => 'use', 'label' => 'Use'],
        ['id' => 'fit', 'label' => 'Project fit'],
        ['id' => 'plan', 'label' => 'Plan'],
        ['id' => 'cycle', 'label' => 'Working cycle'],
        ['id' => 'work', 'label' => 'How it works'],
    ],
    'use_heading' => 'What a Laravel service layer is for',
    'use_intro' => 'The use of a service layer is simple: business rules get a home that is not HTTP. BookingService can confirm a hold from a web form, an API, or a queued job without copying the rule.',
    'uses' => [
        [
            'title' => 'The controller stops being the product',
            'copy' => 'store() validates and calls BookingService::confirm. The service checks dates, locks inventory, and returns a result. The controller maps that result to a redirect or JSON.',
        ],
        [
            'title' => 'One rule, many entry points',
            'copy' => 'A staff screen, a partner API, and a nightly command can all call PaymentService. I do not paste the Razorpay capture into three places.',
        ],
        [
            'title' => 'Names match the business',
            'copy' => 'BookingService, PaymentService, HotelService. A new engineer can guess where a refund lives. A class called Helper cannot.',
        ],
        [
            'title' => 'Tests can hit the rule without a browser',
            'copy' => 'I can call confirm() with a held room and assert the status. That is harder when the only path is an HTTP feature test around a fat controller.',
        ],
    ],
    'fit_heading' => 'Which projects fit a service layer',
    'fit_intro' => 'I add services as soon as a write has a rule that can fail for a business reason, beyond a validation reason.',
    'fits' => [
        [
            'title' => 'DMC and travel booking backends',
            'copy' => 'A hold, a supplier confirmation, and a cancellation fee are rules. BookingService and HotelService own them.',
        ],
        [
            'title' => 'Payment and finance flows',
            'copy' => 'Capture, refund, and webhook verification belong in PaymentService. The webhook controller should not be the only place the money state changes.',
        ],
        [
            'title' => 'Multi-tenant SaaS',
            'copy' => 'Tenant context, plan limits, and invite rules sit in services so the API and the admin panel cannot drift.',
        ],
        [
            'title' => 'This portfolio backend',
            'copy' => 'Public pages already pass Controller to Service to Repository. The service builds the SEO payload. The controller only returns the view.',
        ],
    ],
    'unfit_heading' => 'When a service layer is the wrong first move',
    'unfit_intro' => 'A service class is not a trophy. These cases usually mean the service is empty ceremony.',
    'unfits' => [
        [
            'title' => 'A service that only calls Model::create',
            'copy' => 'If createBooking() is one Eloquent line, the controller could have done it. Wait until a second rule appears.',
        ],
        [
            'title' => 'A service that knows about Request and session',
            'copy' => 'Then it is still a controller with a new name. Pass plain values in. Return a result or throw a domain error.',
        ],
        [
            'title' => 'One AppService that owns every feature',
            'copy' => 'That is a fat controller in a different folder. Split by booking, payment, and hotel, the same way the business splits.',
        ],
    ],
    'plan_heading' => 'How I plan a Laravel service layer',
    'plan_intro' => 'I plan services around decisions, not around tables. A table can have a model. A decision needs a service.',
    'plan_steps' => [
        [
            'title' => 'List the writes that can fail for a business reason',
            'copy' => 'Confirm booking, capture payment, change hotel inventory, refund a stay. Each one is a service method candidate.',
        ],
        [
            'title' => 'Give each write one service owner',
            'copy' => 'BookingService confirms. PaymentService charges. HotelService decrements rooms. Cross calls are allowed. Duplicate rules are not.',
        ],
        [
            'title' => 'Keep HTTP types out of the service',
            'copy' => 'No Request, no redirect, no view. The controller unpacks the request. The service receives a booking id, dates, and the actor.',
        ],
        [
            'title' => 'Decide the failure shape',
            'copy' => 'A sold-out room is not a 500. The service returns a typed failure or throws a domain exception the controller can show.',
        ],
        [
            'title' => 'Put queries behind a repository when they grow',
            'copy' => 'The first service can still use Eloquent. When the same booking query appears in two services, I add BookingRepository.',
        ],
    ],
    'cycle_heading' => 'Service layer working cycle',
    'cycle_intro' => 'The request still starts in Laravel. The difference is the middle of the loop. The service is the only place the booking rule runs.',
    'diagram' => [
        'layout' => 'cycle',
        'caption' => 'Service layer working cycle: the controller hands off to BookingService, the service applies the rule and asks the model, then the controller returns the response.',
        'return_label' => 'The next request uses the same service',
        'steps' => [
            [
                'number' => '01',
                'label' => 'Request',
                'detail' => 'A guest confirms a hold from the web form or the API.',
            ],
            [
                'number' => '02',
                'label' => 'Controller',
                'detail' => 'Validates input and calls BookingService::confirm.',
            ],
            [
                'number' => '03',
                'label' => 'BookingService',
                'detail' => 'Checks dates, inventory, and the cancellation window.',
            ],
            [
                'number' => '04',
                'label' => 'PaymentService',
                'detail' => 'Captures the amount only after the hold is valid.',
            ],
            [
                'number' => '05',
                'label' => 'Model and MySQL',
                'detail' => 'Saves the booking status and the payment reference.',
            ],
            [
                'number' => '06',
                'label' => 'Response',
                'detail' => 'The controller returns JSON or redirects with the result.',
            ],
        ],
    ],
    'work_heading' => 'How the service layer works',
    'work_intro' => 'The cycle looks ordinary until a second client appears. Then the service earns its keep.',
    'work_blocks' => [
        [
            'type' => 'p',
            'text' => 'A partner API and the staff panel both confirm bookings. Both controllers call BookingService::confirm. Inventory math lives once. If the hotel later changes the hold window from 15 minutes to 10, I edit the service, not two controllers.',
        ],
        [
            'type' => 'code',
            'label' => 'Controller hands off',
            'language' => 'php',
            'code' => "public function store(ConfirmBookingRequest \$request): RedirectResponse\n{\n    \$result = \$this->bookings->confirm(\$request->validated());\n\n    abort_if(\$result->soldOut, 409, 'That room is no longer free.');\n\n    return redirect()->route('bookings.show', \$result->booking);\n}",
        ],
        [
            'type' => 'ul',
            'items' => [
                'BookingService owns confirm, cancel, and expire-hold.',
                'PaymentService owns capture, refund, and webhook apply.',
                'HotelService owns room counts and stop-sell dates.',
            ],
        ],
        [
            'type' => 'note',
            'text' => 'A service may call another service. BookingService can ask PaymentService to capture. It should not reach into PaymentController. Controllers are HTTP. Services are the product.',
        ],
        [
            'type' => 'p',
            'text' => 'If a service method starts with a long Eloquent query, that is the next pattern. The repository page covers UserRepository, BookingRepository, and HotelRepository.',
        ],
    ],
];
