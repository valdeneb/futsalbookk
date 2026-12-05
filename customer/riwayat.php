<?php
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../includes/functions.php';
require_login('customer');
$uid=$_SESSION['user']['id_user'];
if($_SERVER['REQUEST_METHOD']==='POST'&&($_POST['action']??'')==='cancel'){
 if(verify_csrf()){
  $id=(int)$_POST['id'];
  $q=$pdo->prepare("SELECT p.*,pay.status_pembayaran FROM pemesanan p JOIN pembayaran pay ON pay.id_pemesanan=p.id_pemesanan WHERE p.id_pemesanan=? AND p.id_user=?");
  $q->execute([$id,$uid]);$b=$q->fetch();
  if($b&&$b['status_pemesanan']==='dikonfirmasi'&&$b['status_pembayaran']!=='lunas'&&strtotime($b['tanggal_main'].' '.$b['jam_mulai'])>time()){
   $u=$pdo->prepare("UPDATE pemesanan SET status_pemesanan='dibatalkan' WHERE id_pemesanan=?");$u->execute([$id]);flash('success','Pemesanan berhasil dibatalkan.');
  }else flash('danger','Pemesanan tidak dapat dibatalkan.');
 }
 header('Location: riwayat.php');exit;
}
$q=$pdo->prepare("SELECT p.*,l.nama_lapangan,pay.metode,pay.status_pembayaran,pay.tanggal_bayar FROM pemesanan p JOIN lapangan l ON l.id_lapangan=p.id_lapangan LEFT JOIN pembayaran pay ON pay.id_pemesanan=p.id_pemesanan WHERE p.id_user=? ORDER BY p.created_at DESC");$q->execute([$uid]);$rows=$q->fetchAll();
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Riwayat Pemesanan</title><link href="../assets/vendor/bootstrap/bootstrap.min.css?v=202611191950" rel="stylesheet"><link href="../assets/vendor/bootstrap-icons/font/bootstrap-icons.css?v=202611191950" rel="stylesheet"><link href="../assets/css/style.css?v=202611191950" rel="stylesheet"></head><body><?php include __DIR__.'/../includes/navbar.php'; ?><main class="container py-5"><div class="d-flex justify-content-between align-items-center mb-4"><h1 class="h3 mb-0">Riwayat Pemesanan</h1><a href="booking.php" class="btn btn-success">Pesan Baru</a></div><?php render_flash();?><div class="table-card table-responsive"><table class="table align-middle"><thead><tr><th>Nomor</th><th>Lapangan</th><th>Tanggal</th><th>Jam</th><th>Total</th><th>Status</th><th>Pembayaran</th><th></th></tr></thead><tbody><?php foreach($rows as$r):?><tr><td><strong>#FUT-<?= str_pad((string)$r['id_pemesanan'],5,'0',STR_PAD_LEFT) ?></strong></td><td><?= e($r['nama_lapangan']) ?></td><td><?= date('d/m/Y',strtotime($r['tanggal_main'])) ?></td><td><?= substr($r['jam_mulai'],0,5) ?>–<?= substr($r['jam_selesai'],0,5) ?></td><td><?= rupiah($r['total_harga']) ?></td><td><span class="badge <?= $r['status_pemesanan']==='dikonfirmasi'?'bg-success':($r['status_pemesanan']==='selesai'?'bg-primary':'bg-secondary') ?>"><?= ucfirst($r['status_pemesanan']) ?></span></td><td><?php if($r['status_pembayaran']===null):?><span class="text-secondary">Dihapus saat reset</span><?php else:?><span class="badge <?= $r['status_pembayaran']==='lunas'?'bg-primary':'bg-warning text-dark' ?>"><?= $r['status_pembayaran']==='lunas'?'Lunas':'Belum Bayar' ?></span><?php endif;?></td><td><?php if($r['status_pemesanan']==='dikonfirmasi'&&$r['status_pembayaran']!==null&&$r['status_pembayaran']!=='lunas'&&strtotime($r['tanggal_main'].' '.$r['jam_mulai'])>time()):?><form method="post" onsubmit="return confirm('Batalkan pemesanan ini?')"><?php csrf_field();?><input type="hidden" name="action" value="cancel"><input type="hidden" name="id" value="<?= $r['id_pemesanan'] ?>"><button class="btn btn-outline-danger btn-sm">Batalkan</button></form><?php endif;?></td></tr><?php endforeach;if(!$rows):?><tr><td colspan="8" class="text-center py-4">Belum ada pemesanan.</td></tr><?php endif;?></tbody></table></div></main><?php include __DIR__.'/../includes/footer.php'; ?><script src="../assets/vendor/bootstrap/bootstrap.bundle.min.js"></script></body></html>
