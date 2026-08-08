<?php
require_once __DIR__ . '/includes/functions.php';
$S = settings();
$page_title = 'FAQ — Wholesale Orders, Delivery & GST | ' . ($S['company_name'] ?? 'DAR SALES');
$page_desc  = 'Answers to common questions about minimum orders, delivery areas, GST invoices, payments and becoming a retail partner with DAR SALES.';
$canonical  = 'faq.php';
$faqs = db_all('SELECT * FROM faqs WHERE active=1 ORDER BY sort_order, id');

$body_schema = [
    '@context' => 'https://schema.org',
    '@type'    => 'FAQPage',
    'mainEntity' => array_map(function ($f) {
        return [
            '@type' => 'Question',
            'name'  => $f['question'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['answer']],
        ];
    }, $faqs),
];
include __DIR__ . '/includes/header.php';
?>
<div class="pagebanner">
  <div class="container">
    <div class="breadcrumb"><a href="index.php">Home</a> / FAQ</div>
    <h1>Frequently Asked Questions</h1>
    <p>Everything you need to know about ordering wholesale from us.</p>
  </div>
</div>

<section>
  <div class="container">
    <div class="faq-list">
      <?php foreach ($faqs as $f): ?>
        <div class="faq-item">
          <button class="faq-q" aria-expanded="false"><span><?= e($f['question']) ?></span><span class="chev">▾</span></button>
          <div class="faq-a"><div><?= nl2br(e($f['answer'])) ?></div></div>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="cta-band mt-3">
      <h2>Still have a question?</h2>
      <p>Reach us on WhatsApp or call — we're happy to help with quotes and partnerships.</p>
      <div class="hero-cta" style="justify-content:center">
        <a class="btn btn-gold" href="<?= e(whatsapp_link(time_greeting() . ' DAR SALES, I have a question about wholesale ordering.')) ?>" target="_blank" rel="noopener">💬 WhatsApp</a>
        <a class="btn btn-outline" href="tel:<?= e(preg_replace('/\s+/', '', $S['phone'] ?? '')) ?>">📞 Call Us</a>
      </div>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
