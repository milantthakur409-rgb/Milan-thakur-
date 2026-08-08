<?php
require_once __DIR__ . '/includes/functions.php';
http_response_code(404);
$S = settings();
$page_title = 'Page Not Found (404) — ' . ($S['company_name'] ?? 'DAR SALES');
$page_desc  = 'The page you are looking for could not be found.';
$canonical  = '404.php';
include __DIR__ . '/includes/header.php';
?>
<section class="notfound">
  <div class="container">
    <div class="big">404</div>
    <h1>Oops! Page not found</h1>
    <p style="color:var(--muted);max-width:520px;margin:.6rem auto 1.6rem">
      The page you're looking for may have been moved or no longer exists. Let's get you back to shopping.</p>
    <div class="hero-cta" style="justify-content:center">
      <a class="btn btn-primary" href="index.php">← Back to Home</a>
      <a class="btn btn-gold" href="products.php">Browse Products</a>
      <a class="btn btn-wa" href="<?= e(whatsapp_link(time_greeting() . ' DAR SALES, I need some help.')) ?>" target="_blank" rel="noopener">💬 WhatsApp</a>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
