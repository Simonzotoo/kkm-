<?php
$page_title = 'Kwaku Kwame Ministries — Journey To The Throne Room 2026';
$page_desc  = 'A non-denominational worship movement passionately pursuing the salvation of souls through the transformative power of Christian music. JTTR 2026 — 2nd August, Accra.';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/db.php';
try {
    $reg_count = (int) getDB()->query('SELECT COUNT(*) FROM attendees')->fetchColumn();
} catch (Exception $e) {
    $reg_count = 0;
}
require_once __DIR__ . '/includes/header.php';
?>

<!-- ══ HERO — full flyer ══ -->
<section class="hero hero--flyer-full">

  <!-- Flyer fills entire hero -->
  <img class="hero-flyer-img"
       src="/kk/assets/images/galleryimages/hero.JPEG"
       alt="Journey To The Throne Room 2026">

  <!-- Gradient overlay so CTA is readable at the bottom -->
  <div class="hero-flyer-overlay" aria-hidden="true"></div>

  <!-- Bottom CTA overlay -->
  <div class="hero-flyer-cta">
    <div class="hero-eyebrow" style="justify-content:center;margin-bottom:20px">
      <span class="eyebrow-dot"></span>
      <span class="eyebrow-text">Kwaku Kwame Ministries · 12th Edition · 2nd August 2026</span>
    </div>
    <div class="hero-actions" style="justify-content:center">
      <a href="/kk/register.php" class="btn btn-white btn-lg">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
        Register Free
      </a>
      <a href="/kk/events.php" class="btn btn-outline-white btn-lg">Event Details</a>
    </div>
    <?php if ($reg_count > 0): ?>
    <p style="margin-top:16px;font-size:0.8rem;color:rgba(255,255,255,0.75);letter-spacing:0.5px">
      <span style="color:#5BC4C9;font-weight:700"><?= number_format($reg_count) ?></span> <?= $reg_count === 1 ? 'person has' : 'people have' ?> already registered
    </p>
    <?php endif; ?>
  </div>

</section>

<!-- ══ COUNTDOWN ══ -->
<section class="countdown-section">
  <div class="container">
    <p class="countdown-label">Journey To The Throne Room 2026 begins in</p>
    <div class="countdown-clock" aria-live="polite" aria-label="Countdown to JTTR 2026">
      <div class="cd-unit">
        <div class="cd-num" id="cd-days">--</div>
        <div class="cd-lbl">Days</div>
      </div>
      <div class="cd-sep" aria-hidden="true">:</div>
      <div class="cd-unit">
        <div class="cd-num" id="cd-hours">--</div>
        <div class="cd-lbl">Hours</div>
      </div>
      <div class="cd-sep" aria-hidden="true">:</div>
      <div class="cd-unit">
        <div class="cd-num" id="cd-minutes">--</div>
        <div class="cd-lbl">Minutes</div>
      </div>
      <div class="cd-sep" aria-hidden="true">:</div>
      <div class="cd-unit">
        <div class="cd-num" id="cd-seconds">--</div>
        <div class="cd-lbl">Seconds</div>
      </div>
    </div>
    <p class="countdown-sub">Saturday, 2nd August 2026 · 6:00 PM · <a href="https://share.google/oIavrbfsHurPTZzAK" target="_blank" rel="noopener" style="color:inherit;text-decoration:underline;text-underline-offset:3px">Rehoboth Temple, CEM, Accra</a></p>
    <a href="/kk/register.php" class="btn btn-white" style="margin-top:24px">Register Free Now</a>
  </div>
</section>

<!-- ══ MARQUEE ══ -->
<div class="marquee-band" aria-hidden="true">
  <div class="marquee-track">
    <?php
    $items = [
      ['dot'=>'dot-teal','text'=>'Journey To The Throne Room — 2nd August 2026'],
      ['dot'=>'dot-coral','text'=>'Rehoboth Temple · Charismatic Evangelistic Ministry'],
      ['dot'=>'dot-amber','text'=>'2,000+ Expected · Registration Open'],
      ['dot'=>'dot-teal','text'=>'12th Edition · Running Since 2014'],
      ['dot'=>'dot-coral','text'=>'Ghana to the Nations'],
      ['dot'=>'dot-amber','text'=>'Free Admission · Register Now'],
      ['dot'=>'dot-teal','text'=>'Journey To The Throne Room — 2nd August 2026'],
      ['dot'=>'dot-coral','text'=>'Rehoboth Temple · Charismatic Evangelistic Ministry'],
      ['dot'=>'dot-amber','text'=>'2,000+ Expected · Registration Open'],
      ['dot'=>'dot-teal','text'=>'12th Edition · Running Since 2014'],
      ['dot'=>'dot-coral','text'=>'Ghana to the Nations'],
      ['dot'=>'dot-amber','text'=>'Free Admission · Register Now'],
    ];
    foreach ($items as $item): ?>
    <div class="marquee-item">
      <span class="marquee-dot <?= $item['dot'] ?>"></span>
      <?= $item['text'] ?>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- ══ ABOUT ══ -->
