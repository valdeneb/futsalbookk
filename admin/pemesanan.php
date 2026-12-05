<?php
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../includes/functions.php';
require_login('admin');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if (!verify_csrf()) {
        $error = 'Permintaan tidak valid.';
    } elseif ($action === 'archive') {
        $stmt = $pdo->prepare("UPDATE pemesanan SET status_pemesanan='dibatalkan' WHERE id_pemesanan=? AND status_pemesanan='dikonfirmasi'");
        $stmt->execute([(int)($_POST['id_pemesanan'] ?? 0)]);
        flash('success', $stmt->rowCount()
            ? 'Pemesanan dipindahkan ke Riwayat. Data pesanan dan pembayaran tetap tersimpan.'
            : 'Pemesanan sudah tidak aktif.');
        header('Location: pemesanan.php');
        exit;
    } elseif ($action === 'reset_day') {
        $resetDate = $_POST['reset_date'] ?? '';
        $parsedDate = DateTime::createFromFormat('!Y-m-d', $resetDate);
        if (!$parsedDate || $parsedDate->format('Y-m-d') !== $resetDate || $resetDate > date('Y-m-d')) {
            $error = 'Reset hanya dapat dilakukan untuk hari ini atau tanggal yang sudah lewat.';
        } else {
            try {
                $pdo->beginTransaction();
                $stmt = $pdo->prepare("SELECT p.id_pemesanan FROM pemesanan p
                    LEFT JOIN pembayaran pay ON pay.id_pemesanan=p.id_pemesanan
                    WHERE p.tanggal_main=?
                    AND (p.status_pemesanan='dikonfirmasi' OR (p.status_pemesanan='selesai' AND pay.id_pemesanan IS NOT NULL))
                    FOR UPDATE");
                $stmt->execute([$resetDate]);
                $bookingIds = $stmt->fetchAll(PDO::FETCH_COLUMN);
                $paymentCount = 0;
                $archivedCount = 0;
                if ($bookingIds) {
                    $placeholders = implode(',', array_fill(0, count($bookingIds), '?'));
                    $deletePayments = $pdo->prepare("DELETE FROM pembayaran WHERE id_pemesanan IN ($placeholders)");
                    $deletePayments->execute($bookingIds);
                    $paymentCount = $deletePayments->rowCount();
                    $archive = $pdo->prepare("UPDATE pemesanan SET status_pemesanan='selesai' WHERE id_pemesanan IN ($placeholders) AND status_pemesanan='dikonfirmasi'");
                    $archive->execute($bookingIds);
                    $archivedCount = $archive->rowCount();
                }
                $pdo->commit();
                flash('success', $archivedCount.' pemesanan baru diarsipkan ke Riwayat; '.$paymentCount.' data pembayaran dihapus.');
                header('Location: riwayat.php?tanggal='.urlencode($resetDate));
                exit;
            } catch (Throwable $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                $error = 'Reset pemesanan gagal dilakukan.';
            }
        }
    }
}

$date = trim($_GET['tanggal'] ?? '');
$court = (int)($_GET['lapangan'] ?? 0);
$status = $_GET['status'] ?? 'dikonfirmasi';
$search = trim($_GET['q'] ?? '');
$sql = "SELECT p.*,u.nama,u.email,l.nama_lapangan,pay.status_pembayaran
        FROM pemesanan p
        JOIN users u ON u.id_user=p.id_user
        JOIN lapangan l ON l.id_lapangan=p.id_lapangan
        LEFT JOIN pembayaran pay ON pay.id_pemesanan=p.id_pemesanan
        WHERE 1=1";
$params = [];
if ($date !== '') {
    $sql .= ' AND p.tanggal_main=?';
    $params[] = $date;
}
if ($court) {
    $sql .= ' AND p.id_lapangan=?';
    $params[] = $court;
}
if (in_array($status, ['dikonfirmasi', 'dibatalkan', 'selesai'], true)) {
    $sql .= ' AND p.status_pemesanan=?';
    $params[] = $status;
}
if ($search !== '') {
    $sql .= ' AND (u.nama LIKE ? OR u.email LIKE ?)';
    $term = '%'.$search.'%';
    array_push($params, $term, $term);
}
$sql .= ' ORDER BY p.created_at DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();
$courts = $pdo->query('SELECT * FROM lapangan ORDER BY id_lapangan')->fetchAll();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Data Pemesanan</title>
  <link href="../assets/vendor/bootstrap/bootstrap.min.css?v=202611191950" rel="stylesheet">
  <link href="../assets/vendor/bootstrap-icons/font/bootstrap-icons.css?v=202611191950" rel="stylesheet">
  <link href="../assets/css/style.css?v=202611191950" rel="stylesheet">
