<?php
require __DIR__ . '/config/config.php';

$pageTitle = 'Rental Mobil';
$activePage = 'home';
$cars = [];
$dbReady = true;

try {
    $result = $conn->query("SELECT id, name, brand, category, seats, transmission, price_per_day, image, description
                            FROM cars
                            WHERE status = 'available'
                            ORDER BY created_at DESC, id DESC
                            LIMIT 12");
    $cars = $result->fetch_all(MYSQLI_ASSOC);
} catch (mysqli_sql_exception $e) {
    $dbReady = false;
}

require __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div class="container">
    <div class="hero-content">
      <span class="eyebrow">Kayyazqi Auto Rentals</span>
      <h1>Temukan mobil yang tepat untuk <span>perjalananmu.</span></h1>
      <p>Nikmati perjalanan yang lebih nyaman dengan pilihan kendaraan Rental Kay. Pilih mobil, tentukan jadwal, dan ajukan pemesanan secara online.</p>
      <a class="btn btn-primary" href="#cars">Lihat pilihan mobil</a>
      <a class="btn btn-outline" href="#contact">Hubungi kami</a>
    </div>
  </div>
</section>

<section class="section" id="cars">
  <div class="container">
    <div class="section-head">
      <span class="section-kicker">Armada Rental Kay</span>
      <h2>Pilih mobil sesuai kebutuhanmu</h2>
      <p>Temukan kendaraan untuk perjalanan keluarga, pekerjaan, maupun kebutuhan lainnya.</p>
    </div>
    <?php if (!$dbReady): ?>
      <div class="empty-state">Data kendaraan belum dapat dimuat. Pastikan database <strong>rental_mobil_kay</strong> sudah dimigrasikan dan koneksi database benar.</div>
    <?php elseif (!$cars): ?>
      <div class="empty-state">Belum ada kendaraan yang tersedia saat ini.</div>
    <?php else: ?>
      <div class="car-grid">
        <?php foreach ($cars as $car): ?>
          <article class="car-card">
            <div class="car-image">
              <img src="<?= e(car_image_url($car['image'])) ?>" alt="<?= e($car['brand'] . ' ' . $car['name']) ?>" loading="lazy">
            </div>
            <div class="car-body">
              <h3><?= e($car['brand'] . ' ' . $car['name']) ?></h3>
              <div class="car-meta">
                <span><?= e($car['category']) ?></span>
                <span><?= (int)$car['seats'] ?> kursi</span>
                <span><?= e($car['transmission']) ?></span>
              </div>
              <?php if (!empty($car['description'])): ?>
                <p class="muted"><?= e($car['description']) ?></p>
              <?php endif; ?>
              <div class="car-actions">
                <div class="car-price"><?= rupiah((float)$car['price_per_day']) ?><small>/ hari</small></div>
                <?php if (is_logged_in() && $_SESSION['role'] === 'user'): ?>
                  <a class="btn btn-primary btn-small" href="/rental_kay/user/book.php?car_id=<?=(int)$car['id']?>">Pesan</a>
                <?php elseif (!is_logged_in()): ?>
                  <a class="btn btn-primary btn-small" href="/rental_kay/auth/login.php">Login untuk pesan</a>
                <?php else: ?>
                  <a class="btn btn-outline btn-small" href="/rental_kay/admin/cars.php">Kelola</a>
                <?php endif; ?>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<section class="section section-soft" id="about">
  <div class="container about-grid">
    <div class="about-visual" role="img" aria-label="Kendaraan Rental Kay"></div>
    <div class="about-copy">
      <span class="section-kicker">Tentang Rental Kay</span>
      <h2>Perjalanan nyaman dimulai dari kendaraan yang tepat.</h2>
      <p>Rental Kay menyediakan pilihan kendaraan untuk membantu kebutuhan perjalananmu. Informasi kendaraan, harga sewa, dan permintaan pemesanan dapat diakses melalui website.</p>
      <p>Pemesanan akan diproses setelah admin memeriksa jadwal dan mengonfirmasi ketersediaan kendaraan.</p>
      <a class="btn btn-primary" href="#cars">Jelajahi armada</a>
    </div>
  </div>
</section>

<section class="section" id="contact">
  <div class="container">
    <div class="section-head">
      <span class="section-kicker">Contact</span>
      <h2>Hubungi Rental Kay</h2>
      <p>Ada pertanyaan atau kebutuhan khusus? Kirim pesan kepada kami.</p>
    </div>
    <div class="contact-grid">
      <div class="contact-info">
        <h2>Butuh bantuan?</h2>
        <p>Kirimkan pertanyaan melalui formulir ini. Tim Rental Kay dapat menindaklanjuti pesan dari dashboard admin.</p>
      </div>
      <form class="contact-form" method="post" action="/rental_kay/contact.php">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <div class="form-grid">
          <div class="field"><label for="contact-name">Nama</label><input id="contact-name" name="name" maxlength="100" required></div>
          <div class="field"><label for="contact-email">Email</label><input id="contact-email" type="email" name="email" maxlength="100" required></div>
        </div>
        <div class="field"><label for="contact-subject">Subjek</label><input id="contact-subject" name="subject" maxlength="150" required></div>
        <div class="field"><label for="contact-message">Pesan</label><textarea id="contact-message" name="message" required></textarea></div>
        <button class="btn btn-primary" type="submit">Kirim pesan</button>
      </form>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
