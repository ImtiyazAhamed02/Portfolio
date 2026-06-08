/**
 * Luxora Portfolio — Main JavaScript
 * Navbar, counters, ripple, tilt, cursor, toast, misc
 */

document.addEventListener('DOMContentLoaded', () => {

  // ─── Page Loader ───────────────────────────────────────
  const loader = document.getElementById('page-loader');
  if (loader) {
    window.addEventListener('load', () => {
      setTimeout(() => loader.classList.add('loaded'), 800);
    });
  }

  // ─── Sticky Navbar ─────────────────────────────────────
  const navbar = document.querySelector('.navbar');
  if (navbar) {
    window.addEventListener('scroll', () => {
      navbar.classList.toggle('scrolled', window.scrollY > 60);
    }, { passive: true });
  }

  // ─── Hamburger Menu ────────────────────────────────────
  const hamburger  = document.querySelector('.hamburger');
  const mobileMenu = document.querySelector('.mobile-menu');
  if (hamburger && mobileMenu) {
    hamburger.addEventListener('click', () => {
      hamburger.classList.toggle('open');
      mobileMenu.classList.toggle('open');
    });
    // Close on link click
    mobileMenu.querySelectorAll('a').forEach(a => {
      a.addEventListener('click', () => {
        hamburger.classList.remove('open');
        mobileMenu.classList.remove('open');
      });
    });
  }

  // ─── Set Active Nav Link ───────────────────────────────
  // Skip anchor-based nav links (handled by IntersectionObserver in animations.js)
  const hasAnchors = document.querySelectorAll('#main-nav-links .nav-anchor').length > 0;
  if (!hasAnchors) {
    const currentPage = window.location.pathname.split('/').pop() || 'index.php';
    document.querySelectorAll('.navbar-links a, .mobile-menu a').forEach(link => {
      const href = link.getAttribute('href') || '';
      if (href.includes(currentPage) || (currentPage === '' && href.includes('index'))) {
        link.classList.add('active');
      }
    });
  }

  // ─── Animated Counters ─────────────────────────────────
  function animateCounter(el) {
    const target   = parseInt(el.dataset.target || el.textContent, 10);
    const duration = 2000;
    const step     = Math.max(1, Math.floor(target / (duration / 16)));
    let current    = 0;
    const suffix   = el.dataset.suffix || '';
    const interval = setInterval(() => {
      current += step;
      if (current >= target) {
        current = target;
        clearInterval(interval);
      }
      el.textContent = current.toLocaleString() + suffix;
    }, 16);
  }

  // Intersection Observer for counters
  const counterObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        animateCounter(entry.target);
        counterObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.5 });

  document.querySelectorAll('[data-counter]').forEach(el => counterObserver.observe(el));

  // ─── Skill Progress Rings ──────────────────────────────
  const ringObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (!entry.isIntersecting) return;
      const ring   = entry.target;
      const fg     = ring.querySelector('.ring-fg');
      const level  = parseInt(ring.dataset.level || 80, 10);
      const r      = 46;
      const circ   = 2 * Math.PI * r;
      const offset = circ - (level / 100) * circ;

      fg.style.strokeDasharray  = circ;
      fg.style.strokeDashoffset = circ;
      setTimeout(() => { fg.style.strokeDashoffset = offset; }, 100);

      ringObserver.unobserve(ring);
    });
  }, { threshold: 0.3 });

  document.querySelectorAll('.skill-ring').forEach(r => ringObserver.observe(r));

  // ─── Button Ripple ─────────────────────────────────────
  document.querySelectorAll('.btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
      const rect   = this.getBoundingClientRect();
      const x      = e.clientX - rect.left;
      const y      = e.clientY - rect.top;
      const ripple = document.createElement('span');
      ripple.className = 'ripple';
      ripple.style.cssText = `left:${x}px;top:${y}px;width:${Math.max(rect.width, rect.height) * 2}px;height:${Math.max(rect.width, rect.height) * 2}px;margin-left:-${Math.max(rect.width, rect.height)}px;margin-top:-${Math.max(rect.width, rect.height)}px;`;
      this.appendChild(ripple);
      setTimeout(() => ripple.remove(), 700);
    });
  });

  // ─── 3D Tilt Cards ─────────────────────────────────────
  document.querySelectorAll('.tilt-card').forEach(card => {
    card.addEventListener('mousemove', (e) => {
      const rect   = card.getBoundingClientRect();
      const x      = (e.clientX - rect.left) / rect.width  - 0.5;
      const y      = (e.clientY - rect.top)  / rect.height - 0.5;
      card.style.transform = `perspective(1000px) rotateY(${x * 14}deg) rotateX(${-y * 14}deg) translateZ(10px)`;
    });
    card.addEventListener('mouseleave', () => {
      card.style.transform = 'perspective(1000px) rotateY(0) rotateX(0) translateZ(0)';
    });
  });

  // ─── Custom Cursor (Premium GSAP Movement) ─────────────
  const cursor   = document.querySelector('.custom-cursor');
  const follower = document.querySelector('.cursor-follower');

  if (cursor && follower && window.innerWidth > 768 && typeof gsap !== 'undefined') {
    // Hidden initially to prevent jump
    gsap.set([cursor, follower], { xPercent: -50, yPercent: -50 });

    const xCursorTo = gsap.quickTo(cursor, "x", { duration: 0.2, ease: "power3" });
    const yCursorTo = gsap.quickTo(cursor, "y", { duration: 0.2, ease: "power3" });
    
    const xFollowerTo = gsap.quickTo(follower, "x", { duration: 0.5, ease: "power2" });
    const yFollowerTo = gsap.quickTo(follower, "y", { duration: 0.5, ease: "power2" });

    window.addEventListener('mousemove', e => {
      xCursorTo(e.clientX);
      yCursorTo(e.clientY);
      xFollowerTo(e.clientX);
      yFollowerTo(e.clientY);
    }, { passive: true });

    // Hover states
    const hoverElements = 'a, button, .btn, .filter-tab, .project-card, .tilt-card';
    document.querySelectorAll(hoverElements).forEach(el => {
      el.addEventListener('mouseenter', () => {
        document.body.classList.add('cursor-hover');
      });
      el.addEventListener('mouseleave', () => {
        document.body.classList.remove('cursor-hover');
      });
    });
  }

  // ─── Scroll-Reveal (fallback if no GSAP) ──────────────
  if (typeof ScrollReveal !== 'undefined') {
    ScrollReveal().reveal('.reveal', {
      delay:    100,
      duration: 700,
      distance: '30px',
      origin:   'bottom',
      interval: 100,
      opacity:  0,
      reset:    false,
    });
  }

  // ─── Smooth Anchor Scroll (non-nav anchors only) ──────
  // .nav-anchor links are handled by animations.js with IntersectionObserver support
  document.querySelectorAll('a[href^="#"]:not(.nav-anchor)').forEach(anchor => {
    anchor.addEventListener('click', (e) => {
      const target = document.querySelector(anchor.getAttribute('href'));
      if (target) {
        e.preventDefault();
        const navbar = document.querySelector('.navbar');
        const offset = navbar ? navbar.offsetHeight + 16 : 88;
        const top = target.getBoundingClientRect().top + window.scrollY - offset;
        window.scrollTo({ top: Math.max(0, top), behavior: 'smooth' });
      }
    });
  });

  // ─── Filter Tabs (Projects / Skills) ──────────────────
  document.querySelectorAll('.filter-tabs').forEach(tabGroup => {
    const tabs  = tabGroup.querySelectorAll('.filter-tab');
    const container = document.querySelector(tabGroup.dataset.target);

    tabs.forEach(tab => {
      tab.addEventListener('click', () => {
        tabs.forEach(t => t.classList.remove('active'));
        tab.classList.add('active');

        if (!container) return;
        const filter = tab.dataset.filter;
        const items  = container.querySelectorAll('[data-category]');

        items.forEach(item => {
          const match = filter === 'all' || item.dataset.category === filter;
          if (typeof gsap !== 'undefined') {
            gsap.to(item, { opacity: match ? 1 : 0.15, duration: 0.3 });
            item.style.pointerEvents = match ? 'all' : 'none';
          } else {
            item.style.opacity = match ? 1 : 0.15;
          }
        });
      });
    });
  });

  // ─── Lightbox ──────────────────────────────────────────
  const lightboxOverlay = document.querySelector('.lightbox-overlay');
  if (lightboxOverlay) {
    const lightboxImg   = lightboxOverlay.querySelector('.lightbox-img');
    const lightboxClose = lightboxOverlay.querySelector('.lightbox-close');

    document.querySelectorAll('[data-lightbox]').forEach(trigger => {
      trigger.addEventListener('click', () => {
        lightboxImg.src = trigger.dataset.lightbox;
        lightboxOverlay.classList.add('open');
        document.body.style.overflow = 'hidden';
      });
    });
    lightboxClose.addEventListener('click', closeLightbox);
    lightboxOverlay.addEventListener('click', (e) => { if (e.target === lightboxOverlay) closeLightbox(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeLightbox(); });

    function closeLightbox() {
      lightboxOverlay.classList.remove('open');
      document.body.style.overflow = '';
    }
  }

  // ─── Toast Notification ────────────────────────────────
  window.showToast = function(message, type = 'info', duration = 4000) {
    let container = document.getElementById('toast-container');
    if (!container) {
      container = document.createElement('div');
      container.id = 'toast-container';
      document.body.appendChild(container);
    }
    const icons = { success: '✅', error: '❌', info: 'ℹ️', warning: '⚠️' };
    const toast  = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.innerHTML = `<span>${icons[type] || 'ℹ️'}</span><span>${message}</span>`;
    container.appendChild(toast);
    setTimeout(() => {
      toast.style.animation = 'none';
      toast.style.opacity   = '0';
      toast.style.transform = 'translateX(100%)';
      toast.style.transition = 'all 0.3s ease';
      setTimeout(() => toast.remove(), 300);
    }, duration);
  };

  // ─── Form Validation ───────────────────────────────────
  document.querySelectorAll('form[data-validate]').forEach(form => {
    form.addEventListener('submit', (e) => {
      let valid = true;
      form.querySelectorAll('[required]').forEach(field => {
        const err = field.parentElement.querySelector('.form-error');
        if (!field.value.trim()) {
          valid = false;
          field.style.borderColor = 'var(--accent-danger)';
          if (err) err.textContent = 'This field is required.';
        } else if (field.type === 'email' && !/^\S+@\S+\.\S+$/.test(field.value)) {
          valid = false;
          field.style.borderColor = 'var(--accent-danger)';
          if (err) err.textContent = 'Please enter a valid email.';
        } else {
          field.style.borderColor = '';
          if (err) err.textContent = '';
        }
      });
      if (!valid) e.preventDefault();
    });
  });

  // ─── Typed.js Role Typing (init via typed-init.js) ────
  // handled separately in typed-init.js

});
