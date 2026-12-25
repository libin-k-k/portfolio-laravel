<?php

return [
    'slug' => 'payflow',
    'path' => '/work/payflow',
    'name' => 'PayFlow',
    'topic' => 'Payment orchestration simulation',
    'level' => 'Personal build',
    'heading' => 'PayFlow payment gateway architecture case study',
    'excerpt' => 'PayFlow payment gateway architecture is the personal simulation I built to keep ledger writes in Laravel and MySQL, while Go handles provider routing, webhook retries, and risk scoring. The providers are simulated. No real money moves.',
    'stack' => 'Laravel 13, Go 1.27, React 19, MySQL 8.4, Redis 7',
    'source_url' => 'https://github.com/libin-k-k/PayFlow',
    'updated_at' => '2026-12-26',
    'seo_title' => 'PayFlow Payment Gateway Architecture | Libin K K',
    'seo_description' => 'PayFlow payment gateway architecture from Libin K K. Laravel owns the ledger. Go handles routing, webhooks, and risk. See the stack choice and the payment cycle.',
    'primary_phrase' => 'PayFlow payment gateway architecture',
    'toc' => [
        ['id' => 'problem', 'label' => 'Problem'],
        ['id' => 'stack', 'label' => 'Stack choice'],
        ['id' => 'architecture', 'label' => 'Architecture'],
        ['id' => 'plan', 'label' => 'System plan'],
        ['id' => 'cycle', 'label' => 'Working cycle'],
        ['id' => 'work', 'label' => 'How it works'],
    ],
    'problem_heading' => 'The payment problem PayFlow had to hold',
    'problem_intro' => 'Most payment bugs are not syntax errors. They show up when a client retries, a provider times out, or a webhook is delivered twice. I built PayFlow to model those boundaries with simulated providers, a double-entry ledger, and a split between financial writes and network work.',
    'problems' => [
        [
            'title' => 'A retry must not charge twice',
            'copy' => 'A merchant backend can send the same create-payment request after a dropped connection. PayFlow stores an Idempotency-Key with a payload hash, so the second call returns the first payment instead of opening a new one.',
        ],
        [
            'title' => 'A timeout is not a failed payment',
            'copy' => 'If the simulated provider does not answer in time, the payment moves to UNKNOWN. Laravel then asks the orchestrator for a status inquiry. Marking that payment FAILED would be a guess.',
        ],
        [
            'title' => 'Money stays in integer minor units',
            'copy' => 'Amounts are stored as integers. One hundred rupees and fifty paise is 10050. Floating point never touches a ledger row, a refund, or a settlement item.',
        ],
        [
            'title' => 'Webhook delivery can fail after the ledger is already correct',
            'copy' => 'The merchant still needs the event. Laravel writes the domain event to an outbox table in the same MySQL transaction as the payment change. The Go webhook engine signs and retries from there.',
        ],
    ],
    'stack_heading' => 'Why I chose this stack for PayFlow',
    'stack_intro' => 'I did not pick Laravel, Go, React, MySQL, and Redis because they look complete on a diagram. Each one owns a job that the others would do worse in this simulation.',
    'stack_choices' => [
        [
            'title' => 'Laravel 13 for the financial core',
            'copy' => 'Merchant onboarding, Passport tokens, RBAC, orders, payments, refunds, ledger, settlements, reconciliation, disputes, and audit logs all need migrations, policies, and a request cycle I already know how to keep strict. Laravel is where those rules live.',
        ],
        [
            'title' => 'Go 1.27 for routing, webhooks, and risk',
            'copy' => 'Provider calls, circuit breakers, HMAC delivery retries, and velocity checks wait on the network. Go keeps those waits off the PHP workers. The payment orchestrator, webhook engine, and risk engine are separate processes with their own ports.',
        ],
        [
            'title' => 'MySQL 8.4 as the financial source of truth',
            'copy' => 'Payments, refunds, idempotency records, and ledger balances live in MySQL. Unique constraints stop a second settlement of the same payment. Redis is not allowed to become the ledger.',
        ],
        [
            'title' => 'Redis 7 for cache, rate limits, and short-lived processing state',
            'copy' => 'Redis holds cache entries, rate-limit counters, webhook retry state, and risk velocity windows. If Redis restarts, the payment row in MySQL is still the record that matters.',
        ],
        [
            'title' => 'React 19 for the merchant panel and the control panel',
            'copy' => 'Merchants need payments, refunds, settlements, and webhook endpoints. Operators need merchant status, circuit breakers, dead-letter webhooks, and audit logs. Both panels call the Laravel API. Neither panel holds a secret API key.',
        ],
    ],
    'architecture_heading' => 'Why PayFlow uses this system architecture',
    'architecture_intro' => 'PayFlow has two workloads. One is transactional: a payment row, a ledger posting, a refund lock. The other is concurrent: a provider timeout, a webhook retry, a risk score. Putting both in one PHP process makes a slow provider compete with the API that records the money.',
    'architecture_reasons' => [
        [
            'title' => 'Laravel owns every financial table',
            'copy' => 'Only the Laravel core reads or writes merchants, orders, payments, refunds, ledger entries, settlements, and the outbox. A Go service that wrote those tables directly could skip the payment state machine.',
        ],
        [
            'title' => 'Go talks to Laravel through authenticated internal APIs',
            'copy' => 'The orchestrator processes and inquires. The risk engine scores before authorization. The webhook engine receives outbox events. Each call carries service credentials. None of those services open a MySQL connection to the financial schema.',
        ],
        [
            'title' => 'Database transactions stay short',
            'copy' => 'Laravel does not hold a MySQL lock while it waits on Go or on a simulated provider. The payment row is written, the lock is released, then the network call happens. A timeout after that point becomes UNKNOWN, not a rolled-back guess.',
        ],
        [
            'title' => 'The outbox keeps webhook delivery behind a committed payment',
            'copy' => 'If the payment commit succeeds and the webhook HTTP call fails, the event is still in MySQL. The webhook engine can retry with HMAC-SHA256, backoff, and a dead-letter queue. The merchant is not asked to trust an in-memory queue.',
        ],
    ],
    'rejected_heading' => 'Architectures I did not use',
    'rejected_intro' => 'I considered three simpler shapes. Each one made either the ledger or the network path harder to keep honest.',
    'rejected' => [
        [
            'title' => 'A single Laravel monolith',
            'copy' => 'One app is easier to run. Slow provider calls and webhook retries would still sit on the same PHP workers that accept merchant API traffic. I wanted those waits isolated.',
        ],
        [
            'title' => 'All-Go microservices',
            'copy' => 'Go is a good fit for the processing plane. Ledger rules, schema migrations, OAuth tokens, and RBAC were faster and safer for me to evolve in Laravel.',
        ],
        [
            'title' => 'A shared MySQL database across every service',
            'copy' => 'Direct writes from Go would couple schema changes across languages and let a processing service skip Laravel invariants. The internal API is extra work. It is also the boundary.',
        ],
    ],
    'plan_heading' => 'PayFlow system architecture plan',
    'plan_intro' => 'This is the plan I used while building the simulation. Each step names an owner. If a later change needed a new table or a new retry, I checked this list before adding another process.',
    'plan_steps' => [
        [
            'title' => 'Draw the ownership map before writing handlers',
            'copy' => 'Laravel core owns financial tables. The payment orchestrator owns provider selection, routing, timeouts, and circuit breakers. The webhook engine owns HMAC signing, retries, replay, and dead letters. The risk engine owns velocity checks and explainable scores. The React panels own screens, not secrets.',
        ],
        [
            'title' => 'Keep MySQL as the only financial source of truth',
            'copy' => 'Orders, payments, refunds, ledger postings, settlements, reconciliation rows, and idempotency keys are MySQL records. Redis can cache or count. It cannot confirm that a merchant was paid.',
        ],
        [
            'title' => 'Store money as integer minor units',
            'copy' => 'Every amount column is an integer. APIs accept and return those same units. A display layer can format rupees. The ledger never sees a float.',
        ],
        [
            'title' => 'Put the payment state machine in Laravel',
            'copy' => 'A payment moves through created, processing, captured, failed, or unknown. Refunds lock the parent payment before they write. Settlement items have a unique payment id so the same capture cannot be paid out twice.',
        ],
        [
            'title' => 'Call Go only after the financial write is safe',
            'copy' => 'Laravel asks the risk engine for a score, then asks the orchestrator to process. If the provider times out, Laravel records UNKNOWN and starts inquiry. It does not invent a capture.',
        ],
        [
            'title' => 'Record merchant events in the outbox, then let Go deliver them',
            'copy' => 'The outbox row is written with the payment change. Laravel registers the merchant webhook endpoint with the engine. Dispatch sends an endpoint id, not a caller-chosen URL or secret.',
        ],
        [
            'title' => 'Give every service a health path, metrics, and a correlation id',
            'copy' => 'Logs carry request_id, correlation_id, service name, operation, result, and duration. Metrics endpoints require a token. A timeout in one service should still be traceable from the Laravel request that started it.',
        ],
    ],
    'cycle_heading' => 'PayFlow payment working cycle',
    'cycle_intro' => 'Take a merchant backend creating a UPI payment for 10050 paise. The cycle below is the path that request follows. A second click with the same Idempotency-Key returns the same payment.',
    'diagram' => [
        'layout' => 'cycle',
        'caption' => 'PayFlow working cycle: the merchant API hits Laravel, risk scores the attempt, the orchestrator talks to a simulated provider, Laravel posts the ledger, and the webhook engine delivers the signed event.',
        'return_label' => 'A retry with the same Idempotency-Key returns the first payment',
        'steps' => [
            [
                'number' => '01',
                'label' => 'Merchant API',
                'detail' => 'The merchant backend posts /api/v1/payments with an API key and an Idempotency-Key.',
            ],
            [
                'number' => '02',
                'label' => 'Laravel core',
                'detail' => 'Laravel checks the tenant, stores the payment, and keeps the amount as 10050 paise.',
            ],
            [
                'number' => '03',
                'label' => 'Risk engine',
                'detail' => 'Go scores velocity and duplicate fingerprints, then returns an explainable 0-100 result.',
            ],
            [
                'number' => '04',
                'label' => 'Orchestrator',
                'detail' => 'Go picks a simulated provider, applies the circuit breaker, and waits with a timeout.',
            ],
            [
                'number' => '05',
                'label' => 'Ledger',
                'detail' => 'On capture, Laravel writes balanced debit and credit rows in the same MySQL transaction.',
            ],
            [
                'number' => '06',
                'label' => 'Webhook engine',
                'detail' => 'The outbox event is signed and delivered. A failed merchant endpoint is retried, then dead-lettered.',
            ],
        ],
    ],
    'work_heading' => 'How PayFlow works on a real payment request',
    'work_intro' => 'The merchant never talks to Go. The React panels never talk to Go either. Laravel is the public API. The processing services sit behind it.',
    'work_blocks' => [
        [
            'type' => 'p',
            'text' => 'A merchant user signs in on the merchant panel. The panel stores a session cookie and calls Laravel. Creating a payment from that screen, or from the merchant backend, lands on the same Laravel payment module. The module derives merchant identity from the credential. It does not trust a merchant_id sent by the browser.',
        ],
        [
            'type' => 'p',
            'text' => 'Laravel first looks up the Idempotency-Key. If that key already exists for this merchant and the payload hash matches, the original payment is returned. If the key exists and the payload changed, the request is rejected. A new key opens a payment in created state, still in integer paise.',
        ],
        [
            'type' => 'p',
            'text' => 'Before the orchestrator is asked to charge, Laravel asks the risk engine. The engine looks at amount, recent attempts from the same IP, and a duplicate fingerprint. The score is stored with the reasons. A high score can block the attempt. A low score lets processing continue. The engine does not write the payment row.',
        ],
        [
            'type' => 'p',
            'text' => 'The payment orchestrator chooses a simulated provider for UPI, card, net banking, or wallet. Each provider has a circuit breaker with closed, open, and half-open states. If the provider is slow, the call times out. Laravel then marks the payment UNKNOWN and starts status inquiry. Captured is written only after a provider result, or after inquiry confirms it.',
        ],
        [
            'type' => 'ul',
            'items' => [
                'Capture writes a balanced ledger posting: debit and credit totals match.',
                'A refund locks the parent payment, checks the remaining captured amount, and posts a reversal.',
                'Settlement batches pick captured payments that are not already on a settlement item.',
                'Reconciliation compares provider statements with local payment rows and records mismatches.',
            ],
        ],
        [
            'type' => 'p',
            'text' => 'When the payment state changes, Laravel writes an outbox event in that same transaction. The webhook engine reads the registered endpoint, signs timestamp and body with HMAC-SHA256, and delivers. Duplicate event ids are ignored. Failures retry with backoff. After the retry budget, the event sits in a dead-letter queue that an operator can replay from the control panel.',
        ],
        [
            'type' => 'p',
            'text' => 'The control panel is the operator view of the same Laravel API: merchant status, payments, settlements, reconciliation, disputes, audit logs, circuit breakers, and webhook dead letters. Prometheus scrapes metrics from the Go services when the metrics token is present. Grafana is there to read those series. Neither tool is allowed to become a second ledger.',
        ],
        [
            'type' => 'note',
            'text' => 'PayFlow is a simulation. It uses fake providers. It does not collect, hold, or transfer real money, and it does not store real card credentials.',
        ],
    ],
    'related' => [
        [
            'topic' => 'Selected work',
            'path' => '/work',
            'heading' => 'Laravel and NestJS case studies from backend work',
            'excerpt' => 'TraceSync AI, TalkNest, financial services software, and travel operations sit beside this PayFlow write-up.',
        ],
        [
            'topic' => 'Architecture',
            'path' => '/architecture/modular-monolith',
            'heading' => 'Modular monolith architecture in one Laravel app with clear modules',
            'excerpt' => 'PayFlow keeps the financial core as a modular Laravel monolith, then splits only the processing plane.',
        ],
        [
            'topic' => 'Architecture',
            'path' => '/architecture/microservices',
            'heading' => 'Microservices architecture for booking, payment, notification, and analytics',
            'excerpt' => 'The Go services in PayFlow are the processing side of that split: routing, webhooks, and risk.',
        ],
        [
            'topic' => 'Notes',
            'path' => '/blog/payments-and-integrations',
            'heading' => 'Payments and integrations',
            'excerpt' => 'Razorpay webhooks and signature checks on product work sit next to the simulated provider path in PayFlow.',
        ],
    ],
];
