<?php
/**
 * Create a Razorpay order (server-side).
 *
 * Security model:
 *  - The browser sends ONLY product ids + quantities + customer details.
 *  - Prices, GST and totals are recomputed here from the DATABASE — the
 *    client-sent amount is never trusted.
 *  - RAZORPAY_KEY_SECRET stays server-side; only KEY_ID goes to the browser.
 */
declare(strict_types=1);
header('Content-Type: application/json');

require_once __DIR__ . '/../../includes/functions.php';
boot_session();

function fail(string $msg, int $code = 400): void
{
    http_response_code($code);
    echo json_encode(['ok' => false, 'error' => $msg]);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    fail('Method not allowed', 405);
}
if (!csrf_check()) {
    fail('Invalid session token', 403);
}
if (setting('razorpay_enabled', '0') !== '1' || RAZORPAY_KEY_ID === '' || RAZORPAY_KEY_SECRET === '') {
    fail('Online payment is not enabled. Please order via WhatsApp.', 503);
}

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    // fall back to form post
    $input = $_POST;
}
$cart = $input['cart'] ?? [];
$cust = $input['customer'] ?? [];
if (!is_array($cart) || !$cart) {
    fail('Cart is empty');
}
$name    = trim((string)($cust['name'] ?? ''));
$mobile  = trim((string)($cust['mobile'] ?? ''));
$address = trim((string)($cust['address'] ?? ''));
$email   = trim((string)($cust['email'] ?? ''));
if ($name === '' || $mobile === '' || $address === '') {
    fail('Name, mobile and address are required');
}

// Recompute totals from DB
$subtotal = 0.0; $gstTotal = 0.0; $items = [];
foreach ($cart as $line) {
    $pid = (int)($line['id'] ?? 0);
    $qty = max(1, (int)($line['qty'] ?? 0));
    if ($pid <= 0) continue;
    $p = db_one('SELECT id,name,sku,price,gst_rate,stock FROM products WHERE id=? AND active=1', [$pid]);
    if (!$p) continue;
    $lineAmt = (float)$p['price'] * $qty;
    $lineGst = $lineAmt * (float)$p['gst_rate'] / 100;
    $subtotal += $lineAmt;
    $gstTotal += $lineGst;
    $items[] = [
        'product_id' => (int)$p['id'],
        'name'       => $p['name'],
        'sku'        => $p['sku'],
        'qty'        => $qty,
        'price'      => (float)$p['price'],
        'gst_rate'   => (float)$p['gst_rate'],
    ];
}
if (!$items) {
    fail('No valid products in cart');
}
$total       = round($subtotal + $gstTotal, 2);
$amountPaise = (int)round($total * 100);
$orderNumber = 'DS' . date('ymd') . strtoupper(bin2hex(random_bytes(3)));

// Create Razorpay order via REST API
$payload = json_encode([
    'amount'          => $amountPaise,
    'currency'        => 'INR',
    'receipt'         => $orderNumber,
    'payment_capture' => 1,
    'notes'           => ['customer' => $name, 'mobile' => $mobile],
]);

$ch = curl_init('https://api.razorpay.com/v1/orders');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => $payload,
    CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
    CURLOPT_USERPWD        => RAZORPAY_KEY_ID . ':' . RAZORPAY_KEY_SECRET,
    CURLOPT_TIMEOUT        => 20,
]);
$resp = curl_exec($ch);
$http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($resp === false || $http >= 400) {
    fail('Payment gateway error. Please try again or order via WhatsApp.', 502);
}
$rzp = json_decode($resp, true);
if (empty($rzp['id'])) {
    fail('Could not create payment order', 502);
}

// Persist order as unpaid
db_exec('INSERT INTO orders (order_number,customer_name,mobile,email,address,items,subtotal,gst_total,total,channel,status,payment_status,razorpay_order_id)
         VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)',
    [$orderNumber, $name, $mobile, $email, $address, json_encode($items, JSON_UNESCAPED_UNICODE),
     $subtotal, $gstTotal, $total, 'online', 'new', 'unpaid', $rzp['id']]);

echo json_encode([
    'ok'            => true,
    'key_id'        => RAZORPAY_KEY_ID, // public key only
    'razorpay_order'=> $rzp['id'],
    'amount'        => $amountPaise,
    'currency'      => 'INR',
    'order_number'  => $orderNumber,
    'name'          => $name,
    'email'         => $email,
    'contact'       => $mobile,
    'display'       => ['subtotal' => $subtotal, 'gst' => $gstTotal, 'total' => $total],
]);
