<?php

return [
    'slug' => 'nestjs-services-and-jobs',
    'topic' => 'NestJS',
    'heading' => 'NestJS services and jobs when Laravel should not do everything',
    'excerpt' => 'NestJS services and jobs earn their place when ingestion, retries, or a TypeScript worker need a boundary. The Laravel app can stay the control plane.',
    'published_at' => '2026-12-19',
    'updated_at' => '2026-12-19',
    'seo_title' => 'NestJS Services and Jobs | Libin K K',
    'seo_description' => 'Libin K K builds NestJS services and jobs beside Laravel products, with Redis, BullMQ, clear worker contracts, and Docker-friendly service layouts.',
    'primary_phrase' => 'NestJS services and jobs',
    'service_label' => 'NestJS services and jobs',
    'service_url' => '/services/nestjs',
    'related_slugs' => [
        'laravel-product-backends',
        'laravel-architecture-foundations',
        'multi-tenant-saas',
    ],
    'body' => [
        [
            'type' => 'p',
            'text' => 'NestJS services and jobs are the second stack I offer, not a replacement for Laravel. I reach for NestJS when a product needs async ingestion, a queue worker, or a TypeScript runtime that should not live inside the PHP request cycle. The control plane can still be Laravel. The worker can be NestJS. The contract between them has to be written down.',
        ],
        [
            'type' => 'p',
            'text' => 'TraceSync AI is the public example. Laravel owns tenants, auth, projects, API keys, permissions, and subscriptions. NestJS owns event ingestion, with Redis and BullMQ for async processing. OpenAI and Anthropic Claude sit on the analysis side after the event is stored. That split is the point. Each runtime does the work it is good at.',
        ],
        [
            'type' => 'h2',
            'text' => 'When a NestJS service is the honest split',
        ],
        [
            'type' => 'p',
            'text' => 'I do not add NestJS because a diagram looks more senior. I add it when the Laravel app is being asked to swallow a burst of events, retry a flaky downstream call, or run work that should survive a web request timeout. If a queue in Laravel already fits, I keep it in Laravel. The stack follows the load, not a preference for more repositories.',
        ],
        [
            'type' => 'ul',
            'items' => [
                'Redis and BullMQ job pipelines with retries that do not double-write the same event',
                'Event ingestion services that accept a payload, validate it, and hand work to a worker',
                'Docker-friendly service layouts so the worker can run beside the API',
                'Clear contracts between the Laravel control plane and the NestJS worker',
            ],
        ],
        [
            'type' => 'h2',
            'text' => 'The control plane still needs an owner',
        ],
        [
            'type' => 'p',
            'parts' => [
                ['text' => 'A NestJS worker without a control plane becomes a pile of jobs nobody can explain. Tenants, billing, API keys, and who is allowed to see an error still belong in the product backend. That is why these notes sit next to '],
                ['text' => 'Laravel product backends', 'path' => '/blog/laravel-product-backends'],
                ['text' => '. I want one place that knows the organization, the project, and the subscription. The worker should not invent a second source of truth.'],
            ],
        ],
        [
            'type' => 'p',
            'text' => 'In TraceSync AI, an API key identifies the project that sent the error. The Laravel side issues and scopes that key. The NestJS side accepts the event and queues the processing. If those two sides disagree about the project, the dashboard lies. I would rather spend time on that contract than on a clever folder structure.',
        ],
        [
            'type' => 'h2',
            'text' => 'Jobs need idempotency more than they need speed slogans',
        ],
        [
            'type' => 'p',
            'text' => 'BullMQ will retry. Redis will deliver. Networks will fail in the middle of a write. A job that is not safe to run twice will eventually run twice. I design the worker so a repeated event updates the same record or is ignored with a reason, instead of creating a second error row that the customer has to clean up.',
        ],
        [
            'type' => 'p',
            'text' => 'The same rule applies to analysis jobs that call OpenAI or Claude. The model call can fail. The queue can stall. The product still needs a stored event, a status the UI can show, and a way to try again without charging the wrong tenant or attaching the answer to the wrong project.',
        ],
        [
            'type' => 'h2',
            'text' => 'Docker is a layout, not a personality',
        ],
        [
            'type' => 'p',
            'text' => 'I keep the NestJS service layout boring enough to run in Docker next to MySQL, Redis, and the Laravel app. Environment values stay out of the image. Health checks tell the truth. Logs carry a request or job id so a failed ingest can be followed from the API to the worker. That is ordinary operations work. It is also the work that decides whether a multi-service product is maintainable.',
        ],
        [
            'type' => 'h2',
            'text' => 'Laravel remains the lead offer',
        ],
        [
            'type' => 'p',
            'text' => 'Employers looking for a senior backend engineer should still read this as Laravel-first work with NestJS where the architecture needs it. Freelance clients in Australia and Europe get the same split. If your product is a booking flow, a SaaS admin, or a payment workflow, Laravel is usually the right home. If you also need ingestion or a worker fleet, I can draw that boundary and build it.',
        ],
        [
            'type' => 'p',
            'parts' => [
                ['text' => 'Package and module structure on the Laravel side still matters when a second service appears. The notes on '],
                ['text' => 'Laravel architecture foundations', 'path' => '/blog/laravel-architecture-foundations'],
                ['text' => ' cover RBAC, modular apps, and API shape. A clean control plane makes the NestJS worker easier to trust.'],
            ],
        ],
        [
            'type' => 'h2',
            'text' => 'A useful brief for NestJS work',
        ],
        [
            'type' => 'p',
            'text' => 'Tell me what currently arrives faster than the Laravel request can handle. Tell me which system owns tenants and billing. Tell me whether failed jobs are visible to an operator or only to a log file. I work remote from Kochi in English. The first useful conversation is the boundary, not the framework list.',
        ],
    ],
];
