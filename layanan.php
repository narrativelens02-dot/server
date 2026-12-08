<?php
$pageTitle = 'Layanan — NovaWeb';
$activePage = 'layanan';
require __DIR__ . '/includes/header.php';
?>

<section class="section">
  <div class="container">
    <div class="section-header">
      <span class="badge">Paket Layanan</span>
      <h2>Pilihan Layanan Sesuai Kebutuhan</h2>
      <p>Pilih paket yang paling pas untuk tahap perkembangan bisnis atau proyek Anda.</p>
    </div>

    <div class="grid-3">
      <article class="card">
        <h3>Starter</h3>
        <p>Cocok untuk profil pribadi, portofolio, atau halaman promosi singkat.</p>
        <div class="price">Rp 750rb <span>/ proyek</span></div>
        <ul class="feature-list">
          <li>1–3 halaman responsif</li>
          <li>Desain modern &amp; bersih</li>
          <li>Formulir kontak dasar</li>
          <li>Optimasi kecepatan awal</li>
        </ul>
        <a href="kontak.php" class="btn btn-outline" style="width: 100%;">Pilih Starter</a>
      </article>

      <article class="card card-featured">
        <h3>Bisnis</h3>
        <p>Ideal untuk UMKM dan perusahaan yang ingin tampil lebih meyakinkan.</p>
        <div class="price">Rp 1,8jt <span>/ proyek</span></div>
        <ul class="feature-list">
          <li>Hingga 6 halaman responsif</li>
          <li>Struktur SEO dasar</li>
          <li>Integrasi WhatsApp &amp; peta</li>
          <li>Revisi desain hingga 3x</li>
        </ul>
        <a href="kontak.php" class="btn btn-primary" style="width: 100%;">Pilih Bisnis</a>
      </article>

      <article class="card">
        <h3>Kustom</h3>
        <p>Solusi fleksibel dengan fitur khusus sesuai alur kerja bisnis Anda.</p>
        <div class="price">Hubungi <span>/ penawaran</span></div>
        <ul class="feature-list">
          <li>Jumlah halaman bebas</li>
          <li>Integrasi API atau database</li>
          <li>Panel admin sederhana</li>
          <li>Dukungan teknis prioritas</li>
        </ul>
        <a href="kontak.php" class="btn btn-outline" style="width: 100%;">Diskusi Kustom</a>
      </article>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
