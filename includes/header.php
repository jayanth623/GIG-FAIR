<?php
require_once __DIR__ . '/config.php';
startSession();
$user = currentUser();
$isLoggedIn = isLoggedIn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Gig-Fair — Connect directly with blue-collar workers. No middlemen. Find electricians, plumbers, painters, drivers and more.">
  <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' | Gig-Fair' : 'Gig-Fair — Blue-Collar Job Marketplace' ?></title>
  <link rel="icon" href="<?= APP_URL ?>/assets/images/favicon.svg" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
  <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
  <?php if (isset($extraCSS)) echo $extraCSS; ?>
</head>
<body>

<!-- Toast Container -->
<div id="toast-container"></div>

<!-- Navbar -->
<nav class="navbar" role="navigation" aria-label="Main Navigation">
  <a href="<?= APP_URL ?>/index.php" class="nav-logo">
    <span class="logo-gig">Gig</span><span class="logo-fair">-Fair</span>
  </a>
  <div class="nav-links">
    <a href="<?= APP_URL ?>/index.php"    data-i18n="nav.home">Home</a>
    <a href="<?= APP_URL ?>/workers.php"  data-i18n="nav.workers">Find Workers</a>
    <a href="<?= APP_URL ?>/jobs.php"     data-i18n="nav.jobs">Browse Jobs</a>
    <a href="<?= APP_URL ?>/about.php"    data-i18n="nav.about">About</a>
    <a href="<?= APP_URL ?>/contact.php"  data-i18n="nav.contact">Contact</a>
  </div>
  <div class="nav-actions">
    <!-- Language Switcher -->
    <div style="position:relative">
      <button class="lang-btn" id="lang-toggle" aria-label="Switch language" aria-haspopup="true">🌐 EN</button>
      <div class="lang-dropdown" id="lang-dropdown" role="menu">
        <button data-lang="en" role="menuitem">🇬🇧 English</button>
        <button data-lang="ta" role="menuitem">🇮🇳 தமிழ்</button>
        <button data-lang="hi" role="menuitem">🇮🇳 हिन्दी</button>
      </div>
    </div>

    <!-- Dark mode toggle -->
    <button id="theme-toggle" class="theme-toggle" aria-label="Toggle dark/light mode"></button>

    <?php if ($isLoggedIn): ?>
      <!-- Notifications -->
      <a href="<?= APP_URL ?>/dashboard.php#notifications" style="position:relative;display:flex;align-items:center;" aria-label="Notifications">
        <span class="material-icons-round" style="color:var(--gray-400);font-size:1.4rem">notifications</span>
        <?php
          $db = getDB();
          $stmt = $db->prepare("SELECT COUNT(*) FROM notifications WHERE user_id=? AND is_read=0");
          $stmt->execute([$user['id']]);
          $unread = $stmt->fetchColumn();
          if ($unread > 0): ?>
            <span class="notif-dot" style="position:absolute;top:0;right:0;width:8px;height:8px"></span>
        <?php endif; ?>
      </a>
      <!-- User Menu -->
      <a href="<?= APP_URL ?>/dashboard.php" class="btn-register btn" style="padding:8px 16px;font-size:0.85rem">
        <span class="material-icons-round" style="font-size:1rem">dashboard</span>
        <?= htmlspecialchars($user['name']) ?>
      </a>
      <a href="<?= APP_URL ?>/api/auth.php?action=logout" class="btn-login btn" style="padding:8px 16px;font-size:0.85rem">Logout</a>
    <?php else: ?>
      <a href="<?= APP_URL ?>/login.php"    class="btn-login" >Login</a>
      <a href="<?= APP_URL ?>/register.php" class="btn-register btn">Get Started</a>
    <?php endif; ?>
  </div>
  <button class="hamburger" id="hamburger" aria-label="Open menu" aria-expanded="false">
    <span></span><span></span><span></span>
  </button>
</nav>

<!-- Mobile Menu -->
<div class="mobile-menu" id="mobile-menu" role="dialog" aria-label="Mobile Navigation">
  <a href="<?= APP_URL ?>/index.php"><span class="material-icons-round">home</span> <span data-i18n="nav.home">Home</span></a>
  <a href="<?= APP_URL ?>/workers.php"><span class="material-icons-round">people</span> <span data-i18n="nav.workers">Find Workers</span></a>
  <a href="<?= APP_URL ?>/jobs.php"><span class="material-icons-round">work</span> <span data-i18n="nav.jobs">Browse Jobs</span></a>
  <a href="<?= APP_URL ?>/about.php"><span class="material-icons-round">info</span> <span data-i18n="nav.about">About</span></a>
  <a href="<?= APP_URL ?>/contact.php"><span class="material-icons-round">mail</span> <span data-i18n="nav.contact">Contact</span></a>
  <?php if ($isLoggedIn): ?>
    <a href="<?= APP_URL ?>/dashboard.php"><span class="material-icons-round">dashboard</span> Dashboard</a>
    <a href="<?= APP_URL ?>/api/auth.php?action=logout"><span class="material-icons-round">logout</span> Logout</a>
  <?php else: ?>
    <a href="<?= APP_URL ?>/login.php"><span class="material-icons-round">login</span> Login</a>
    <a href="<?= APP_URL ?>/register.php"><span class="material-icons-round">how_to_reg</span> Register</a>
  <?php endif; ?>
</div>
