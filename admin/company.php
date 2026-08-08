<?php
require_once __DIR__ . '/includes/auth.php';
require_admin();

// Editable settings (key => [label, type])
$fields = [
    'company_name'   => ['Company Name', 'text'],
    'tagline'        => ['Tagline', 'text'],
    'owner'          => ['Owner', 'text'],
    'since'          => ['Established Year', 'text'],
    'gstin'          => ['GSTIN', 'text'],
    'phone'          => ['Phone', 'text'],
    'whatsapp'       => ['WhatsApp Number (digits, with country code)', 'text'],
    'email'          => ['Email', 'text'],
    'website'        => ['Website', 'text'],
    'address'        => ['Head Office Address', 'text'],
    'business_hours' => ['Business Hours', 'text'],
    'facebook'       => ['Facebook URL', 'text'],
    'instagram'      => ['Instagram URL', 'text'],
    'map_embed'      => ['Google Maps Embed URL (Contact page)', 'text'],
    'about_short'    => ['About (short — used in footer & meta)', 'textarea'],
    'about_long'     => ['About (long — About page, blank line between paragraphs)', 'textarea'],
    'razorpay_enabled' => ['Enable Online Payments (Razorpay) — 1 = on, 0 = off', 'text'],
];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!csrf_check()) { flash('Session expired.', 'err'); redirect('company.php'); }
    foreach ($fields as $key => $meta) {
        if (array_key_exists($key, $_POST)) {
            $val = trim((string)$_POST[$key]);
            if ($key === 'whatsapp') { $val = preg_replace('/\D+/', '', $val); }
            db_exec('INSERT INTO settings (skey,sval) VALUES (?,?) ON DUPLICATE KEY UPDATE sval=VALUES(sval)', [$key, $val]);
        }
    }
    flash('Company information saved.');
    redirect('company.php');
}
$S = settings();
$admin_title = 'Company Info';
include __DIR__ . '/includes/layout.php';
?>
<div class="panel">
  <h2>Company &amp; Site Settings</h2>
  <p class="hint" style="margin-bottom:1rem">These values drive the whole website — header, footer, contact page, meta tags and WhatsApp messages. Changes go live instantly.</p>
  <form method="post" action="company.php">
    <?= csrf_field() ?>
    <div class="form-grid">
      <?php foreach ($fields as $key => $meta): [$label, $type] = $meta; ?>
        <div class="field <?= $type === 'textarea' ? 'full' : '' ?>">
          <label><?= e($label) ?></label>
          <?php if ($type === 'textarea'): ?>
            <textarea name="<?= e($key) ?>" style="min-height:120px"><?= e($S[$key] ?? '') ?></textarea>
          <?php else: ?>
            <input name="<?= e($key) ?>" value="<?= e($S[$key] ?? '') ?>">
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
    <button class="btn btn-primary" type="submit">💾 Save All Settings</button>
  </form>
</div>
<?php include __DIR__ . '/includes/layout_end.php'; ?>
