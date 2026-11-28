<?php
require __DIR__.'/../config/config.php';
if (is_logged_in()) redirect($_SESSION['role']==='admin'?'/rental_kay/admin/index.php':'/rental_kay/user/index.php');
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  verify_csrf(); $identity=trim($_POST['identity']??''); $password=$_POST['password']??'';
  $stmt=$conn->prepare('SELECT id,username,fullname,password,role FROM users WHERE username=? OR email=? LIMIT 1');
  $stmt->bind_param('ss',$identity,$identity); $stmt->execute(); $user=$stmt->get_result()->fetch_assoc();
  if ($user && (password_verify($password, (string)$user['password']) || hash_equals((string)$user['password'], (string)$password))) {
    
    if (!password_verify($password, (string)$user['password'])) {
      $newHash = password_hash($password, PASSWORD_DEFAULT);
      $upgrade = $conn->prepare('UPDATE users SET password=? WHERE id=?');
      $upgrade->bind_param('si', $newHash, $user['id']); $upgrade->execute();
    }
    session_regenerate_id(true); $_SESSION['user_id']=(int)$user['id']; $_SESSION['username']=$user['username']; $_SESSION['fullname']=$user['fullname']; $_SESSION['role']=$user['role'];
    redirect($user['role']==='admin'?'/rental_kay/admin/index.php':'/rental_kay/user/index.php');
  }
  $error='Username/email atau password tidak sesuai.';
}
$pageTitle='Login'; require __DIR__.'/../includes/header.php';
?>
<section class="auth-page"><div class="auth-card"><a class="brand" href="/rental_kay/index.php">Rental <span>Kay</span><i>.</i></a><h1 style="margin-top:25px">Selamat datang kembali</h1><p class="subtext">Masuk untuk melanjutkan perjalananmu.</p><?php if($error): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><div class="field"><label for="identity">Username atau Email</label><input id="identity" name="identity" autocomplete="username" required value="<?= e($_POST['identity']??'') ?>"></div><div class="field"><label for="password">Password</label><input id="password" type="password" name="password" autocomplete="current-password" required></div><button class="btn btn-primary" type="submit">Login</button></form><p class="auth-switch">Belum punya akun? <a href="/rental_kay/auth/register.php">Daftar sekarang</a></p></div></section>
<?php require __DIR__.'/../includes/footer.php'; ?>
