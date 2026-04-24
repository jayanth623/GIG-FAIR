<?php require_once __DIR__ . '/config.php'; ?>
<footer>
  <div class="footer-grid">
    <div class="footer-brand">
      <div class="nav-logo" style="margin-bottom:16px">
        <span class="logo-gig">Gig</span><span class="logo-fair">-Fair</span>
      </div>
      <p>India's most trusted blue-collar job platform. Connecting skilled workers with employers directly — no middlemen, fair wages.</p>
      <div class="social-links" style="margin-top:20px">
        <a href="#" class="social-link" aria-label="Facebook"><span class="material-icons-round" style="font-size:1rem">facebook</span></a>
        <a href="#" class="social-link" aria-label="Twitter"><span style="font-weight:900;font-size:0.9rem">𝕏</span></a>
        <a href="#" class="social-link" aria-label="Instagram"><span class="material-icons-round" style="font-size:1rem">photo_camera</span></a>
        <a href="#" class="social-link" aria-label="LinkedIn"><span class="material-icons-round" style="font-size:1rem">work</span></a>
      </div>
    </div>
    <div class="footer-col">
      <h4>Platform</h4>
      <ul>
        <li><a href="<?= APP_URL ?>/workers.php">Find Workers</a></li>
        <li><a href="<?= APP_URL ?>/jobs.php">Browse Jobs</a></li>
        <li><a href="<?= APP_URL ?>/register.php">Post a Job</a></li>
        <li><a href="<?= APP_URL ?>/about.php">How It Works</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Categories</h4>
      <ul>
        <li><a href="<?= APP_URL ?>/workers.php?category=Electrician">Electricians</a></li>
        <li><a href="<?= APP_URL ?>/workers.php?category=Plumber">Plumbers</a></li>
        <li><a href="<?= APP_URL ?>/workers.php?category=Painter">Painters</a></li>
        <li><a href="<?= APP_URL ?>/workers.php?category=Driver">Drivers</a></li>
        <li><a href="<?= APP_URL ?>/workers.php?category=Maid">Maids</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Support</h4>
      <ul>
        <li><a href="<?= APP_URL ?>/contact.php">Contact Us</a></li>
        <li><a href="<?= APP_URL ?>/about.php">About Us</a></li>
        <li><a href="#">Privacy Policy</a></li>
        <li><a href="#">Terms of Service</a></li>
        <li><a href="#">Help Center</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <p>© <?= date('Y') ?> Gig-Fair. Made with ❤️ for India's Blue-Collar Heroes.</p>
    <p style="color:var(--gray-600)">Gig-Fair does not charge commission. Workers keep 100% of their earnings.</p>
  </div>
</footer>
<script src="<?= APP_URL ?>/assets/js/app.js"></script>
<?php if (isset($extraJS)) echo $extraJS; ?>
</body>
</html>
