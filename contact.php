<?php
require_once __DIR__ . '/includes/functions.php';
boot_session();
$S = settings();
$page_title = 'Contact Us — ' . ($S['company_name'] ?? 'DAR SALES') . ' | Bhaderwah, J&K';
$page_desc  = 'Contact DAR SALES for wholesale grocery supply. Call, WhatsApp or email us, or visit any of our five branches across Bhaderwah, Kishtwar, Doda, Sungli and Jammu.';
$canonical  = 'contact.php';

$sent = false; $error = '';
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!csrf_check()) {
        $error = 'Your session expired. Please refresh and try again.';
    } else {
        $name    = trim($_POST['name'] ?? '');
        $email   = trim($_POST['email'] ?? '');
        $phone   = trim($_POST['phone'] ?? '');
        $subject = trim($_POST['subject'] ?? '');
        $message = trim($_POST['message'] ?? '');
        if ($name === '' || $message === '') {
            $error = 'Please enter your name and a message.';
        } elseif ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } else {
            db_exec('INSERT INTO contact_messages (name,email,phone,subject,message) VALUES (?,?,?,?,?)',
                [$name, $email, $phone, $subject, $message]);
            $sent = true;
        }
    }
}
$branches = db_all('SELECT * FROM branches WHERE active=1 ORDER BY sort_order');
$mapEmbed = $S['map_embed'] ?? 'https://www.google.com/maps?q=Bhaderwah,Jammu+and+Kashmir&output=embed';
include __DIR__ . '/includes/header.php';
?>
<div class="pagebanner">
  <div class="container">
    <div class="breadcrumb"><a href="index.php">Home</a> / Contact</div>
    <h1>Get in Touch</h1>
    <p>We'd love to help with your wholesale requirements and quotations.</p>
  </div>
</div>

<section>
  <div class="container contact-grid">
    <div>
      <div class="info-list">
        <a class="row" href="tel:<?= e(preg_replace('/\s+/', '', $S['phone'] ?? '')) ?>">
          <span class="ic">📞</span><span><strong>Call Us</strong><span><?= e($S['phone'] ?? '') ?></span></span></a>
        <a class="row" href="<?= e(whatsapp_link(time_greeting() . ' DAR SALES, I would like a wholesale quotation.')) ?>" target="_blank" rel="noopener">
          <span class="ic">💬</span><span><strong>WhatsApp</strong><span><?= e($S['phone'] ?? '') ?></span></span></a>
        <a class="row" href="mailto:<?= e($S['email'] ?? '') ?>">
          <span class="ic">✉️</span><span><strong>Email</strong><span><?= e($S['email'] ?? '') ?></span></span></a>
        <div class="row"><span class="ic">📍</span><span><strong>Head Office</strong><span><?= e($S['address'] ?? '') ?></span></span></div>
        <div class="row"><span class="ic">🧾</span><span><strong>GSTIN</strong><span><?= e($S['gstin'] ?? '') ?></span></span></div>
        <div class="row"><span class="ic">🕒</span><span><strong>Business Hours</strong><span><?= e($S['business_hours'] ?? '') ?></span></span></div>
      </div>
    </div>

    <div class="form-card">
      <h2 style="margin-bottom:1rem">Send us a Message</h2>
      <?php if ($sent): ?>
        <div class="alert alert-ok">✅ Thank you! Your message has been received. We'll get back to you soon.</div>
      <?php elseif ($error): ?>
        <div class="alert alert-err"><?= e($error) ?></div>
      <?php endif; ?>
      <form method="post" action="contact.php" novalidate>
        <?= csrf_field() ?>
        <div class="grid-2">
          <div class="field"><label for="name">Name *</label><input id="name" name="name" required value="<?= e($_POST['name'] ?? '') ?>"></div>
          <div class="field"><label for="phone">Phone</label><input id="phone" name="phone" type="tel" value="<?= e($_POST['phone'] ?? '') ?>"></div>
        </div>
        <div class="grid-2">
          <div class="field"><label for="email">Email</label><input id="email" name="email" type="email" value="<?= e($_POST['email'] ?? '') ?>"></div>
          <div class="field"><label for="subject">Subject</label><input id="subject" name="subject" value="<?= e($_POST['subject'] ?? '') ?>"></div>
        </div>
        <div class="field"><label for="message">Message *</label><textarea id="message" name="message" required><?= e($_POST['message'] ?? '') ?></textarea></div>
        <button type="submit" class="btn btn-primary btn-block">Send Message</button>
      </form>
    </div>
  </div>
</section>

<section style="padding-top:0">
  <div class="container">
    <div class="section-head"><span class="eyebrow">Find Us</span><h2>Our Location</h2></div>
    <div class="map-wrap">
      <iframe src="<?= e($mapEmbed) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="DAR SALES location map" allowfullscreen></iframe>
    </div>
    <div class="section-head mt-3"><h2>All Branches</h2></div>
    <div class="branch-cards">
      <?php foreach ($branches as $b): ?>
        <div class="branch-card">
          <h3><?= e($b['name']) ?></h3>
          <p><?= e($b['address']) ?></p>
          <?php if ($b['phone']): ?><p>📞 <a href="tel:<?= e(preg_replace('/\s+/', '', $b['phone'])) ?>"><?= e($b['phone']) ?></a></p><?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
