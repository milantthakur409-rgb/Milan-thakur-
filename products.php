<?php
require_once __DIR__ . '/includes/functions.php';
$S = settings();

$page_title = 'Products — 190+ Wholesale Grocery Items | ' . ($S['company_name'] ?? 'DAR SALES');
$page_desc  = 'Browse our full wholesale catalogue: rice, atta, pulses, oils, ghee, tea, spices, dry fruits, biscuits, household and personal care — with price, GST, HSN and SKU.';
$canonical  = 'products.php';

$catSlug   = $_GET['cat'] ?? '';
$categories = db_all('SELECT * FROM categories WHERE active=1 ORDER BY sort_order');
$brands     = db_all('SELECT DISTINCT b.* FROM brands b JOIN products p ON p.brand_id=b.id WHERE b.active=1 AND p.active=1 ORDER BY b.name');
$products   = db_all('SELECT p.*, b.name AS brand_name, c.name AS cat_name, c.slug AS cat_slug
                      FROM products p LEFT JOIN brands b ON b.id=p.brand_id LEFT JOIN categories c ON c.id=p.category_id
                      WHERE p.active=1 ORDER BY p.featured DESC, p.name');

$selectedCatId = '';
foreach ($categories as $c) { if ($c['slug'] === $catSlug) { $selectedCatId = $c['id']; } }

include __DIR__ . '/includes/header.php';
?>
<div class="pagebanner">
  <div class="container">
    <div class="breadcrumb"><a href="index.php">Home</a> / Products</div>
    <h1>Wholesale Product Catalogue</h1>
    <p>Every item shows its actual GST rate, HSN code and SKU. Prices are indicative wholesale rates — contact us for bulk slab pricing.</p>
  </div>
</div>

<section>
  <div class="container">
    <div class="toolbar">
      <input type="search" id="pSearch" placeholder="🔍 Search by name, brand or SKU…" aria-label="Search products">
      <select id="pCat" aria-label="Filter by category">
        <option value="">All Categories</option>
        <?php foreach ($categories as $c): ?>
          <option value="<?= e($c['id']) ?>" <?= $selectedCatId == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
        <?php endforeach; ?>
      </select>
      <select id="pBrand" aria-label="Filter by brand">
        <option value="">All Brands</option>
        <?php foreach ($brands as $b): ?>
          <option value="<?= e($b['id']) ?>"><?= e($b['name']) ?></option>
        <?php endforeach; ?>
      </select>
      <select id="pSort" aria-label="Sort products">
        <option value="">Sort: Featured</option>
        <option value="name">Name (A–Z)</option>
        <option value="price-asc">Price (Low → High)</option>
        <option value="price-desc">Price (High → Low)</option>
      </select>
    </div>
    <p class="result-count" id="resultCount"><?= count($products) ?> products found</p>
    <div class="product-grid" id="productGrid">
      <?php foreach ($products as $p): include __DIR__ . '/includes/product_card.php'; endforeach; ?>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
