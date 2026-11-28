<?php
$pageTitle = $pageTitle ?? 'Rental Kay';
$activePage = $activePage ?? '';
$flashMessage = get_flash();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#176b43">
  <title><?= e($pageTitle) ?> | Rental Kay</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/rental_kay/assets/css/app.css">
</head>
<body>
<header class="site-header">
  <div class="container nav-wrap">
    <a class="brand" href="/rental_kay/index.php" aria-label="Rental Kay beranda">Rental <span>Kay</span><i>.</i></a>
    <button class="nav-toggle" type="button" aria-label="Buka navigasi" aria-expanded="false"><span></span><span></span><span></span></button>
    <nav class="main-nav" aria-label="Navigasi utama">
      <a class="<?= $activePage==='home'?'active':'' ?>" href="/rental_kay/index.php">Home</a>
      <a href="/rental_kay/index.php#cars">Pilihan Mobil</a>
      <a href="/rental_kay/index.php#about">Tentang</a>
      <a href="/rental_kay/index.php#contact">Contact</a>
      <?php if (is_logged_in()): ?>
        <a class="nav-account" href="<?= $_SESSION['role']==='admin' ? '/rental_kay/admin/index.php' : '/rental_kay/user/index.php' ?>">Dashboard</a>
        <a class="nav-cta" href="/rental_kay/auth/logout.php">Logout</a>
      <?php else: ?>
        <a href="/rental_kay/auth/login.php">Login</a>
        <a class="nav-cta" href="/rental_kay/auth/register.php">Daftar</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main>
<?php if ($flashMessage): ?><div class="container flash-wrap"><div class="alert alert-<?= e($flashMessage['type']) ?>" role="status"><?= e($flashMessage['message']) ?></div></div><?php endif; ?>
