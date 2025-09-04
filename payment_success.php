<?php
include "admin/dbc.php";
session_start();
require 'stripe-php-master/init.php';
// Re[lace with stripe api key 

if (isset($_GET['session_id']) && isset($_GET['appointment_id'])) {
    $session_id = $_GET['session_id'];
    $appointment_id = $_GET['appointment_id'];

    try {
        // Retrieve the session from Stripe
        $session = \Stripe\Checkout\Session::retrieve($session_id);

        // Get the payment intent ID (this is the payment ID)
        $payment_intent_id = $session->payment_intent;

        // Optionally, get full payment details if needed
        $payment_intent = \Stripe\PaymentIntent::retrieve($payment_intent_id);
        $amount_received = $payment_intent->amount_received / 100;

        // Update your appointment in the database
        $sql = "UPDATE booking SET payment_status='Complete', payment_id='$payment_intent_id' WHERE id='$appointment_id'";
        if(mysqli_query($con, $sql))
        {
            echo "<script>window.location.href='booking.php'
		      alert('Booking sent successfully')</script>";
        }



    } catch (Exception $e) {
        echo "Error retrieving payment: " . $e->getMessage();
    }

} else {
    echo "Invalid request.";
}
?>