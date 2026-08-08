<?php
require_once __DIR__ . '/includes/functions.php';
$S = settings();
$page_title = 'Gallery — ' . ($S['company_name'] ?? 'DAR SALES') . ' Wholesale Grocery';
$page_desc  = 'A look inside DAR SALES — our wholesale grocery stock, branches and supply operations across Bhaderwah, Kishtwar, Doda, Sungli and Jammu.';
$canonical  = 'gallery.php';
$items = db_all('SELECT * FROM gallery WHERE active=1 ORDER BY sort_order, id DESC');
$cats  = db_all('SELECT * FROM categories WHERE active=1 ORDER BY sort_order');
include __DIR__ . '/includes/header.php';
?>
<div class="pagebanner">
  <div class="container">
    <div class="breadcrumb"><a href="index.php">Home</a> / Gallery</div>
    <h1>Gallery</h1>
    <p>Our wholesale operations, product range and branches.</p>
  </div>
</div>

<section>
  <div class="container">
    <?php if ($items): ?>
      <div class="gallery-grid">
        <?php foreach ($items as $g): ?>
          <figure class="gallery-item">
            <img src="uploads/gallery/<?= e($g['image']) ?>" alt="<?= e($g['title'] ?: 'DAR SALES gallery image') ?>" loading="lazy">
            <?php if ($g['caption']): ?><figcaption><?= e($g['caption']) ?></figcaption><?php endif; ?>
          </figure>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="alert alert-ok">Photo gallery coming soon. Meanwhile, explore our product range by category below.</div>
      <div class="cat-grid mt-2">
        <?php foreach ($cats as $c): ?>
          <a class="cat-card" href="products.php?cat=<?= e($c['slug']) ?>">
            <span class="ic"><?= e($c['icon'] ?: '🛒') ?></span>
            <strong><?= e($c['name']) ?></strong>
            <span><?= e($c['description']) ?></span>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
