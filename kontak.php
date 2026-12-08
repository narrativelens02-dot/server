<?php
$pageTitle = 'Kontak — NovaWeb';
$activePage = 'kontak';

$nama = '';
$email = '';
$pesan = '';
$statusType = '';
$statusMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pesan = trim($_POST['pesan'] ?? '');

    if ($nama === '' || $email === '' || $pesan === '') {
        $statusType = 'error';
        $statusMessage = 'Mohon lengkapi nama, email, dan pesan Anda.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $statusType = 'error';
        $statusMessage = 'Format alamat email tidak valid.';
    } else {
        $statusType = 'success';
        $statusMessage = 'Terima kasih, ' . htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') . '! Pesan Anda telah kami terima.';
        $nama = '';
        $email = '';
        $pesan = '';
    }
}

require __DIR__ . '/includes/header.php';
?>

<section class="section">
  <div class="container">
    <div class="section-header">
      <span class="badge">Hubungi Kami</span>
      <h2>Mari Terhubung</h2>
      <p>Punya pertanyaan atau ingin mulai membuat website? Kirimkan pesan melalui formulir di bawah.</p>
    </div>

    <div class="grid-2">
      <div class="card">
        <h3 style="margin-bottom: 1rem;">Informasi Kontak</h3>
        <div class="info-list">
          <div class="info-item">
            <strong>Email</strong>
            <span>halo@novaweb.id</span>
          </div>
          <div class="info-item">
            <strong>Telepon / WhatsApp</strong>
            <span>+62 812-3456-7890</span>
          </div>
          <div class="info-item">
            <strong>Alamat</strong>
            <span>Jl. Merdeka No. 12, Jakarta</span>
          </div>
          <div class="info-item">
            <strong>Jam Operasional</strong>
            <span>Senin – Jumat, 09.00 – 17.00 WIB</span>
          </div>
        </div>
      </div>

      <div class="card">
        <h3 style="margin-bottom: 1rem;">Kirim Pesan</h3>

        <?php if ($statusMessage !== ''): ?>
          <div class="alert <?= $statusType === 'success' ? 'alert-success' : 'alert-error' ?>">
            <?= $statusMessage ?>
          </div>
        <?php endif; ?>

        <form method="post" action="kontak.php" novalidate>
          <div class="form-group">
            <label for="nama">Nama Lengkap</label>
            <input
              type="text"
              id="nama"
              name="nama"
              class="form-control"
              placeholder="Contoh: Budi Santoso"
              value="<?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') ?>"
              required
            >
          </div>

          <div class="form-group">
            <label for="email">Alamat Email</label>
            <input
              type="email"
              id="email"
              name="email"
              class="form-control"
              placeholder="nama@email.com"
              value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
              required
            >
          </div>

          <div class="form-group">
            <label for="pesan">Pesan</label>
            <textarea
              id="pesan"
              name="pesan"
              class="form-control"
              placeholder="Ceritakan kebutuhan website Anda..."
              required
            ><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></textarea>
          </div>

          <button type="submit" class="btn btn-primary" style="width: 100%;">Kirim Pesan</button>
        </form>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
