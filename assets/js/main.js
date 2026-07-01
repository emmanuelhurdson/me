/**
 * DevStack Light Theme — main.js
 */
(function () {
  'use strict';

  const $ = (sel, ctx = document) => ctx.querySelector(sel);
  const $$ = (sel, ctx = document) => [...ctx.querySelectorAll(sel)];

  /* ============================================================
     STICKY HEADER
     ============================================================ */
  function initHeader() {
    const header = $('#site-header');
    if (!header) return;
    const update = () => header.classList.toggle('is-scrolled', window.scrollY > 40);
    update();
    window.addEventListener('scroll', update, { passive: true });
  }

  /* ============================================================
     MOBILE NAV
     ============================================================ */
  function initMobileNav() {
    const toggle = $('#mobile-nav-toggle');
    const close  = $('#mobile-nav-close');
    const nav    = $('#mobile-nav');
    if (!toggle || !nav) return;

    const open  = () => { nav.classList.add('is-open'); toggle.setAttribute('aria-expanded', 'true'); document.body.style.overflow = 'hidden'; };
    const shut  = () => { nav.classList.remove('is-open'); toggle.setAttribute('aria-expanded', 'false'); document.body.style.overflow = ''; };

    toggle.addEventListener('click', open);
    close && close.addEventListener('click', shut);
    $$('a', nav).forEach(a => a.addEventListener('click', shut));
    document.addEventListener('keydown', e => { if (e.key === 'Escape') shut(); });
  }

  /* ============================================================
     SCROLL SPY — highlight active nav link
     ============================================================ */
  function initScrollSpy() {
    const sections  = $$('section[id]');
    const navLinks  = $$('.ds-navlink');
    if (!sections.length || !navLinks.length) return;

    const update = () => {
      let current = '';
      sections.forEach(s => { if (window.scrollY >= s.offsetTop - 120) current = s.id; });
      navLinks.forEach(a => {
        const href = a.closest('a')?.getAttribute('href') || '';
        const active = href === '#' + current;
        a.classList.toggle('text-ink', active);
        a.classList.toggle('text-inkmuted', !active);
      });
    };
    window.addEventListener('scroll', update, { passive: true });
  }

  /* ============================================================
     TYPED ROLE TEXT
     ============================================================ */
  function initTyped() {
    const el = $('#typed-role');
    if (!el) return;

    const raw   = window.DevStack?.roles || 'Software Engineer,Data Analyst,Infrastructure Architect';
    const roles = raw.split(',').map(r => r.trim()).filter(Boolean);

    let rIdx = 0, cIdx = 0, deleting = false;
    const SPEED_TYPE = 72, SPEED_DEL = 38, PAUSE_END = 2000, PAUSE_START = 480;

    function tick() {
      const role = roles[rIdx];
      if (deleting) {
        el.textContent = role.slice(0, --cIdx);
        if (cIdx === 0) { deleting = false; rIdx = (rIdx + 1) % roles.length; setTimeout(tick, PAUSE_START); }
        else setTimeout(tick, SPEED_DEL);
      } else {
        el.textContent = role.slice(0, ++cIdx);
        if (cIdx === role.length) { deleting = true; setTimeout(tick, PAUSE_END); }
        else setTimeout(tick, SPEED_TYPE);
      }
    }
    tick();
  }

  /* ============================================================
     PROFICIENCY BARS — animate on scroll into view
     ============================================================ */
  function initBars() {
    const fills = $$('.ds-bar-fill[data-width]');
    if (!fills.length) return;

    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const el = entry.target;
          requestAnimationFrame(() => { el.style.width = prefersReduced ? el.dataset.width : el.dataset.width; });
          observer.unobserve(el);
        }
      });
    }, { threshold: 0.3 });

    fills.forEach(f => observer.observe(f));
  }

  /* ============================================================
     PROJECT FILTER
     ============================================================ */
  function initProjectFilter() {
    const btns  = $$('.filter-btn');
    const grid  = $('#projects-grid');
    if (!btns.length || !grid) return;

    const ON  = ['bg-ink', 'text-bg', 'border-ink'];
    const OFF = ['bg-transparent', 'text-inkmuted', 'border-border'];

    btns.forEach(btn => {
      btn.addEventListener('click', () => {
        const filter = btn.dataset.filter;

        btns.forEach(b => {
          b.classList.remove('is-active', ...ON);
          b.classList.add(...OFF);
          b.setAttribute('aria-selected', 'false');
        });
        btn.classList.add('is-active', ...ON);
        btn.classList.remove(...OFF);
        btn.setAttribute('aria-selected', 'true');

        $$('.project-card', grid).forEach(card => {
          const show = filter === 'all' || card.dataset.category === filter;
          card.style.transition = 'opacity .25s ease, transform .25s ease';
          if (show) {
            card.style.opacity = '1';
            card.style.transform = '';
            card.style.display = '';
          } else {
            card.style.opacity = '0';
            card.style.transform = 'scale(0.97)';
            setTimeout(() => { if (card.dataset.category !== filter && filter !== 'all') card.style.display = 'none'; }, 260);
          }
        });
      });
    });
  }

  /* ============================================================
     EXPERIENCE TABS
     ============================================================ */
  function initExpTabs() {
    const tabs   = $$('.exp-tab');
    const panels = $$('.exp-panel');
    if (!tabs.length) return;

    const ACTIVE_TAB   = ['text-accent', 'border-accent', 'bg-accent-light'];
    const INACTIVE_TAB = ['text-inkfaint', 'border-transparent'];

    function activate(tab) {
      const id = tab.dataset.tab;

      tabs.forEach(t => {
        t.classList.remove('is-active', ...ACTIVE_TAB);
        t.classList.add(...INACTIVE_TAB);
        t.setAttribute('aria-selected', 'false');
        t.setAttribute('tabindex', '-1');
      });

      panels.forEach(p => p.classList.add('hidden'));

      tab.classList.add('is-active', ...ACTIVE_TAB);
      tab.classList.remove(...INACTIVE_TAB);
      tab.setAttribute('aria-selected', 'true');
      tab.setAttribute('tabindex', '0');

      const panel = $(`#panel-${id}`);
      if (panel) panel.classList.remove('hidden');
    }

    tabs.forEach((tab, i) => {
      tab.addEventListener('click', () => activate(tab));
      tab.addEventListener('keydown', e => {
        if (e.key === 'ArrowRight' || e.key === 'ArrowDown') {
          e.preventDefault(); activate(tabs[(i + 1) % tabs.length]); tabs[(i + 1) % tabs.length].focus();
        }
        if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') {
          e.preventDefault(); activate(tabs[(i - 1 + tabs.length) % tabs.length]); tabs[(i - 1 + tabs.length) % tabs.length].focus();
        }
      });
    });
  }

  /* ============================================================
     CONTACT FORM (AJAX)
     ============================================================ */
  function initContactForm() {
    const form   = $('#contact-form');
    if (!form) return;
    const btn    = $('#contact-submit');
    const label  = $('#submit-text');
    const fb     = $('#form-feedback');

    form.addEventListener('submit', async e => {
      e.preventDefault();

      const name    = $('#contact-name', form).value.trim();
      const email   = $('#contact-email', form).value.trim();
      const message = $('#contact-message', form).value.trim();

      if (!name || !email || !message) { showFeedback('Please fill in all required fields.', false); return; }
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) { showFeedback('Please enter a valid email address.', false); return; }

      btn.disabled = true; label.textContent = 'Sending…';

      try {
        const res  = await fetch(window.DevStack?.ajaxUrl || '/wp-admin/admin-ajax.php', { method: 'POST', body: new FormData(form) });
        const json = await res.json();
        showFeedback(json.data?.message || (json.success ? 'Message sent!' : 'Something went wrong.'), json.success);
        if (json.success) form.reset();
      } catch {
        showFeedback('Network error. Please try again or email directly.', false);
      } finally {
        btn.disabled = false; label.textContent = label.dataset.defaultLabel || 'Send message';
      }
    });

    function showFeedback(msg, ok) {
      fb.textContent = msg;
      fb.className = `font-mono text-sm px-4 py-3 rounded-xl ${ok ? 'bg-green-light text-green' : 'bg-red-50 text-red-600 border border-red-200'}`;
      fb.classList.remove('hidden');
      setTimeout(() => fb.classList.add('hidden'), 7000);
    }
  }

  /* ============================================================
     BACK TO TOP
     ============================================================ */
  function initBackToTop() {
    const btn = $('#backToTop');
    if (!btn) return;

    window.addEventListener('scroll', () => {
      const show = window.scrollY > 400;
      btn.style.opacity       = show ? '1' : '0';
      btn.style.transform     = show ? '' : 'translateY(8px)';
      btn.style.pointerEvents = show ? 'auto' : 'none';
    }, { passive: true });

    btn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
  }

  /* ============================================================
     SECTION STACKING — make sections visibly pile while scrolling
     ============================================================ */
  function initSectionStack() {
    const sections = $$('#main > section');
    if (sections.length < 2 || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    let ticking = false;

    const clamp = (value, min, max) => Math.min(max, Math.max(min, value));

    function update() {
      const viewport = window.innerHeight || 1;
      const isSmall = window.innerWidth < 768;
      const trigger = Math.min(isSmall ? 170 : 140, viewport * (isSmall ? 0.22 : 0.18));

      sections.forEach((section, index) => {
        const rect = section.getBoundingClientRect();
        const progress = index === sections.length - 1 ? 0 : clamp((trigger - rect.top) / (viewport * (isSmall ? 0.58 : 0.66)), 0, 1);
        const scale = 1 - progress * (isSmall ? 0.075 : 0.058);
        const lift = -progress * (isSmall ? 38 : 30);

        section.style.setProperty('--stack-scale', scale.toFixed(3));
        section.style.setProperty('--stack-lift', `${lift.toFixed(1)}px`);
        section.classList.toggle('is-stacked', progress > 0.08);
      });

      ticking = false;
    }

    function requestUpdate() {
      if (ticking) return;
      ticking = true;
      requestAnimationFrame(update);
    }

    update();
    window.addEventListener('scroll', requestUpdate, { passive: true });
    window.addEventListener('resize', requestUpdate);
  }

  /* ============================================================
     SMOOTH SCROLL
     ============================================================ */
  function initSmoothScroll() {
    $$('a[href^="#"]').forEach(a => {
      a.addEventListener('click', e => {
        const target = document.querySelector(a.getAttribute('href'));
        if (!target) return;
        e.preventDefault();
        window.scrollTo({ top: target.getBoundingClientRect().top + window.scrollY - 80, behavior: 'smooth' });
      });
    });
  }

  /* ============================================================
     REVEAL ON SCROLL
     ============================================================ */
  function initReveal() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      $$('.ds-reveal').forEach(el => el.classList.add('is-visible'));
      return;
    }
    const observer = new IntersectionObserver(entries => {
      entries.forEach((entry, i) => {
        if (entry.isIntersecting) {
          setTimeout(() => entry.target.classList.add('is-visible'), i * 55);
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.1, rootMargin: '0px 0px -32px 0px' });

    $$('.ds-reveal').forEach(el => observer.observe(el));
  }

  /* ============================================================
     INIT
     ============================================================ */
  document.addEventListener('DOMContentLoaded', () => {
    initHeader();
    initMobileNav();
    initScrollSpy();
    initTyped();
    initBars();
    initProjectFilter();
    initExpTabs();
    initContactForm();
    initBackToTop();
    initSectionStack();
    initSmoothScroll();
    initReveal();
  });

})();
