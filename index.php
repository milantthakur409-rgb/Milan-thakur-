<?php
require_once __DIR__ . '/includes/functions.php';
$S = settings();

$page_title = ($S['company_name'] ?? 'DAR SALES') . ' — Wholesale Grocery Supplier & Distributor | Bhaderwah, J&K';
$page_desc  = $S['about_short'] ?? '';
$canonical  = 'index.php';

$categories   = db_all('SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id=c.id AND p.active=1) AS cnt
                        FROM categories c WHERE c.active=1 ORDER BY c.sort_order');
$featured     = db_all('SELECT p.*, b.name AS brand_name, c.name AS cat_name
                        FROM products p LEFT JOIN brands b ON b.id=p.brand_id LEFT JOIN categories c ON c.id=p.category_id
                        WHERE p.active=1 AND p.featured=1 ORDER BY p.id LIMIT 8');
$productCount = (int)(db_one('SELECT COUNT(*) n FROM products WHERE active=1')['n'] ?? 0);
$banners      = db_all('SELECT * FROM banners WHERE active=1 ORDER BY sort_order LIMIT 1');
$hero         = $banners[0] ?? null;

include __DIR__ . '/includes/header.php';
?>
<!-- HERO -->
<section class="hero">
  <div class="container">
    <div>
      <span class="eyebrow">GSTIN <?= e($S['gstin'] ?? '') ?> • Since <?= e($S['since'] ?? '2018') ?></span>
      <h1><?= e($hero['title'] ?? 'Wholesale Grocery, Delivered Right') ?></h1>
      <p class="tagline"><?= e($S['tagline'] ?? '') ?></p>
      <p class="lead"><?= e($hero['subtitle'] ?? $S['about_short'] ?? '') ?></p>
      <div class="hero-cta">
        <a class="btn btn-gold" href="products.php">Browse Products</a>
        <a class="btn btn-wa" href="bulk-order.php">💬 Bulk Order on WhatsApp</a>
      </div>
      <div class="hero-stats">
        <div class="stat"><strong><?= $productCount ?>+</strong><span>Products</span></div>
        <div class="stat"><strong>5</strong><span>Branches</span></div>
        <div class="stat"><strong><?= max(1, (int)date('Y') - (int)($S['since'] ?? 2018)) ?>+</strong><span>Years Trusted</span></div>
      </div>
    </div>
    <aside class="hero-card">
      <h3>Why buy wholesale from us?</h3>
      <ul>
        <li>Genuine wholesale prices on 190+ essentials</li>
        <li>GST tax invoices with HSN codes</li>
        <li>WhatsApp ordering in one tap</li>
        <li>Delivery across the Chenab Valley &amp; Jammu</li>
        <li>Trusted by kirana stores, hotels &amp; institutions</li>
      </ul>
    </aside>
  </div>
</section>

<!-- TRUST STRIP -->
<div class="trust">
  <div class="container">
    <div class="item">🏭 <span><b>Wholesale</b> Supplier &amp; Distributor</span></div>
    <div class="item">🧾 <span><b>GST</b> Compliant Billing</span></div>
    <div class="item">🚚 <span><b>Reliable</b> Bulk Delivery</span></div>
    <div class="item">📍 <span><b>5 Branches</b> across J&amp;K</span></div>
  </div>
</div>

<!-- CATEGORIES -->
<section>
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Shop by Category</span>
      <h2>Everything a Store Needs</h2>
      <p>From rice, atta and pulses to oils, spices, household and personal care.</p>
    </div>
    <div class="cat-grid">
      <?php foreach ($categories as $c): ?>
        <a class="cat-card" href="products.php?cat=<?= e($c['slug']) ?>">
          <span class="ic"><?= e($c['icon'] ?: '🛒') ?></span>
          <strong><?= e($c['name']) ?></strong>
          <span><?= (int)$c['cnt'] ?> items</span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- FEATURED PRODUCTS -->
<section style="background:var(--surface)">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Popular Picks</span>
      <h2>Featured Products</h2>
      <p>Fast-moving wholesale essentials. Prices are indicative; contact us for slab rates.</p>
    </div>
    <div class="product-grid">
      <?php foreach ($featured as $p): include __DIR__ . '/includes/product_card.php'; endforeach; ?>
    </div>
    <div class="text-center mt-3"><a class="btn btn-primary" href="products.php">View All <?= $productCount ?>+ Products</a></div>
  </div>
</section>

<!-- FEATURES -->
<section>
  <div class="container">
    <div class="section-head"><span class="eyebrow">Our Promise</span><h2>Built for Bulk Buyers</h2></div>
    <div class="feature-grid">
      <div class="feature"><span class="ic">💰</span><h3>Best Wholesale Prices</h3><p>Genuine bulk rates with better slab pricing for large and repeat orders.</p></div>
      <div class="feature"><span class="ic">🧾</span><h3>Transparent GST</h3><p>Every item shows its actual GST rate, HSN code and SKU — no surprises at billing.</p></div>
      <div class="feature"><span class="ic">💬</span><h3>Order on WhatsApp</h3><p>Build your list, tap send, and your full order reaches us instantly on <?= e($S['phone'] ?? '') ?>.</p></div>
      <div class="feature"><span class="ic">🚚</span><h3>Dependable Delivery</h3><p>Serving Bhaderwah, Kishtwar, Doda, Sungli &amp; Jammu through five branches.</p></div>
    </div>
  </div>
</section>

<!-- CTA -->
<section>
  <div class="container">
    <div class="cta-band">
      <h2>Ready to place a bulk order?</h2>
      <p>Send us your product list on WhatsApp and get a quick wholesale quotation.</p>
      <div class="hero-cta" style="justify-content:center">
        <a class="btn btn-gold" href="bulk-order.php">Start Your Order</a>
        <a class="btn btn-outline" href="contact.php">Contact Us</a>
      </div>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
