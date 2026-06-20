<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($page_title))  $page_title  = 'Kwaku Kwame Ministries';
if (!isset($page_desc))   $page_desc   = 'A non-denominational Christian ministry passionately pursuing the salvation of souls through the transformative power of Christian music and impactful outreach projects.';

$current_page = basename($_SERVER['PHP_SELF']);
function nav_active(string $file): string {
    global $current_page;
    return $current_page === $file ? ' nav-active' : '';
}

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="<?= htmlspecialchars($page_desc) ?>">
<meta property="og:title" content="<?= htmlspecialchars($page_title) ?>">
<meta property="og:description" content="<?= htmlspecialchars($page_desc) ?>">
<meta property="og:type" content="website">
<meta name="theme-color" content="#2E4A60">
<title><?= htmlspecialchars($page_title) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/kk/assets/css/style.css">
</head>
<body>

<header>
  <nav class="navbar" id="mainNav">
    <div class="container">
      <div class="navbar-inner">

        <a href="/kk/" class="navbar-brand">
          <img src="/kk/assets/images/kkm-logo.png" alt="Kwaku Kwame Ministries"
               onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
          <div class="brand-text-fallback" style="display:none">
            <span class="brand-name">Kwaku Kwame</span>
            <span class="brand-sub">Ministries</span>
          </div>
        </a>

        <ul class="nav-links">
          <li><a href="/kk/" class="<?= nav_active('index.php') ?>">Home</a></li>
          <li><a href="/kk/about.php" class="<?= nav_active('about.php') ?>">About</a></li>
          <li><a href="/kk/events.php" class="<?= nav_active('events.php') ?>">Events</a></li>
          <li><a href="/kk/gallery.php" class="<?= nav_active('gallery.php') ?>">Gallery</a></li>
          <li><a href="/kk/contact.php" class="<?= nav_active('contact.php') ?>">Contact</a></li>
          <li><a href="/kk/register.php" class="nav-register<?= nav_active('register.php') ?>">Register</a></li>
        </ul>

        <button class="hamburger" aria-label="Toggle menu" id="hamburger">
          <span></span><span></span><span></span>
        </button>
      </div>
    </div>

    <div class="mobile-nav" id="mobileNav">
      <a href="/kk/" class="<?= nav_active('index.php') ?>">Home</a>
      <a href="/kk/about.php" class="<?= nav_active('about.php') ?>">About</a>
      <a href="/kk/events.php" class="<?= nav_active('events.php') ?>">Events</a>
      <a href="/kk/gallery.php" class="<?= nav_active('gallery.php') ?>">Gallery</a>
      <a href="/kk/contact.php" class="<?= nav_active('contact.php') ?>">Contact</a>
      <a href="/kk/register.php" class="nav-register<?= nav_active('register.php') ?>">Register Now</a>
    </div>
  </nav>
</header>
