<?php
require 'stripe-php-master/init.php'; // Include Stripe PHP library
 // Replace with your Stripe api key 



include_once "admin/dbc.php"; // your DB connection file
session_start();

// Get appointment ID and amount from session or POST
$appointment_id = $_SESSION['booking_id'];
$fee = $_POST['fee']; // In rupees
$amount = $fee * 100; // Stripe accepts amount in paise (e.g. ₹100 = 10000)

$checkout_session = \Stripe\Checkout\Session::create([
    'payment_method_types' => ['card'],
    'line_items' => [[
        'price_data' => [
            'currency' => 'pkr',
            'product_data' => [
                'name' => 'Service booking Fee',
            ],
            'unit_amount' => $amount,
        ],
        'quantity' => 1,
    ]],
    'mode' => 'payment',
    'success_url' => 'http://localhost/project/Application/payment_success.php?session_id={CHECKOUT_SESSION_ID}&appointment_id=' . $appointment_id,
    'cancel_url' => 'http://localhost/project/Application/payment-failed.php',
]);

header("Location: " . $checkout_session->url);
exit();
?>
