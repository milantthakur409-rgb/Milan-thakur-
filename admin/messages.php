<?php
require_once __DIR__ . '/includes/auth.php';
require_admin();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!csrf_check()) { flash('Session expired.', 'err'); redirect('messages.php'); }
    $do = $_POST['do'] ?? '';
    if ($do === 'read')   { db_exec('UPDATE contact_messages SET is_read=1 WHERE id=?', [(int)$_POST['id']]); }
    if ($do === 'unread') { db_exec('UPDATE contact_messages SET is_read=0 WHERE id=?', [(int)$_POST['id']]); }
    if ($do === 'delete') { db_exec('DELETE FROM contact_messages WHERE id=?', [(int)$_POST['id']]); flash('Message deleted.'); }
    redirect('messages.php');
}
$rows = db_all('SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 300');
$admin_title = 'Messages';
include __DIR__ . '/includes/layout.php';
?>
<div class="panel-head"><h2>Contact Messages (<?= count($rows) ?>)</h2></div>
<div class="table-wrap"><table class="data">
  <thead><tr><th>From</th><th>Subject / Message</th><th>Received</th><th>Status</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr style="<?= $r['is_read'] ? '' : 'font-weight:600' ?>">
      <td><?= e($r['name']) ?><br><small style="color:var(--muted)">
        <?php if ($r['phone']): ?>📞 <?= e($r['phone']) ?><br><?php endif; ?>
        <?php if ($r['email']): ?>✉️ <?= e($r['email']) ?><?php endif; ?></small></td>
      <td><?php if ($r['subject']): ?><strong><?= e($r['subject']) ?></strong><br><?php endif; ?><span style="color:var(--muted);font-weight:400"><?= nl2br(e($r['message'])) ?></span></td>
      <td><?= e(date('d M Y, H:i', strtotime($r['created_at']))) ?></td>
      <td><span class="pill <?= $r['is_read'] ? 'on' : 'new' ?>"><?= $r['is_read'] ? 'Read' : 'New' ?></span></td>
      <td><div class="row-actions">
        <?php if ($r['email']): ?><a class="edit" href="mailto:<?= e($r['email']) ?>">Reply</a><?php endif; ?>
        <form method="post" action="messages.php"><?= csrf_field() ?><input type="hidden" name="do" value="<?= $r['is_read'] ? 'unread' : 'read' ?>"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="edit"><?= $r['is_read'] ? 'Mark unread' : 'Mark read' ?></button></form>
        <form method="post" action="messages.php" onsubmit="return confirm('Delete this message?')"><?= csrf_field() ?><input type="hidden" name="do" value="delete"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="del">Delete</button></form>
      </div></td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="5" style="text-align:center;color:var(--muted);padding:2rem">No messages yet.</td></tr><?php endif; ?>
  </tbody>
</table></div>
<?php include __DIR__ . '/includes/layout_end.php'; ?>
