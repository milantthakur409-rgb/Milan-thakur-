<?php
require_once __DIR__ . '/includes/auth.php';
require_admin();
require_once __DIR__ . '/includes/upload.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!csrf_check()) { flash('Session expired.', 'err'); redirect('gallery.php'); }
    $do = $_POST['do'] ?? '';
    if ($do === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $img = handle_upload('image', 'gallery');
        if ($img === false) { flash('Image upload failed (jpg/png/webp/gif, max 3MB).', 'err'); redirect('gallery.php'); }
        $title = trim($_POST['title'] ?? ''); $cap = trim($_POST['caption'] ?? ''); $so = (int)($_POST['sort_order'] ?? 0); $ac = isset($_POST['active']) ? 1 : 0;
        if ($id) {
            if ($img) db_exec('UPDATE gallery SET title=?,caption=?,sort_order=?,active=?,image=? WHERE id=?', [$title, $cap, $so, $ac, $img, $id]);
            else      db_exec('UPDATE gallery SET title=?,caption=?,sort_order=?,active=? WHERE id=?', [$title, $cap, $so, $ac, $id]);
            flash('Gallery item updated.');
        } else {
            if (!$img) { flash('Please choose an image.', 'err'); redirect('gallery.php'); }
            db_exec('INSERT INTO gallery (title,image,caption,sort_order,active) VALUES (?,?,?,?,?)', [$title, $img, $cap, $so, $ac]);
            flash('Image added to gallery.');
        }
    } elseif ($do === 'delete') {
        db_exec('DELETE FROM gallery WHERE id=?', [(int)$_POST['id']]);
        flash('Gallery item deleted.');
    }
    redirect('gallery.php');
}
$rows = db_all('SELECT * FROM gallery ORDER BY sort_order,id DESC');
$edit = isset($_GET['id']) ? db_one('SELECT * FROM gallery WHERE id=?', [(int)$_GET['id']]) : null;
$admin_title = 'Gallery';
include __DIR__ . '/includes/layout.php';
?>
<div class="panel">
  <h2><?= $edit ? 'Edit Gallery Item' : 'Add Gallery Image' ?></h2>
  <form method="post" action="gallery.php" enctype="multipart/form-data">
    <?= csrf_field() ?><input type="hidden" name="do" value="save"><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
    <div class="form-grid">
      <div class="field"><label>Title</label><input name="title" value="<?= e($edit['title'] ?? '') ?>"></div>
      <div class="field"><label>Caption</label><input name="caption" value="<?= e($edit['caption'] ?? '') ?>"></div>
      <div class="field full"><label>Image <?= $edit ? '(leave empty to keep current)' : '*' ?></label>
        <?php if (!empty($edit['image'])): ?><img src="../uploads/gallery/<?= e($edit['image']) ?>" class="thumb" style="width:80px;height:80px;margin-bottom:.5rem" alt=""><?php endif; ?>
        <input type="file" name="image" accept="image/*"></div>
      <div class="field"><label>Sort Order</label><input name="sort_order" type="number" value="<?= e($edit['sort_order'] ?? 0) ?>"></div>
      <div class="field"><label><input type="checkbox" name="active" value="1" <?= (!$edit || $edit['active']) ? 'checked' : '' ?>> Active</label></div>
    </div>
    <button class="btn btn-primary" type="submit">💾 Save</button>
    <?php if ($edit): ?><a class="btn btn-outline" href="gallery.php">Cancel</a><?php endif; ?>
  </form>
</div>
<div class="table-wrap"><table class="data">
  <thead><tr><th>Image</th><th>Title / Caption</th><th>Order</th><th>Status</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr><td><img class="thumb" src="../uploads/gallery/<?= e($r['image']) ?>" alt=""></td>
      <td><strong><?= e($r['title']) ?></strong><br><small style="color:var(--muted)"><?= e($r['caption']) ?></small></td>
      <td><?= (int)$r['sort_order'] ?></td><td><span class="pill <?= $r['active'] ? 'on' : 'off' ?>"><?= $r['active'] ? 'Active' : 'Hidden' ?></span></td>
      <td><div class="row-actions"><a class="edit" href="gallery.php?id=<?= $r['id'] ?>">Edit</a>
        <form method="post" action="gallery.php" onsubmit="return confirm('Delete this image?')"><?= csrf_field() ?><input type="hidden" name="do" value="delete"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="del">Delete</button></form>
      </div></td></tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="5" style="text-align:center;color:var(--muted);padding:1.5rem">No gallery images yet.</td></tr><?php endif; ?>
  </tbody>
</table></div>
<?php include __DIR__ . '/includes/layout_end.php'; ?>
