<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
$lapangan = $pdo->query("SELECT * FROM lapangan WHERE status='aktif' ORDER BY id_lapangan")->fetchAll();
$dailyCapacity = (int) $pdo->query("SELECT COUNT(*) * 15 FROM lapangan WHERE status='aktif'")->fetchColumn();
$dailyBooked = (int) $pdo->query("SELECT COUNT(*) FROM pemesanan p JOIN lapangan l ON l.id_lapangan=p.id_lapangan WHERE p.tanggal_main=CURDATE() AND p.status_pemesanan='dikonfirmasi' AND l.status='aktif'")->fetchColumn();
$dailyAvailable = max(0, $dailyCapacity - $dailyBooked);
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>FutsalBook - Pesan Lapangan Futsal</title>
  <link href="assets/vendor/bootstrap/bootstrap.min.css?v=202611191950" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/font/bootstrap-icons.css?v=202611191950" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Manrope:wght:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="assets/css/style.css?v=202611191950" rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/includes/navbar.php'; ?>
<header class="hero">
  <div class="container">
    <div class="row align-items-center min-vh-75">
      <div class="col-lg-7">
        <span class="eyebrow"><i class="bi bi-lightning-charge-fill"></i> Booking cepat & mudah</span>
        <h1>Lapangan Favoritmu,<br><span>Siap Kapan Saja.</span></h1>
        <p>Pesan lapangan futsal terbaik dengan jadwal fleksibel, konfirmasi otomatis, dan pilihan on-site payment &amp; QRIS.</p>
        <div class="d-flex gap-3 flex-wrap">
          <a href="<?= isset($_SESSION['user']) ? 'customer/booking.php' : 'auth/register.php' ?>" class="btn btn-success btn-lg">Pesan Sekarang <i class="bi bi-arrow-right ms-2"></i></a>
          <a href="#lapangan" class="btn btn-outline-light btn-lg">Lihat Lapangan</a>
        </div>
      </div>
      <div class="col-lg-5 d-none d-lg-block"><div class="hero-stat"><strong><?= $dailyAvailable ?></strong><span>slot tersedia hari ini</span></div></div>
    </div>
  </div>
</header>
<main>
  <section class="info-strip"><div class="container"><div class="row g-3">
    <div class="col-md-4"><i class="bi bi-clock-fill"></i><div><small>Jam Operasional</small><strong>08.00 - 23.00</strong></div></div>
    <div class="col-md-4"><i class="bi bi-cash-stack"></i><div><small>Harga Sewa</small><strong>Rp100.000–Rp300.000 / jam</strong></div></div>
    <div class="col-md-4"><i class="bi bi-geo-alt-fill"></i><div><small>Pembayaran</small><strong>On-site payment &amp; QRIS</strong></div></div>
  </div></div></section>
  <section id="lapangan" class="section-pad">
    <div class="container">
      <div class="section-heading"><div><span>Pilihan Lapangan</span><h2>Temukan Arena Terbaikmu</h2></div></div>
      <div class="row g-4">
        <?php foreach ($lapangan as $i => $item): ?>
        <div class="col-md-4">
          <article class="court-card">
            <div class="court-image"><img src="assets/images/<?= e($item['foto']) ?>" alt="Foto <?= e($item['nama_lapangan']) ?>"><span class="badge bg-success">Aktif</span></div>
            <div class="p-4">
              <h3><?= e($item['nama_lapangan']) ?></h3><p><?= e($item['deskripsi']) ?></p>
              <div class="d-flex justify-content-between align-items-center"><strong class="court-price"><?= rupiah($item['harga_per_jam']) ?><small>/jam</small></strong>
                <a class="btn btn-dark btn-sm" href="<?= isset($_SESSION['user']) ? 'customer/booking.php?id=' . $item['id_lapangan'] : 'auth/login.php' ?>">Pesan <i class="bi bi-arrow-right"></i></a>
              </div>
            </div>
          </article>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <section id="jadwal" class="steps section-pad">
    <div class="container"><div class="section-heading text-center justify-content-center"><div><span>Cara Pemesanan</span><h2>Tiga Langkah Mudah</h2></div></div>
      <div class="row g-4"><div class="col-md-4"><div class="step-card"><b>01</b><h3>Pilih Lapangan</h3><p>Tentukan lapangan dan tanggal bermain.</p></div></div>
      <div class="col-md-4"><div class="step-card"><b>02</b><h3>Pilih Jam</h3><p>Pilih slot 60 menit yang masih tersedia.</p></div></div>
      <div class="col-md-4"><div class="step-card"><b>03</b><h3>Konfirmasi</h3><p>Pemesanan dikonfirmasi otomatis.</p></div></div></div>
    </div>
  </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
<script src="assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
</body></html>
