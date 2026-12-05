<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors[] = 'Permintaan tidak valid. Silakan muat ulang halaman.';
    } else {
        $nama = trim($_POST['nama'] ?? '');
        $email = strtolower(trim($_POST['email'] ?? ''));
        $no_hp = trim($_POST['no_hp'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['password_confirm'] ?? '';

        if ($nama === '' || mb_strlen($nama) < 3) $errors[] = 'Nama lengkap minimal 3 karakter.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';
        if (!preg_match('/^[0-9+\-\s]{10,20}$/', $no_hp)) $errors[] = 'Nomor telepon tidak valid.';
        if (strlen($password) < 6) $errors[] = 'Password minimal 6 karakter.';
        if ($password !== $confirm) $errors[] = 'Konfirmasi password tidak cocok.';

        if (!$errors) {
            $check = $pdo->prepare('SELECT id_user FROM users WHERE email = ?');
            $check->execute([$email]);
            if ($check->fetch()) {
                $errors[] = 'Email sudah digunakan.';
            } else {
                $stmt = $pdo->prepare('INSERT INTO users (nama,email,password,no_hp,role) VALUES (?,?,?,?,\'customer\')');
                $stmt->execute([$nama, $email, password_hash($password, PASSWORD_DEFAULT), $no_hp]);
                flash('success', 'Registrasi berhasil. Silakan login.');
                header('Location: login.php');
                exit;
            }
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Registrasi - FutsalBook</title>
  <link href="../assets/vendor/bootstrap/bootstrap.min.css?v=202611191950" rel="stylesheet">
  <link href="../assets/vendor/bootstrap-icons/font/bootstrap-icons.css?v=202611191950" rel="stylesheet">
  <link href="../assets/css/style.css?v=202611191950" rel="stylesheet">
  <link href="../assets/css/auth.css?v=202611191950" rel="stylesheet">
</head>
<body class="auth-page">
<div class="auth-card">
  <a class="auth-logo" href="../index.php"><i class="bi bi-dribbble"></i> Futsal<span>Book</span></a>
  <h1>Daftar Akun</h1><p class="text-secondary">Mulai pesan lapangan favorit Anda.</p>
  <?php foreach ($errors as $error): ?><div class="alert alert-danger py-2"><?= e($error) ?></div><?php endforeach; ?>
  <form method="post" novalidate>
    <?php csrf_field(); ?>
    <div class="mb-3"><label class="form-label">Nama lengkap</label><input class="form-control" name="nama" value="<?= e($_POST['nama'] ?? '') ?>" required></div>
    <div class="mb-3"><label class="form-label">Email</label><input type="email" class="form-control" name="email" value="<?= e($_POST['email'] ?? '') ?>" required></div>
    <div class="mb-3"><label class="form-label">Nomor telepon</label><input class="form-control" name="no_hp" value="<?= e($_POST['no_hp'] ?? '') ?>" required></div>
    <div class="row">
      <div class="col-md-6 mb-3"><label class="form-label">Password</label><input type="password" class="form-control" name="password" required></div>
      <div class="col-md-6 mb-3"><label class="form-label">Konfirmasi</label><input type="password" class="form-control" name="password_confirm" required></div>
    </div>
    <button class="btn btn-success w-100">Buat Akun</button>
  </form>
  <p class="text-center mt-3 mb-0">Sudah punya akun? <a href="login.php">Masuk</a></p>
</div>
<script src="../assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
</body></html>
