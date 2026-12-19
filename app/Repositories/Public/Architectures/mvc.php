<?php

return [
    'slug' => 'mvc',
    'path' => '/architecture/mvc',
    'name' => 'MVC',
    'topic' => 'Laravel default',
    'level' => 'Beginner to intermediate',
    'heading' => 'MVC architecture in Laravel for Model, View, and Controller',
    'excerpt' => 'MVC architecture in Laravel is the default map: Model for data, View for the screen, Controller for the request. I still start here when a product is small enough that one request can finish inside those three roles.',
    'use_summary' => 'Keeps a Laravel request readable: the controller receives it, the model talks to MySQL, the view renders the page.',
    'fit_summary' => 'Admin panels, internal tools, and early booking or CRM screens that still fit one Laravel app.',
    'updated_at' => '2026-12-19',
    'seo_title' => 'MVC Architecture in Laravel | Libin K K',
    'seo_description' => 'MVC architecture in Laravel splits Model, View, and Controller. See the use, which projects fit, how I plan the folders, and the request working cycle.',
    'primary_phrase' => 'MVC architecture in Laravel',
    'related_slugs' => ['service-layer', 'repository-pattern', 'modular-monolith'],
    'toc' => [
        ['id' => 'use', 'label' => 'Use'],
        ['id' => 'fit', 'label' => 'Project fit'],
        ['id' => 'plan', 'label' => 'Plan'],
        ['id' => 'cycle', 'label' => 'Working cycle'],
        ['id' => 'work', 'label' => 'How it works'],
    ],
    'use_heading' => 'What MVC architecture in Laravel is for',
    'use_intro' => 'Laravel ships with MVC because most products begin as a request, a table, and a page. The use is separation. The controller should not render HTML by hand, and the Blade view should not run a booking query.',
    'uses' => [
        [
            'title' => 'A request has one owner',
            'copy' => 'The route names the controller action. That action reads the input, asks the model, and returns a view or a redirect. When a bug appears, I know which of the three roles to open first.',
        ],
        [
            'title' => 'MySQL stays behind the model',
            'copy' => 'The Model is the Eloquent class for a booking, a hotel, or a user. Relationships and simple scopes live there. The view receives already loaded data.',
        ],
        [
            'title' => 'The screen can change without rewriting the table',
            'copy' => 'A Blade admin list and a later JSON resource can both read the same Booking model. The view is replaceable. The table contract is not.',
        ],
        [
            'title' => 'A new Laravel developer can follow the folders',
            'copy' => 'app/Models, app/Http/Controllers, and resources/views are the map most Laravel hires already know. That matters on a small team in Kochi or on a remote product team in Australia.',
        ],
    ],
    'fit_heading' => 'Which projects fit MVC',
    'fit_intro' => 'I keep a product on a clean MVC layout when the business rules are still short and the same controller is not juggling payments, inventory, and notifications.',
    'fits' => [
        [
            'title' => 'Internal admin and CRM screens',
            'copy' => 'Staff list bookings, edit a hotel, and filter customers. The write is a form, the read is a table, and the model is enough.',
        ],
        [
            'title' => 'An early booking or ticket site',
            'copy' => 'Search, a detail page, and a hold form can live in MVC while the product is proving the flow. I still keep money rules out of the Blade file.',
        ],
        [
            'title' => 'A content site with a small backend',
            'copy' => 'This portfolio itself is a public Laravel site. Pages, SEO payloads, and content files still sit behind controllers. MVC is the outer shape.',
        ],
        [
            'title' => 'A first Laravel hire on a growing product',
            'copy' => 'If the team is one or two engineers, MVC plus a few services is easier to review than a hexagonal rewrite nobody asked for.',
        ],
    ],
    'unfit_heading' => 'When MVC alone starts to hurt',
    'unfit_intro' => 'MVC is not wrong on a larger product. It is incomplete. These are the signs I look for before I add a service layer.',
    'unfits' => [
        [
            'title' => 'The controller prices the booking',
            'copy' => 'If store() checks availability, applies a coupon, charges Razorpay, and sends a mail, MVC folders are still there, but the controller has become the application.',
        ],
        [
            'title' => 'The same query is copied into three controllers',
            'copy' => 'Web, API, and an Artisan command all need upcoming bookings. That is a repository or a query object, not another Model::where in each action.',
        ],
        [
            'title' => 'A view starts making decisions',
            'copy' => 'If Blade calculates a refund or hides a write based on a guessed status, the view has taken controller work.',
        ],
    ],
    'plan_heading' => 'How I plan MVC architecture in Laravel',
    'plan_intro' => 'I plan MVC before the first migration. The goal is a request path a second engineer can follow without a tour of my head.',
    'plan_steps' => [
        [
            'title' => 'Name the resources first',
            'copy' => 'Booking, Hotel, Customer. Each resource gets a model, a controller, and the views that staff actually open. I do not start with a God controller called DashboardController.',
        ],
        [
            'title' => 'Draw the request, not the folder tree',
            'copy' => 'For each screen I write: which route, which controller action, which model read or write, which view. If a step has no owner, the plan is not ready.',
        ],
        [
            'title' => 'Keep the controller thin from day one',
            'copy' => 'Validation can live in a form request. The action should not contain a 40 line pricing block. If the rule is real, it will need a service soon.',
        ],
        [
            'title' => 'Give the view only display data',
            'copy' => 'Pass a booking status label, not a half-built query. The view prints. It does not decide whether the room is still held.',
        ],
        [
            'title' => 'Decide the next layer before the pain',
            'copy' => 'If I already know payments and availability will grow, I leave a BookingService seat in the plan, even if the first week still calls the model from the controller.',
        ],
    ],
    'cycle_heading' => 'MVC working cycle',
    'cycle_intro' => 'A Laravel page request walks this loop. Follow the numbered boxes. Each box is one job. The last box hands a response back to the browser, and the next click starts the cycle again.',
    'diagram' => [
        'layout' => 'cycle',
        'caption' => 'MVC working cycle: the browser sends a request, Laravel routes it, the controller talks to the model, the view renders, and the response returns to the browser.',
        'return_label' => 'Next click starts the cycle again',
        'steps' => [
            [
                'number' => '01',
                'label' => 'Browser',
                'detail' => 'Staff open /bookings or submit the hold form.',
            ],
            [
                'number' => '02',
                'label' => 'Route',
                'detail' => 'routes/web.php matches GET or POST and names the controller.',
            ],
            [
                'number' => '03',
                'label' => 'Controller',
                'detail' => 'BookingController reads input and asks the model.',
            ],
            [
                'number' => '04',
                'label' => 'Model',
                'detail' => 'Booking talks to MySQL and returns the row or the saved hold.',
            ],
            [
                'number' => '05',
                'label' => 'View',
                'detail' => 'Blade prints the list, the form, or the confirmation.',
            ],
            [
                'number' => '06',
                'label' => 'Response',
                'detail' => 'HTML or a redirect goes back to the browser.',
            ],
        ],
    ],
    'work_heading' => 'How MVC works on a real request',
    'work_intro' => 'Take a hotel staff member opening tomorrow bookings. Nothing mystical happens. Laravel just refuses to mix the three jobs.',
    'work_blocks' => [
        [
            'type' => 'p',
            'text' => 'The route points at BookingController@index. The controller asks the Booking model for rows on that date. The model runs the query. The controller passes the collection to bookings.index. Blade loops the rows. The browser gets HTML.',
        ],
        [
            'type' => 'p',
            'text' => 'A write is the same cycle with a different ending. The form posts. The controller validates. The model saves. The controller redirects so a refresh does not create a second hold. The view on the next GET shows the new state.',
        ],
        [
            'type' => 'ul',
            'items' => [
                'Model: tables, relationships, casts, and simple scopes.',
                'View: HTML, forms, and the labels a human reads.',
                'Controller: HTTP in, a decision about which model and view, HTTP out.',
            ],
        ],
        [
            'type' => 'code',
            'label' => 'Thin controller action',
            'language' => 'php',
            'code' => "public function index(Request \$request): View\n{\n    \$bookings = Booking::query()\n        ->whereDate('check_in', \$request->date('date'))\n        ->orderBy('check_in')\n        ->get();\n\n    return view('bookings.index', ['bookings' => \$bookings]);\n}",
        ],
        [
            'type' => 'note',
            'text' => 'This portfolio does not stop at MVC. Public requests still enter a controller, then a service, then a repository. MVC is the outer Laravel shape. The extra layers arrive when one controller can no longer hold the rule.',
        ],
        [
            'type' => 'p',
            'text' => 'If you are hiring for a Laravel backend, ask where a booking price is calculated. If the answer is the controller or the Blade file, the product has outgrown a pure MVC plan. The next page in this set is the service layer.',
        ],
    ],
];