</head>
<body>
<div class="admin-layout">
  <?php include __DIR__.'/../includes/sidebar.php'; ?>
  <main class="admin-main">
    <h1 class="h3 mb-4">Data Pemesanan</h1>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <?php render_flash(); ?>

    <div class="table-card mb-4">
      <h2 class="h5">Reset Pemesanan Harian</h2>
      <p class="text-secondary">Reset pemesanan aktif pada tanggal pilihan agar slot tersedia kembali. Data pembayaran untuk pemesanan aktif maupun yang sudah diarsipkan pada tanggal itu dihapus; catatan pemesanan tetap ada di Riwayat.</p>
      <form method="post" class="row g-2 align-items-end" onsubmit="return confirm('Reset pemesanan pada tanggal ini? Data pembayaran terkait akan dihapus, pemesanan tetap tercatat di Riwayat, dan slot akan tersedia kembali.')">
        <?php csrf_field(); ?>
        <input type="hidden" name="action" value="reset_day">
        <div class="col-md-4">
          <label class="form-label">Tanggal pemesanan</label>
          <input type="date" class="form-control" name="reset_date" value="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d') ?>" required>
        </div>
        <div class="col-md-auto">
          <button class="btn btn-warning"><i class="bi bi-arrow-counterclockwise me-1"></i>Reset Pemesanan & Slot</button>
        </div>
      </form>
    </div>

    <div class="table-card">
      <form class="row g-2 mb-3">
        <div class="col-md-3"><input class="form-control" name="q" value="<?= e($search) ?>" placeholder="Cari pelanggan"></div>
        <div class="col-md-2"><input type="date" class="form-control" name="tanggal" value="<?= e($date) ?>"></div>
        <div class="col-md-3">
          <select class="form-select" name="lapangan">
            <option value="">Semua lapangan</option>
            <?php foreach ($courts as $item): ?>
              <option value="<?= $item['id_lapangan'] ?>" <?= $court===$item['id_lapangan']?'selected':'' ?>><?= e($item['nama_lapangan']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-2">
          <select class="form-select" name="status">
            <option value="dikonfirmasi" <?= $status==='dikonfirmasi'?'selected':'' ?>>Aktif</option>
            <option value="dibatalkan" <?= $status==='dibatalkan'?'selected':'' ?>>Dihapus / dibatalkan</option>
            <option value="selesai" <?= $status==='selesai'?'selected':'' ?>>Selesai</option>
            <option value="semua" <?= $status==='semua'?'selected':'' ?>>Semua status</option>
          </select>
        </div>
        <div class="col-md-2"><button class="btn btn-dark w-100">Filter</button></div>
      </form>
      <div class="table-responsive">
        <table class="table align-middle">
          <thead><tr><th>Nomor</th><th>Pelanggan</th><th>Lapangan</th><th>Tanggal/Jam</th><th>Total</th><th>Status</th><th>Pembayaran</th><th>Aksi</th></tr></thead>
          <tbody>
          <?php foreach ($rows as $row): ?>
            <tr>
              <td>#FUT-<?= str_pad((string)$row['id_pemesanan'],5,'0',STR_PAD_LEFT) ?></td>
              <td><?= e($row['nama']) ?><small class="d-block text-secondary"><?= e($row['email']) ?></small></td>
              <td><?= e($row['nama_lapangan']) ?></td>
              <td><?= date('d/m/Y',strtotime($row['tanggal_main'])) ?><small class="d-block text-secondary"><?= substr($row['jam_mulai'],0,5) ?>–<?= substr($row['jam_selesai'],0,5) ?></small></td>
              <td><?= rupiah($row['total_harga']) ?></td>
              <td><span class="badge <?= $row['status_pemesanan']==='dikonfirmasi'?'bg-success':($row['status_pemesanan']==='selesai'?'bg-primary':'bg-secondary') ?>"><?= ucfirst($row['status_pemesanan']) ?></span></td>
              <td><?php if ($row['status_pembayaran'] === null): ?><span class="text-secondary">Dihapus saat reset</span><?php else: ?><span class="badge <?= $row['status_pembayaran']==='lunas'?'bg-primary':'bg-warning text-dark' ?>"><?= $row['status_pembayaran']==='lunas'?'Lunas':'Belum Bayar' ?></span><?php endif; ?></td>
              <td>
                <?php if ($row['status_pemesanan']==='dikonfirmasi'): ?>
                  <form method="post" onsubmit="return confirm('Hapus dari daftar aktif dan simpan ke Riwayat? Data pembayaran tetap tersimpan.')">
                    <?php csrf_field(); ?>
                    <input type="hidden" name="action" value="archive">
                    <input type="hidden" name="id_pemesanan" value="<?= $row['id_pemesanan'] ?>">
                    <button class="btn btn-outline-danger btn-sm"><i class="bi bi-archive me-1"></i>Hapus</button>
                  </form>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$rows): ?><tr><td colspan="8" class="text-center py-4">Tidak ada pemesanan pada filter ini. Pesanan yang dihapus dapat dilihat di menu Riwayat.</td></tr><?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>
</div>
<script src="../assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
</body>
</html>
