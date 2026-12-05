<?php
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../includes/functions.php';
require_login('customer');
$lapangan=$pdo->query("SELECT * FROM lapangan WHERE status='aktif' ORDER BY id_lapangan")->fetchAll();
$selected=(int)($_POST['id_lapangan']??$_GET['id']??($lapangan[0]['id_lapangan']??0));
$courtPrice=100000;
foreach($lapangan as $courtOption){
  if((int)$courtOption['id_lapangan']===$selected){$courtPrice=(int)$courtOption['harga_per_jam'];break;}
}
$date=$_POST['tanggal_main']??$_GET['tanggal']??date('Y-m-d');
$paymentMethod=$_POST['metode']??'On-site payment';
$qrisTemplatePath=__DIR__.'/../assets/images/qris-template.png';
$qrisTemplateAvailable=is_file($qrisTemplatePath);
$error='';
$success=null;
if($_SERVER['REQUEST_METHOD']==='POST'){
  if(!verify_csrf()){$error='Permintaan tidak valid.';}
  else{
    $id=(int)$_POST['id_lapangan'];$date=$_POST['tanggal_main'];$jam=$_POST['jam_mulai']??'';
    try{
      $paymentMethod=$_POST['metode']??'';
      if(!in_array($paymentMethod,['On-site payment','QRIS'],true))throw new Exception('Silakan pilih metode pembayaran.');
      if($paymentMethod==='QRIS'&&!$qrisTemplateAvailable)throw new Exception('QRIS demo belum tersedia. Silakan pilih on-site payment.');
      if(!preg_match('/^\d{2}:\d{2}$/',$jam))throw new Exception('Silakan pilih jam bermain.');
      $start=new DateTime($jam);$end=(clone $start)->modify('+60 minutes');
      $jamEnd=$end->format('H:i');
      $today=date('Y-m-d');if($date<$today)throw new Exception('Tanggal pemesanan tidak boleh di masa lalu.');
      if($start<new DateTime('08:00')||$end>new DateTime('23:00')||$start->format('i')!=='00')throw new Exception('Jam harus berada dalam jam operasional dan interval 60 menit.');
      $pdo->beginTransaction();
      $lock=$pdo->prepare("SELECT id_lapangan,harga_per_jam,status FROM lapangan WHERE id_lapangan=? FOR UPDATE");
      $lock->execute([$id]);$court=$lock->fetch();
      if(!$court||$court['status']!=='aktif')throw new Exception('Lapangan tidak aktif.');
      $conflict=$pdo->prepare("SELECT id_pemesanan FROM pemesanan WHERE id_lapangan=? AND tanggal_main=? AND status_pemesanan='dikonfirmasi' AND jam_mulai < ? AND jam_selesai > ? LIMIT 1");
      $conflict->execute([$id,$date,$jamEnd.':00',$jam.':00']);
      if($conflict->fetch())throw new Exception('Slot sudah dipesan. Silakan pilih waktu lain.');
      $stmt=$pdo->prepare("INSERT INTO pemesanan(id_user,id_lapangan,tanggal_main,jam_mulai,jam_selesai,total_harga,status_pemesanan) VALUES(?,?,?,?,?,?,'dikonfirmasi')");
      $stmt->execute([$_SESSION['user']['id_user'],$id,$date,$jam.':00',$jamEnd.':00',$court['harga_per_jam']]);
      $bookingId=(int)$pdo->lastInsertId();
      $pay=$pdo->prepare("INSERT INTO pembayaran(id_pemesanan,metode,jumlah_bayar,status_pembayaran) VALUES(?,?,?,'belum_bayar')");
      $pay->execute([$bookingId,$paymentMethod,$court['harga_per_jam']]);
      $pdo->commit();
      $courtName=$pdo->query("SELECT nama_lapangan FROM lapangan WHERE id_lapangan=".(int)$id)->fetchColumn();
      $success=['id'=>$bookingId,'court'=>$courtName,'date'=>$date,'start'=>$jam,'end'=>$jamEnd,'price'=>$court['harga_per_jam'],'method'=>$paymentMethod];
    }catch(Exception $e){if($pdo->inTransaction())$pdo->rollBack();$error=$e->getMessage();}
  }
}
$booked=[];
if($selected&&$date){
  $q=$pdo->prepare("SELECT jam_mulai FROM pemesanan WHERE id_lapangan=? AND tanggal_main=? AND status_pemesanan='dikonfirmasi'");
  $q->execute([$selected,$date]);foreach($q as$r)$booked[]=substr($r['jam_mulai'],0,5);
}
$courtAvailable=max(0,15-count($booked));
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Pesan Lapangan</title><link href="../assets/vendor/bootstrap/bootstrap.min.css?v=202611191950" rel="stylesheet"><link href="../assets/vendor/bootstrap-icons/font/bootstrap-icons.css?v=202611191950" rel="stylesheet"><link href="../assets/css/style.css?v=202611191950" rel="stylesheet"></head><body><?php include __DIR__.'/../includes/navbar.php'; ?>
<main class="container py-5"><div class="row justify-content-center"><div class="col-lg-9"><?php if($success):?>
  <div class="table-card text-center py-5"><i class="bi bi-check-circle-fill text-success" style="font-size:4rem"></i><h1 class="h3 mt-3">Pemesanan Berhasil</h1><p>Nomor pemesanan: <strong>#FUT-<?= str_pad((string)$success['id'],5,'0',STR_PAD_LEFT) ?></strong></p><div class="mx-auto text-start" style="max-width:420px"><dl class="row"><dt class="col-5">Lapangan</dt><dd class="col-7"><?= e($success['court']) ?></dd><dt class="col-5">Tanggal</dt><dd class="col-7"><?= date('d/m/Y',strtotime($success['date'])) ?></dd><dt class="col-5">Waktu</dt><dd class="col-7"><?= e($success['start']) ?>–<?= e($success['end']) ?></dd><dt class="col-5">Total</dt><dd class="col-7"><?= rupiah($success['price']) ?></dd><dt class="col-5">Status</dt><dd class="col-7"><span class="badge bg-success">Dikonfirmasi Otomatis</span></dd><dt class="col-5">Pembayaran</dt><dd class="col-7"><?= e($success['method']) ?></dd></dl><?php if($success['method']==='QRIS'):?><div class="alert alert-warning"><strong>QRIS template/demo.</strong> Gambar ini hanya untuk simulasi pemindaian, bukan QR pembayaran resmi tempat futsal. Pembayaran tetap berstatus belum dibayar sampai admin memverifikasi.</div><img src="../assets/images/qris-template.png" alt="QRIS template untuk simulasi" class="img-fluid d-block mx-auto rounded border" style="max-width:280px"><?php else:?><div class="alert alert-secondary">Pembayaran dilakukan secara on-site.</div><?php endif;?></div><a href="riwayat.php" class="btn btn-success">Lihat Riwayat</a></div>