<section class="intro-section">
  <div class="container">
    <div class="intro-grid">

      <div class="intro-image-col">
        <div class="intro-img-frame reveal reveal-left">
          <img src="/kk/assets/images/kwekukwame.jpg" alt="Prince Kwaku Kwame Mawutor — Founder, Kwaku Kwame Ministries">
        </div>
        <div class="intro-strokes" aria-hidden="true">
          <div class="is-bar is-teal"></div>
          <div class="is-bar is-coral"></div>
          <div class="is-bar is-amber"></div>
        </div>
        <div class="intro-year-tag reveal">
          <div class="year">2014</div>
          <div class="yrl">Est. — 11 Years</div>
        </div>
      </div>

      <div class="intro-content">
        <span class="section-label reveal">About The Ministry</span>
        <h2 class="reveal reveal-delay-1">Passionately Pursuing<br><em>The Salvation of Souls</em></h2>
        <div class="accent-line reveal reveal-delay-1">
          <div class="al-teal"></div><div class="al-coral"></div><div class="al-amber"></div>
        </div>

        <p class="reveal reveal-delay-2" style="margin-top:24px">
          Kwaku Kwame Ministries (KKM) is a non-denominational Christian body that aims to share
          the Gospel and love of Christ — mainly through music, outreaches and charity.
        </p>
        <p class="reveal reveal-delay-2">
          Founded by Prince Kwaku Kwame Mawutor, the ministry has over the years ministered
          in schools, churches, to street children, and held events — all in the bid to win souls
          for the Kingdom of God and encourage fellow believers.
        </p>

        <ul class="intro-pillars reveal reveal-delay-3">
          <li class="intro-pillar">
            <span class="ip-text">Journey To The Throne Room — annual since 2014</span>
          </li>
          <li class="intro-pillar">
            <span class="ip-text">Street kids & orphanage outreaches across Ghana</span>
          </li>
          <li class="intro-pillar">
            <span class="ip-text">Senior High School gospel outreaches</span>
          </li>
        </ul>

        <a href="/kk/about.php" class="btn btn-navy reveal reveal-delay-4">
          Discover Our Story
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </a>
      </div>

    </div>
  </div>
</section>

<!-- ══ THRONE ROOM FEATURE ══ -->
<section class="throne-feature">
  <div class="container">
    <div class="throne-grid">

      <div class="throne-content">
        <span class="section-label section-label-light reveal">12th Edition · Flagship Event</span>
        <h2 class="reveal reveal-delay-1">Journey To The<br>Throne Room</h2>
        <p class="throne-subtitle reveal reveal-delay-1">2nd August 2026 · Accra, Ghana</p>

        <p class="throne-desc reveal reveal-delay-2">
          JTTR is an annual musical service running consistently since 2014 — now entering its
          12-year milestone. Over the years it has featured some of the finest Ghanaian and
          African gospel ministers, drawing 1,500+ worshippers each edition.
          In 2026, we expect over 2,000 at the Rehoboth Temple of Charismatic Evangelistic Ministry.
        </p>

        <div class="throne-meta reveal reveal-delay-2">
          <div class="throne-meta-item">
            <svg class="throne-meta-icon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            Saturday, 2nd August 2026
          </div>
          <div class="throne-meta-item">
            <svg class="throne-meta-icon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            <a href="https://share.google/oIavrbfsHurPTZzAK" target="_blank" rel="noopener" style="color:inherit;text-decoration:underline;text-underline-offset:3px">Rehoboth Temple, Charismatic Evangelistic Ministry, Accra</a>
          </div>
          <div class="throne-meta-item">
            <svg class="throne-meta-icon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
            2,000+ Expected · Free Admission
          </div>
        </div>

        <div class="throne-actions reveal reveal-delay-3">
          <a href="/kk/register.php" class="btn btn-teal btn-lg">
            Secure Your Spot
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
          </a>
          <a href="/kk/events.php" class="btn btn-outline-white">Full Event Details</a>
        </div>
      </div>

      <div class="throne-visual reveal reveal-delay-2">
        <div class="throne-year-display" aria-hidden="true">2026</div>
        <div class="throne-cross-icon">
          <svg class="throne-cross-svg" viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
            <line x1="40" y1="8" x2="40" y2="72" stroke="rgba(255,255,255,0.15)" stroke-width="3" stroke-linecap="round"/>
            <line x1="14" y1="32" x2="66" y2="32" stroke="rgba(255,255,255,0.15)" stroke-width="3" stroke-linecap="round"/>
            <line x1="40" y1="8" x2="40" y2="28" stroke="#5BC4C9" stroke-width="3" stroke-linecap="round"/>
            <line x1="14" y1="32" x2="28" y2="32" stroke="#E85C4B" stroke-width="3" stroke-linecap="round"/>
            <line x1="28" y1="32" x2="52" y2="32" stroke="#7ECAC8" stroke-width="3" stroke-linecap="round"/>
            <line x1="40" y1="52" x2="40" y2="72" stroke="#F4C935" stroke-width="3" stroke-linecap="round"/>
          </svg>
        </div>
        <p class="throne-visual-title">Journey To The Throne Room</p>
        <p class="throne-visual-sub" style="margin-bottom:8px">12th Edition · 2nd August 2026</p>
        <p style="font-size:0.78rem;color:rgba(255,255,255,0.35);position:relative;z-index:1">Rehoboth Temple · CEM · Accra, Ghana</p>
        <div class="throne-color-bars" aria-hidden="true">
          <div class="tcb tcb-t"></div><div class="tcb tcb-c"></div><div class="tcb tcb-a"></div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ══ AUDIENCE REACH ══ -->
