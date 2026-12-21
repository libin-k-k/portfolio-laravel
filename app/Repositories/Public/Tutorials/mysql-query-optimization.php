<?php

return [
    'slug' => 'mysql-query-optimization',
    'path' => '/mysql-query-optimization',
    'package' => 'MySQL 8 & Laravel',
    'github' => 'https://github.com/libin-k-k',
    'topic' => 'Database & Performance',
    'heading' => 'MySQL query optimization tutorial for Laravel: EXPLAIN, composite indexes, and cursor pagination',
    'excerpt' => 'A beginner-friendly, production-grade MySQL optimization guide for Laravel apps. Learn how to read EXPLAIN output, design composite indexes, stop N+1 queries, replace OFFSET pagination, and keep transactions fast.',
    'updated_at' => '2026-12-21',
    'seo_title' => 'MySQL Query Optimization in Laravel | Libin K K',
    'seo_description' => 'Step-by-step MySQL query optimization tutorial for Laravel: EXPLAIN, composite index order, N+1 fixes, cursorPaginate, safe row locking, and support from Libin K K.',
    'primary_phrase' => 'MySQL query optimization tutorial for Laravel',
    'problems_heading' => 'Why Laravel apps feel fast in local dev and crawl in production',
    'problems_intro' => 'With 50 seeded rows on a laptop, even a broken query finishes in 2 milliseconds. Once a SaaS or booking table reaches 500,000 rows, missing composite indexes, N+1 loops, and deep OFFSET pagination turn simple dashboards into timeouts.',
    'problems' => [
        [
            'title' => 'Full table scans (type: ALL in EXPLAIN)',
            'copy' => 'Filtering on status, tenant_id, or created_at without a matching index forces MySQL to read every row in the table on every request.',
        ],
        [
            'title' => 'Wrong column order in composite indexes',
            'copy' => 'Adding separate single-column indexes rarely helps multi-column WHERE + ORDER BY queries. MySQL follows the leftmost prefix rule, so column order inside one composite index matters.',
        ],
        [
            'title' => 'N+1 queries hidden inside Blade loops or API resources',
            'copy' => 'Loading 50 bookings and accessing $booking->customer->name inside a loop fires 51 queries instead of 2, multiplying network round-trips and database CPU.',
        ],
        [
            'title' => 'Deep OFFSET pagination scanning discarded rows',
            'copy' => 'Calling paginate(20) on page 500 executes LIMIT 20 OFFSET 9980. MySQL still reads and discards the first 9,980 rows on every page load.',
        ],
        [
            'title' => 'Using SELECT * on tables with large JSON or text columns',
            'copy' => 'Pulling every column when a list view only needs id, status, and created_at wastes memory, network bandwidth, and prevents covering-index optimizations.',
        ],
        [
            'title' => 'Long transactions holding row locks',
            'copy' => 'Calling external HTTP APIs (such as Razorpay or Twilio) inside DB::transaction() keeps InnoDB row locks open and causes lock wait timeouts for other users.',
        ],
    ],
    'related_slugs' => ['razorpay-laravel', 'twilio-otp-laravel', 'api-starter'],
    'features' => [
        [
            'title' => 'Measure with EXPLAIN first',
            'copy' => 'Inspect type, key, rows, and Extra in MySQL EXPLAIN before guessing which index to add.',
        ],
        [
            'title' => 'Leftmost-prefix composite indexes',
            'copy' => 'Put equality columns first (tenant_id, status), then range or sort columns (created_at) so one index serves both WHERE and ORDER BY.',
        ],
        [
            'title' => 'Strict N+1 prevention',
            'copy' => 'Enable Model::preventLazyLoading() in local environments and constrain eager-loaded columns with with().',
        ],
        [
            'title' => 'Cursor pagination for large tables',
            'copy' => 'Switch infinite scroll and large admin lists from paginate() to cursorPaginate() for constant-time lookups.',
        ],
        [
            'title' => 'Short, deadlock-safe transactions',
            'copy' => 'Keep external API calls outside DB::transaction() and lock rows in a consistent order with lockForUpdate().',
        ],
        [
            'title' => 'Direct database audit support',
            'copy' => 'Need help fixing slow dashboards, SaaS tenant queries, or MySQL CPU spikes? Libin K K provides direct freelance optimization support.',
        ],
    ],
    'toc' => [
        ['id' => 'measure', 'label' => '1. Find slow queries'],
        ['id' => 'indexes', 'label' => '2. Composite indexes'],
        ['id' => 'n-plus-one', 'label' => '3. Fix N+1 & SELECT *'],
        ['id' => 'pagination', 'label' => '4. Cursor pagination'],
        ['id' => 'locking', 'label' => '5. Safe transactions'],
        ['id' => 'checklist', 'label' => '6. Verification checklist'],
        ['id' => 'support', 'label' => '7. Need support?'],
    ],
    'howto_steps' => [
        ['name' => 'Detect slow queries and N+1 loops', 'text' => 'Enable Model::preventLazyLoading() in non-production environments and inspect hot SQL queries with MySQL EXPLAIN.'],
        ['name' => 'Add a composite index in the right column order', 'text' => 'Place equality columns (tenant_id, status) before range or ORDER BY columns (created_at) in a Laravel migration.'],
        ['name' => 'Eager load and select only required columns', 'text' => 'Replace lazy-loaded relations with constrained with() calls and explicit select() lists.'],
        ['name' => 'Switch large lists to cursor pagination', 'text' => 'Use cursorPaginate() with an indexed ORDER BY column to eliminate slow OFFSET scans.'],
        ['name' => 'Keep database transactions short', 'text' => 'Run external HTTP calls outside DB::transaction() and use lockForUpdate() only on the rows being updated.'],
    ],
    'commands' => [
        ['label' => 'Create an index migration', 'code' => 'php artisan make:migration add_indexes_to_bookings_table'],
        ['label' => 'Run migrations', 'code' => 'php artisan migrate'],
        ['label' => 'Inspect query plan in MySQL', 'code' => 'EXPLAIN SELECT id, status, created_at FROM bookings WHERE tenant_id = 4 AND status = "confirmed" ORDER BY created_at DESC LIMIT 20;'],
    ],
    'sections' => [
        [
            'id' => 'measure',
            'heading' => 'Step 1: Find slow queries and catch N+1 bugs early',
            'blocks' => [
                [
                    'type' => 'p',
                    'text' => 'Never add random indexes by guessing. First turn on lazy-loading protection in AppServiceProvider for local development, and log slow queries (for example anything over 200ms) so you know exactly which SQL statement hurts.',
                ],
                [
                    'type' => 'code',
                    'label' => 'AppServiceProvider::boot()',
                    'language' => 'php',
                    'code' => <<<'PHP'
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

public function boot(): void
{
    Model::preventLazyLoading(! app()->isProduction());

    DB::whenQueryingForLongerThan(200, function ($connection, $event): void {
        Log::warning('Slow MySQL query detected', [
            'sql' => $event->sql,
            'time_ms' => $event->time,
        ]);
    });
}
PHP,
                ],
                [
                    'type' => 'note',
                    'text' => 'Run EXPLAIN on every slow query in MySQL. Watch out for type = ALL (full table scan) and Extra = Using filesort on frequently hit endpoints.',
                ],
            ],
        ],
        [
            'id' => 'indexes',
            'heading' => 'Step 2: Design composite indexes using the leftmost prefix rule',
            'blocks' => [
                [
                    'type' => 'p',
                    'text' => 'Suppose your SaaS dashboard queries bookings for one tenant, filtered by status, sorted by newest first: WHERE tenant_id = ? AND status = ? ORDER BY created_at DESC. Put equality columns first (tenant_id, status) and the sort/range column last (created_at). One well-ordered composite index avoids both full table scans and filesorts.',
                ],
                [
                    'type' => 'code',
                    'label' => 'Composite index migration',
                    'language' => 'php',
                    'code' => <<<'PHP'
Schema::table('bookings', function (Blueprint $table): void {
    // Equality columns first, range/sort column last
    $table->index(['tenant_id', 'status', 'created_at'], 'bookings_tenant_status_created_idx');
});
PHP,
                ],
                [
                    'type' => 'note',
                    'text' => 'Avoid wrapping indexed columns in SQL functions like WHERE DATE(created_at) = "2026-12-21". That disables the index. Use a range instead: whereBetween("created_at", [$startOfDay, $endOfDay]).',
                ],
            ],
        ],
        [
            'id' => 'n-plus-one',
            'heading' => 'Step 3: Eliminate N+1 queries and stop fetching SELECT *',
            'blocks' => [
                [
                    'type' => 'p',
                    'text' => 'Always eager load relationships with with() and list only the columns your screen or API response actually needs. Remember to include the foreign key and primary key columns so Eloquent can match parent and child models.',
                ],
                [
                    'type' => 'code',
                    'label' => 'Constrained eager loading in Laravel',
                    'language' => 'php',
                    'code' => <<<'PHP'
$bookings = Booking::query()
    ->select(['id', 'tenant_id', 'customer_id', 'status', 'total_paise', 'created_at'])
    ->with([
        'customer:id,name,phone',
    ])
    ->where('tenant_id', $tenantId)
    ->where('status', 'confirmed')
    ->latest('created_at')
    ->limit(20)
    ->get();
PHP,
                ],
            ],
        ],
        [
            'id' => 'pagination',
            'heading' => 'Step 4: Replace deep OFFSET pagination with cursorPaginate()',
            'blocks' => [
                [
                    'type' => 'p',
                    'text' => 'Standard paginate() runs two queries: a full COUNT(*) and a LIMIT/OFFSET query that slows down on later pages. For activity feeds, booking logs, and large admin tables, cursorPaginate() uses an indexed WHERE comparison so page 500 is just as fast as page 1.',
                ],
                [
                    'type' => 'code',
                    'label' => 'Fast cursor pagination',
                    'language' => 'php',
                    'code' => <<<'PHP'
$bookings = Booking::query()
    ->select(['id', 'tenant_id', 'status', 'total_paise', 'created_at'])
    ->where('tenant_id', $tenantId)
    ->where('status', 'confirmed')
    ->orderByDesc('created_at')
    ->orderByDesc('id')
    ->cursorPaginate(25);
PHP,
                ],
            ],
        ],
        [
            'id' => 'locking',
            'heading' => 'Step 5: Keep transactions short and prevent deadlocks',
            'blocks' => [
                [
                    'type' => 'p',
                    'text' => 'When updating balances, booking slots, or inventory, wrap the read-and-update in DB::transaction() with lockForUpdate(). Never call slow external APIs (payment gateways, email, SMS) inside the transaction block; finish the database commit first, then dispatch queued jobs.',
                ],
                [
                    'type' => 'code',
                    'label' => 'Short transaction with lockForUpdate()',
                    'language' => 'php',
                    'code' => <<<'PHP'
DB::transaction(function () use ($bookingId): void {
    $booking = Booking::query()
        ->whereKey($bookingId)
        ->lockForUpdate()
        ->firstOrFail();

    if ($booking->status !== 'pending') {
        return;
    }

    $booking->update([
        'status' => 'confirmed',
        'confirmed_at' => now(),
    ]);
});

// Dispatch notifications or webhooks AFTER commit
SendBookingConfirmedJob::dispatch($bookingId);
PHP,
                ],
            ],
        ],
        [
            'id' => 'checklist',
            'heading' => 'Step 6: Production verification checklist',
            'blocks' => [
                [
                    'type' => 'p',
                    'text' => 'Before deploying index and query changes: run EXPLAIN on staging data that matches production row volume; confirm type is ref or range instead of ALL; verify no duplicate redundant indexes were left behind (too many indexes slow down INSERT and UPDATE); and monitor slow query logs after release.',
                ],
            ],
        ],
        [
            'id' => 'support',
            'heading' => 'Step 7: Need help optimizing a slow Laravel and MySQL database?',
            'blocks' => [
                [
                    'type' => 'p',
                    'text' => 'If your SaaS dashboard, booking system, or reporting screens are timing out under MySQL load, I can audit your schema, indexes, and Eloquent queries directly. I work with employers and freelance clients in Australia, Europe, Kanyakumari, Thiruvananthapuram, and Kochi.',
                ],
                [
                    'type' => 'note',
                    'text' => 'Direct support from Libin K K: Email libinkk1999@gmail.com | Phone / WhatsApp +91 7708782197 | Project enquiry form at https://www.libinkk.in/contact?intent=freelance',
                ],
            ],
        ],
    ],
];
