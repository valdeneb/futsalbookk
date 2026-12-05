<?php
$base = base_url();
$user = $_SESSION['user'] ?? null;
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?= $base ?>/index.php">
      <i class="bi bi-dribbble me-2"></i>Futsal<span class="text-success">Book</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
        <li class="nav-item"><a class="nav-link" href="<?= $base ?>/index.php">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= $base ?>/index.php#lapangan">Lapangan</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= $base ?>/index.php#jadwal">Jadwal</a></li>
        <?php if ($user): ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
              <i class="bi bi-person-circle me-1"></i><?= e($user['nama']) ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <?php if ($user['role'] === 'admin'): ?>
                <li><a class="dropdown-item" href="<?= $base ?>/admin/dashboard.php">Dashboard Admin</a></li>
              <?php else: ?>
                <li><a class="dropdown-item" href="<?= $base ?>/customer/dashboard.php">Dashboard</a></li>
                <li><a class="dropdown-item" href="<?= $base ?>/customer/booking.php">Pesan Lapangan</a></li>
                <li><a class="dropdown-item" href="<?= $base ?>/customer/riwayat.php">Riwayat</a></li>
              <?php endif; ?>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="<?= $base ?>/auth/logout.php">Keluar</a></li>
            </ul>
          </li>
        <?php else: ?>
          <li class="nav-item"><a class="btn btn-outline-light btn-sm px-3" href="<?= $base ?>/auth/login.php">Login</a></li>
          <li class="nav-item"><a class="btn btn-success btn-sm px-3" href="<?= $base ?>/auth/register.php">Registrasi</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