<section style="background:var(--white);padding:96px 0">
  <div class="container">
    <div class="text-center" style="margin-bottom:52px">
      <span class="section-label reveal">Our Reach</span>
      <h2 class="reveal reveal-delay-1">2.5 Million Strong</h2>
      <div class="accent-line accent-line-center reveal reveal-delay-1">
        <div class="al-teal"></div><div class="al-coral"></div><div class="al-amber"></div>
      </div>
      <p class="reveal reveal-delay-2" style="max-width:480px;margin:16px auto 0;color:var(--text-muted)">
        Across platforms, KKM carries a combined audience reach of over 2.5 million people.
      </p>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:20px" class="reveal">
      <?php
      $platforms = [
        ['name'=>'YouTube','stats'=>['1M+ Views','7.7k Subscribers'],'color'=>'var(--coral)'],
        ['name'=>'Instagram','stats'=>['505k Reel Views','9.8k Followers'],'color'=>'var(--teal-dark)'],
        ['name'=>'TikTok','stats'=>['1M+ Views','75.4k Followers','151k Likes'],'color'=>'var(--navy)'],
        ['name'=>'JTTR Concert','stats'=>['1,500+ Attendees','11 Editions','Since 2014'],'color'=>'var(--amber)'],
      ];
      foreach ($platforms as $p): ?>
      <div style="background:var(--off-white);border-radius:var(--radius-lg);padding:28px;border-top:3px solid <?= $p['color'] ?>">
        <h4 style="color:var(--navy-deep);margin-bottom:12px"><?= $p['name'] ?></h4>
        <?php foreach ($p['stats'] as $s): ?>
        <p style="font-size:0.88rem;color:var(--text-muted);margin-bottom:4px"><?= $s ?></p>
        <?php endforeach; ?>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ══ EVENTS ══ -->
