<?php
$page_title = 'Register — Journey To The Throne Room 2026';
$page_desc  = 'Register free for Journey To The Throne Room 2026 by Kwaku Kwame Ministries. 2nd August · Rehoboth Temple, Accra. Secure your spot today.';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/header.php';
?>

<div style="padding-top:130px;background:var(--off-white);min-height:100vh">
  <div class="container" style="padding-top:48px;padding-bottom:80px">

    <!-- Header -->
    <div class="text-center" style="margin-bottom:52px">
      <span class="section-label reveal">Secure Your Spot</span>
      <h1 class="reveal reveal-delay-1">Journey To The<br><em class="text-teal">Throne Room 2026</em></h1>
      <div class="accent-line accent-line-center reveal reveal-delay-1" style="margin-bottom:20px">
        <div class="al-teal"></div><div class="al-coral"></div><div class="al-amber"></div>
      </div>
      <p class="reveal reveal-delay-2" style="max-width:520px;margin:0 auto;color:var(--text-muted)">
        Registration is completely free. Fill in your details and we'll keep you updated
        with everything you need to know about this landmark event.
      </p>
    </div>

    <!-- Perks row -->
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:14px;max-width:720px;margin:0 auto 52px" class="reveal">
      <?php
      $perks = ['Free Entry','Event Updates','Divine Encounter','Kingdom Experience'];
      $colors = ['var(--teal-dark)','var(--coral)','var(--navy)','var(--amber)'];
      foreach ($perks as $i => $label): ?>
      <div style="background:var(--white);border-radius:var(--radius);padding:20px;text-align:center;box-shadow:var(--shadow-sm);border-top:3px solid <?= $colors[$i] ?>">
        <div style="font-size:0.8rem;font-weight:600;color:var(--text-muted)"><?= $label ?></div>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- Form area -->
    <div style="max-width:660px;margin:0 auto">

      <!-- Success -->
      <div id="registerSuccess" style="display:none">
        <div class="form-card text-center" style="padding:60px 40px">
          <div class="success-ring">
            <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="var(--teal)" stroke-width="2" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>
          </div>
          <h2 style="margin-bottom:10px">You're Registered!</h2>
          <div class="success-ribbon">
            <span style="background:var(--teal)"></span>
            <span style="background:var(--coral)"></span>
            <span style="background:var(--amber)"></span>
          </div>
          <p style="color:var(--text-muted);margin:16px 0 8px;line-height:1.8">
            Thank you for registering for <strong>Journey To The Throne Room 2026</strong>.
            Your spot is confirmed. We'll be in touch with event details.
          </p>
          <p style="color:var(--text-muted);font-size:0.88rem;margin-bottom:36px">Follow us on social media for the latest updates.</p>
          <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap">
            <a href="/kk/" class="btn btn-navy">Back to Home</a>
            <a href="/kk/events.php" class="btn btn-outline-navy">View Events</a>
          </div>
        </div>
      </div>

      <!-- Form -->
      <div id="registrationFormWrap">
        <div class="form-card reveal" style="position:relative;overflow:hidden">
          <div style="position:absolute;top:0;left:0;right:0;height:3px;display:flex">
            <span style="flex:1;background:var(--teal)"></span>
            <span style="flex:1;background:var(--coral)"></span>
            <span style="flex:1;background:var(--amber)"></span>
          </div>
          <h3 style="margin-bottom:4px;margin-top:8px">Attendee Registration</h3>
          <p style="color:var(--text-muted);font-size:0.85rem;margin-bottom:28px">Fields marked <span style="color:var(--coral)">*</span> are required.</p>

          <div id="formAlert" class="alert"></div>

          <form id="registrationForm" novalidate>
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">

            <div class="form-row">
              <div class="form-group">
                <label class="form-label" for="full_name">Full Name <span class="req">*</span></label>
                <input type="text" id="full_name" name="full_name" class="form-control" placeholder="Your full name" required autocomplete="name">
                <span class="form-error"></span>
              </div>
              <div class="form-group">
                <label class="form-label" for="phone_number">Phone Number <span class="req">*</span></label>
                <input type="tel" id="phone_number" name="phone_number" class="form-control" placeholder="+233 000 000 000" required autocomplete="tel">
                <span class="form-error"></span>
              </div>
            </div>

            <div class="form-group">
              <label class="form-label" for="email">Email Address <span class="req">*</span></label>
              <input type="email" id="email" name="email" class="form-control" placeholder="your@email.com" required autocomplete="email">
              <span class="form-error"></span>
            </div>

            <div class="form-group">
              <label class="form-label" for="location">Location / Residence <span class="req">*</span></label>
              <input type="text" id="location" name="location" class="form-control" placeholder="e.g. Kumasi, Accra, London..." required>
              <span class="form-error"></span>
            </div>

            <div class="form-group">
              <label class="form-label">Will You Attend Journey To The Throne Room 2026? <span class="req">*</span></label>
              <div class="radio-group">
                <label class="radio-card">
                  <input type="radio" name="will_attend" value="yes" required>
                  <span class="radio-label">Yes, I'll be there!</span>
                </label>
                <label class="radio-card">
                  <input type="radio" name="will_attend" value="no">
                  <span class="radio-label">Keep me posted</span>
                </label>
              </div>
              <span class="form-error" id="attendError"></span>
            </div>

            <div class="form-group">
              <label class="form-label" for="referral_source">How Did You Hear About Us? <span class="req">*</span></label>
              <select id="referral_source" name="referral_source" class="form-control" required>
                <option value="">Select an option</option>
                <option value="facebook">Facebook</option>
                <option value="instagram">Instagram</option>
                <option value="tiktok">TikTok</option>
                <option value="whatsapp">WhatsApp</option>
                <option value="friend">Friend / Word of Mouth</option>
                <option value="church">Church</option>
                <option value="event_flyer">Event Flyer / Poster</option>
                <option value="other">Other</option>
              </select>
              <span class="form-error"></span>
            </div>

            <button type="submit" class="btn-submit">
              Register Now
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </button>

            <p style="text-align:center;font-size:0.75rem;color:var(--text-muted);margin-top:14px">
              Your information is private and will never be shared with third parties.
            </p>
          </form>
        </div>
      </div>

    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
