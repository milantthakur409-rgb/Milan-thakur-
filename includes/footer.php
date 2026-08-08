</main>
<?php $S = settings(); ?>
<footer class="site-footer">
  <div class="container footer-grid">
    <div class="footer-col">
      <div class="brand footer-brand">
        <span class="brand-mark" aria-hidden="true">DS</span>
        <span class="brand-text"><strong>DAR SALES</strong><em>COMPANY PVT. LTD.</em></span>
      </div>
      <p><?= e($S['about_short'] ?? '') ?></p>
      <p class="footer-gst">GSTIN: <strong><?= e($S['gstin'] ?? '') ?></strong></p>
    </div>
    <div class="footer-col">
      <h4>Quick Links</h4>
      <ul class="footer-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="about.php">About Us</a></li>
        <li><a href="products.php">Products</a></li>
        <li><a href="gallery.php">Gallery</a></li>
        <li><a href="bulk-order.php">Bulk Order</a></li>
        <li><a href="faq.php">FAQ</a></li>
        <li><a href="contact.php">Contact</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Our Branches</h4>
      <ul class="footer-links">
        <?php foreach (db_all('SELECT name FROM branches WHERE active=1 ORDER BY sort_order') as $b): ?>
          <li>📍 <?= e($b['name']) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Get in Touch</h4>
      <ul class="footer-links">
        <li><a href="tel:<?= e(preg_replace('/\s+/', '', $S['phone'] ?? '')) ?>">📞 <?= e($S['phone'] ?? '') ?></a></li>
        <li><a href="<?= e(whatsapp_link('Hello DAR SALES, I would like a wholesale quotation.')) ?>" target="_blank" rel="noopener">💬 WhatsApp</a></li>
        <li><a href="mailto:<?= e($S['email'] ?? '') ?>">✉️ <?= e($S['email'] ?? '') ?></a></li>
        <li>🕒 <?= e($S['business_hours'] ?? '') ?></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <div class="container">
      <p>&copy; <?= date('Y') ?> <?= e($S['company_name'] ?? 'DAR SALES COMPANY PVT. LTD.') ?>. All rights reserved.</p>
      <p><?= e($S['tagline'] ?? '') ?></p>
    </div>
  </div>
</footer>

<!-- Floating contact buttons -->
<div class="float-actions" aria-label="Quick contact">
  <a class="fab fab-wa" href="<?= e(whatsapp_link('Hello DAR SALES, I would like a wholesale quotation.')) ?>" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">💬</a>
  <a class="fab fab-call" href="tel:<?= e(preg_replace('/\s+/', '', $S['phone'] ?? '')) ?>" aria-label="Call us">📞</a>
</div>

<script src="assets/js/main.js" defer></script>
</body>
</html>
