/* KKM — Main JS */

// Navbar scroll
(function () {
  const nav = document.getElementById('mainNav');
  if (!nav) return;
  const tick = () => nav.classList.toggle('scrolled', window.scrollY > 60);
  window.addEventListener('scroll', tick, { passive: true });
  tick();
})();

// Hamburger
(function () {
  const btn = document.getElementById('hamburger');
  const menu = document.getElementById('mobileNav');
  if (!btn || !menu) return;
  btn.addEventListener('click', () => {
    const open = btn.classList.toggle('open');
    menu.classList.toggle('open', open);
    btn.setAttribute('aria-expanded', open);
  });
  menu.querySelectorAll('a').forEach(a => a.addEventListener('click', () => {
    btn.classList.remove('open');
    menu.classList.remove('open');
  }));
})();

// Scroll reveal
(function () {
  const els = document.querySelectorAll('.reveal');
  if (!els.length) return;
  const io = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) { e.target.classList.add('visible'); io.unobserve(e.target); }
    });
  }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });
  els.forEach(el => io.observe(el));
})();

// Hero scroll cue
(function () {
  const cue = document.querySelector('.hero-scroll-cue');
  if (!cue) return;
  cue.addEventListener('click', () => {
    const next = document.querySelector('.marquee-band, .intro-section, section:not(.hero)');
    if (next) next.scrollIntoView({ behavior: 'smooth' });
  });
})();

// Counter animation — targets [data-counter]
function animateCounter(el) {
  const target = parseInt(el.dataset.target || el.textContent.replace(/\D/g, ''), 10);
  const suffix = el.dataset.suffix || '';
  if (!target) return;
  const dur = 1800;
  const start = performance.now();
  const update = (now) => {
    const p = Math.min((now - start) / dur, 1);
    const eased = 1 - Math.pow(1 - p, 3);
    el.textContent = Math.round(target * eased).toLocaleString() + suffix;
    if (p < 1) requestAnimationFrame(update);
  };
  requestAnimationFrame(update);
}
(function () {
  const counters = document.querySelectorAll('[data-counter]');
  if (!counters.length) return;
  const io = new IntersectionObserver((entries) => {
    entries.forEach(e => { if (e.isIntersecting) { animateCounter(e.target); io.unobserve(e.target); } });
  }, { threshold: 0.5 });
  counters.forEach(c => io.observe(c));
})();

// Lightbox
(function () {
  const lb = document.getElementById('lightbox');
  const lbImg = document.getElementById('lightbox-img');
  const lbClose = document.getElementById('lightbox-close');
  if (!lb) return;
  document.querySelectorAll('[data-lightbox]').forEach(item => {
    item.addEventListener('click', () => {
      const src = item.dataset.lightbox || item.querySelector('img')?.src;
      if (src && lbImg) lbImg.src = src;
      lb.classList.add('open');
      document.body.style.overflow = 'hidden';
    });
  });
  const close = () => { lb.classList.remove('open'); document.body.style.overflow = ''; if (lbImg) lbImg.src = ''; };
  if (lbClose) lbClose.addEventListener('click', close);
  lb.addEventListener('click', e => { if (e.target === lb) close(); });
  document.addEventListener('keydown', e => { if (e.key === 'Escape') close(); });
})();

// Event filter
(function () {
  const btns = document.querySelectorAll('.filter-btn');
  if (!btns.length) return;
  btns.forEach(btn => {
    btn.addEventListener('click', () => {
      btns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      const cat = btn.dataset.filter || 'all';
      document.querySelectorAll('.event-card[data-category]').forEach(card => {
        card.style.display = (cat === 'all' || card.dataset.category === cat) ? '' : 'none';
      });
    });
  });
})();

// Field validation
function validateField(input) {
  const errEl = input.closest('.form-group')?.querySelector('.form-error');
  const val = input.value.trim();
  let msg = '';
  if (input.required && !val) msg = 'This field is required.';
  else if (input.type === 'email' && val && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) msg = 'Enter a valid email address.';
  else if (input.name === 'phone_number' && val && !/^[\+\d\s\-\(\)]{7,20}$/.test(val)) msg = 'Enter a valid phone number.';
  if (msg) {
    input.classList.add('error');
    if (errEl) { errEl.textContent = msg; errEl.classList.add('show'); }
    return false;
  }
  input.classList.remove('error');
  if (errEl) errEl.classList.remove('show');
  return true;
}

