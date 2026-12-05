<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Permintaan tidak valid.';
    } else {
        $login = trim($_POST['login'] ?? '');
        $password = $_POST['password'] ?? '';
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? OR username = ? LIMIT 1');
        $stmt->execute([strtolower($login), $login]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id_user' => $user['id_user'], 'nama' => $user['nama'],
                'email' => $user['email'], 'role' => $user['role']
            ];
            header('Location: ' . base_url() . '/' . ($user['role'] === 'admin' ? 'admin/dashboard.php' : 'customer/dashboard.php'));
            exit;
        }
        $error = 'Email atau password salah.';
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Login - FutsalBook</title>
  <link href="../assets/vendor/bootstrap/bootstrap.min.css?v=202611191950" rel="stylesheet">
  <link href="../assets/vendor/bootstrap-icons/font/bootstrap-icons.css?v=202611191950" rel="stylesheet">
  <link href="../assets/css/style.css?v=202611191950" rel="stylesheet">
  <link href="../assets/css/auth.css?v=202611191950" rel="stylesheet">
</head>
<body class="auth-page">
<div class="auth-card">
  <a class="auth-logo" href="../index.php"><i class="bi bi-dribbble"></i> Futsal<span>Book</span></a>
  <h1>Selamat Datang</h1><p class="text-secondary">Masuk untuk mengelola pemesanan Anda.</p>
  <?php render_flash(); if ($error): ?><div class="alert alert-danger py-2"><?= e($error) ?></div><?php endif; ?>
  <form method="post">
    <?php csrf_field(); ?>
    <div class="mb-3"><label class="form-label">Email atau username</label><input class="form-control" name="login" value="<?= e($_POST['login'] ?? '') ?>" autocomplete="username" required></div>
    <div class="mb-4"><label class="form-label">Password</label><input type="password" class="form-control" name="password" required></div>
    <button class="btn btn-success w-100">Masuk</button>
  </form>
  <p class="text-center mt-3 mb-0">Belum punya akun? <a href="register.php">Daftar sekarang</a></p>
</div>
<script src="../assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
</body></html>
