<?php
require_once __DIR__ . '/includes/functions.php';
$S = settings();
$page_title = 'About Us — ' . ($S['company_name'] ?? 'DAR SALES') . ' | Wholesale Grocery Since ' . ($S['since'] ?? '2018');
$page_desc  = $S['about_short'] ?? '';
$canonical  = 'about.php';
$branches   = db_all('SELECT * FROM branches WHERE active=1 ORDER BY sort_order');
$productCount = (int)(db_one('SELECT COUNT(*) n FROM products WHERE active=1')['n'] ?? 0);
include __DIR__ . '/includes/header.php';
?>
<div class="pagebanner">
  <div class="container">
    <div class="breadcrumb"><a href="index.php">Home</a> / About</div>
    <h1>About DAR SALES</h1>
    <p><?= e($S['tagline'] ?? '') ?></p>
  </div>
</div>

<section>
  <div class="container split">
    <div class="prose">
      <span class="eyebrow">Our Story</span>
      <h2>Trusted Wholesale Grocery Partner in J&amp;K</h2>
      <?php foreach (preg_split('/\n+/', $S['about_long'] ?? '') as $para): if (trim($para) === '') continue; ?>
        <p><?= e($para) ?></p>
      <?php endforeach; ?>
      <div class="hero-cta">
        <a class="btn btn-primary" href="products.php">Explore Products</a>
        <a class="btn btn-wa" href="<?= e(whatsapp_link(time_greeting() . ' DAR SALES, I would like to know more about your wholesale supply.')) ?>" target="_blank" rel="noopener">💬 WhatsApp Us</a>
      </div>
    </div>
    <div>
      <div class="hero-card" style="background:var(--green-soft);border-color:var(--line);color:var(--ink)">
        <h3 style="color:var(--green)">Company at a Glance</h3>
        <ul style="list-style:none;display:grid;gap:.6rem">
          <li>🏢 <b><?= e($S['company_name'] ?? '') ?></b></li>
          <li>👤 Owner: <?= e($S['owner'] ?? '') ?></li>
          <li>📅 Established: <?= e($S['since'] ?? '') ?></li>
          <li>🧾 GSTIN: <?= e($S['gstin'] ?? '') ?></li>
          <li>📍 <?= e($S['address'] ?? '') ?></li>
          <li>📞 <?= e($S['phone'] ?? '') ?></li>
          <li>✉️ <?= e($S['email'] ?? '') ?></li>
        </ul>
      </div>
      <div class="stat-band">
        <div class="s"><strong><?= $productCount ?>+</strong><span>Products</span></div>
        <div class="s"><strong>5</strong><span>Branches</span></div>
        <div class="s"><strong><?= max(1, (int)date('Y') - (int)($S['since'] ?? 2018)) ?>+</strong><span>Years</span></div>
      </div>
    </div>
  </div>
</section>

<section style="background:var(--surface)">
  <div class="container">
    <div class="section-head"><span class="eyebrow">Why Choose Us</span><h2>What Sets Us Apart</h2></div>
    <div class="feature-grid">
      <div class="feature"><span class="ic">✅</span><h3>Genuine Stock</h3><p>Only authentic, branded and quality-checked products with proper batch &amp; expiry management.</p></div>
      <div class="feature"><span class="ic">💰</span><h3>Wholesale Pricing</h3><p>Real bulk rates with negotiable slab pricing for large and repeat buyers.</p></div>
      <div class="feature"><span class="ic">🧾</span><h3>GST Invoicing</h3><p>Proper GST tax invoices with HSN codes on every order.</p></div>
      <div class="feature"><span class="ic">🤝</span><h3>Retail Partnerships</h3><p>Flexible credit terms for regular kirana stores, hotels and institutions.</p></div>
    </div>
  </div>
</section>

<section>
  <div class="container">
    <div class="section-head"><span class="eyebrow">Our Network</span><h2>Five Branches Across the Region</h2></div>
    <div class="branch-cards">
      <?php foreach ($branches as $b): ?>
        <div class="branch-card">
          <h3><?= e($b['name']) ?></h3>
          <p><?= e($b['address']) ?></p>
          <?php if ($b['phone']): ?><p>📞 <?= e($b['phone']) ?></p><?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