// Registration form
(function () {
  const form = document.getElementById('registrationForm');
  if (!form) return;
  const alertEl = document.getElementById('formAlert');
  const submitBtn = form.querySelector('button[type="submit"]');

  form.querySelectorAll('input, select').forEach(f => {
    f.addEventListener('blur', () => validateField(f));
    f.addEventListener('input', () => { f.classList.remove('error'); f.closest('.form-group')?.querySelector('.form-error')?.classList.remove('show'); });
  });

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    let valid = true;
    form.querySelectorAll('[required]').forEach(f => { if (!validateField(f)) valid = false; });

    // Radio validation
    const radios = form.querySelectorAll('input[name="will_attend"]');
    const radioChecked = [...radios].some(r => r.checked);
    const radioErr = document.getElementById('attendError');
    if (!radioChecked) {
      valid = false;
      if (radioErr) { radioErr.textContent = 'Please select an option.'; radioErr.classList.add('show'); }
    }
    if (!valid) return;

    submitBtn.disabled = true;
    const origText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="animation:spin 0.8s linear infinite"><line x1="12" y1="2" x2="12" y2="6"/><line x1="12" y1="18" x2="12" y2="22"/><line x1="4.93" y1="4.93" x2="7.76" y2="7.76"/><line x1="16.24" y1="16.24" x2="19.07" y2="19.07"/><line x1="2" y1="12" x2="6" y2="12"/><line x1="18" y1="12" x2="22" y2="12"/><line x1="4.93" y1="19.07" x2="7.76" y2="16.24"/><line x1="16.24" y1="7.76" x2="19.07" y2="4.93"/></svg> Submitting…';

    try {
      const res = await fetch('/kk/api/register.php', { method: 'POST', body: new FormData(form) });
      const data = await res.json();
      if (data.success) {
        const wrap = document.getElementById('registrationFormWrap');
        const success = document.getElementById('registerSuccess');
        if (wrap) wrap.style.display = 'none';
        if (success) { success.style.display = 'block'; success.classList.add('show'); success.scrollIntoView({ behavior: 'smooth' }); }
      } else {
        showAlert(alertEl, 'error', data.message || 'Registration failed. Please try again.');
      }
    } catch { showAlert(alertEl, 'error', 'Network error. Please check your connection.'); }
    finally { submitBtn.disabled = false; submitBtn.innerHTML = origText; }
  });
})();

// Contact form
(function () {
  const form = document.getElementById('contactForm');
  if (!form) return;
  const alertEl = document.getElementById('contactAlert');
  const submitBtn = form.querySelector('button[type="submit"]');

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    let valid = true;
    form.querySelectorAll('[required]').forEach(f => { if (!validateField(f)) valid = false; });
    if (!valid) return;
    submitBtn.disabled = true;
    const orig = submitBtn.innerHTML;
    submitBtn.innerHTML = 'Sending…';
    try {
      const res = await fetch('/kk/api/contact.php', { method: 'POST', body: new FormData(form) });
      const data = await res.json();
      if (data.success) { showAlert(alertEl, 'success', 'Message sent! We\'ll be in touch soon.'); form.reset(); }
      else showAlert(alertEl, 'error', data.message || 'Failed to send. Please try again.');
    } catch { showAlert(alertEl, 'error', 'Network error. Please try again.'); }
    finally { submitBtn.disabled = false; submitBtn.innerHTML = orig; }
  });
})();

function showAlert(el, type, msg) {
  if (!el) return;
  el.className = `alert alert-${type} show`;
  el.textContent = msg;
  el.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  setTimeout(() => el.classList.remove('show'), 7000);
}

