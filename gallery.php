<?php
$page_title = 'Gallery — Kwaku Kwame Ministries';
$page_desc  = 'Photos from Journey To The Throne Room and other Kwaku Kwame Ministries events.';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/header.php';

$images = array_values(array_filter(
    glob(__DIR__ . '/assets/images/galleryimages/*.{JPEG,jpeg,JPG,jpg,PNG,png}', GLOB_BRACE),
    fn($f) => is_file($f)
));
?>

<!-- PAGE HERO -->
<section class="page-hero">
  <div class="page-hero-bg"></div>
  <div class="container">
    <div class="page-hero-content">
      <span class="section-label section-label-light reveal">Captured Moments</span>
      <h1 class="reveal reveal-delay-1">Ministry <em>Gallery</em></h1>
      <div class="accent-line accent-line-center reveal reveal-delay-2">
        <div class="al-teal"></div><div class="al-coral"></div><div class="al-amber"></div>
      </div>
      <p class="page-hero-sub reveal reveal-delay-2">Every photo tells the story of God's faithfulness in our gatherings.</p>
    </div>
  </div>
  <div class="page-hero-strokes" aria-hidden="true">
    <div class="phs-teal"></div><div class="phs-coral"></div><div class="phs-amber"></div>
  </div>
</section>

<!-- GALLERY GRID -->
<section style="background:var(--off-white);padding:80px 0 96px">
  <div class="container">

    <div class="text-center reveal" style="margin-bottom:52px">
      <span class="section-label">JTTR Previous Edition</span>
      <h2 class="reveal reveal-delay-1">Journey To The<br><em>Throne Room</em></h2>
      <div class="accent-line accent-line-center reveal reveal-delay-2" style="margin-bottom:16px">
        <div class="al-teal"></div><div class="al-coral"></div><div class="al-amber"></div>
      </div>
      <p style="color:var(--text-muted);max-width:480px;margin:0 auto">
        A glimpse into what God did at the previous edition — moments of worship, encounter and community.
      </p>
    </div>

    <?php if (empty($images)): ?>
    <p style="text-align:center;color:var(--text-muted);padding:60px 0">No images found.</p>
    <?php else: ?>
    <div class="kkm-gallery-grid">
      <?php foreach ($images as $i => $path):
        $filename = basename($path);
        $src = '/kk/assets/images/galleryimages/' . rawurlencode($filename);
      ?>
      <div class="kkm-gallery-item reveal"
           data-lightbox="<?= htmlspecialchars($src) ?>"
           data-caption="Journey To The Throne Room"
           style="--i:<?= $i ?>">
        <img src="<?= htmlspecialchars($src) ?>"
             alt="Journey To The Throne Room — moment <?= $i + 1 ?>"
             loading="lazy">
        <div class="kkm-gallery-overlay">
          <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <p style="text-align:center;color:var(--text-muted);font-size:0.82rem;margin-top:28px"><?= count($images) ?> photos</p>
    <?php endif; ?>

  </div>
</section>

<!-- CTA -->
<section class="cta-band">
  <div class="cta-band-top" aria-hidden="true">
    <span class="s-teal"></span><span class="s-coral"></span><span class="s-amber"></span>
  </div>
  <div class="container">
    <div class="cta-band-content">
      <span class="section-label section-label-light reveal">2nd August 2026 · Accra</span>
      <h2 class="reveal reveal-delay-1">Be Part of the<br><em>Next Chapter</em></h2>
      <p class="reveal reveal-delay-2">Register for Journey To The Throne Room 2026 and make memories that last a lifetime.</p>
      <div class="cta-actions reveal reveal-delay-3">
        <a href="/kk/register.php" class="btn btn-teal btn-lg">Register For Free</a>
        <a href="/kk/events.php" class="btn btn-outline-white btn-lg">Event Details</a>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
