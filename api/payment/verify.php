<?php
/**
 * Verify a Razorpay payment signature (server-side) and mark the order paid.
 * Signature = HMAC_SHA256(order_id + "|" + payment_id, KEY_SECRET).
 * The secret never leaves the server; we compare with hash_equals.
 */
declare(strict_types=1);
header('Content-Type: application/json');

require_once __DIR__ . '/../../includes/functions.php';
boot_session();

function out(array $d, int $code = 200): void
{
    http_response_code($code);
    echo json_encode($d);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    out(['ok' => false, 'error' => 'Method not allowed'], 405);
}
if (!csrf_check()) {
    out(['ok' => false, 'error' => 'Invalid session token'], 403);
}
if (RAZORPAY_KEY_SECRET === '') {
    out(['ok' => false, 'error' => 'Payments not configured'], 503);
}

$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
$orderId   = (string)($input['razorpay_order_id'] ?? '');
$paymentId = (string)($input['razorpay_payment_id'] ?? '');
$signature = (string)($input['razorpay_signature'] ?? '');

if ($orderId === '' || $paymentId === '' || $signature === '') {
    out(['ok' => false, 'error' => 'Missing payment fields'], 400);
}

$expected = hash_hmac('sha256', $orderId . '|' . $paymentId, RAZORPAY_KEY_SECRET);

if (!hash_equals($expected, $signature)) {
    // Signature mismatch — record as failed, do NOT mark paid
    db_exec("UPDATE orders SET payment_status='failed', payment_id=? WHERE razorpay_order_id=?", [$paymentId, $orderId]);
    out(['ok' => false, 'error' => 'Payment verification failed'], 400);
}

// Verified — mark as paid + confirmed, and decrement stock
$order = db_one('SELECT * FROM orders WHERE razorpay_order_id=?', [$orderId]);
if (!$order) {
    out(['ok' => false, 'error' => 'Order not found'], 404);
}
if ($order['payment_status'] !== 'paid') {
    db_exec("UPDATE orders SET payment_status='paid', status='confirmed', payment_id=? WHERE id=?", [$paymentId, $order['id']]);
    foreach (json_decode($order['items'] ?? '[]', true) ?: [] as $it) {
        db_exec('UPDATE products SET stock = GREATEST(0, stock - ?) WHERE id=?', [(int)($it['qty'] ?? 0), (int)($it['product_id'] ?? 0)]);
    }
}

out(['ok' => true, 'order_number' => $order['order_number']]);
