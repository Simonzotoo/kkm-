<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

if (is_admin_logged_in()) redirect('/kk/admin/');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token    = trim($_POST['csrf_token'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!csrf_verify($token)) {
        $error = 'Security validation failed. Please try again.';
    } elseif (empty($username) || empty($password)) {
        $error = 'Please enter your username and password.';
    } else {
        try {
            $pdo  = getDB();
            $stmt = $pdo->prepare('SELECT * FROM admin_users WHERE username = ? LIMIT 1');
            $stmt->execute([$username]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['admin_id']   = $user['id'];
                $_SESSION['admin_name'] = $user['full_name'] ?? $user['username'];
                redirect('/kk/admin/');
            } else {
                $error = 'Invalid username or password.';
            }
        } catch (PDOException $e) {
            $error = 'Database error. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login — KKM</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/kk/assets/css/style.css">
<meta name="robots" content="noindex">
</head>
<body class="admin-body">

<div class="admin-login-wrap">
  <div class="login-card">
    <img src="/kk/assets/images/kkm-logo.png" alt="Kwaku Kwame Ministries" style="width:72px;height:72px;object-fit:contain;display:block;margin:0 auto 20px">
    <h2>Admin Portal</h2>
    <p>KKM Ministry Management</p>

    <?php if ($error): ?>
    <div class="alert alert-error show" style="text-align:left;margin-bottom:24px">
      ✕ <?= htmlspecialchars($error) ?>
    </div>
    <?php endif; ?>

    <form method="POST" action="" novalidate>
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">

      <div class="form-group" style="text-align:left">
        <label class="form-label" for="username">Username</label>
        <input type="text" id="username" name="username" class="form-control"
               value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
               placeholder="admin" required autocomplete="username">
      </div>

      <div class="form-group" style="text-align:left">
        <label class="form-label" for="password">Password</label>
        <input type="password" id="password" name="password" class="form-control"
               placeholder="••••••••" required autocomplete="current-password">
      </div>

      <button type="submit" class="btn-submit" style="margin-top:8px">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
        Sign In
      </button>
    </form>

    <a href="/kk/" style="display:block;margin-top:24px;font-size:0.82rem;color:var(--text-muted)">
      ← Back to website
    </a>
  </div>
</div>

</body>
</html>