<section class="events-section">
  <div class="container">
    <div style="display:flex;align-items:flex-end;justify-content:space-between;flex-wrap:wrap;gap:16px;margin-bottom:48px">
      <div>
        <span class="section-label reveal">Ministry Projects</span>
        <h2 class="reveal reveal-delay-1">What We Do</h2>
        <div class="accent-line reveal reveal-delay-1">
          <div class="al-teal"></div><div class="al-coral"></div><div class="al-amber"></div>
        </div>
      </div>
      <a href="/kk/events.php" class="btn btn-outline-navy reveal">View All Events</a>
    </div>

    <div class="events-grid">
      <div class="event-card reveal">
        <div class="event-card-img" style="background:linear-gradient(135deg,var(--navy-deep),var(--teal-dark))"></div>
        <div class="event-card-stripe"></div>
        <div class="event-card-body">
          <span class="event-tag">Annual Concert</span>
          <h3>Journey To The Throne Room</h3>
          <p>Running since 2014, JTTR is an annual musical service featuring renowned Ghanaian and African gospel ministers. The vision: powerful worship, unity, and genuine encounters with God.</p>
          <div class="event-card-footer">
            <span class="event-date">2nd August 2026 · Accra</span>
            <a href="/kk/register.php" class="btn btn-navy btn-sm">Register</a>
          </div>
        </div>
      </div>

      <div class="event-card reveal reveal-delay-1">
        <div class="event-card-img" style="background:linear-gradient(135deg,#c04020,#7a2510)"></div>
        <div class="event-card-stripe"></div>
        <div class="event-card-body">
          <span class="event-tag">Outreach</span>
          <h3>Street Kids &amp; Orphanage Outreaches</h3>
          <p>KKM has undertaken major outreach initiatives at Dodowa Orphanage and Kwabenya Orphanage Home — donating food, clothing and stationery and sharing love with the children.</p>
          <div class="event-card-footer">
            <span class="event-date">Accra, Ghana</span>
            <a href="/kk/about.php" class="btn btn-navy btn-sm">Learn More</a>
          </div>
        </div>
      </div>

      <div class="event-card reveal reveal-delay-2">
        <div class="event-card-img" style="background:linear-gradient(135deg,#c08a00,#7a5500)"></div>
        <div class="event-card-stripe"></div>
        <div class="event-card-body">
          <span class="event-tag">School Outreaches</span>
          <h3>Senior High School Gospel Outreaches</h3>
          <p>KKM visits senior high schools to share the Gospel and minister to students — including Okuapeman SHS and Presbyterian Boys' SHS — inspiring a generation grounded in faith.</p>
          <div class="event-card-footer">
            <span class="event-date">Various Schools, Ghana</span>
            <a href="/kk/about.php" class="btn btn-navy btn-sm">Learn More</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ══ TESTIMONIALS ══ -->
<section class="testimonials-section">
  <div class="container">
    <div class="text-center" style="margin-bottom:52px">
      <span class="section-label reveal">Testimonies</span>
      <h2 class="reveal reveal-delay-1">Lives Transformed</h2>
      <div class="accent-line accent-line-center reveal reveal-delay-1">
        <div class="al-teal"></div><div class="al-coral"></div><div class="al-amber"></div>
      </div>
    </div>
    <div class="testimonials-grid">
      <?php
      $testimonials = [
        ['initials'=>'AB','name'=>'Abena Boateng','loc'=>'Kumasi, Ghana','color'=>'var(--teal-dark)',
         'text'=>'The worship experience at Journey To The Throne Room completely transformed my walk with God. I came broken and left renewed. This ministry is genuinely anointed.'],
        ['initials'=>'KO','name'=>'Kofi Owusu','loc'=>'Accra, Ghana','color'=>'var(--coral)',
         'text'=>'I have attended gospel events across Ghana, but the presence of God in JTTR is unparalleled. Prince Kwaku Kwame carries a rare and authentic anointing for worship.'],
        ['initials'=>'EK','name'=>'Esi Kwansima','loc'=>'Takoradi, Ghana','color'=>'var(--amber)',
         'text'=>'Our entire church community attended JTTR and came back forever changed. Lives were healed, families restored. We will be back for every edition — it is truly a divine appointment.'],
      ];
      foreach ($testimonials as $i => $t): ?>
      <div class="testimonial-card reveal<?= $i > 0 ? " reveal-delay-$i" : "" ?>">
        <div class="tc-quote">"</div>
        <div class="tc-stars">★★★★★</div>
        <p class="tc-text"><?= $t['text'] ?></p>
        <div class="tc-author">
          <div class="tc-avatar" style="background:<?= $t['color'] ?>"><?= $t['initials'] ?></div>
          <div>
            <div class="tc-name"><?= $t['name'] ?></div>
            <div class="tc-loc"><?= $t['loc'] ?></div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ══ CTA ══ -->
<section class="cta-band">
  <div class="cta-band-top" aria-hidden="true">
    <span class="s-teal"></span><span class="s-coral"></span><span class="s-amber"></span>
  </div>
  <div class="container">
    <div class="cta-band-content">
      <span class="section-label section-label-light reveal">2nd August 2026 · Accra</span>
      <h2 class="reveal reveal-delay-1">Journey To The<br><em>Throne Room 2026</em></h2>
      <div class="accent-line accent-line-center reveal reveal-delay-1" style="margin-bottom:20px">
        <div class="al-teal"></div><div class="al-coral"></div><div class="al-amber"></div>
      </div>
      <p class="reveal reveal-delay-2">
        Rehoboth Temple, Charismatic Evangelistic Ministry, Accra · Free Admission<br>
        The 12th edition of Ghana's most anticipated annual worship experience.
      </p>
      <div class="cta-actions reveal reveal-delay-3">
        <a href="/kk/register.php" class="btn btn-teal btn-lg">Register For Free</a>
        <a href="/kk/contact.php" class="btn btn-outline-white btn-lg">Contact Us</a>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
