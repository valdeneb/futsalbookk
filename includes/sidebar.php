<?php $base = base_url(); ?>
<aside class="admin-sidebar">
  <a class="brand" href="<?= $base ?>/admin/dashboard.php">
    <i class="bi bi-dribbble"></i><span>FutsalBook</span>
  </a>
  <nav class="nav flex-column mt-4">
    <a class="nav-link" href="<?= $base ?>/admin/dashboard.php"><i class="bi bi-grid-1x2-fill"></i><span>Dashboard</span></a>
    <a class="nav-link" href="<?= $base ?>/admin/lapangan.php"><i class="bi bi-map-fill"></i><span>Data Lapangan</span></a>
    <a class="nav-link" href="<?= $base ?>/admin/pelanggan.php"><i class="bi bi-people-fill"></i><span>Data Pelanggan</span></a>
    <a class="nav-link" href="<?= $base ?>/admin/pemesanan.php"><i class="bi bi-calendar-check-fill"></i><span>Data Pemesanan</span></a>
    <a class="nav-link" href="<?= $base ?>/admin/riwayat.php"><i class="bi bi-clock-history"></i><span>Riwayat</span></a>
    <a class="nav-link" href="<?= $base ?>/admin/pembayaran.php"><i class="bi bi-wallet-fill"></i><span>Data Pembayaran</span></a>
    <a class="nav-link" href="<?= $base ?>/admin/laporan.php"><i class="bi bi-bar-chart-fill"></i><span>Laporan</span></a>
  </nav>
  <a class="nav-link logout" href="<?= $base ?>/auth/logout.php"><i class="bi bi-box-arrow-right"></i><span>Logout</span></a>
</aside>
