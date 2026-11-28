<?php
require __DIR__.'/../config/config.php'; require_role('user');
$carId=(int)($_GET['car_id']??$_POST['car_id']??0);$stmt=$conn->prepare("SELECT * FROM cars WHERE id=? AND status='available'");$stmt->bind_param('i',$carId);$stmt->execute();$car=$stmt->get_result()->fetch_assoc();
if(!$car){flash('error','Mobil tidak ditemukan atau sedang tidak tersedia.');redirect('/rental_kay/index.php#cars');}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();$start=$_POST['start_date']??'';$end=$_POST['end_date']??'';$payment=$_POST['payment_method']??'Cash';$notes=trim($_POST['notes']??'');
 $today=date('Y-m-d');$startObj=DateTime::createFromFormat('Y-m-d',$start);$endObj=DateTime::createFromFormat('Y-m-d',$end);
 if(!$startObj||!$endObj||$startObj->format('Y-m-d')!==$start||$endObj->format('Y-m-d')!==$end||$start<$today||$end<=$start)$error='Tanggal tidak valid. Tanggal kembali harus setelah tanggal mulai.';
 elseif(!in_array($payment,['Cash','Transfer'],true))$error='Metode pembayaran tidak valid.';
 else{
   $days=(int)$startObj->diff($endObj)->days; $total=$days*(float)$car['price_per_day'];
   $check=$conn->prepare("SELECT COUNT(*) total FROM bookings WHERE car_id=? AND status IN ('pending','approved') AND NOT (end_date<=? OR start_date>=?)");$check->bind_param('iss',$carId,$start,$end);$check->execute();$conflict=(int)$check->get_result()->fetch_assoc()['total'];
   if($conflict>0)$error='Mobil sudah memiliki permintaan/pemesanan pada rentang tanggal tersebut. Silakan pilih tanggal lain.';
   else{$uid=(int)$_SESSION['user_id'];$stmt=$conn->prepare('INSERT INTO bookings(user_id,car_id,start_date,end_date,total_days,total_price,payment_method,notes) VALUES(?,?,?,?,?,?,?,?)');$stmt->bind_param('iissidss',$uid,$carId,$start,$end,$days,$total,$payment,$notes);$stmt->execute();flash('success','Permintaan booking berhasil dikirim dan menunggu konfirmasi admin.');redirect('/rental_kay/user/bookings.php');}
 }
}
$pageTitle='Booking Kendaraan';require __DIR__.'/../includes/header.php'; ?>
<section class="dashboard"><div class="container"><div class="page-title"><div><span class="section-kicker">Booking</span><h1>Pesan kendaraan</h1><p>Lengkapi detail tanggal penyewaan.</p></div><a class="btn btn-outline" href="/rental_kay/index.php#cars">Kembali ke katalog</a></div><div class="panel form-narrow"><h2><?=e($car['brand'].' '.$car['name'])?></h2><p class="car-price"><?=rupiah((float)$car['price_per_day'])?> <small>/ hari</small></p><?php if($error): ?><div class="alert alert-error"><?=e($error)?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="car_id" value="<?=$carId?>"><div class="form-grid"><div class="field"><label for="start">Tanggal mulai</label><input type="date" id="start" name="start_date" min="<?=date('Y-m-d')?>" required value="<?=e($_POST['start_date']??'')?>"></div><div class="field"><label for="end">Tanggal kembali</label><input type="date" id="end" name="end_date" min="<?=date('Y-m-d',strtotime('+1 day'))?>" required value="<?=e($_POST['end_date']??'')?>"></div></div><div class="field"><label for="payment">Metode pembayaran</label><select id="payment" name="payment_method"><option>Cash</option><option>Transfer</option></select></div><div class="field"><label for="notes">Catatan (opsional)</label><textarea id="notes" name="notes" maxlength="500"><?=e($_POST['notes']??'')?></textarea></div><div class="notice">Total biaya dihitung berdasarkan jumlah hari × harga sewa harian. Booking akan berstatus menunggu sampai admin mengonfirmasi.</div><button class="btn btn-primary" type="submit">Kirim permintaan booking</button></form></div></div></section>
<?php require __DIR__.'/../includes/footer.php'; ?>
