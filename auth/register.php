<?php
require __DIR__.'/../config/config.php';
if (is_logged_in()) redirect('/rental_kay/index.php');
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf(); $email=trim($_POST['email']??''); $username=trim($_POST['username']??''); $fullname=trim($_POST['fullname']??''); $address=trim($_POST['address']??''); $phone=trim($_POST['phone_number']??''); $dob=$_POST['date_of_birth']??''; $password=$_POST['password']??'';
 if (!filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($email)>50) $error='Format email tidak valid (maksimal 50 karakter).';
 elseif (!preg_match('/^[a-zA-Z0-9_.-]{4,30}$/',$username)) $error='Username harus 4–30 karakter dan hanya boleh berisi huruf, angka, titik, garis bawah, atau tanda hubung.';
 elseif (strlen($password)<8) $error='Password minimal 8 karakter.';
 elseif ($fullname===''||strlen($fullname)>50||$address===''||$phone===''||strlen($phone)>15||$dob==='') $error='Semua kolom wajib diisi.';
 else {
   $check=$conn->prepare('SELECT id FROM users WHERE email=? OR username=? LIMIT 1');
   $check->bind_param('ss',$email,$username); $check->execute();
   if ($check->get_result()->num_rows > 0) { $error='Email atau username sudah digunakan.'; }
   if ($error==='') {
   $hash=password_hash($password,PASSWORD_DEFAULT);
   try { $stmt=$conn->prepare("INSERT INTO users(email,username,fullname,address,phone_number,date_of_birth,password,role) VALUES(?,?,?,?,?,?,?,'user')"); $stmt->bind_param('sssssss',$email,$username,$fullname,$address,$phone,$dob,$hash); $stmt->execute(); flash('success','Registrasi berhasil. Silakan login menggunakan akun Anda.'); redirect('/rental_kay/auth/login.php'); }
   catch(mysqli_sql_exception $e){ $error=$e->getCode()===1062?'Email atau username sudah digunakan.':'Registrasi gagal. Periksa kembali data Anda.'; }
   }
 }
}
$pageTitle='Daftar Akun'; require __DIR__.'/../includes/header.php';
?>
<section class="auth-page"><div class="auth-card"><a class="brand" href="/rental_kay/index.php">Rental <span>Kay</span><i>.</i></a><h1 style="margin-top:25px">Buat akun baru</h1><p class="subtext">Daftar untuk melihat dan memesan kendaraan.</p><?php if($error): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><div class="form-grid"><div class="field"><label for="fullname">Nama lengkap</label><input id="fullname" name="fullname" maxlength="50" required value="<?= e($_POST['fullname']??'') ?>"></div><div class="field"><label for="username">Username</label><input id="username" name="username" maxlength="30" required value="<?= e($_POST['username']??'') ?>"></div></div><div class="field"><label for="email">Email</label><input id="email" type="email" name="email" maxlength="50" required value="<?= e($_POST['email']??'') ?>"></div><div class="field"><label for="address">Alamat</label><textarea id="address" name="address" required><?= e($_POST['address']??'') ?></textarea></div><div class="form-grid"><div class="field"><label for="phone">Nomor telepon</label><input id="phone" name="phone_number" maxlength="15" required value="<?= e($_POST['phone_number']??'') ?>"></div><div class="field"><label for="dob">Tanggal lahir</label><input id="dob" type="date" name="date_of_birth" required value="<?= e($_POST['date_of_birth']??'') ?>"></div></div><div class="field"><label for="password">Password (minimal 8 karakter)</label><input id="password" type="password" name="password" minlength="8" autocomplete="new-password" required></div><button class="btn btn-primary" type="submit">Buat akun</button></form><p class="auth-switch">Sudah punya akun? <a href="/rental_kay/auth/login.php">Login</a></p></div></section>
<?php require __DIR__.'/../includes/footer.php'; ?>
