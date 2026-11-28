<?php
require __DIR__.'/config/config.php';
$count=(int)$conn->query("SELECT COUNT(*) AS total FROM users WHERE role='admin'")->fetch_assoc()['total']; $error='';
if ($count===0 && $_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf(); $username=trim($_POST['username']??''); $fullname=trim($_POST['fullname']??''); $email=trim($_POST['email']??''); $password=$_POST['password']??'';
 if (!preg_match('/^[a-zA-Z0-9_.-]{4,30}$/',$username)||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($email)>50||$fullname===''||strlen($fullname)>50||strlen($password)<10) $error='Isi semua data dengan benar. Password admin minimal 10 karakter.';
 else { $hash=password_hash($password,PASSWORD_DEFAULT); $address='-';$phone='-';$dob='2000-01-01'; $stmt=$conn->prepare("INSERT INTO users(email,username,fullname,address,phone_number,date_of_birth,password,role) VALUES(?,?,?,?,?,?,?,'admin')");$stmt->bind_param('sssssss',$email,$username,$fullname,$address,$phone,$dob,$hash);$stmt->execute();flash('success','Admin berhasil dibuat. Hapus file setup_admin.php sekarang.');redirect('/rental_kay/auth/login.php'); }
}
$pageTitle='Setup Admin';require __DIR__.'/includes/header.php';
?>
<section class="auth-page"><div class="auth-card"><h1>Setup Admin Rental Kay</h1><?php if($count>0): ?><div class="alert alert-info">Akun admin sudah tersedia. Demi keamanan, hapus file <code>setup_admin.php</code> dari server.</div><?php else: ?><p class="subtext">Buat akun administrator pertama. Halaman ini hanya berfungsi sebelum admin pertama dibuat.</p><?php if($error): ?><div class="alert alert-error"><?=e($error)?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><div class="field"><label>Nama admin</label><input name="fullname" maxlength="50" required></div><div class="field"><label>Username</label><input name="username" required minlength="4"></div><div class="field"><label>Email</label><input name="email" type="email" maxlength="50" required></div><div class="field"><label>Password (min. 10 karakter)</label><input name="password" type="password" minlength="10" required></div><button class="btn btn-primary">Buat admin</button></form><?php endif; ?></div></section>
<?php require __DIR__.'/includes/footer.php'; ?>
