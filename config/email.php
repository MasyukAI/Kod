<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Email Configuration
    |--------------------------------------------------------------------------
    |
    | This file defines the email addresses and "From" names used across the Kod
    | system for various purposes like support, notifications, and partnerships.
    | These are centralized here for easy management and consistency.
    |
    */

    'support' => [
        'from' => 'support@kod.to',
        'name' => 'Kod Support',
        'description' => 'Customer support, privacy questions, and terms inquiries',
    ],

    'info' => [
        'from' => 'info@kod.to',
        'name' => 'Kod Team',
        'description' => 'General inquiries, business inquiries, and partnership opportunities',
    ],

    'security' => [
        'from' => 'security@kod.to',
        'name' => 'Kod Security',
        'description' => 'Password resets and security-related notifications',
    ],

    'notifications' => [
        'from' => 'notifications@kod.to',
        'name' => 'Kod Updates',
        'description' => 'Registration confirmations, system updates, and blog post announcements',
    ],

    'affiliates' => [
        'from' => 'affiliates@kod.to',
        'name' => 'Kod Affiliates',
        'description' => 'Affiliate program management and inquiries',
    ],

    'press' => [
        'from' => 'press@kod.to',
        'name' => 'Kod Press',
        'description' => 'Media and publicity inquiries',
    ],

    'billing' => [
        'from' => 'billing@kod.to',
        'name' => 'Kod Billing',
        'description' => 'Invoices, payment confirmations, and subscription updates',
    ],

    'team' => [
        'from' => 'team@kod.to',
        'name' => 'Kod Crew',
        'description' => 'Team invites and multitenancy notifications',
    ],
];
