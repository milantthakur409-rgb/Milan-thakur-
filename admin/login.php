<?php
require_once __DIR__ . '/includes/auth.php';
if (admin_logged_in()) {
    redirect('dashboard.php');
}
$error = '';
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!csrf_check()) {
        $error = 'Session expired. Please try again.';
    } else {
        $u = trim($_POST['username'] ?? '');
        $p = (string)($_POST['password'] ?? '');
        // basic brute-force slowdown
        if (admin_login($u, $p)) {
            redirect('dashboard.php');
        }
        usleep(400000);
        $error = 'Invalid username or password.';
    }
}
$token = csrf_token();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex,nofollow">
<title>Admin Login — DAR SALES</title>
<link rel="icon" type="image/svg+xml" href="../assets/images/favicon.svg">
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="admin.css">
</head>
<body>
<div class="login-wrap">
  <form class="login-card" method="post" action="login.php" autocomplete="off">
    <span class="brand-mark" style="display:grid">DS</span>
    <h1>Admin Login</h1>
    <p class="sub">DAR SALES COMPANY PVT. LTD.</p>
    <?php if ($error): ?><div class="alert alert-err"><?= e($error) ?></div><?php endif; ?>
    <input type="hidden" name="csrf" value="<?= e($token) ?>">
    <div class="field"><label for="username">Username</label><input id="username" name="username" required autofocus></div>
    <div class="field"><label for="password">Password</label><input id="password" name="password" type="password" required></div>
    <button type="submit" class="btn btn-primary btn-block">Sign In</button>
    <p class="hint" style="text-align:center;margin-top:1rem">Authorized access only.</p>
  </form>
</div>
</body>
</html>
