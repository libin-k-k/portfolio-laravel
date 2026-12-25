<?php

namespace App\Repositories\Public;

class PageRepository
{
    /**
     * @return array<string, mixed>
     */
    public function profile(): array
    {
        return [
            'name' => (string) config('portfolio.name'),
            'headline' => 'Full Stack Engineer | PHP | Laravel | NestJS | React | Vue | Flutter',
            'location' => (string) config('portfolio.location'),
            'email' => (string) config('portfolio.email'),
            'phone' => (string) config('portfolio.phone'),
            'github' => (string) config('portfolio.github'),
            'linkedin' => (string) config('portfolio.linkedin'),
            'summary' => 'Software engineer with 4 years building SaaS apps, REST APIs, web applications, and business systems. Skills include PHP, Laravel, NestJS, React.js, Vue.js, JavaScript, HTML, CSS, Tailwind CSS, AWS, and Docker. Freelance projects also include Flutter mobile apps and are delivered with a separate freelance team.',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function navigation(string $currentPath = '/'): array
    {
        $tutorialPaths = ['/tutorials', '/permission', '/modular', '/api-starter', '/oneauth', '/razorpay-laravel', '/twilio-otp-laravel', '/mysql-query-optimization'];
        $links = [
            ['label' => 'About', 'url' => '/about'],
            ['label' => 'Services', 'url' => '/services'],
            ['label' => 'Industries', 'url' => '/industries'],
            ['label' => 'Work', 'url' => '/work'],
            ['label' => 'Architecture', 'url' => '/architecture'],
            ['label' => 'Blog', 'url' => '/blog'],
            ['label' => 'Tutorials', 'url' => '/tutorials'],
            ['label' => 'Contact', 'url' => '/contact'],
        ];

        return [
            'brand' => 'Libin K K',
            'brand_url' => '/',
            'current_path' => $currentPath,
            'links' => array_map(
                function (array $link) use ($currentPath, $tutorialPaths): array {
                    $link['current'] = $currentPath === $link['url']
                        || ($link['url'] === '/blog' && str_starts_with($currentPath, '/blog'))
                        || ($link['url'] === '/work' && str_starts_with($currentPath, '/work'))
                        || ($link['url'] === '/architecture' && str_starts_with($currentPath, '/architecture'))
                        || ($link['url'] === '/tutorials' && in_array($currentPath, $tutorialPaths, true))
                        || ($link['url'] === '/services' && str_starts_with($currentPath, '/services'))
                        || ($link['url'] === '/industries' && str_starts_with($currentPath, '/industries'));

                    return $link;
                },
                $links,
            ),
            'cta' => ['label' => 'Get in touch', 'url' => '/contact'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function banner(): array
    {
        return [
            'eyebrow' => 'Senior Laravel backend engineer',
            'heading_line_1' => 'Backend systems for products that cannot afford vague ownership',
            'heading_line_2' => '',
            'lead' => 'Libin K K builds backend systems for employers, with 4 years across Laravel, PHP, NestJS, SaaS, and booking software. Freelance projects cover web applications, websites, and Flutter mobile apps across technology stacks, delivered with a separate freelance team in an agency-style workflow.',
            'primary' => ['label' => 'Review selected work', 'url' => '/#work'],
            'secondary' => ['label' => 'Discuss a project', 'url' => '/contact'],
            'visual' => [
                'label' => 'Human judgment meeting engineered systems',
                'robot' => [
                    'src' => asset('images/hero/robot-hand.png').'?v=6',
                    'width' => 864,
                    'height' => 1152,
                ],
                'human' => [
                    'src' => asset('images/hero/human-hand.png').'?v=8',
                    'width' => 864,
                    'height' => 1152,
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function proof(): array
    {
        return [
            'items' => [
                [
                    'label' => 'Experience',
                    'value' => '4 years',
                    'detail' => 'Web applications, APIs, and production work',
                ],
                [
                    'label' => 'Skills',
                    'value' => 'Web and mobile',
                    'detail' => 'PHP, Laravel, NestJS, React, Vue, Flutter, AWS, Docker',
                ],
                [
                    'label' => 'Focus',
                    'value' => 'SaaS and booking',
                    'detail' => 'Multi-tenant systems, payments, and operations backends',
                ],
                [
                    'label' => 'Engagement',
                    'value' => 'Remote AU and EU',
                    'detail' => 'Based in Kochi, Kerala, India. English delivery',
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function services(): array
    {
        return [
            'id' => 'services',
            'eyebrow' => 'Services',
            'heading' => 'Freelance web, backend, and mobile development',
            'intro' => 'Freelance projects can use Laravel, NestJS, React.js, Vue.js, PHP, JavaScript, or Flutter. A separate freelance team delivers them with an agency-style workflow, and other technology stacks can be discussed from the brief.',
            'items' => [
                [
                    'number' => '01',
                    'title' => 'Laravel product backends',
                    'summary' => 'Feature delivery for SaaS and operations products on Laravel, from domain rules to admin workflows.',
                    'points' => [
                        'Multi-tenant data isolation and permission models',
                        'REST APIs for web and mobile clients',
                        'MySQL schema design, indexing, and query cleanup',
                        'Production debugging that starts at the root cause',
                    ],
                    'blog_path' => '/blog/laravel-product-backends',
                    'blog_label' => 'Read the Laravel product backend notes',
                    'page_path' => '/services/laravel',
                    'page_label' => 'Laravel backend development',
                ],
                [
                    'number' => '02',
                    'title' => 'NestJS services and jobs',
                    'summary' => 'Service boundaries when a Laravel app needs async ingestion, queues, or a separate TypeScript runtime.',
                    'points' => [
                        'Redis and BullMQ job pipelines',
                        'Event ingestion and processing services',
                        'Docker-friendly service layouts',
                        'Clear contracts between control plane and workers',
                    ],
                    'blog_path' => '/blog/nestjs-services-and-jobs',
                    'blog_label' => 'Read the NestJS services notes',
                    'page_path' => '/services/nestjs',
                    'page_label' => 'NestJS backend development',
                ],
                [
                    'number' => '03',
                    'title' => 'Full stack web development',
                    'summary' => 'Websites, web applications, and admin panels built across the frontend and backend, using the stack the project needs.',
                    'points' => [
                        'React.js and Vue.js interfaces',
                        'JavaScript, HTML, CSS, and Tailwind CSS',
                        'PHP and Laravel application logic',
                        'Docker and AWS for deployment',
                    ],
                    'page_path' => '/services/full-stack',
                    'page_label' => 'Full stack web development',
                ],
                [
                    'number' => '04',
                    'title' => 'Flutter mobile app development',
                    'summary' => 'Flutter mobile apps for Android and iOS, connected to a new or existing backend API.',
                    'points' => [
                        'Customer and staff mobile applications',
                        'Login, profiles, and role-based screens',
                        'API integration with Laravel, NestJS, or an existing backend',
                        'Web admin panels for managing app data',
                    ],
                    'page_path' => '/services/flutter',
                    'page_label' => 'Flutter mobile app development',
                ],
                [
                    'number' => '05',
                    'title' => 'Payments and integrations',
                    'summary' => 'Third-party systems wired with verification, retries, and audit-friendly logs.',
                    'points' => [
                        'Razorpay checkout, webhooks, and signature checks',
                        'Twilio, FCM, and Pusher for messaging and presence',
                        'OpenAI and Anthropic Claude for product AI features',
                        'Auth flows with Session, Sanctum, JWT, OTP, and 2FA patterns',
                    ],
                    'blog_path' => '/blog/payments-and-integrations',
                    'blog_label' => 'Read the payments and integrations notes',
                ],
                [
                    'number' => '06',
                    'title' => 'Architecture and package foundations',
                    'summary' => 'Reusable Laravel foundations so new modules do not restart from a blank app every time.',
                    'points' => [
                        'RBAC and ABAC with tenant-scoped decisions',
                        'Modular app structure with auto discovery',
                        'API response shape, filtering, and versioning',
                        'API-first auth packages for Session, Sanctum, and JWT',
                    ],
                    'blog_path' => '/blog/laravel-architecture-foundations',
                    'blog_label' => 'Read the architecture foundation notes',
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function industries(): array
    {
        return [
            'id' => 'industries',
            'eyebrow' => 'Industries',
            'heading' => 'Domains where the backend has to stay honest',
            'intro' => 'I build for operational products where booking rules, tenant boundaries, and payment state cannot be fuzzy.',
            'items' => [
                [
                    'title' => 'DMC, travel, and ticket booking',
                    'summary' => 'Booking workflows, customer operations, and reporting backends for travel products.',
                    'blog_path' => '/blog/travel-booking-software',
                    'blog_label' => 'Read the travel booking notes',
                    'page_path' => '/industries/travel-booking',
                    'page_label' => 'Travel booking software',
                ],
                [
                    'title' => 'Cab booking and mobility',
                    'summary' => 'Current contract work on Laravel booking flows, business rules, and APIs for web and mobile clients.',
                    'blog_path' => '/blog/cab-booking-backend',
                    'blog_label' => 'Read the cab booking notes',
                ],
                [
                    'title' => 'Multi-tenant SaaS',
                    'summary' => 'Shared applications with safe tenancy, RBAC, subscriptions, and API keys across organizations.',
                    'blog_path' => '/blog/multi-tenant-saas',
                    'blog_label' => 'Read the multi-tenant SaaS notes',
                    'page_path' => '/mysql-saas-architecture',
                    'page_label' => 'SaaS and multi-tenant architecture',
                ],
                [
                    'title' => 'Financial services operations',
                    'summary' => 'Payment and banking-related workflows with Razorpay and careful SQL performance work.',
                    'blog_path' => '/blog/financial-services-software',
                    'blog_label' => 'Read the financial services notes',
                ],
                [
                    'title' => 'Hospital and real estate systems',
                    'summary' => 'Admin panels and management backends for operational data, staff flows, and client records.',
                    'blog_path' => '/blog/hospital-real-estate-software',
                    'blog_label' => 'Read the hospital and real estate notes',
                    'page_path' => '/industries/hospital-real-estate',
                    'page_label' => 'Hospital and real estate software',
                ],
                [
                    'title' => 'E-commerce and vendor marketplaces',
                    'summary' => 'Catalog, vendor, and payout-oriented backend modules with clear API boundaries.',
                    'blog_path' => '/blog/ecommerce-vendor-marketplace',
                    'blog_label' => 'Read the marketplace notes',
                    'page_path' => '/industries/ecommerce',
                    'page_label' => 'E-commerce and vendor marketplace',
                ],
                [
                    'title' => 'CRM, ERP, and admin panels',
                    'summary' => 'Management tools for staff workflows, records, permissions, and the reports operators actually use.',
                    'blog_path' => '/blog/crm-erp-admin-panels',
                    'blog_label' => 'Read the CRM and ERP notes',
                    'page_path' => '/industries/crm-erp',
                    'page_label' => 'CRM and ERP development',
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function approach(): array
    {
        return [
            'id' => 'approach',
            'eyebrow' => 'Approach',
            'heading' => 'How a backend engagement runs',
            'intro' => 'No invented process theater. These are the steps I use when a product needs a senior engineer who can own the system.',
            'steps' => [
                [
                    'number' => '01',
                    'title' => 'Problem statement',
                    'copy' => 'You describe the product pressure: booking rules, tenancy, payments, performance, or a missing service boundary.',
                ],
                [
                    'number' => '02',
                    'title' => 'System map',
                    'copy' => 'I map models, APIs, jobs, and integrations, then name the risks that will break production if they stay vague.',
                ],
                [
                    'number' => '03',
                    'title' => 'Build in slices',
                    'copy' => 'Features ship as maintainable backend slices with migrations, endpoints, and the jobs that keep state correct.',
                ],
                [
                    'number' => '04',
                    'title' => 'Harden and hand over',
                    'copy' => 'Query work, webhook verification, permissions, and notes so the next engineer can read the system without archaeology.',
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function engagement(): array
    {
        return [
            'id' => 'engage',
            'eyebrow' => 'Engagement',
            'heading' => 'Two ways to work with Libin K K',
            'intro' => 'Employers hire for senior backend or full stack roles. Freelance clients bring web and mobile projects that a separate freelance team delivers with an agency-style workflow.',
            'paths' => [
                [
                    'title' => 'Employment',
                    'role' => 'Senior Backend Engineer first, Senior Software Full Stack Engineer second',
                    'summary' => 'Remote roles where Laravel depth, MySQL care, and API ownership matter more than slide decks.',
                    'points' => [
                        'SaaS and multi-tenant product teams',
                        'Booking and operations platforms',
                        'NestJS service work when the architecture needs it',
                    ],
                    'cta' => ['label' => 'Talk about a role', 'url' => '/contact?intent=employment'],
                ],
                [
                    'title' => 'Freelance',
                    'role' => 'Australia first, Europe second',
                    'summary' => 'Freelance projects for websites, web applications, backend systems, and Flutter mobile apps, across the technology stack the project needs.',
                    'points' => [
                        'Separate freelance team, with delivery run like an agency',
                        'PHP, Laravel, NestJS, React.js, Vue.js, JavaScript, HTML, CSS, and Tailwind CSS',
                        'Flutter mobile apps, with AWS and Docker where deployment needs them',
                        'Clear written scope before the build starts',
                    ],
                    'cta' => ['label' => 'Start a freelance brief', 'url' => '/contact?intent=freelance'],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function experience(): array
    {
        return [
            'id' => 'experience',
            'eyebrow' => 'Experience',
            'heading' => 'Roles that shaped the backend work',
            'intro' => 'Contract and full-time roles across booking products, multi-tenant SaaS, and business operations software.',
            'roles' => [
                [
                    'title' => 'Software Engineer',
                    'company' => 'Safix',
                    'period' => 'May 2026 - Present',
                    'place' => 'Remote contract for an Italy-based product company',
                    'focus' => 'Cab booking backend',
                    'points' => [
                        'Build and maintain Laravel backends for a cab booking product.',
                        'Ship booking workflows, business rules, and REST APIs for web and mobile clients.',
                        'Turn product requirements into maintainable backend features and fix production issues at the root.',
                    ],
                ],
                [
                    'title' => 'Software Engineer',
                    'company' => 'Nexel Infotech',
                    'period' => 'Jun 2024 - May 2026',
                    'place' => 'Kozhikode, Kerala, India',
                    'focus' => 'Multi-tenant SaaS',
                    'points' => [
                        'Built SaaS products with Laravel, PHP, Vue.js, and MySQL.',
                        'Added multi-tenant features so multiple organizations could share one application safely.',
                        'Designed REST APIs with authentication, RBAC, and third-party integrations including Twilio, FCM, Redis, payments, and AI APIs.',
                        'Tuned MySQL queries and backend workflows for better performance.',
                    ],
                ],
                [
                    'title' => 'Laravel Developer',
                    'company' => 'Savior Soft Solutions',
                    'period' => 'Jan 2023 - May 2024',
                    'place' => 'Kanyakumari, Tamil Nadu, India',
                    'focus' => 'Business operations software',
                    'points' => [
                        'Built Laravel apps for business operations and management workflows.',
                        'Delivered REST APIs for web and mobile clients and integrated external services.',
                        'Owned database design, MySQL query work, reusable backend pieces, and production fixes.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function work(): array
    {
        return [
            'id' => 'work',
            'eyebrow' => 'Selected work',
            'heading' => 'Systems that show how the stack is used',
            'intro' => 'Public builds and company systems across payment orchestration, observability, real-time SaaS, finance, and travel operations.',
            'projects' => [
                [
                    'name' => 'PayFlow',
                    'type' => 'Payment orchestration simulation',
                    'stack' => 'Laravel 13, Go 1.27, React 19, MySQL 8.4, Redis 7',
                    'path' => '/work/payflow',
                    'url' => 'https://github.com/libin-k-k/PayFlow',
                    'summary' => 'Personal payment gateway simulation that keeps the ledger in Laravel and MySQL, and puts routing, webhooks, and risk in Go.',
                    'points' => [
                        'Laravel owns merchants, payments, refunds, ledger postings, settlements, and the transactional outbox.',
                        'Go services handle provider routing, HMAC webhook delivery, and explainable risk scoring.',
                        'Simulated providers only. Timeout moves a payment to UNKNOWN and starts status inquiry.',
                    ],
                ],
                [
                    'name' => 'TraceSync AI',
                    'type' => 'Observability platform',
                    'stack' => 'Laravel, NestJS, React, MySQL, Redis, BullMQ, Socket.IO, Docker',
                    'url' => 'https://github.com/libin-k-k/tracesync-ai',
                    'summary' => 'Multi-service observability platform for collecting and monitoring application errors across projects.',
                    'points' => [
                        'Laravel control plane for tenants, auth, projects, API keys, permissions, and subscriptions.',
                        'NestJS ingestion service with Redis and BullMQ for async event processing.',
                        'OpenAI and Anthropic Claude for error analysis and suggested fixes.',
                    ],
                ],
                [
                    'name' => 'TalkNest',
                    'type' => 'Messaging SaaS',
                    'stack' => 'Laravel 12, Vue 3, Inertia.js, Pusher, MySQL, Razorpay',
                    'url' => 'https://github.com/libin-k-k/TalkNest',
                    'summary' => 'Real-time messaging SaaS with one-to-one chat, voice messages, presence, and plan-based access.',
                    'points' => [
                        'Delivery, typing indicators, read receipts, and online status with Laravel Echo and Pusher.',
                        'Razorpay Free, Pro, and Business plans with webhook and signature verification.',
                        'Auth, email verification, profiles, privacy settings, and a responsive chat UI.',
                    ],
                ],
                [
                    'name' => 'Financial services management software',
                    'type' => 'Company system',
                    'stack' => 'Laravel, PHP, MySQL, Razorpay',
                    'url' => null,
                    'summary' => 'Company project for banking-related workflows and payment operations.',
                    'points' => [
                        'Razorpay for online payments and transaction flows.',
                        'REST API cleanup by cutting unnecessary queries and tightening response work.',
                        'SQL gains through restructuring, indexing, and careful data retrieval.',
                    ],
                ],
                [
                    'name' => 'Travel operations management software',
                    'type' => 'DMC operations',
                    'stack' => 'Laravel, React.js, MySQL, REST APIs',
                    'url' => null,
                    'summary' => 'DMC software for booking management and customer workflows.',
                    'points' => [
                        'Backend modules and APIs for operations and reporting.',
                        'Database-driven business logic for travel operational data.',
                        'React components wired to the Laravel APIs.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function architectures(): array
    {
        return [
            'id' => 'architecture',
            'eyebrow' => 'Architecture',
            'heading' => 'Laravel backend architecture I actually plan against',
            'intro' => 'Each pattern has a use, a project fit, a planning path, and a working cycle. Start with MVC if the product is still a request and a table. Move up only when the rule, the integration, or the domain asks for it.',
            'items' => [
                [
                    'name' => 'MVC',
                    'url' => '/architecture/mvc',
                    'summary' => 'Model, View, and Controller. The Laravel default for admin screens and early booking flows.',
                ],
                [
                    'name' => 'Service layer',
                    'url' => '/architecture/service-layer',
                    'summary' => 'BookingService, PaymentService, and HotelService keep the rules out of the controller.',
                ],
                [
                    'name' => 'Repository',
                    'url' => '/architecture/repository-pattern',
                    'summary' => 'UserRepository, BookingRepository, and HotelRepository keep MySQL queries in one place.',
                ],
                [
                    'name' => 'Clean architecture',
                    'url' => '/architecture/clean-architecture',
                    'summary' => 'Entities and use cases stay independent of Laravel, MySQL, and vendor SDKs.',
                ],
                [
                    'name' => 'Hexagonal',
                    'url' => '/architecture/hexagonal-architecture',
                    'summary' => 'Ports and adapters around MySQL, Redis, Razorpay, and supplier APIs.',
                ],
                [
                    'name' => 'Domain-driven design',
                    'url' => '/architecture/domain-driven-design',
                    'summary' => 'Booking, Inventory, Payment, and Customer keep their own language and rules.',
                ],
                [
                    'name' => 'Modular monolith',
                    'url' => '/architecture/modular-monolith',
                    'summary' => 'One Laravel app with Booking, Hotel, Finance, and User modules.',
                ],
                [
                    'name' => 'Microservices',
                    'url' => '/architecture/microservices',
                    'summary' => 'Laravel booking and payment, Node.js notification, Python analytics, only when the split is earned.',
                ],
            ],
            'more' => ['label' => 'Read every architecture page', 'url' => '/architecture'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function packages(): array
    {
        return [
            'id' => 'packages',
            'eyebrow' => 'Open source',
            'heading' => 'Laravel packages I maintain',
            'intro' => 'Reusable foundations for authorization, modular apps, API shape, and authentication.',
            'items' => [
                [
                    'name' => 'libinkk/permission',
                    'url' => '/permission',
                    'summary' => 'Laravel authorization with RBAC, ABAC, and tenant-scoped permissions, plus explainable decisions and caching.',
                ],
                [
                    'name' => 'libinkk/modular',
                    'url' => '/modular',
                    'summary' => 'Modular Laravel architecture with auto discovery for providers, routes, migrations, views, and Artisan generators.',
                ],
                [
                    'name' => 'libinkk/api-starter',
                    'url' => '/api-starter',
                    'summary' => 'API foundation with standard responses, filtering, sorting, pagination, sparse fields, versioning, and request IDs.',
                ],
                [
                    'name' => 'libinkk/oneauth',
                    'url' => '/oneauth',
                    'summary' => 'Modular API-first auth for Session, Sanctum, and JWT with OTP, 2FA, social login, and audit controls.',
                ],
            ],
        ];
    }

    /**
     * @return list<string>
     */
    public function skills(): array
    {
        return [
            'PHP',
            'Laravel',
            'NestJS',
            'React.js',
            'Vue.js',
            'JavaScript',
            'HTML',
            'CSS',
            'Tailwind CSS',
            'Flutter',
            'AWS',
            'Docker',
            'TypeScript',
            'MySQL',
            'Redis',
            'Multi-tenant SaaS',
            'RBAC',
            'BullMQ',
            'Inertia.js',
            'PHPUnit',
            'OpenAI',
            'Anthropic Claude',
        ];
    }
}
