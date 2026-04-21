/**
 * ════════════════════════════════════════════════════════
 *  LEONARDO SCHAYER DIAS — ADVOCACIA PREMIUM
 *  JavaScript Principal
 * ════════════════════════════════════════════════════════
 */

(function () {
  'use strict';

  /* ── DOM refs ─────────────────────────────────────────── */
  const header    = document.getElementById('header');
  const hamburger = document.getElementById('hamburger');
  const navMobile = document.getElementById('nav-mobile');

  /* ══════════════════════════════════════
     HEADER SCROLL
  ══════════════════════════════════════ */
  function onScroll () {
    header.classList.toggle('scrolled', window.scrollY > 60);
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll(); // run once on load

  /* ══════════════════════════════════════
     MOBILE MENU
  ══════════════════════════════════════ */
  function closeMenu () {
    hamburger.classList.remove('open');
    hamburger.setAttribute('aria-expanded', 'false');
    navMobile.classList.remove('open');
    document.body.style.overflow = '';
  }

  function openMenu () {
    hamburger.classList.add('open');
    hamburger.setAttribute('aria-expanded', 'true');
    navMobile.classList.add('open');
    document.body.style.overflow = 'hidden';
  }

  if (hamburger) {
    hamburger.addEventListener('click', () => {
      navMobile.classList.contains('open') ? closeMenu() : openMenu();
    });
  }

  // Close on mobile link click
  document.querySelectorAll('.nav-link-mobile, .btn-mobile-cta').forEach(el => {
    el.addEventListener('click', closeMenu);
  });

  // Close on outside click
  document.addEventListener('click', (e) => {
    if (navMobile && navMobile.classList.contains('open')) {
      if (!navMobile.contains(e.target) && !hamburger.contains(e.target)) {
        closeMenu();
      }
    }
  });

  // Close on Escape key
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeMenu();
  });

  /* ══════════════════════════════════════
     SMOOTH ANCHOR SCROLL
  ══════════════════════════════════════ */
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', (e) => {
      const id = anchor.getAttribute('href');
      if (id === '#') return;
      const target = document.querySelector(id);
      if (!target) return;
      e.preventDefault();
      const offset = 80;
      const top = target.getBoundingClientRect().top + window.pageYOffset - offset;
      window.scrollTo({ top, behavior: 'smooth' });
    });
  });

  /* ══════════════════════════════════════
     REVEAL ON SCROLL (Intersection Observer)
  ══════════════════════════════════════ */
  const revealEls = document.querySelectorAll('.reveal-up, .reveal-left, .reveal-right');

  const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        revealObserver.unobserve(entry.target);
      }
    });
  }, { rootMargin: '0px 0px -60px 0px', threshold: 0.1 });

  revealEls.forEach(el => revealObserver.observe(el));

  /* ══════════════════════════════════════
     ANIMATED COUNTERS
  ══════════════════════════════════════ */
  function animateCounter (el, target, duration) {
    const start     = performance.now();
    const initial   = 0;
    const easeOut   = t => 1 - Math.pow(1 - t, 3);

    function tick (now) {
      const elapsed  = now - start;
      const progress = Math.min(elapsed / duration, 1);
      const value    = Math.round(easeOut(progress) * (target - initial) + initial);
      el.textContent = value;
      if (progress < 1) requestAnimationFrame(tick);
      else el.textContent = target;
    }

    requestAnimationFrame(tick);
  }

  const counterObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const el     = entry.target;
        const target = parseInt(el.dataset.target, 10);
        animateCounter(el, target, 1800);
        counterObserver.unobserve(el);
      }
    });
  }, { threshold: 0.6 });

  document.querySelectorAll('.counter').forEach(el => counterObserver.observe(el));

  /* ══════════════════════════════════════
     FAQ ACCORDION
  ══════════════════════════════════════ */
  document.querySelectorAll('.faq-trigger').forEach(trigger => {
    trigger.addEventListener('click', () => {
      const item   = trigger.closest('.faq-item');
      const body   = item.querySelector('.faq-body');
      const isOpen = item.classList.contains('open');

      // Close all
      document.querySelectorAll('.faq-item').forEach(i => {
        i.classList.remove('open');
        i.querySelector('.faq-trigger').setAttribute('aria-expanded', 'false');
        i.querySelector('.faq-body').classList.remove('open');
      });

      // Open clicked (if it was closed)
      if (!isOpen) {
        item.classList.add('open');
        trigger.setAttribute('aria-expanded', 'true');
        body.classList.add('open');
      }
    });
  });

  /* ══════════════════════════════════════
     FORM VALIDATION & SUBMISSION
  ══════════════════════════════════════ */
  const form    = document.getElementById('form-contato');
  const formMsg = document.getElementById('form-msg');

  if (form) {
    // Phone mask
    const phoneInput = form.querySelector('input[name="telefone"]');
    if (phoneInput) {
      phoneInput.addEventListener('input', () => {
        let v = phoneInput.value.replace(/\D/g, '').slice(0, 11);
        if (v.length > 6)  v = `(${v.slice(0,2)}) ${v.slice(2,7)}-${v.slice(7)}`;
        else if (v.length > 2) v = `(${v.slice(0,2)}) ${v.slice(2)}`;
        phoneInput.value = v;
      });
    }

    form.addEventListener('submit', (e) => {
      e.preventDefault();
      let valid = true;

      form.querySelectorAll('[required]').forEach(field => {
        field.classList.remove('invalid');
        const empty = !field.value.trim();
        const badEmail = field.type === 'email' && field.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(field.value);

        if (empty || badEmail) {
          field.classList.add('invalid');
          valid = false;
        }
      });

      if (!valid) {
        showMsg('Por favor, preencha todos os campos obrigatórios corretamente.', 'error');
        return;
      }

      // Redirect to WhatsApp with prefilled message
      const nome    = form.querySelector('#nome').value.trim();
      const area    = form.querySelector('#area').value;
      const msg     = form.querySelector('#mensagem').value.trim();
      const areaMap = {
        sucessorio:'Direito Sucessório', empresarial:'Direito Empresarial',
        imobiliario:'Direito Imobiliário', consumidor:'Direito do Consumidor',
        familia:'Direito de Família', outro:'Outro'
      };

      const text = `Olá Dr. Leonardo! Me chamo ${nome}.\n\nÁrea de interesse: ${areaMap[area] || area}\n\n${msg}`;
      window.open(`https://wa.me/553191171600?text=${encodeURIComponent(text)}`, '_blank');

      showMsg('Redirecionando para o WhatsApp…', 'success');
    });
  }

  function showMsg (text, type) {
    if (!formMsg) return;
    formMsg.textContent = text;
    formMsg.className   = `form-msg ${type}`;
    setTimeout(() => { formMsg.className = 'form-msg'; }, 6000);
  }

  /* ══════════════════════════════════════
     ACTIVE NAV LINK ON SCROLL
  ══════════════════════════════════════ */
  const sections = document.querySelectorAll('section[id]');
  const navLinks = document.querySelectorAll('.nav-link');

  const sectionObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        navLinks.forEach(link => {
          link.classList.toggle('active', link.getAttribute('href') === '#' + entry.target.id);
        });
      }
    });
  }, { rootMargin: '-40% 0px -50% 0px' });

  sections.forEach(s => sectionObserver.observe(s));

  /* ══════════════════════════════════════
     BACK TO TOP
  ══════════════════════════════════════ */
  const btt = document.createElement('button');
  btt.setAttribute('aria-label', 'Voltar ao topo');
  btt.className = 'back-to-top';
  Object.assign(btt.style, {
    position: 'fixed', bottom: '6rem', right: '2rem',
    width: '44px', height: '44px',
    background: 'var(--blue)', border: '1px solid rgba(245,158,11,.4)',
    borderRadius: '50%', color: 'var(--gold)', fontSize: '1.1rem',
    display: 'flex', alignItems: 'center', justifyContent: 'center',
    opacity: '0', visibility: 'hidden', cursor: 'pointer',
    transition: 'all .3s', zIndex: '800',
    boxShadow: '0 4px 16px rgba(0,0,0,.25)'
  });
  btt.innerHTML = '↑';
  document.body.appendChild(btt);

  btt.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
  btt.addEventListener('mouseenter', () => { btt.style.background = 'var(--gold)'; btt.style.color = 'var(--blue-deeper)'; });
  btt.addEventListener('mouseleave', () => { btt.style.background = 'var(--blue)';  btt.style.color = 'var(--gold)'; });

  window.addEventListener('scroll', () => {
    const show = window.scrollY > 600;
    btt.style.opacity    = show ? '1' : '0';
    btt.style.visibility = show ? 'visible' : 'hidden';
  }, { passive: true });

  /* ══════════════════════════════════════
     WPP DROPDOWN HELPER
  ══════════════════════════════════════ */
  function initWppDropdown(btnId, menuId, wrapId) {
    const btn  = document.getElementById(btnId);
    const menu = document.getElementById(menuId);
    const wrap = document.getElementById(wrapId);
    if (!btn || !menu) return;
    btn.addEventListener('click', (e) => {
      e.stopPropagation();
      const open = menu.classList.toggle('open');
      btn.setAttribute('aria-expanded', open);
      menu.setAttribute('aria-hidden', !open);
    });
    document.addEventListener('click', (e) => {
      if (!wrap.contains(e.target)) {
        menu.classList.remove('open');
        btn.setAttribute('aria-expanded', 'false');
        menu.setAttribute('aria-hidden', 'true');
      }
    });
  }

  /* ══════════════════════════════════════
     HERO CONSULTA GRATUITA MENU
  ══════════════════════════════════════ */
  initWppDropdown('heroWppBtn', 'heroWppMenu', 'heroWppWrap');

  /* ══════════════════════════════════════
     CTA BANNER MENU
  ══════════════════════════════════════ */
  initWppDropdown('ctaWppBtn', 'ctaWppMenu', 'ctaWppWrap');

  /* ══════════════════════════════════════
     WHATSAPP FLOAT MENU
  ══════════════════════════════════════ */
  initWppDropdown('wppBtn', 'wppMenu', 'wppWrap');

  console.log('%c⚖ SGF Advogados — Dr. Leonardo Schayer Dias', 'color:#F59E0B;font-weight:700;font-size:14px');

})();
