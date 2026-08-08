<?php
/** Renders one product card. Expects $p (assoc row with brand_name, cat_name optional). */
$inStock = ((int)$p['stock'] > 0) && strtolower($p['availability']) !== 'out of stock';
$waMsg = time_greeting() . " DAR SALES, I'm interested in this product:\n\n"
       . $p['name'] . " (" . $p['unit'] . ")\n"
       . "SKU: " . $p['sku'] . " | HSN: " . ($p['hsn'] ?? '') . " | GST: " . gst_fmt($p['gst_rate']) . "%\n"
       . "Price: " . money($p['price']) . " per " . $p['unit'] . "\n\n"
       . "Please share wholesale/bulk pricing and availability.";
?>
<article class="product-card"
  data-name="<?= e($p['name']) ?>"
  data-sku="<?= e($p['sku']) ?>"
  data-brand="<?= e($p['brand_id'] ?? '') ?>"
  data-brandname="<?= e($p['brand_name'] ?? '') ?>"
  data-cat="<?= e($p['category_id'] ?? '') ?>"
  data-price="<?= e($p['price']) ?>">
  <div class="product-media">
    <img src="<?= product_image($p) ?>" alt="<?= e($p['name']) ?> — <?= e($p['unit']) ?> wholesale pack" loading="lazy" width="400" height="300">
    <?php if (!empty($p['featured'])): ?><span class="badge">★ Popular</span><?php endif; ?>
    <?php if (!$inStock): ?><span class="badge badge-oos">Out of Stock</span><?php endif; ?>
  </div>
  <div class="product-body">
    <?php if (!empty($p['brand_name'])): ?><span class="brandline"><?= e($p['brand_name']) ?></span><?php endif; ?>
    <h3><?= e($p['name']) ?></h3>
    <div class="meta-row">
      <span>SKU: <?= e($p['sku']) ?></span>
      <span>HSN: <?= e($p['hsn'] ?: '—') ?></span>
      <span>GST: <?= e(gst_fmt($p['gst_rate'])) ?>%</span>
    </div>
    <div class="price-row">
      <span class="price"><?= money0($p['price']) ?></span>
      <span class="unit">/ <?= e($p['unit']) ?></span>
      <?php if (!empty($p['mrp']) && (float)$p['mrp'] > (float)$p['price']): ?>
        <span class="mrp"><?= money0($p['mrp']) ?></span>
      <?php endif; ?>
    </div>
    <span class="gst-note">+ <?= e(gst_fmt($p['gst_rate'])) ?>% GST = <?= money(price_incl_gst($p['price'], $p['gst_rate'])) ?> incl.</span>
    <span class="avail <?= $inStock ? 'in' : 'out' ?>"><?= $inStock ? '● In Stock' : '● Out of Stock' ?></span>
    <div class="product-actions">
      <a class="btn btn-wa btn-sm" href="<?= e(whatsapp_link($waMsg)) ?>" target="_blank" rel="noopener">💬 Enquire</a>
      <a class="btn btn-outline btn-sm" href="bulk-order.php">+ Bulk</a>
    </div>
  </div>
</article>
