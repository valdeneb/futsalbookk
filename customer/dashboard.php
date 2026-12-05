<?php
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../includes/functions.php';
require_login('customer');
$uid=$_SESSION['user']['id_user'];
$next=$pdo->prepare("SELECT p.*,l.nama_lapangan FROM pemesanan p JOIN lapangan l ON l.id_lapangan=p.id_lapangan WHERE p.id_user=? AND p.status_pemesanan='dikonfirmasi' AND p.tanggal_main>=CURDATE() ORDER BY p.tanggal_main,p.jam_mulai LIMIT 1");
$next->execute([$uid]);$next=$next->fetch();
$count=$pdo->prepare("SELECT COUNT(*) FROM pemesanan WHERE id_user=?");$count->execute([$uid]);$total=$count->fetchColumn();
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Dashboard Pelanggan</title><link href="../assets/vendor/bootstrap/bootstrap.min.css?v=202611191950" rel="stylesheet"><link href="../assets/vendor/bootstrap-icons/font/bootstrap-icons.css?v=202611191950" rel="stylesheet"><link href="../assets/css/style.css?v=202611191950" rel="stylesheet"></head><body>
<?php include __DIR__.'/../includes/navbar.php'; ?>
<main class="container py-5">
  <?php render_flash(); ?>
  <div class="dashboard-welcome mb-4"><div class="d-flex flex-wrap justify-content-between align-items-center"><div><small>Dashboard Pelanggan</small><h1 class="h2 mb-1">Halo, <?= e($_SESSION['user']['nama']) ?></h1><p class="mb-0 text-white-50">Siapkan tim dan arena terbaik Anda.</p></div><a href="booking.php" class="btn btn-light mt-3 mt-md-0">Pesan Lapangan</a></div></div>
  <div class="row g-4 mb-4">
    <div class="col-md-4"><div class="stat-card d-flex gap-3 align-items-center"><i class="bi bi-calendar2-check"></i><div><small class="text-secondary">Total Pemesanan</small><strong class="d-block"><?= $total ?></strong></div></div></div>
    <div class="col-md-8"><div class="stat-card"><small class="text-secondary">Pemesanan Terdekat</small><?php if($next):?><h3 class="h5 mt-2 mb-1"><?= e($next['nama_lapangan']) ?> - <?= rupiah($next['total_harga']) ?></h3><p class="mb-0"><?= date('d/m/Y',strtotime($next['tanggal_main'])) ?> · <?= substr($next['jam_mulai'],0,5) ?>–<?= substr($next['jam_selesai'],0,5) ?></p><?php else:?><p class="mt-2 mb-0">Belum ada jadwal mendatang.</p><?php endif;?></div></div>
  </div>
  <div class="text-center mt-5"><a href="riwayat.php" class="btn btn-dark">Lihat Riwayat Pemesanan</a></div>
</main><?php include __DIR__.'/../includes/footer.php'; ?><script src="../assets/vendor/bootstrap/bootstrap.bundle.min.js"></script></body></html>
