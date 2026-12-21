<?php

return [
    'slug' => 'payments-and-integrations',
    'topic' => 'Integrations',
    'heading' => 'Payments and integrations that fail in public unless they are checked',
    'excerpt' => 'Payments and integrations need signature checks, retries, and logs an operator can read. A successful checkout screen is not proof the webhook landed.',
    'published_at' => '2026-12-19',
    'updated_at' => '2026-12-19',
    'seo_title' => 'Payments and Integrations | Libin K K',
    'seo_description' => 'Libin K K wires Razorpay, Twilio, FCM, Pusher, and product AI with verification, retries, and audit-friendly logs on Laravel backends.',
    'primary_phrase' => 'Payments and integrations',
    'service_label' => 'Payments and integrations',
    'service_url' => '/services/laravel',
    'related_slugs' => [
        'financial-services-software',
        'laravel-product-backends',
        'cab-booking-backend',
    ],
    'body' => [
        [
            'type' => 'p',
            'text' => 'Payments and integrations are where a backend stops being private. Razorpay, Twilio, FCM, Pusher, OpenAI, and Claude all talk to the outside world. If a webhook is trusted without a signature check, or a retry sends the same SMS twice, the product looks broken to a customer who did nothing wrong.',
        ],
        [
            'type' => 'p',
            'text' => 'I wire these systems on Laravel products with verification, retries, and logs an operator can follow. TalkNest uses Razorpay for Free, Pro, and Business plans, with webhook and signature verification. A financial services project used Razorpay for online payments and transaction flows. The checkout button is the easy part. The state after the provider calls back is the real work.',
        ],
        [
            'type' => 'h2',
            'text' => 'A payment is a state machine, not a success toast',
        ],
        [
            'type' => 'p',
            'text' => 'The customer can close the browser. The webhook can arrive late. The webhook can arrive twice. The plan on the account should still match the money that actually moved. I store the provider reference, verify the signature, and update the local status from that event. I do not treat a redirect back to the site as proof of payment.',
        ],
        [
            'type' => 'ul',
            'items' => [
                'Razorpay checkout, webhooks, and signature checks before a plan or invoice changes',
                'Twilio, FCM, and Pusher for messaging, push, and presence',
                'OpenAI and Anthropic Claude for product AI features that still need stored results',
                'Auth flows with Session, Sanctum, JWT, OTP, and 2FA patterns around the paid product',
            ],
        ],
        [
            'type' => 'h2',
            'text' => 'Messaging integrations have their own failure modes',
        ],
        [
            'type' => 'p',
            'text' => 'TalkNest is a real-time messaging SaaS. Delivery, typing indicators, read receipts, and online status run through Laravel Echo and Pusher. That is not a payment, but it is the same class of work. Presence that lies is a product bug. A message marked delivered when the socket never confirmed it is a product bug. I keep the integration close to the domain event instead of sprinkling provider calls through controllers.',
        ],
        [
            'type' => 'p',
            'text' => 'Twilio and FCM show up when a SaaS product has to reach a person who is not staring at the app. OTP is the obvious case. The less obvious case is a booking or operations alert that must not fire twice because a job retried. I log the provider id, the local record, and the outcome. If support asks what happened, the answer should not be a shrug.',
        ],
        [
            'type' => 'h2',
            'text' => 'AI features still need a backend contract',
        ],
        [
            'type' => 'p',
            'text' => 'TraceSync AI uses OpenAI and Anthropic Claude to analyse errors and suggest fixes. The model is useful only after the event is stored, scoped to a project, and queued. I do not let a model response become the source of truth for tenancy, billing, or whether an error exists. The integration writes a result. The product decides what the user is allowed to see.',
        ],
        [
            'type' => 'p',
            'text' => 'The same caution applies to keys. Provider secrets stay in environment config. They do not belong in a frontend bundle, a log line, or a git commit. A public portfolio site is a bad place to get casual about that, and a client product is worse.',
        ],
        [
            'type' => 'h2',
            'text' => 'Auth sits next to money and messages',
        ],
        [
            'type' => 'p',
            'parts' => [
                ['text' => 'A paid feature is only as safe as the session that opens it. I work with Session, Sanctum, and JWT, plus OTP and 2FA patterns when the product needs them. The package libinkk/oneauth exists because API-first auth kept getting rebuilt. Payments and integrations inherit that work. If the caller is not who the token says, the webhook check does not save you. Related notes on '],
                ['text' => 'Laravel product backends', 'path' => '/blog/laravel-product-backends'],
                ['text' => ' cover the rest of that product layer.'],
            ],
        ],
        [
            'type' => 'h2',
            'text' => 'What I need before wiring a provider',
        ],
        [
            'type' => 'p',
            'text' => 'I want the provider, the local record it should change, and the failure the operator currently cannot explain. A plan that stays unpaid after a successful charge. An SMS that never arrives. A push that fires for the wrong tenant. Employers hiring for backend ownership and freelance clients in Australia and Europe usually arrive with one of those sentences. That is enough to start.',
        ],
        [
            'type' => 'p',
            'parts' => [
                ['text' => 'If the product is closer to banking operations than to a chat plan, read the notes on '],
                ['text' => 'financial services software', 'path' => '/blog/financial-services-software'],
                ['text' => '. The Razorpay work is related. The reporting and SQL pressure are heavier.'],
            ],
        ],
    ],
];
