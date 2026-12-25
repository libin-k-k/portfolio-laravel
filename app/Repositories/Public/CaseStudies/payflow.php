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
    'seo_description' => 'PayFlow payment gateway architecture from Libin K K. Laravel owns the ledger. Go handles routing, webhooks, and risk. Diagrams, schema, and API samples sit on the page.',
    'primary_phrase' => 'PayFlow payment gateway architecture',
    'toc' => [
        ['id' => 'problem', 'label' => 'Problem'],
        ['id' => 'stack', 'label' => 'Stack choice'],
        ['id' => 'architecture', 'label' => 'Architecture'],
        ['id' => 'diagram', 'label' => 'Service diagram'],
        ['id' => 'plan', 'label' => 'System plan'],
        ['id' => 'schema', 'label' => 'Ledger schema'],
        ['id' => 'api', 'label' => 'API contracts'],
        ['id' => 'cycle', 'label' => 'Working cycle'],
        ['id' => 'failures', 'label' => 'Failure scenarios'],
        ['id' => 'security', 'label' => 'Security'],
        ['id' => 'testing', 'label' => 'Testing'],
        ['id' => 'performance', 'label' => 'Performance'],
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
    'architecture_diagram' => [
        'caption' => 'PayFlow system architecture diagram: React panels and merchant backends call Laravel. Laravel is the only writer of MySQL financial tables. Go services handle risk, provider routing, and webhook delivery. Simulated providers sit outside the platform.',
        'layers' => [
            [
                'label' => 'Clients',
                'arrow' => 'HTTPS to Laravel /api/v1 only',
                'nodes' => [
                    ['label' => 'Merchant panel', 'detail' => 'React 19 on port 5173. Cookie session. No secret API key in the bundle.'],
                    ['label' => 'Control panel', 'detail' => 'React 19 on port 5174. Operator screens for merchants, breakers, and dead letters.'],
                    ['label' => 'Merchant backend', 'detail' => 'Server-side caller. Passport Bearer token. Idempotency-Key on payment create.'],
                ],
            ],
            [
                'label' => 'Financial core',
                'core' => true,
                'arrow' => 'Authenticated internal HTTP after the MySQL write is safe',
                'nodes' => [
                    ['label' => 'Laravel core', 'detail' => 'Port 8000. Auth, tenancy, orders, payments, refunds, ledger, settlements, outbox.', 'core' => true],
                    ['label' => 'MySQL 8.4', 'detail' => 'Financial source of truth. Integer minor units. Unique idempotency and settlement keys.'],
                    ['label' => 'Redis 7', 'detail' => 'Cache, rate limits, webhook retry state, risk velocity windows. Not the ledger.'],
                ],
            ],
            [
                'label' => 'Processing plane',
                'arrow' => 'Outbound calls leave PayFlow. Go never writes a financial table.',
                'nodes' => [
                    ['label' => 'Risk engine', 'detail' => 'Go, port 8083. Velocity, duplicate fingerprint, explainable 0-100 score.'],
                    ['label' => 'Payment orchestrator', 'detail' => 'Go, port 8081. Routing, circuit breaker, timeout, status inquiry.'],
                    ['label' => 'Webhook engine', 'detail' => 'Go, port 8082. HMAC-SHA256, retry with backoff, duplicate event_id, dead letter.'],
                ],
            ],
            [
                'label' => 'Outside PayFlow',
                'arrow' => 'Metrics stay beside the money path. They do not become a second ledger.',
                'nodes' => [
                    ['label' => 'Simulated providers', 'detail' => 'UPI, card, net banking, and wallet adapters. No live acquiring. No real card data.'],
                    ['label' => 'Merchant webhook URL', 'detail' => 'Receives the signed event. Duplicate deliveries must be ignored by the merchant.'],
                ],
            ],
            [
                'label' => 'Observability',
                'nodes' => [
                    ['label' => 'Prometheus', 'detail' => 'Port 9090. Scrapes Go /metrics when METRICS_TOKEN is present.'],
                    ['label' => 'Grafana', 'detail' => 'Port 3000. Reads those series. Payment state still lives in MySQL.'],
                ],
            ],
        ],
        'boundary' => 'Only Laravel reads or writes merchants, orders, payments, refunds, ledger entries, settlements, and the outbox.',
    ],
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
                'detail' => 'The merchant backend posts /api/v1/merchant/payments with a Passport token and an Idempotency-Key.',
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
    'diagram_heading' => 'PayFlow service interaction diagram',
    'diagram_intro' => 'The working cycle shows one payment. This map shows who is allowed to talk to whom. Zoom in if a node is tight on a phone. Laravel stays in the middle because it is the only process that may write a financial row.',
    'service_map' => [
        'caption' => 'PayFlow service diagram: merchant and control panels call Laravel. Laravel calls the risk engine, the payment orchestrator, and the webhook engine. MySQL holds the ledger. Redis holds cache, rate limits, and short-lived processing state.',
        'bands' => [
            [
                'label' => 'Clients',
                'arrow' => 'HTTPS to Laravel only',
                'nodes' => [
                    ['label' => 'Merchant panel', 'detail' => 'React 19. Session cookie plus X-PayFlow-Panel: 1. No secret API key in the bundle.'],
                    ['label' => 'Control panel', 'detail' => 'React 19. Operator screens for merchants, breakers, dead letters, and audit logs.'],
                    ['label' => 'Merchant backend', 'detail' => 'Server-side caller. Passport Bearer token. Idempotency-Key on payment create.'],
                ],
            ],
            [
                'label' => 'Financial core',
                'arrow' => 'Authenticated internal HTTP after the MySQL write is safe',
                'nodes' => [
                    ['label' => 'Laravel core', 'detail' => 'Port 8000. Auth, tenancy, orders, payments, refunds, ledger, settlements, outbox.', 'core' => true],
                    ['label' => 'MySQL 8.4', 'detail' => 'Financial source of truth. Integer minor units. Unique idempotency and settlement keys.'],
                    ['label' => 'Redis 7', 'detail' => 'Cache, rate limits, webhook retry state, risk velocity windows. Not the ledger.'],
                ],
            ],
            [
                'label' => 'Processing plane',
                'arrow' => 'Simulated providers and merchant webhook URLs sit outside PayFlow',
                'nodes' => [
                    ['label' => 'Risk engine', 'detail' => 'Go, port 8083. Velocity, duplicate fingerprint, explainable 0-100 score.'],
                    ['label' => 'Payment orchestrator', 'detail' => 'Go, port 8081. Routing, circuit breaker, timeout, status inquiry.'],
                    ['label' => 'Webhook engine', 'detail' => 'Go, port 8082. HMAC-SHA256, retry with backoff, duplicate event_id, dead letter.'],
                ],
            ],
        ],
        'calls' => [
            ['from' => 'Merchant panel', 'to' => 'Laravel core', 'detail' => 'Login sets the httpOnly payflow_access_token cookie. Later calls send that cookie and X-PayFlow-Panel: 1.'],
            ['from' => 'Merchant backend', 'to' => 'Laravel core', 'detail' => 'Authorization: Bearer token. merchant_id comes from the credential, not from the JSON body.'],
            ['from' => 'Laravel core', 'to' => 'Risk engine', 'detail' => 'Score the attempt before the orchestrator is asked to charge. The engine does not write payments.'],
            ['from' => 'Laravel core', 'to' => 'Payment orchestrator', 'detail' => 'Process or inquire. A timeout returns UNKNOWN. Laravel does not mark that payment FAILED.'],
            ['from' => 'Laravel core', 'to' => 'Webhook engine', 'detail' => 'Register the merchant endpoint, then dispatch endpoint_id. The caller does not choose the URL or the secret.'],
            ['from' => 'Webhook engine', 'to' => 'Merchant URL', 'detail' => 'Signed POST. Duplicate event_id is treated as already processed. Failures retry, then dead-letter.'],
        ],
    ],
    'schema_heading' => 'PayFlow ledger schema and ER diagram',
    'schema_intro' => 'MySQL 8.4 is the financial source of truth. Amounts are integer minor units. A ledger entry is never updated after it is posted. Corrections write a new balanced journal.',
    'er_diagram' => [
        'caption' => 'PayFlow ER diagram for the payment path: a merchant owns orders and payments. A payment can have refunds, ledger postings, settlement items, and outbox events.',
        'entities' => [
            ['name' => 'merchants', 'detail' => 'Tenant root', 'fields' => ['id', 'code unique', 'status ACTIVE or SUSPENDED', 'currency CHAR(3)']],
            ['name' => 'orders', 'detail' => 'Merchant checkout record', 'fields' => ['merchant_id', 'merchant_order_id', 'amount_minor', 'status']],
            ['name' => 'payments', 'detail' => 'Charge attempt', 'fields' => ['merchant_id', 'order_id', 'amount_minor', 'fee_minor', 'status', 'provider_reference']],
            ['name' => 'idempotency_keys', 'detail' => 'Retry lock', 'fields' => ['merchant_id + idempotency_key unique', 'request_hash', 'response_body']],
            ['name' => 'ledger_accounts', 'detail' => 'Chart of accounts', 'fields' => ['scope_key + code + currency unique', 'PROVIDER_CLEARING', 'MERCHANT_PAYABLE', 'PLATFORM_FEE_REVENUE']],
            ['name' => 'ledger_transactions', 'detail' => 'Balanced journal header', 'fields' => ['idempotency_key unique', 'reference_type', 'reference_id']],
            ['name' => 'ledger_entries', 'detail' => 'Immutable lines', 'fields' => ['direction DEBIT or CREDIT', 'amount_minor', 'ledger_account_id']],
            ['name' => 'refunds', 'detail' => 'Partial or full reversal', 'fields' => ['payment_id', 'amount_minor', 'status']],
            ['name' => 'outbox_events', 'detail' => 'Committed domain event', 'fields' => ['aggregate_id', 'event_type', 'status PENDING or PUBLISHED']],
            ['name' => 'settlement_items', 'detail' => 'Payout membership', 'fields' => ['settlement_id', 'payment_id unique']],
        ],
        'relations' => [
            'A merchant has many orders, payments, API keys, and webhook endpoints.',
            'An order has many payments. A payment belongs to one merchant and one order.',
            'idempotency_keys stores the first payment response for (merchant_id, idempotency_key).',
            'A capture writes one ledger_transaction and two or more ledger_entries in the same MySQL transaction.',
            'A refund locks the parent payment, then writes a compensating journal.',
            'settlement_items.payment_id is unique, so one capture cannot be paid out twice.',
            'outbox_events is written with the payment change. The webhook engine delivers from that row.',
        ],
    ],
    'ledger_heading' => 'Capture posting for 1000000 paise',
    'ledger_intro' => 'This is the capture example from the PayFlow ledger notes. A 10000 INR payment is 1000000 paise. The platform fee is 150 basis points, which is 15000 paise. Debit total equals credit total.',
    'ledger_rows' => [
        ['account' => 'PROVIDER_CLEARING', 'direction' => 'DEBIT', 'amount' => '1000000'],
        ['account' => 'MERCHANT_PAYABLE', 'direction' => 'CREDIT', 'amount' => '985000'],
        ['account' => 'PLATFORM_FEE_REVENUE', 'direction' => 'CREDIT', 'amount' => '15000'],
    ],
    'api_heading' => 'PayFlow API contracts with a sample payment',
    'api_intro' => 'Every Laravel response uses the same envelope: success, data or error, and meta.request_id. The sample below follows the payment create test. Placeholder ids stand in for generated ULIDs. No password or live token is shown.',
    'api_samples' => [
        [
            'label' => 'Create payment request',
            'language' => 'http',
            'code' => "POST /api/v1/merchant/payments\nAuthorization: Bearer <passport-token>\nIdempotency-Key: idem-pay-001\nContent-Type: application/json\n\n{\n  \"order_id\": \"ord_01example\",\n  \"payment_method\": \"UPI\",\n  \"provider_name\": \"razorpay_sim\"\n}",
        ],
        [
            'label' => 'Create payment response, 201',
            'language' => 'json',
            'code' => "{\n  \"success\": true,\n  \"data\": {\n    \"id\": \"pay_01example\",\n    \"payment_reference\": \"pf_pay_example\",\n    \"order_id\": \"ord_01example\",\n    \"merchant_order_id\": \"ORD-IDEM-001\",\n    \"amount_minor\": 100000,\n    \"fee_minor\": 0,\n    \"currency\": \"INR\",\n    \"status\": \"CREATED\",\n    \"payment_method\": \"UPI\",\n    \"provider_name\": \"razorpay_sim\",\n    \"provider_reference\": null,\n    \"captured_at\": null\n  },\n  \"meta\": {\n    \"request_id\": \"req_01example\"\n  }\n}",
        ],
        [
            'label' => 'Same key, different payload, 409',
            'language' => 'json',
            'code' => "{\n  \"success\": false,\n  \"error\": {\n    \"code\": \"IDEMPOTENCY_CONFLICT\",\n    \"message\": \"Idempotency-Key was already used with a different request payload.\"\n  },\n  \"meta\": {\n    \"request_id\": \"req_01example\"\n  }\n}",
        ],
    ],
    'api_notes' => [
        'Missing Idempotency-Key returns 400 IDEMPOTENCY_KEY_REQUIRED.',
        'An identical replay returns the first payment and sets X-Idempotency-Replayed: true. Payment count does not increase.',
        'A reused key with a changed payment_method returns 409 IDEMPOTENCY_CONFLICT.',
        'CREATED cannot jump to CAPTURED. The state machine rejects that skip with 422 INVALID_PAYMENT_TRANSITION.',
    ],
    'failures_heading' => 'PayFlow timeout, retry, and duplicate event flows',
    'failures_intro' => 'These three sequences are the ones I care about in a payment system. Each one has a test or a documented recovery rule in the PayFlow repo.',
    'failure_flows' => [
        [
            'caption' => 'Provider timeout: PROCESSING moves to UNKNOWN, then inquiry recovers CAPTURED. The payment is not marked FAILED.',
            'steps' => [
                ['actor' => 'Laravel core', 'detail' => 'Moves the payment from CREATED to PROCESSING and stores provider_reference prov_ref_1001.'],
                ['actor' => 'Payment orchestrator', 'detail' => 'The simulated provider call exceeds the timeout. The orchestrator returns UNKNOWN, not FAILED.'],
                ['actor' => 'Laravel core', 'detail' => 'Writes UNKNOWN with reason Provider request timed out. Ledger capture is not posted yet.'],
                ['actor' => 'Laravel core', 'detail' => 'Starts status inquiry with the original provider_reference.'],
                ['actor' => 'Laravel core', 'detail' => 'Inquiry confirms capture. Status becomes CAPTURED. captured_at is set. A later FAILED transition is rejected.'],
            ],
        ],
        [
            'caption' => 'Client retry: the same Idempotency-Key returns the first payment. A changed payload is a conflict.',
            'steps' => [
                ['actor' => 'Merchant backend', 'detail' => 'POST /api/v1/merchant/payments with Idempotency-Key idem-pay-001 and UPI.'],
                ['actor' => 'Laravel core', 'detail' => 'Creates the payment in CREATED and stores the response against the key.'],
                ['actor' => 'Merchant backend', 'detail' => 'The connection drops. The same body is sent again with the same key.'],
                ['actor' => 'Laravel core', 'detail' => 'Returns the original payment id and X-Idempotency-Replayed: true. No second row is inserted.'],
                ['actor' => 'Merchant backend', 'detail' => 'A later call reuses idem-pay-001 with CARD.'],
                ['actor' => 'Laravel core', 'detail' => 'Returns 409 IDEMPOTENCY_CONFLICT. The first payment stays unchanged.'],
            ],
        ],
        [
            'caption' => 'Duplicate webhook event: the engine claims event_id once. A second delivery is treated as already processed.',
            'steps' => [
                ['actor' => 'Laravel core', 'detail' => 'Commits the payment change and the outbox event in one MySQL transaction.'],
                ['actor' => 'Webhook engine', 'detail' => 'Claims event_id, signs timestamp and body with HMAC-SHA256, and POSTs the merchant URL.'],
                ['actor' => 'Merchant URL', 'detail' => 'The first delivery times out or the worker restarts before the ack is stored.'],
                ['actor' => 'Webhook engine', 'detail' => 'Retries with exponential backoff and jitter. A second claim of the same event_id is refused.'],
                ['actor' => 'Webhook engine', 'detail' => 'If the retry budget is spent, the event moves to the dead-letter queue. An operator can replay it from the control panel.'],
            ],
        ],
    ],
    'security_heading' => 'PayFlow authentication and tenant isolation flow',
    'security_intro' => 'A merchant user never sends merchant_id as proof of tenancy. Laravel derives the tenant from the Passport token or the panel cookie, then filters every read and write.',
    'security_flow' => [
        'caption' => 'Authentication and tenant isolation: credentials identify the merchant. A cross-tenant payment id returns 404.',
        'steps' => [
            ['actor' => 'Merchant panel', 'detail' => 'POST /api/v1/auth/login. On success Laravel issues a Passport token and sets the httpOnly payflow_access_token cookie.'],
            ['actor' => 'Merchant panel', 'detail' => 'Later API calls send the cookie and X-PayFlow-Panel: 1. A cross-site form cannot reuse the cookie without that header.'],
            ['actor' => 'Merchant backend', 'detail' => 'Server calls send Authorization: Bearer <passport-token>. Login is limited to 5 attempts per minute per email and IP.'],
            ['actor' => 'Laravel core', 'detail' => 'merchant.context loads the linked merchant from the database and sets authenticated_merchant_id. A body field named merchant_id is ignored.'],
            ['actor' => 'Laravel core', 'detail' => 'Payment and order queries filter by that merchant id. Acme reading Nova\'s payment id gets 404, not the row.'],
            ['actor' => 'Laravel core', 'detail' => 'Creating a payment against another merchant\'s order returns 404 ORDER_NOT_FOUND. Logout revokes the Passport token.'],
        ],
    ],
    'security_notes' => [
        'API keys store only a prefix and a SHA-256 hash. The plaintext secret is returned once at creation.',
        'Webhook signing secrets are not listed back to the merchant panel after the first create or rotate.',
        'Users linked to a SUSPENDED merchant receive 403 MERCHANT_SUSPENDED on login.',
        'PayFlow does not store real card credentials or CVV.',
    ],
    'testing_heading' => 'PayFlow test counts and CI status',
    'testing_intro' => 'These counts come from the suites on commit d466b2c. I ran them locally on 26 December 2026. GitHub Actions PayFlow CI run 27 on that same commit finished successfully.',
    'testing_rows' => [
        ['suite' => 'Laravel PHPUnit', 'result' => '84 tests, 523 assertions, all passed'],
        ['suite' => 'payment-orchestrator', 'result' => '20 tests, all passed'],
        ['suite' => 'webhook-engine', 'result' => '43 tests, all passed'],
        ['suite' => 'risk-engine', 'result' => '17 tests, all passed'],
        ['suite' => 'GitHub Actions', 'result' => 'PayFlow CI #27, commit d466b2c, success'],
    ],
    'testing_notes' => [
        'Laravel CI sets coverage: none, and this machine has no Xdebug or PCOV, so this page does not publish a Laravel coverage percent.',
        'A local go test -coverpkg=./... run on the same day measured statement coverage at 74.2% for the orchestrator, 73.2% for the webhook engine, and 48.0% for the risk engine. Those figures are local measurements, not a published CI artifact.',
        'CI also runs Laravel Pint, gofmt, go vet, go test -race, React lint and production builds, and Docker image builds.',
        'Neither React panel has a component test runner yet.',
    ],
    'testing_ci_url' => 'https://github.com/libin-k-k/PayFlow/actions/runs/51835858068',
    'performance_heading' => 'PayFlow performance notes without invented numbers',
    'performance_intro' => 'The repo includes a k6 smoke script at tests/load/k6-payments-smoke.js. I have not published a measured throughput or latency run for this case study, so this page does not list requests per second or p95 timings as achieved results.',
    'performance_notes' => [
        'The script targets Laravel health, risk evaluate, and orchestrator process. Default load is 10 virtual users for 30 seconds.',
        'The thresholds in that file are goals: read p95 under 200 ms, write p95 under 400 ms, and failed requests under 1%. A threshold is not a measurement.',
        'Until a named benchmark run is recorded, the honest statement is that PayFlow has a load script and no published latency result.',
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
