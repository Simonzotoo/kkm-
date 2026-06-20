<?php
http_response_code(404);
$page_title = 'Page Not Found — Kwaku Kwame Ministries';
$page_desc  = 'The page you are looking for could not be found.';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/header.php';
?>

<section style="background:var(--off-white);min-height:70vh;display:flex;align-items:center;padding:120px 0 80px">
  <div class="container text-center">
    <div style="font-size:6rem;font-weight:800;color:var(--teal);line-height:1;margin-bottom:8px">404</div>
    <h1 style="margin-bottom:16px">Page Not Found</h1>
    <div class="accent-line accent-line-center" style="margin-bottom:24px">
      <div class="al-teal"></div><div class="al-coral"></div><div class="al-amber"></div>
    </div>
    <p style="color:var(--text-muted);max-width:440px;margin:0 auto 36px">
      The page you're looking for doesn't exist or may have been moved. Let's get you back on track.
    </p>
    <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap">
      <a href="/kk/" class="btn btn-navy btn-lg">Back to Home</a>
      <a href="/kk/events.php" class="btn btn-outline-navy btn-lg">View Events</a>
      <a href="/kk/contact.php" class="btn btn-ghost btn-lg">Contact Us</a>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
