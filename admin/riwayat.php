<?php
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../includes/functions.php';
require_login('admin');

$date = trim($_GET['tanggal'] ?? '');
$status = $_GET['status'] ?? '';
$search = trim($_GET['q'] ?? '');
$sql = "SELECT p.id_pemesanan,p.tanggal_main,p.jam_mulai,p.jam_selesai,p.total_harga,p.status_pemesanan,
               u.nama,u.email,l.nama_lapangan,pay.metode,pay.jumlah_bayar,pay.status_pembayaran,pay.tanggal_bayar
        FROM pemesanan p
        JOIN users u ON u.id_user=p.id_user
        JOIN lapangan l ON l.id_lapangan=p.id_lapangan
        LEFT JOIN pembayaran pay ON pay.id_pemesanan=p.id_pemesanan
        WHERE p.status_pemesanan IN ('dibatalkan','selesai')";
$params = [];

if ($date !== '') {
    $sql .= ' AND p.tanggal_main=?';
    $params[] = $date;
}
if (in_array($status, ['dibatalkan', 'selesai'], true)) {
    $sql .= ' AND p.status_pemesanan=?';
    $params[] = $status;
}
if ($search !== '') {
    $sql .= ' AND (u.nama LIKE ? OR u.email LIKE ? OR l.nama_lapangan LIKE ?)';
    $term = '%' . $search . '%';
    array_push($params, $term, $term, $term);
}
$sql .= ' ORDER BY p.tanggal_main DESC,p.jam_mulai DESC,p.id_pemesanan DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Riwayat Pemesanan</title>
  <link href="../assets/vendor/bootstrap/bootstrap.min.css?v=202611191950" rel="stylesheet">
  <link href="../assets/vendor/bootstrap-icons/font/bootstrap-icons.css?v=202611191950" rel="stylesheet">
  <link href="../assets/css/style.css?v=202611191950" rel="stylesheet">
</head>
<body>
<div class="admin-layout">
  <?php include __DIR__.'/../includes/sidebar.php'; ?>
  <main class="admin-main">
    <div class="mb-4">
      <small class="text-secondary">ARSIP TRANSAKSI</small>
      <h1 class="h3 mb-1">Riwayat Pemesanan</h1>
      <p class="text-secondary mb-0">Pemesanan yang dihapus dari daftar aktif dan pemesanan yang telah selesai. Pembayaran yang dihapus saat reset tidak menghilangkan catatan pemesanannya.</p>
    </div>
    <?php render_flash(); ?>
    <div class="table-card">
      <form class="row g-2 mb-3">
        <div class="col-md-5">
          <input class="form-control" name="q" value="<?= e($search) ?>" placeholder="Cari pelanggan atau lapangan">
        </div>
        <div class="col-md-3">
          <input type="date" class="form-control" name="tanggal" value="<?= e($date) ?>">
        </div>
        <div class="col-md-2">
          <select class="form-select" name="status">
            <option value="">Semua riwayat</option>
            <option value="dibatalkan" <?= $status==='dibatalkan'?'selected':'' ?>>Dihapus / dibatalkan</option>
            <option value="selesai" <?= $status==='selesai'?'selected':'' ?>>Selesai</option>
          </select>
        </div>
        <div class="col-md-2">
          <button class="btn btn-dark w-100">Filter</button>
        </div>
      </form>
      <div class="table-responsive">
        <table class="table align-middle">
          <thead>
            <tr>
              <th>Nomor</th><th>Pelanggan</th><th>Lapangan</th><th>Tanggal/Jam</th>
              <th>Total</th><th>Status Pesanan</th><th>Pembayaran</th><th>Tanggal Bayar</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($rows as $row): ?>
            <tr>
              <td>#FUT-<?= str_pad((string)$row['id_pemesanan'],5,'0',STR_PAD_LEFT) ?></td>
              <td><?= e($row['nama']) ?><small class="d-block text-secondary"><?= e($row['email']) ?></small></td>
              <td><?= e($row['nama_lapangan']) ?></td>
              <td><?= date('d/m/Y',strtotime($row['tanggal_main'])) ?><small class="d-block text-secondary"><?= substr($row['jam_mulai'],0,5) ?>–<?= substr($row['jam_selesai'],0,5) ?></small></td>
              <td><?= rupiah($row['total_harga']) ?></td>
              <td><span class="badge <?= $row['status_pemesanan']==='selesai'?'bg-primary':'bg-secondary' ?>"><?= ucfirst($row['status_pemesanan']) ?></span></td>
              <td><?php if ($row['status_pembayaran'] === null): ?><span class="text-secondary">Dihapus saat reset</span><?php else: ?><span class="badge <?= $row['status_pembayaran']==='lunas'?'bg-success':'bg-warning text-dark' ?>"><?= ucfirst(str_replace('_',' ',$row['status_pembayaran'])) ?></span><?php endif; ?></td>
              <td><?= $row['tanggal_bayar'] ? date('d/m/Y H:i',strtotime($row['tanggal_bayar'])) : '-' ?></td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$rows): ?>
            <tr><td colspan="8" class="text-center py-4 text-secondary">Belum ada pemesanan di riwayat.</td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>
</div>
<script src="../assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
</body>
</html>
