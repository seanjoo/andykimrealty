<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config.php';
require_once SHARED_PATH . '/Database.php';
require_once SHARED_PATH . '/Property.php';
require_once SHARED_PATH . '/Blog.php';
require_once SHARED_PATH . '/Contact.php';
require_once SHARED_PATH . '/Newsletter.php';
require_once SHARED_PATH . '/CSRF.php';
require_once SHARED_PATH . '/Upload.php';

$db = new Database(DB_HOST, DB_NAME, DB_USER, DB_PASS);
$property = new Property($db);
$blog = new Blog($db);
$contact = new Contact($db, NOTIFICATION_EMAIL, MAIL_MODE, UPLOAD_DIR . '/email_log.txt');
$newsletter = new Newsletter($db);

$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $pageTitle ?? 'Andy Kim - Home'; ?></title>
<link rel="icon" type="image/png" href="/favicon.png">
<meta name="title" content="Andy Kim Realty | Top Korean Realtor in Northern Virginia">
<meta name="description" content="Andy Kim - Korean-speaking Realtor serving Northern Virginia, Maryland, and Washington D.C. Expert in residential and commercial real estate, investments, and property management in Fairfax, Loudoun, and Prince William Counties.">
<meta name="author" content="Andy Kim">

<script src="https://js.hcaptcha.com/1/api.js" async defer></script>
<script>
/* Detect hCaptcha challenge overlay and lock scroll to prevent page jump */
document.addEventListener('DOMContentLoaded', function() {
    var scrollY = 0;
    var locked = false;
    function lockScroll() {
        if (locked) return;
        locked = true;
        scrollY = window.scrollY;
        document.body.style.overflow = 'hidden';
        document.body.style.position = 'fixed';
        document.body.style.top = '-' + scrollY + 'px';
        document.body.style.width = '100%';
    }
    function unlockScroll() {
        if (!locked) return;
        locked = false;
        document.body.style.overflow = '';
        document.body.style.position = '';
        document.body.style.top = '';
        document.body.style.width = '';
        window.scrollTo(0, scrollY);
    }
    var observer = new MutationObserver(function() {
        var overlay = document.querySelector('div[style*="position: fixed"] iframe[src*="hcaptcha"]');
        if (overlay && !locked) lockScroll();
        if (!overlay && locked) unlockScroll();
    });
    observer.observe(document.body, { childList: true, subtree: true, attributes: true });
});
</script>

<!-- Bootstrap CDN -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>

<!-- FontAwesome for Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

<!-- Animate.css for animations -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<!-- AOS -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<!-- External CSS -->
<link rel="stylesheet" href="styles.css">
</head>
<body>
<nav class="modern-navbar" id="modernNavbar">
  <div class="navbar-container">
    <div class="navbar-logo">
      <a href="index.php">
        <img src="/images/logo_white.png" alt="Andy Kim Realty">
      </a>
    </div>
    <div class="navbar-menu" id="navbarMenu">
      <ul class="navbar-links">
        <li<?php echo $currentPage === 'index' ? ' class="active"' : ''; ?>><a href="index.php">Home</a></li>
        <li><a href="index.php#about_section">About Me</a></li>
        <li<?php echo $currentPage === 'properties' ? ' class="active"' : ''; ?>><a href="properties.php">Listings</a></li>
        <li<?php echo $currentPage === 'blogs' || $currentPage === 'blog_detail' ? ' class="active"' : ''; ?>><a href="index.php#blog_section">Blog</a></li>
        <li><a href="index.php#commercial_section">Commercial</a></li>
        <li><a href="index.php#agent-recruitment">Agents</a></li>
        <li><a href="index.php#guide_section">Guide</a></li>
        <li><a href="index.php#contact_section">Contact Me</a></li>
      </ul>
    </div>
    <div class="navbar-toggle" id="navbarToggle">
      <span></span>
      <span></span>
      <span></span>
    </div>
  </div>
</nav>
