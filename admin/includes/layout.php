<?php
/** Admin shell. Set $admin_title before including. Call admin_footer() at end. */
$admin_title = $admin_title ?? 'Admin';
$me = admin_user();
$cur = basename($_SERVER['SCRIPT_NAME'] ?? '');
$menu = [
    'dashboard.php'  => ['📊', 'Dashboard'],
    'products.php'   => ['📦', 'Products'],
    'categories.php' => ['🗂️', 'Categories'],
    'brands.php'     => ['🏷️', 'Brands'],
    'orders.php'     => ['🧾', 'Orders'],
    'messages.php'   => ['✉️', 'Messages'],
    'gallery.php'    => ['🖼️', 'Gallery'],
    'banners.php'    => ['🎯', 'Banners'],
    'faq.php'        => ['❓', 'FAQ'],
    'branches.php'   => ['📍', 'Branches'],
    'company.php'    => ['🏢', 'Company Info'],
    'password.php'   => ['🔑', 'Change Password'],
];
$f = flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex,nofollow">
<title><?= e($admin_title) ?> — DAR SALES Admin</title>
<link rel="icon" type="image/svg+xml" href="../assets/images/favicon.svg">
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="admin.css">
</head>
<body class="admin-body">
<div class="admin-shell">
  <aside class="admin-sidebar" id="adminSidebar">
    <div class="admin-brand">
      <span class="brand-mark">DS</span>
      <div><strong>DAR SALES</strong><em>Admin Panel</em></div>
    </div>
    <nav class="admin-nav">
      <?php foreach ($menu as $file => $m): ?>
        <a href="<?= $file ?>" class="<?= $cur === $file ? 'active' : '' ?>"><span><?= $m[0] ?></span> <?= e($m[1]) ?></a>
      <?php endforeach; ?>
      <a href="../index.php" target="_blank">🌐 View Website</a>
      <a href="logout.php" class="danger">🚪 Logout</a>
    </nav>
  </aside>
  <div class="admin-main">
    <header class="admin-topbar">
      <button class="admin-burger" onclick="document.getElementById('adminSidebar').classList.toggle('open')">☰</button>
      <h1><?= e($admin_title) ?></h1>
      <div class="admin-user">👤 <?= e($me['username'] ?? '') ?></div>
    </header>
    <div class="admin-content">
      <?php if ($f): ?><div class="alert alert-<?= $f['type'] === 'err' ? 'err' : 'ok' ?>"><?= e($f['msg']) ?></div><?php endif; ?>
