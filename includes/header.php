<?php
/**
 * Public site header — nav, SEO meta, Open Graph, JSON-LD schema.
 * Set these before including:  $page_title, $page_desc, $canonical (path),
 * optional $og_image, $extra_head, $body_schema (array for JSON-LD).
 */
require_once __DIR__ . '/functions.php';
boot_session();

$S            = settings();
$company      = $S['company_name'] ?? 'DAR SALES COMPANY PVT. LTD.';
$page_title   = $page_title ?? $company;
$page_desc    = $page_desc  ?? ($S['about_short'] ?? '');
$canonicalUrl = rtrim(SITE_URL, '/') . '/' . ltrim(($canonical ?? current_page()), '/');
$ogImage      = $og_image ?? (rtrim(SITE_URL, '/') . '/assets/images/og-cover.svg');

$nav = [
    'index.php'      => 'Home',
    'about.php'      => 'About',
    'products.php'   => 'Products',
    'gallery.php'    => 'Gallery',
    'bulk-order.php'  => 'Bulk Order',
    'faq.php'        => 'FAQ',
    'contact.php'    => 'Contact',
];
$cur = current_page();

// Organization JSON-LD (site-wide)
$orgSchema = [
    '@context' => 'https://schema.org',
    '@type'    => 'GroceryStore',
    'name'     => $company,
    'image'    => $ogImage,
    'url'      => rtrim(SITE_URL, '/'),
    'telephone'=> $S['phone'] ?? '',
    'email'    => $S['email'] ?? '',
    'priceRange' => '₹₹',
    'founder'  => ['@type' => 'Person', 'name' => $S['owner'] ?? ''],
    'foundingDate' => $S['since'] ?? '',
    'taxID'    => $S['gstin'] ?? '',
    'address'  => [
        '@type' => 'PostalAddress',
        'streetAddress'   => $S['address'] ?? '',
        'addressLocality' => 'Bhaderwah',
        'addressRegion'   => 'Jammu & Kashmir',
        'addressCountry'  => 'IN',
    ],
    'areaServed' => ['Bhaderwah', 'Kishtwar', 'Doda', 'Sungli', 'Jammu'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($page_title) ?></title>
<meta name="description" content="<?= e($page_desc) ?>">
<meta name="robots" content="index,follow">
<meta name="author" content="<?= e($company) ?>">
<link rel="canonical" href="<?= e($canonicalUrl) ?>">
<!-- Open Graph -->
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= e($company) ?>">
<meta property="og:title" content="<?= e($page_title) ?>">
<meta property="og:description" content="<?= e($page_desc) ?>">
<meta property="og:url" content="<?= e($canonicalUrl) ?>">
<meta property="og:image" content="<?= e($ogImage) ?>">
<meta property="og:locale" content="en_IN">
<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($page_title) ?>">
<meta name="twitter:description" content="<?= e($page_desc) ?>">
<meta name="twitter:image" content="<?= e($ogImage) ?>">
<!-- Theme -->
<meta name="theme-color" content="#1b5e20">
<link rel="icon" type="image/svg+xml" href="assets/images/favicon.svg">
<link rel="stylesheet" href="assets/css/style.css">
<script type="application/ld+json"><?= json_encode($orgSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<?php if (!empty($body_schema)): ?>
<script type="application/ld+json"><?= json_encode($body_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<?php endif; ?>
<?= $extra_head ?? '' ?>
<script>
// Apply saved theme before paint to avoid flash
(function(){try{var t=localStorage.getItem('ds-theme');if(t==='dark')document.documentElement.setAttribute('data-theme','dark');}catch(e){}})();
</script>
</head>
<body>
<a href="#main" class="skip-link">Skip to content</a>
<header class="site-header">
  <div class="container header-inner">
    <a href="index.php" class="brand" aria-label="<?= e($company) ?> home">
      <span class="brand-mark" aria-hidden="true">DS</span>
      <span class="brand-text">
        <strong>DAR SALES</strong>
        <em>Wholesale Grocery • Since <?= e($S['since'] ?? '2018') ?></em>
      </span>
    </a>
    <nav class="main-nav" aria-label="Primary">
      <button class="nav-toggle" aria-expanded="false" aria-controls="navmenu" aria-label="Toggle menu">
        <span></span><span></span><span></span>
      </button>
      <ul id="navmenu" class="nav-menu">
        <?php foreach ($nav as $file => $label): ?>
          <li><a href="<?= $file ?>"<?= $cur === $file ? ' class="active" aria-current="page"' : '' ?>><?= e($label) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </nav>
    <div class="header-actions">
      <button class="theme-toggle" id="themeToggle" aria-label="Toggle dark mode" title="Toggle dark mode">🌙</button>
      <a class="btn btn-call" href="tel:<?= e(preg_replace('/\s+/', '', $S['phone'] ?? '')) ?>">📞 Call</a>
    </div>
  </div>
</header>
<main id="main">
