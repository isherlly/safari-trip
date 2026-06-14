<?php
// Stripe Payment Configuration

// Get your keys from: https://dashboard.stripe.com/apikeys
define('STRIPE_PUBLIC_KEY', 'pk_test_YOUR_PUBLIC_KEY_HERE'); // Change this
define('STRIPE_SECRET_KEY', 'sk_test_YOUR_SECRET_KEY_HERE'); // Change this

// Package pricing
$packages = [
    'budget' => [
        'name' => 'Budget Safari',
        'price' => 1500, // $15.00 USD (in cents)
        'duration' => '3 Days',
        'attractions' => '2-3 attractions',
        'description' => 'Perfect for budget travelers'
    ],
    'standard' => [
        'name' => 'Standard Safari',
        'price' => 3000, // $30.00 USD
        'duration' => '5 Days',
        'attractions' => '4-5 attractions',
        'description' => 'Most popular package'
    ],
    'premium' => [
        'name' => 'Premium Safari',
        'price' => 5000, // $50.00 USD
        'duration' => '7 Days',
        'attractions' => '7+ attractions',
        'description' => 'All inclusive luxury experience'
    ]
];

/**
 * Get package by ID
 */
function getPackage($package_id) {
    global $packages;
    return isset($packages[$package_id]) ? $packages[$package_id] : null;
}

/**
 * Format price for display
 */
function formatPrice($cents) {
    return '$' . number_format($cents / 100, 2);
}
?>
