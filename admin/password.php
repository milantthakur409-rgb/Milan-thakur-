<?php
require_once __DIR__ . '/includes/auth.php';
require_admin();

$msg = ''; $type = 'ok';
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!csrf_check()) {
        $msg = 'Session expired.'; $type = 'err';
    } else {
        $cur = (string)($_POST['current'] ?? '');
        $new = (string)($_POST['new'] ?? '');
        $conf = (string)($_POST['confirm'] ?? '');
        $me = admin_user();
        $row = db_one('SELECT * FROM admins WHERE id=?', [$me['id']]);
        if (!$row || !password_verify($cur, $row['password_hash'])) {
            $msg = 'Current password is incorrect.'; $type = 'err';
        } elseif (strlen($new) < 8) {
            $msg = 'New password must be at least 8 characters.'; $type = 'err';
        } elseif ($new !== $conf) {
            $msg = 'New passwords do not match.'; $type = 'err';
        } else {
            db_exec('UPDATE admins SET password_hash=? WHERE id=?', [password_hash($new, PASSWORD_BCRYPT), $me['id']]);
            $msg = 'Password changed successfully.';
        }
    }
}
$admin_title = 'Change Password';
include __DIR__ . '/includes/layout.php';
?>
<div class="panel" style="max-width:520px">
  <h2>Change Admin Password</h2>
  <?php if ($msg): ?><div class="alert alert-<?= $type === 'err' ? 'err' : 'ok' ?>"><?= e($msg) ?></div><?php endif; ?>
  <form method="post" action="password.php" autocomplete="off">
    <?= csrf_field() ?>
    <div class="field"><label>Current Password</label><input name="current" type="password" required></div>
    <div class="field"><label>New Password</label><input name="new" type="password" required minlength="8"><p class="hint">At least 8 characters. Use a strong, unique password.</p></div>
    <div class="field"><label>Confirm New Password</label><input name="confirm" type="password" required></div>
    <button class="btn btn-primary" type="submit">🔑 Update Password</button>
  </form>
</div>
<?php include __DIR__ . '/includes/layout_end.php'; ?>
