  </main>
  <footer class="site-footer">
    <div class="container footer-wrap">
      <p>&copy; <?= date('Y') ?> NovaWeb. Dibuat dengan sederhana &amp; cepat.</p>
      <div class="footer-links">
        <a href="index.php">Beranda</a>
        <a href="layanan.php">Layanan</a>
        <a href="kontak.php">Kontak</a>
      </div>
    </div>
  </footer>

  <script>
    function toggleNav(button) {
      const menu = document.getElementById('navMenu');
      const isOpen = menu.classList.toggle('open');
      button.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    }
  </script>
</body>
</html>
