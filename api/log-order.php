<?php
/**
 * Log a WhatsApp order into the DB so the admin can view/manage it.
 * Totals are recomputed from the database (client amounts are ignored).
 * Returns the generated order number. Best-effort — never blocks WhatsApp.
 */
declare(strict_types=1);
header('Content-Type: application/json');

require_once __DIR__ . '/../includes/functions.php';
boot_session();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST' || !csrf_check()) {
    http_response_code(403);
    echo json_encode(['ok' => false]);
    exit;
}
$input = json_decode(file_get_contents('php://input'), true) ?: [];
$cart  = $input['cart'] ?? [];
$cust  = $input['customer'] ?? [];
$name    = trim((string)($cust['name'] ?? ''));
$mobile  = trim((string)($cust['mobile'] ?? ''));
$address = trim((string)($cust['address'] ?? ''));
if (!is_array($cart) || !$cart || $name === '' || $mobile === '') {
    http_response_code(400);
    echo json_encode(['ok' => false]);
    exit;
}

$subtotal = 0.0; $gstTotal = 0.0; $items = [];
foreach ($cart as $line) {
    $pid = (int)($line['id'] ?? 0);
    $qty = max(1, (int)($line['qty'] ?? 0));
    $p = db_one('SELECT id,name,sku,price,gst_rate FROM products WHERE id=? AND active=1', [$pid]);
    if (!$p) continue;
    $amt = (float)$p['price'] * $qty;
    $subtotal += $amt;
    $gstTotal += $amt * (float)$p['gst_rate'] / 100;
    $items[] = ['product_id' => (int)$p['id'], 'name' => $p['name'], 'sku' => $p['sku'],
                'qty' => $qty, 'price' => (float)$p['price'], 'gst_rate' => (float)$p['gst_rate']];
}
if (!$items) {
    http_response_code(400);
    echo json_encode(['ok' => false]);
    exit;
}
$total = round($subtotal + $gstTotal, 2);
$orderNumber = 'DS' . date('ymd') . strtoupper(bin2hex(random_bytes(3)));
db_exec('INSERT INTO orders (order_number,customer_name,mobile,email,address,items,subtotal,gst_total,total,channel,status,payment_status)
         VALUES (?,?,?,?,?,?,?,?,?,?,?,?)',
    [$orderNumber, $name, $mobile, (string)($cust['email'] ?? ''), $address,
     json_encode($items, JSON_UNESCAPED_UNICODE), $subtotal, $gstTotal, $total, 'whatsapp', 'new', 'unpaid']);

echo json_encode(['ok' => true, 'order_number' => $orderNumber]);