// Admin search
(function () {
  const input = document.getElementById('adminSearch');
  if (!input) return;
  input.addEventListener('input', () => {
    const q = input.value.toLowerCase();
    document.querySelectorAll('tbody tr[data-name]').forEach(row => {
      row.style.display = ((row.dataset.name || '') + (row.dataset.email || '')).toLowerCase().includes(q) ? '' : 'none';
    });
  });
})();

// Admin attend filter
(function () {
  const sel = document.getElementById('attendFilter');
  if (!sel) return;
  sel.addEventListener('change', () => {
    const val = sel.value;
    document.querySelectorAll('tbody tr[data-attend]').forEach(r => {
      r.style.display = (!val || r.dataset.attend === val) ? '' : 'none';
    });
  });
})();

// Secure delete — submit hidden POST form with confirmation
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.inline-delete-form').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var name = form.dataset.name || 'this record';
      if (confirm('Delete ' + name + '? This cannot be undone.')) {
        form.submit();
      }
    });
  });
});

// JTTR 2026 Countdown — 2nd August 2026 18:00 GMT (Ghana Time)
(function () {
  const TARGET = new Date('2026-08-02T18:00:00Z').getTime();

  const pad = n => String(n).padStart(2, '0');

  // Collect all sets of cd-* elements on the page (home + events each have one set)
  const allSets = [];
  document.querySelectorAll('.countdown-clock').forEach(clock => {
    allSets.push({
      days:    clock.querySelector('[id^="cd-days"], .cd-days')    || clock.querySelectorAll('.cd-num')[0],
      hours:   clock.querySelector('[id^="cd-hours"], .cd-hours')  || clock.querySelectorAll('.cd-num')[1],
      minutes: clock.querySelector('[id^="cd-minutes"], .cd-mins') || clock.querySelectorAll('.cd-num')[2],
      seconds: clock.querySelector('[id^="cd-seconds"], .cd-secs') || clock.querySelectorAll('.cd-num')[3],
    });
  });

  if (!allSets.length) return;

  let prevSec = -1;

  function tick() {
    const now  = Date.now();
    const diff = TARGET - now;

    if (diff <= 0) {
      allSets.forEach(s => {
        if (s.days)    { s.days.textContent    = '00'; }
        if (s.hours)   { s.hours.textContent   = '00'; }
        if (s.minutes) { s.minutes.textContent = '00'; }
        if (s.seconds) { s.seconds.textContent = '00'; }
      });
      return;
    }

    const totalSec = Math.floor(diff / 1000);
    const d = Math.floor(totalSec / 86400);
    const h = Math.floor((totalSec % 86400) / 3600);
    const m = Math.floor((totalSec % 3600)  / 60);
    const s = totalSec % 60;

    const flashSec = s !== prevSec;
    prevSec = s;

    allSets.forEach(set => {
      const update = (el, val) => {
        if (!el) return;
        if (el.textContent !== val) {
          el.textContent = val;
          if (flashSec) {
            el.classList.remove('tick');
            requestAnimationFrame(() => requestAnimationFrame(() => el.classList.add('tick')));
            setTimeout(() => el.classList.remove('tick'), 150);
          }
        }
      };
      update(set.days,    pad(d));
      update(set.hours,   pad(h));
      update(set.minutes, pad(m));
      update(set.seconds, pad(s));
    });
  }

  tick();
  setInterval(tick, 1000);
})();

// Spin keyframe injection
const style = document.createElement('style');
style.textContent = '@keyframes spin{from{transform:rotate(0deg)}to{transform:rotate(360deg)}}';
document.head.appendChild(style);

// Back to top
(function () {
  const btn = document.getElementById('backToTop');
  if (!btn) return;
  window.addEventListener('scroll', () => {
    btn.classList.toggle('visible', window.scrollY > 400);
  }, { passive: true });
  btn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
})();

// Cookie notice
(function () {
  if (localStorage.getItem('kkm_cookie_ok')) return;
  const banner = document.getElementById('cookieBanner');
  if (!banner) return;
  setTimeout(() => banner.classList.add('show'), 1800);
  document.getElementById('cookieAccept')?.addEventListener('click', () => {
    localStorage.setItem('kkm_cookie_ok', '1');
    banner.classList.remove('show');
  });
})();
