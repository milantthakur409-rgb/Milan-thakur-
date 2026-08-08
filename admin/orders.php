<?php
require_once __DIR__ . '/includes/auth.php';
require_admin();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!csrf_check()) { flash('Session expired.', 'err'); redirect('orders.php'); }
    $do = $_POST['do'] ?? '';
    if ($do === 'status') {
        db_exec('UPDATE orders SET status=? WHERE id=?', [trim($_POST['status'] ?? 'new'), (int)$_POST['id']]);
        flash('Order status updated.');
    } elseif ($do === 'payment') {
        db_exec('UPDATE orders SET payment_status=? WHERE id=?', [trim($_POST['payment_status'] ?? 'unpaid'), (int)$_POST['id']]);
        flash('Payment status updated.');
    } elseif ($do === 'delete') {
        db_exec('DELETE FROM orders WHERE id=?', [(int)$_POST['id']]);
        flash('Order deleted.');
    }
    redirect('orders.php');
}
$view = isset($_GET['id']) ? db_one('SELECT * FROM orders WHERE id=?', [(int)$_GET['id']]) : null;
$orders = db_all('SELECT * FROM orders ORDER BY created_at DESC LIMIT 300');
$statuses = ['new', 'confirmed', 'packed', 'dispatched', 'delivered', 'cancelled'];
$paystatuses = ['unpaid', 'paid', 'failed', 'refunded'];
$admin_title = 'Orders';
include __DIR__ . '/includes/layout.php';

if ($view):
    $items = json_decode($view['items'] ?? '[]', true) ?: [];
?>
<div class="panel-head"><h2>Order <?= e($view['order_number']) ?></h2><a class="btn btn-outline btn-sm" href="orders.php">← Back</a></div>
<div class="panel">
  <div class="form-grid">
    <div><h3 style="margin-bottom:.5rem">Customer</h3>
      <p><strong><?= e($view['customer_name']) ?></strong></p>
      <p>📞 <?= e($view['mobile']) ?></p>
      <?php if ($view['email']): ?><p>✉️ <?= e($view['email']) ?></p><?php endif; ?>
      <p><?= nl2br(e($view['address'])) ?></p>
    </div>
    <div><h3 style="margin-bottom:.5rem">Summary</h3>
      <p>Channel: <?= e($view['channel']) ?></p>
      <p>Placed: <?= e(date('d M Y, H:i', strtotime($view['created_at']))) ?></p>
      <p>Subtotal: <?= money($view['subtotal']) ?> &nbsp; GST: <?= money($view['gst_total']) ?></p>
      <p style="font-size:1.2rem;font-weight:800;color:var(--green)">Total: <?= money($view['total']) ?></p>
      <?php if ($view['razorpay_order_id']): ?><p class="hint">Razorpay: <?= e($view['razorpay_order_id']) ?> / <?= e($view['payment_id']) ?></p><?php endif; ?>
    </div>
  </div>
</div>
<div class="table-wrap"><table class="data">
  <thead><tr><th>#</th><th>Product</th><th>SKU</th><th>Qty</th><th>Price</th><th>GST%</th><th>Line</th></tr></thead>
  <tbody>
  <?php foreach ($items as $i => $it): ?>
    <tr><td><?= $i + 1 ?></td><td><?= e($it['name'] ?? '') ?></td><td><?= e($it['sku'] ?? '') ?></td>
      <td><?= (int)($it['qty'] ?? 0) ?></td><td><?= money($it['price'] ?? 0) ?></td><td><?= e($it['gst_rate'] ?? 0) ?>%</td>
      <td><?= money(($it['price'] ?? 0) * ($it['qty'] ?? 0)) ?></td></tr>
  <?php endforeach; ?>
  </tbody>
</table></div>
<?php
include __DIR__ . '/includes/layout_end.php';
exit;
endif;
?>
<div class="panel-head"><h2>Orders (<?= count($orders) ?>)</h2></div>
<div class="table-wrap"><table class="data">
  <thead><tr><th>Order #</th><th>Customer</th><th>Total</th><th>Channel</th><th>Status</th><th>Payment</th><th>Date</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($orders as $o): ?>
    <tr>
      <td><a href="orders.php?id=<?= $o['id'] ?>"><?= e($o['order_number']) ?></a></td>
      <td><?= e($o['customer_name']) ?><br><small style="color:var(--muted)"><?= e($o['mobile']) ?></small></td>
      <td><?= money($o['total']) ?></td>
      <td><?= e($o['channel']) ?></td>
      <td><form method="post" action="orders.php" style="display:flex;gap:.25rem"><?= csrf_field() ?><input type="hidden" name="do" value="status"><input type="hidden" name="id" value="<?= $o['id'] ?>">
        <select name="status" onchange="this.form.submit()" class="admin-search" style="min-width:120px">
          <?php foreach ($statuses as $s): ?><option <?= $o['status'] === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?>
        </select></form></td>
      <td><form method="post" action="orders.php" style="display:flex;gap:.25rem"><?= csrf_field() ?><input type="hidden" name="do" value="payment"><input type="hidden" name="id" value="<?= $o['id'] ?>">
        <select name="payment_status" onchange="this.form.submit()" class="admin-search" style="min-width:100px">
          <?php foreach ($paystatuses as $s): ?><option <?= $o['payment_status'] === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?>
        </select></form></td>
      <td><?= e(date('d M Y', strtotime($o['created_at']))) ?></td>
      <td><div class="row-actions"><a class="edit" href="orders.php?id=<?= $o['id'] ?>">View</a>
        <form method="post" action="orders.php" onsubmit="return confirm('Delete this order?')"><?= csrf_field() ?><input type="hidden" name="do" value="delete"><input type="hidden" name="id" value="<?= $o['id'] ?>"><button class="del">Delete</button></form>
      </div></td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$orders): ?><tr><td colspan="8" style="text-align:center;color:var(--muted);padding:2rem">No orders yet.</td></tr><?php endif; ?>
  </tbody>
</table></div>
<?php include __DIR__ . '/includes/layout_end.php'; ?>
