<?php
require_once __DIR__ . '/includes/auth.php';
require_admin();

$stats = [
    'products'   => (int)(db_one('SELECT COUNT(*) n FROM products')['n'] ?? 0),
    'active'     => (int)(db_one('SELECT COUNT(*) n FROM products WHERE active=1')['n'] ?? 0),
    'low_stock'  => (int)(db_one('SELECT COUNT(*) n FROM products WHERE stock<=10 AND active=1')['n'] ?? 0),
    'categories' => (int)(db_one('SELECT COUNT(*) n FROM categories')['n'] ?? 0),
    'brands'     => (int)(db_one('SELECT COUNT(*) n FROM brands')['n'] ?? 0),
    'orders'     => (int)(db_one('SELECT COUNT(*) n FROM orders')['n'] ?? 0),
    'new_orders' => (int)(db_one("SELECT COUNT(*) n FROM orders WHERE status='new'")['n'] ?? 0),
    'unread_msg' => (int)(db_one('SELECT COUNT(*) n FROM contact_messages WHERE is_read=0')['n'] ?? 0),
    'revenue'    => (float)(db_one("SELECT COALESCE(SUM(total),0) s FROM orders WHERE payment_status='paid'")['s'] ?? 0),
];
$recentOrders = db_all('SELECT * FROM orders ORDER BY created_at DESC LIMIT 6');
$lowStock     = db_all('SELECT name,sku,stock,unit FROM products WHERE active=1 ORDER BY stock ASC LIMIT 6');

$admin_title = 'Dashboard';
include __DIR__ . '/includes/layout.php';
?>
<div class="stat-cards">
  <div class="card"><strong><?= $stats['products'] ?></strong><span>Total Products (<?= $stats['active'] ?> active)</span></div>
  <div class="card"><strong><?= $stats['orders'] ?></strong><span><?= $stats['new_orders'] ?> new order<?= $stats['new_orders'] == 1 ? '' : 's' ?></span></div>
  <div class="card"><strong><?= $stats['unread_msg'] ?></strong><span>Unread messages</span></div>
  <div class="card"><strong><?= money0($stats['revenue']) ?></strong><span>Paid revenue</span></div>
  <div class="card"><strong><?= $stats['categories'] ?> / <?= $stats['brands'] ?></strong><span>Categories / Brands</span></div>
  <div class="card"><strong><?= $stats['low_stock'] ?></strong><span>Low-stock items (≤10)</span></div>
</div>

<div class="panel">
  <div class="panel-head"><h2>Recent Orders</h2><a class="btn btn-outline btn-sm" href="orders.php">View all</a></div>
  <?php if ($recentOrders): ?>
  <div class="table-wrap"><table class="data">
    <thead><tr><th>Order #</th><th>Customer</th><th>Total</th><th>Channel</th><th>Status</th><th>Date</th></tr></thead>
    <tbody>
    <?php foreach ($recentOrders as $o): ?>
      <tr>
        <td><?= e($o['order_number']) ?></td>
        <td><?= e($o['customer_name']) ?><br><small style="color:var(--muted)"><?= e($o['mobile']) ?></small></td>
        <td><?= money($o['total']) ?></td>
        <td><?= e($o['channel']) ?></td>
        <td><span class="pill <?= $o['status'] === 'new' ? 'new' : 'on' ?>"><?= e($o['status']) ?></span></td>
        <td><?= e(date('d M Y', strtotime($o['created_at']))) ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php else: ?><p style="color:var(--muted)">No orders yet. WhatsApp orders can be logged here once you enable order capture, and online (paid) orders appear automatically.</p><?php endif; ?>
</div>

<div class="panel">
  <div class="panel-head"><h2>Lowest Stock</h2><a class="btn btn-outline btn-sm" href="products.php">Manage products</a></div>
  <div class="table-wrap"><table class="data">
    <thead><tr><th>Product</th><th>SKU</th><th>Stock</th></tr></thead>
    <tbody>
    <?php foreach ($lowStock as $p): ?>
      <tr><td><?= e($p['name']) ?></td><td><?= e($p['sku']) ?></td>
        <td><span class="pill <?= $p['stock'] <= 10 ? 'off' : 'on' ?>"><?= (int)$p['stock'] ?> <?= e($p['unit']) ?></span></td></tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
</div>
<?php include __DIR__ . '/includes/layout_end.php'; ?>
