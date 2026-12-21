<?php

return [
    'path' => '/industries/cab-booking',
    'kind' => 'industry',
    'breadcrumb' => 'Cab booking software',
    'eyebrow' => 'Industry',
    'heading' => 'Cab booking software development for dispatch, trip status, and mobile apps',
    'intro' => 'Libin K K builds cab booking software development backends, admin panels, and mobile APIs for taxi operators and mobility businesses in Australia, Europe, and India. My current contract work at Safix is on a Laravel cab booking backend covering booking workflows, business rules, and REST APIs.',
    'seo_title' => 'Cab Booking Software Development | Libin K K',
    'seo_description' => 'Cab booking software development by Libin K K. Laravel backends, trip status workflows, fare rules, dispatch admin panels, and Flutter mobile apps.',
    'primary_phrase' => 'Cab booking software development',
    'service_type' => 'Cab booking software development',
    'sections' => [
        [
            'heading' => 'Booking workflows and trip status state machines',
            'paragraphs' => [
                'A cab booking backend has to keep booking records, driver assignment, and trip status updates consistent. Status transitions are enforced in one service layer with clear business rules.',
                'Clear validation and MySQL transactions keep rider bookings and trip logs consistent across web and mobile clients.',
            ],
            'items' => [
                'Booking workflows and explicit trip status transitions',
                'Business rules enforced in dedicated Laravel service classes',
                'REST APIs for web portals and mobile clients',
                'Real-time updates with Pusher and notifications via FCM or Twilio',
            ],
        ],
        [
            'heading' => 'Payments, admin panels, and operations workflows',
            'paragraphs' => [
                'Operators need clear visibility into bookings, trip status, and customer records without juggling spreadsheets. Admin panels are built with role-based permissions so operations staff see the workflows they manage.',
                'Payment integrations such as Razorpay can be connected cleanly with transaction records stored in MySQL.',
            ],
            'items' => [
                'Operations admin panels with role-based permissions',
                'Payment gateway integration including Razorpay',
                'Structured MySQL schema for bookings and customer records',
                'SMS and alert workflows using Twilio',
            ],
        ],
        [
            'heading' => 'Web and Flutter mobile app delivery',
            'paragraphs' => [
                'Freelance cab booking projects are delivered with a separate freelance team covering backend APIs, web booking portals, admin panels, and Flutter apps for Android and iOS.',
                'You can start with a budget-friendly first release focused on core booking and dispatch, then add advanced reporting or multi-city modules in later phases.',
            ],
            'items' => [
                'Laravel or NestJS REST APIs for rider and driver apps',
                'Flutter Android and iOS mobile applications',
                'Written scope, milestone reviews, and clean handover',
            ],
        ],
    ],
    'links' => [
        ['label' => 'Cab booking backend notes', 'url' => '/blog/cab-booking-backend'],
        ['label' => 'Travel booking software', 'url' => '/industries/travel-booking'],
        ['label' => 'Laravel backend development', 'url' => '/services/laravel'],
        ['label' => 'Flutter mobile app development', 'url' => '/services/flutter'],
        ['label' => 'All industries', 'url' => '/industries'],
        ['label' => 'Start a freelance project', 'url' => '/contact?intent=freelance'],
    ],
];
