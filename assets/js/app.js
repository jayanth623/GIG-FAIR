// ============================================================
//  GIG-FAIR — Main JavaScript (app.js)
// ============================================================

const GigFair = (() => {


  /* ── Navbar ─────────────────────────────────────── */
  function initNavbar() {
    const navbar = document.querySelector('.navbar');
    const hamburger = document.querySelector('.hamburger');
    const mobileMenu = document.querySelector('.mobile-menu');
    const langBtn = document.querySelector('.lang-btn');
    const langDropdown = document.querySelector('.lang-dropdown');

    // Scroll shrink
    window.addEventListener('scroll', () => {
      navbar?.classList.toggle('scrolled', window.scrollY > 50);
    });

    // Hamburger
    hamburger?.addEventListener('click', () => {
      hamburger.classList.toggle('open');
      mobileMenu?.classList.toggle('open');
    });

    // Close mobile menu on outside click
    document.addEventListener('click', (e) => {
      if (mobileMenu?.classList.contains('open') && !mobileMenu.contains(e.target) && !hamburger?.contains(e.target)) {
        hamburger?.classList.remove('open');
        mobileMenu?.classList.remove('open');
      }
    });

    // Language dropdown
    langBtn?.addEventListener('click', (e) => {
      e.stopPropagation();
      langDropdown?.classList.toggle('open');
    });
    document.addEventListener('click', () => langDropdown?.classList.remove('open'));

    // Active nav link
    const currentPath = window.location.pathname.split('/').pop();
    document.querySelectorAll('.nav-links a, .mobile-menu a').forEach(link => {
      const href = link.getAttribute('href');
      if (href && (href === currentPath || href === './' + currentPath)) {
        link.classList.add('active');
      }
    });
  }

  /* ── Language Switcher ──────────────────────────── */
  const TRANSLATIONS = {
    en: {
      'nav.home':      'Home',
      'nav.workers':   'Find Workers',
      'nav.jobs':      'Browse Jobs',
      'nav.about':     'About',
      'nav.contact':   'Contact',
      'hero.title':    'Connecting <span class="hero-highlight">Blue-Collar Heroes</span> with Opportunity',
      'hero.subtitle': 'Find skilled workers or great jobs — directly, without middlemen.',
      'hero.cta1':     'Find Workers',
      'hero.cta2':     'Post a Job',
      'hero.workers':  'Workers',
      'hero.jobs':     'Jobs Posted',
      'hero.employers':'Employers',
      'sec.categories':'Job Categories',
      'sec.workers':   'Top Workers',
      'sec.wages':     'Wage Transparency',
      'sec.how':       'How It Works',
    },
    ta: {
      'nav.home':      'முகப்பு',
      'nav.workers':   'தொழிலாளர்கள்',
      'nav.jobs':      'வேலைகள்',
      'nav.about':     'பற்றி',
      'nav.contact':   'தொடர்பு',
      'hero.title':    '<span class="hero-highlight">திறமையான தொழிலாளர்கள்</span> மற்றும் வேலைவாய்ப்பை இணைக்கிறோம்',
      'hero.subtitle': 'நேரடியாக, இடைத்தரகர்கள் இல்லாமல் வேலை கண்டுபிடியுங்கள்.',
      'hero.cta1':     'தொழிலாளர் தேடு',
      'hero.cta2':     'வேலை பதிவு செய்',
      'hero.workers':  'தொழிலாளர்கள்',
      'hero.jobs':     'வேலைகள்',
      'hero.employers':'நியோஜகர்கள்',
      'sec.categories':'வேலை வகைகள்',
      'sec.workers':   'சிறந்த தொழிலாளர்கள்',
      'sec.wages':     'ஊதிய வெளிப்படைத்தன்மை',
      'sec.how':       'எப்படி வேலை செய்கிறது',
    },
    hi: {
      'nav.home':      'होम',
      'nav.workers':   'कामगार खोजें',
      'nav.jobs':      'नौकरियां',
      'nav.about':     'हमारे बारे में',
      'nav.contact':   'संपर्क',
      'hero.title':    '<span class="hero-highlight">कुशल कामगारों</span> को अवसर से जोड़ें',
      'hero.subtitle': 'सीधे, बिचौलियों के बिना काम खोजें।',
      'hero.cta1':     'कामगार ढूंढें',
      'hero.cta2':     'नौकरी पोस्ट करें',
      'hero.workers':  'कामगार',
      'hero.jobs':     'नौकरियां',
      'hero.employers':'नियोक्ता',
      'sec.categories':'नौकरी श्रेणियाँ',
      'sec.workers':   'शीर्ष कामगार',
      'sec.wages':     'वेतन पारदर्शिता',
      'sec.how':       'यह कैसे काम करता है',
    }
  };

  let currentLang = localStorage.getItem('gf_lang') || 'en';

  function applyLang(lang) {
    currentLang = lang;
    localStorage.setItem('gf_lang', lang);
    const t = TRANSLATIONS[lang] || TRANSLATIONS.en;
    document.querySelectorAll('[data-i18n]').forEach(el => {
      const key = el.dataset.i18n;
      if (t[key] !== undefined) el.innerHTML = t[key];
    });
    document.querySelectorAll('[data-i18n-ph]').forEach(el => {
      const key = el.dataset.i18nPh;
      if (t[key] !== undefined) el.placeholder = t[key];
    });
    document.querySelectorAll('.lang-dropdown button').forEach(btn => {
      btn.classList.toggle('active', btn.dataset.lang === lang);
    });
    document.documentElement.lang = lang;
  }

  function initLang() {
    document.querySelectorAll('.lang-dropdown button[data-lang]').forEach(btn => {
      btn.addEventListener('click', () => {
        applyLang(btn.dataset.lang);
        document.querySelector('.lang-dropdown')?.classList.remove('open');
        // Update lang button label
        const labels = { en: '🌐 EN', ta: '🌐 தமிழ்', hi: '🌐 हिन्दी' };
        const langBtn = document.querySelector('.lang-btn');
        if (langBtn) langBtn.textContent = labels[btn.dataset.lang] || '🌐 EN';
      });
    });
    applyLang(currentLang);
  }

  /* ── Dark / Light Mode ──────────────────────────── */
  function initTheme() {
    const toggle = document.getElementById('theme-toggle');
    const savedTheme = localStorage.getItem('gf_theme') || 'dark';
    if (savedTheme === 'light') {
      document.body.classList.add('light-mode');
      toggle?.classList.add('light');
    }
    toggle?.addEventListener('click', () => {
      document.body.classList.toggle('light-mode');
      const isLight = document.body.classList.contains('light-mode');
      toggle.classList.toggle('light', isLight);
      localStorage.setItem('gf_theme', isLight ? 'light' : 'dark');
    });
  }

  /* ── Toast Notifications ────────────────────────── */
  function toast(message, type = 'info', duration = 4000) {
    const container = document.getElementById('toast-container') || createToastContainer();
    const icons = { success: 'check_circle', error: 'error', info: 'info', warning: 'warning' };
    const t = document.createElement('div');
    t.className = `toast toast-${type}`;
    t.innerHTML = `<span class="material-icons-round">${icons[type] || 'info'}</span><span>${message}</span>`;
    container.appendChild(t);
    setTimeout(() => { t.style.opacity = '0'; t.style.transform = 'translateX(60px)'; t.style.transition = 'all 0.3s'; setTimeout(() => t.remove(), 300); }, duration);
  }
  function createToastContainer() {
    const c = document.createElement('div');
    c.id = 'toast-container';
    document.body.appendChild(c);
    return c;
  }

  /* ── Modal ──────────────────────────────────────── */
  function openModal(id) {
    const m = document.getElementById(id);
    if (m) m.classList.add('open');
  }
  function closeModal(id) {
    const m = document.getElementById(id);
    if (m) m.classList.remove('open');
  }
  function initModals() {
    document.querySelectorAll('[data-modal-open]').forEach(btn => {
      btn.addEventListener('click', () => openModal(btn.dataset.modalOpen));
    });
    document.querySelectorAll('[data-modal-close], .modal-close').forEach(btn => {
      btn.addEventListener('click', () => {
        const id = btn.dataset.modalClose || btn.closest('.modal-overlay')?.id;
        if (id) closeModal(id);
      });
    });
    document.querySelectorAll('.modal-overlay').forEach(overlay => {
      overlay.addEventListener('click', (e) => {
        if (e.target === overlay) overlay.classList.remove('open');
      });
    });
  }

  /* ── Scroll Reveal Animations ───────────────────── */
  function initScrollReveal() {
    if (!('IntersectionObserver' in window)) return;
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('revealed');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });
    document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
  }

  /* ── Counter Animation ──────────────────────────── */
  function animateCounters() {
    document.querySelectorAll('[data-count]').forEach(el => {
      const target = parseInt(el.dataset.count, 10);
      let current = 0;
      const step = Math.ceil(target / 60);
      const timer = setInterval(() => {
        current = Math.min(current + step, target);
        el.textContent = current.toLocaleString() + (el.dataset.suffix || '');
        if (current >= target) clearInterval(timer);
      }, 25);
    });
  }

  /* ── Star Rating ────────────────────────────────── */
  function initStarRating() {
    document.querySelectorAll('.star-rating-input').forEach(container => {
      const stars = container.querySelectorAll('[data-star]');
      const input = container.querySelector('input[type=hidden]');
      stars.forEach(star => {
        star.addEventListener('mouseover', () => highlightStars(stars, star.dataset.star));
        star.addEventListener('mouseout',  () => highlightStars(stars, input?.value || 0));
        star.addEventListener('click', () => {
          if (input) input.value = star.dataset.star;
          highlightStars(stars, star.dataset.star);
        });
      });
    });
  }
  function highlightStars(stars, val) {
    stars.forEach(s => s.classList.toggle('filled', parseInt(s.dataset.star) <= parseInt(val)));
  }

  /* ── AJAX Helper ────────────────────────────────── */
  async function api(endpoint, method = 'GET', body = null) {
    const opts = {
      method,
      headers: { 'X-Requested-With': 'XMLHttpRequest' }
    };
    if (body) {
      if (body instanceof FormData) {
        opts.body = body;
      } else {
        opts.headers['Content-Type'] = 'application/json';
        opts.body = JSON.stringify(body);
      }
    }
    const response = await fetch(`/GIG_FAIR/api/${endpoint}`, opts);
    return response.json();
  }

  /* ── Search ─────────────────────────────────────── */
  function initSearch() {
    const form = document.getElementById('search-form');
    form?.addEventListener('submit', (e) => {
      e.preventDefault();
      const data = new FormData(form);
      const params = new URLSearchParams();
      for (const [k, v] of data.entries()) if (v) params.append(k, v);
      window.location.href = `/GIG_FAIR/workers.php?${params.toString()}`;
    });
  }

  /* ── Smooth Scroll ──────────────────────────────── */
  function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(a => {
      a.addEventListener('click', e => {
        const target = document.querySelector(a.getAttribute('href'));
        if (target) {
          e.preventDefault();
          target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
      });
    });
  }

  /* ── Avatar Initials Fallback ───────────────────── */
  function initAvatarFallbacks() {
    document.querySelectorAll('img.avatar[data-name]').forEach(img => {
      img.addEventListener('error', () => {
        const name = img.dataset.name || '?';
        const initials = name.split(' ').map(n => n[0]).join('').slice(0, 2).toUpperCase();
        img.outerHTML = `<div class="avatar ${img.className.replace('avatar','')}" style="background:var(--gradient-main)">${initials}</div>`;
      });
    });
  }

  /* ── Init All ───────────────────────────────────── */
  function init() {
    initNavbar();
    initLang();
    initTheme();
    initModals();
    initScrollReveal();
    initSearch();
    initSmoothScroll();
    initStarRating();
    initAvatarFallbacks();
  }

  document.addEventListener('DOMContentLoaded', init);

  return { toast, api, openModal, closeModal, applyLang, animateCounters };
})();
