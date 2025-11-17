<?php
// initialize_payment.php

header('Content-Type: application/json');

$input = @file_get_contents("php://input");
$event = json_decode($input, true);

if (!isset($event['reference'])) {
    echo json_encode(['status' => 'error', 'message' => 'No reference supplied']);
    exit();
}

$reference = $event['reference'];

// Paystack secret key
$secret_key = 'sk_test_022f21da9671dc5d37f71e2c5b270eb4dd1f6d5c';

$url = "https://api.paystack.co/transaction/verify/" . rawurlencode($reference);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer $secret_key"
]);

$response = curl_exec($ch);
curl_close($ch);

$paymentResponse = json_decode($response, true);

if ($paymentResponse['status'] && $paymentResponse['data']['status'] == 'success') {
    // Payment was successful
    echo json_encode(['status' => 'success', 'data' => $paymentResponse['data']]);
} else {
    // Payment failed or was not verified
    echo json_encode(['status' => 'error', 'message' => 'Payment verification failed']);
}
?>