<?php else:?>
  <div class="table-card"><h1 class="h3 mb-4">Pesan Lapangan</h1><?php if($error):?><div class="alert alert-danger"><?= e($error) ?></div><?php endif;?>
  <form method="get" class="row g-3 mb-4"><div class="col-md-6"><label class="form-label">Lapangan</label><select class="form-select" name="id" onchange="this.form.submit()"><?php foreach($lapangan as$l):?><option value="<?= $l['id_lapangan'] ?>" <?= $selected==$l['id_lapangan']?'selected':'' ?>><?= e($l['nama_lapangan']) ?> - <?= rupiah($l['harga_per_jam']) ?>/jam</option><?php endforeach;?></select></div><div class="col-md-6"><label class="form-label">Tanggal bermain</label><input type="date" class="form-control" name="tanggal" value="<?= e($date) ?>" min="<?= date('Y-m-d') ?>" onchange="this.form.submit()"></div></form>
  <div class="alert alert-success py-2"><i class="bi bi-calendar-check me-2"></i><strong><?= $courtAvailable ?></strong> dari 15 slot tersedia di lapangan ini pada <?= date('d/m/Y',strtotime($date)) ?>.</div>
  <form method="post"><input type="hidden" name="id_lapangan" value="<?= $selected ?>"><input type="hidden" name="tanggal_main" value="<?= e($date) ?>"><?php csrf_field();?><div class="mb-3"><label class="form-label">Pilih jam bermain</label><div class="row g-2"><?php for($h=8;$h<23;$h++):$jam=sprintf('%02d:00',$h);$disabled=in_array($jam,$booked);?><div class="col-6 col-md-3"><label class="booking-slot w-100 <?= $disabled?'disabled':'' ?>"><input type="radio" name="jam_mulai" value="<?= $jam ?>" <?= $disabled?'disabled':'' ?>><strong><?= $jam ?></strong><small class="d-block text-secondary"><?= sprintf('%02d:00',$h+1) ?></small></label></div><?php endfor;?></div></div><div class="mb-4"><label class="form-label" for="metode">On-site payment &amp; QRIS</label><select class="form-select" name="metode" id="metode" required><option value="On-site payment" <?= $paymentMethod==='On-site payment'?'selected':'' ?>>On-site payment</option><option value="QRIS" <?= $paymentMethod==='QRIS'?'selected':'' ?> <?= $qrisTemplateAvailable?'':'disabled' ?>>QRIS <?= $qrisTemplateAvailable?'(template/demo; konfirmasi manual)':'(template belum dipasang)' ?></option></select><small class="text-warning-emphasis">QRIS ini hanya template/demo, bukan pembayaran resmi. Status pembayaran tetap belum dibayar hingga admin memverifikasi.</small></div><div class="d-flex justify-content-between align-items-center border-top pt-3"><div><small class="text-secondary">Total pemesanan</small>  <strong class="d-block h5 mb-0"><?= rupiah($courtPrice) ?></strong></div><button class="btn btn-success px-4">Konfirmasi Pemesanan</button></div></form></div><?php endif;?></div></div></main><?php include __DIR__.'/../includes/footer.php'; ?><script src="../assets/vendor/bootstrap/bootstrap.bundle.min.js"></script></body></html>
