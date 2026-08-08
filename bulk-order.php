<?php
require_once __DIR__ . '/includes/functions.php';
$S = settings();
$page_title = 'Bulk Order on WhatsApp — ' . ($S['company_name'] ?? 'DAR SALES');
$page_desc  = 'Build your wholesale grocery order, add quantities, enter your details and send the complete order to DAR SALES on WhatsApp in one tap.';
$canonical  = 'bulk-order.php';

$rows = db_all('SELECT p.id,p.name,p.sku,p.hsn,p.gst_rate,p.price,p.unit,b.name AS brand
                FROM products p LEFT JOIN brands b ON b.id=p.brand_id
                WHERE p.active=1 AND p.stock>0 ORDER BY p.name');
// Compact JSON payload for the client-side builder
$payload = array_map(function ($r) {
    return [
        'id'    => (int)$r['id'],
        'name'  => $r['name'],
        'sku'   => $r['sku'],
        'hsn'   => $r['hsn'],
        'gst'   => (float)$r['gst_rate'],
        'price' => (float)$r['price'],
        'unit'  => $r['unit'],
        'brand' => $r['brand'] ?? '',
    ];
}, $rows);
include __DIR__ . '/includes/header.php';
?>
<div class="pagebanner">
  <div class="container">
    <div class="breadcrumb"><a href="index.php">Home</a> / Bulk Order</div>
    <h1>Place a Bulk Order on WhatsApp</h1>
    <p>Add products, set quantities, fill your details, and tap <b>Send on WhatsApp</b>. Your complete order — with a time-based greeting, prices, GST and totals — goes straight to <?= e($S['phone'] ?? '') ?>.</p>
  </div>
</div>

<section>
  <div class="container">
    <div class="order-layout" id="orderBuilder">
      <!-- Product picker -->
      <div>
        <div class="picker-search">
          <input class="field" type="search" id="pickerSearch" placeholder="🔍 Search products to add…" aria-label="Search products to add"
                 style="width:100%;padding:.7rem .85rem;border:1px solid var(--line);border-radius:9px;background:var(--bg);color:var(--ink)">
        </div>
        <div class="picker-list" id="pickerList"></div>
        <p class="hint">Showing in-stock items. Only the first 60 matches are listed — search to narrow down.</p>
      </div>

      <!-- Cart + customer form -->
      <aside class="cart-card">
        <h3>Your Order</h3>
        <div class="cart-items" id="cartItems"></div>
        <div class="cart-totals">
          <div class="row"><span>Subtotal</span><span id="cartSub">₹0.00</span></div>
          <div class="row"><span>GST</span><span id="cartGst">₹0.00</span></div>
          <div class="row grand"><span>Grand Total</span><span id="cartTotal">₹0.00</span></div>
        </div>
        <form id="orderForm" class="mt-2" novalidate>
          <div class="field">
            <label for="cname">Your Name *</label>
            <input id="cname" name="cname" type="text" required autocomplete="name">
          </div>
          <div class="field">
            <label for="cmobile">Mobile Number *</label>
            <input id="cmobile" name="cmobile" type="tel" required autocomplete="tel" placeholder="+91 9XXXXXXXXX">
          </div>
          <div class="field">
            <label for="caddress">Delivery Address *</label>
            <textarea id="caddress" name="caddress" required autocomplete="street-address" placeholder="Shop / house, area, town, district"></textarea>
          </div>
          <div class="alert alert-err hidden" id="orderError" style="display:block"></div>
          <button type="submit" class="btn btn-wa btn-block">💬 Send Order on WhatsApp</button>
          <p class="hint">A time-based greeting (Good Morning/Afternoon/Evening) is added automatically.</p>
        </form>
      </aside>
    </div>
  </div>
</section>

<script>
  window.DS_PRODUCTS = <?= json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
  window.DS_WA = "<?= e(whatsapp_number()) ?>";
  window.DS_CSRF = "<?= e(csrf_token()) ?>";
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
