<?php
/**
 * Razorpay webhook receiver (optional but recommended).
 * Verifies the webhook signature with RAZORPAY_WEBHOOK_SECRET, then reconciles
 * order payment status. Configure the endpoint + secret in the Razorpay dashboard.
 */
declare(strict_types=1);

require_once __DIR__ . '/../../includes/functions.php';

$secret = RAZORPAY_WEBHOOK_SECRET;
if ($secret === '') {
    http_response_code(503);
    exit;
}
$body      = file_get_contents('php://input');
$signature = $_SERVER['HTTP_X_RAZORPAY_SIGNATURE'] ?? '';
$expected  = hash_hmac('sha256', $body, $secret);

if (!hash_equals($expected, $signature)) {
    http_response_code(400);
    exit('invalid signature');
}

$event = json_decode($body, true);
$type  = $event['event'] ?? '';
$pay   = $event['payload']['payment']['entity'] ?? [];
$orderId   = $pay['order_id'] ?? '';
$paymentId = $pay['id'] ?? '';

if ($orderId) {
    if ($type === 'payment.captured' || $type === 'order.paid') {
        db_exec("UPDATE orders SET payment_status='paid', status='confirmed', payment_id=? WHERE razorpay_order_id=? AND payment_status<>'paid'", [$paymentId, $orderId]);
    } elseif ($type === 'payment.failed') {
        db_exec("UPDATE orders SET payment_status='failed', payment_id=? WHERE razorpay_order_id=?", [$paymentId, $orderId]);
    }
}
http_response_code(200);
echo 'ok';
