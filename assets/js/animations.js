/**
 * Luxora Portfolio — GSAP Animations
 * Cinematic hero landing + full single-page scroll reveals
 */

document.addEventListener('DOMContentLoaded', () => {
  if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') return;

  gsap.registerPlugin(ScrollTrigger);

  // ─── Recalculate triggers after images load ──────────────
  window.addEventListener('load', () => ScrollTrigger.refresh());

  // ─── Helper: reveal a group of elements on scroll ────────
  function revealOnScroll(selector, vars, triggerEl) {
    const els = gsap.utils.toArray(selector);
    if (!els.length) return;
    gsap.from(els, {
      scrollTrigger: {
        trigger: triggerEl || els[0],
        start: 'top 88%',
        toggleActions: 'play none none none',
      },
      ...vars,
    });
  }

  // ══════════════════════════════════════════════════════════
  //  HERO  — Cinematic entrance (only on index / single page)
  // ══════════════════════════════════════════════════════════
  if (document.querySelector('.hero')) {
    // Set 3D perspective for the whole hero grid
    gsap.set('.hero-content', { transformPerspective: 1200 });

    // Keep elements invisible until timeline fires
    gsap.set([
      '.hero-badge', '.hero-name', '.hero-typed-wrap', '.hero-bio',
      '.hero-buttons .btn', '.hero-socials .social-link',
      '.hero-scroll-indicator', '.avatar-glow-ring',
      '.skill-float-1', '.skill-float-2', '.skill-float-3', '.skill-float-4',
      '.navbar',
    ], { autoAlpha: 0 });

    const heroTl = gsap.timeline({ delay: 0.4 });

    heroTl
      // 1. Navbar slides down from above
      .fromTo('.navbar',
        { autoAlpha: 0, y: -72 },
        { autoAlpha: 1, y: 0, duration: 0.7, ease: 'power3.out', clearProps: 'transform' }
      )

      // 2. Badge pops in with spring
      .fromTo('.hero-badge',
        { autoAlpha: 0, y: 28, scale: 0.85 },
        { autoAlpha: 1, y: 0, scale: 1, duration: 0.9, ease: 'back.out(2)' },
        '-=0.2'
      )

      // 3. Name sweeps in from left
      .fromTo('.hero-name',
        { autoAlpha: 0, x: -60, rotateX: -20 },
        { autoAlpha: 1, x: 0, rotateX: 0,
          duration: 1.2, ease: 'power3.out', transformOrigin: 'bottom center' },
        '-=0.5'
      )

      // 4. Typed wrap fades up
      .fromTo('.hero-typed-wrap',
        { autoAlpha: 0, y: 18 },
        { autoAlpha: 1, y: 0, duration: 0.9, ease: 'power2.out' },
        '-=0.7'
      )

      // 5. Bio text reveals
      .fromTo('.hero-bio',
        { autoAlpha: 0, y: 16 },
        { autoAlpha: 1, y: 0, duration: 0.9, ease: 'power2.out' },
        '-=0.6'
      )

      // 6. CTA buttons spring in with stagger
      .fromTo('.hero-buttons .btn',
        { autoAlpha: 0, y: 22, scale: 0.88 },
        { autoAlpha: 1, y: 0, scale: 1, duration: 0.85, ease: 'back.out(2)', stagger: 0.14 },
        '-=0.5'
      )

      // 7. Social links trickle in from left
      .fromTo('.hero-socials .social-link',
        { autoAlpha: 0, x: -16 },
        { autoAlpha: 1, x: 0, duration: 0.6, ease: 'power2.out', stagger: 0.08 },
        '-=0.4'
      )

      // 8. Avatar ring spins in from right
      .fromTo('.avatar-glow-ring',
        { autoAlpha: 0, scale: 0.82, rotateY: -20, x: 40 },
        { autoAlpha: 1, scale: 1, rotateY: 0, x: 0,
          duration: 1.4, ease: 'power3.out' },
        '-=1.6'
      )

      // 9. Floating skill badges drift in
      .fromTo('.skill-float-1',
        { autoAlpha: 0, x: -30 },
        { autoAlpha: 1, x: 0, duration: 0.7, ease: 'power2.out' },
        '-=0.6'
      )
      .fromTo('.skill-float-2',
        { autoAlpha: 0, x: -30 },
        { autoAlpha: 1, x: 0, duration: 0.7, ease: 'power2.out' },
        '-=0.5'
      )
      .fromTo('.skill-float-3',
        { autoAlpha: 0, x: 30 },
        { autoAlpha: 1, x: 0, duration: 0.7, ease: 'power2.out' },
        '-=0.7'
      )
      .fromTo('.skill-float-4',
        { autoAlpha: 0, x: 30 },
        { autoAlpha: 1, x: 0, duration: 0.7, ease: 'power2.out' },
        '-=0.5'
      )

      // 10. Scroll indicator fades in last
      .fromTo('.hero-scroll-indicator',
        { autoAlpha: 0, y: 12 },
        { autoAlpha: 1, y: 0, duration: 0.8, ease: 'power2.out' },
        '-=0.4'
      );
  }

  // ══════════════════════════════════════════════════════════
  //  SILKY SMOOTH 3D ANIMATIONS (PREMIUM AWWWARDS STYLE)
  //  Long duration (1.8s), Expo.out easing, subtle 3D tilt.
  //  No blur, no clip-path, just pure buttery smooth math.
  // ══════════════════════════════════════════════════════════

  // ─── Pre-hide all animated elements immediately ───────────
  const preHideSelectors = [
    '.stat-card', '.section-header', '.about-image-wrap', '.about-text-content',
    '.timeline-item', '.skill-card', '.flip-card', '.projects-grid .project-card',
    '.testimonial-card', '.contact-info', '.contact-form-wrap', '.cta-section',
    '.footer-inner > *', '[class*="anim-fade"]', '.anim-scale-in',
  ];
  preHideSelectors.forEach(sel => {
    const els = document.querySelectorAll(sel);
    if (els.length) gsap.set(els, { autoAlpha: 0 });
  });

  // ─── Helper: Silky Smooth 3D fromTo ───────────────────────
  function revealSmooth3D(selector, fromVars, options = {}) {
    const els = gsap.utils.toArray(selector);
    if (!els.length) return;

    const isMobile = window.innerWidth <= 768;

    const {
      trigger      = els[0],
      start        = 'top 90%',
      stagger      = isMobile ? 0.05 : 0.1,
      duration     = isMobile ? 0.8 : 1.8,
      ease         = isMobile ? 'power2.out' : 'expo.out', // Faster ease on mobile
      delay        = 0,
    } = options;

    let initialVars = { autoAlpha: 0, ...fromVars };
    let targetVars = {
      autoAlpha: 1,
      x: 0, y: 0,
      rotationX: 0, rotationY: 0, rotationZ: 0,
      scale: 1,
      duration, ease, stagger, delay,
      scrollTrigger: {
        trigger,
        start,
        toggleActions: 'play none none reverse',
      },
    };

    if (isMobile) {
      // Strip out heavy 3D transforms on mobile for smooth 60fps scrolling
      delete initialVars.rotationX;
      delete initialVars.rotationY;
      delete initialVars.rotationZ;
      delete initialVars.transformPerspective;
      if (initialVars.scale) initialVars.scale = 0.95; // Less extreme scale
      if (initialVars.y > 40) initialVars.y = 40; // Shorter travel distance
      if (initialVars.y < -40) initialVars.y = -40;
      if (initialVars.x > 40) initialVars.x = 40;
      if (initialVars.x < -40) initialVars.x = -40;
    } else {
      if (fromVars.transformPerspective) targetVars.transformPerspective = fromVars.transformPerspective;
    }

    gsap.fromTo(els, initialVars, targetVars);
  }

  // ══════════════════════════════════════════════════════════
  //  HEADERS
  // ══════════════════════════════════════════════════════════
  gsap.utils.toArray('.section-header').forEach(el => {
    revealSmooth3D(el, { y: 60, rotationX: -15, scale: 0.95, transformPerspective: 1000 }, { trigger: el });
  });

  // ══════════════════════════════════════════════════════════
  //  STATS & SKILLS & SERVICES (Grid Cards)
  // ══════════════════════════════════════════════════════════
  revealSmooth3D('.stat-card', { y: 80, rotationX: -15, scale: 0.9, transformPerspective: 1200 }, { trigger: '.stats-section' });
  revealSmooth3D('.sp-anim-skills .skill-card, .skills-grid .skill-card', { y: 60, rotationX: -15, scale: 0.9, transformPerspective: 1200 }, { trigger: '.skills-grid', stagger: 0.08 });
  revealSmooth3D('.sp-anim-services .flip-card, .services-grid .flip-card', { y: 80, rotationX: 15, scale: 0.9, transformPerspective: 1200 }, { trigger: '.services-grid', stagger: 0.1 });

  // ══════════════════════════════════════════════════════════
  //  ABOUT
  // ══════════════════════════════════════════════════════════
  if (document.querySelector('.about-grid')) {
    revealSmooth3D('.about-image-wrap', { x: -60, rotationY: -15, scale: 0.95, transformPerspective: 1400 }, { trigger: '.about-grid' });
    revealSmooth3D('.about-text-content', { x: 60, rotationY: 15, scale: 0.95, transformPerspective: 1400 }, { trigger: '.about-grid', delay: 0.1 });
    revealSmooth3D('.timeline-item', { y: 50, x: -30, transformPerspective: 1000 }, { trigger: '.timeline', stagger: 0.15 });
  }

  // ══════════════════════════════════════════════════════════
  //  PROJECTS
  // ══════════════════════════════════════════════════════════
  revealSmooth3D('.projects-grid .project-card', { y: 80, rotationX: 15, scale: 0.95, transformPerspective: 1400 }, { trigger: '.projects-grid', stagger: 0.15 });
  if (document.querySelector('#projects .section-header')) {
    revealSmooth3D('#projects .section-header', { y: 60, rotationX: -15, scale: 0.95, transformPerspective: 1000 }, { trigger: '#projects' });
  }

  // ══════════════════════════════════════════════════════════
  //  TESTIMONIALS
  // ══════════════════════════════════════════════════════════
  if (document.querySelector('.testimonial-card')) {
    gsap.utils.toArray('.testimonial-card').forEach((card, i) => {
      revealSmooth3D(card, { x: i % 2 === 0 ? -40 : 40, rotationY: i % 2 === 0 ? -10 : 10, scale: 0.95, transformPerspective: 1200 }, { trigger: card.closest('section') || card });
    });
  }

  // ══════════════════════════════════════════════════════════
  //  CONTACT & CTA & FOOTER
  // ══════════════════════════════════════════════════════════
  if (document.querySelector('.contact-grid')) {
    revealSmooth3D('.contact-info', { x: -60, rotationY: -10, transformPerspective: 1400 }, { trigger: '.contact-grid' });
    revealSmooth3D('.contact-form-wrap', { x: 60, rotationY: 10, transformPerspective: 1400 }, { trigger: '.contact-grid', delay: 0.1 });
  }
  revealSmooth3D('.cta-section', { y: 80, rotationX: -15, scale: 0.95, transformPerspective: 1200 }, { trigger: '.cta-section' });
  revealSmooth3D('.footer-inner > *', { y: 50, rotationX: -10, transformPerspective: 1000 }, { trigger: '.footer', stagger: 0.1 });

  // ══════════════════════════════════════════════════════════
  //  GLOBAL .anim-* CLASSES
  // ══════════════════════════════════════════════════════════
  gsap.utils.toArray('[class*="anim-fade"], .anim-scale-in').forEach(el => {
    let fromState = { transformPerspective: 1200 };
    if (el.classList.contains('anim-fade-up'))    fromState.y = 60;
    if (el.classList.contains('anim-fade-down'))  fromState.y = -60;
    if (el.classList.contains('anim-fade-left'))  fromState.x = -60;
    if (el.classList.contains('anim-fade-right')) fromState.x = 60;
    if (el.classList.contains('anim-scale-in'))   { fromState.scale = 0.9; fromState.rotationX = -10; }
    revealSmooth3D(el, fromState, { trigger: el });
  });

  // ══════════════════════════════════════════════════════════
  //  ABOUT PAGE — full page only
  // ══════════════════════════════════════════════════════════
  if (document.querySelector('.tech-icon')) {
    gsap.from('.tech-icon', {
      scrollTrigger: { trigger: '.tech-stack', start: 'top 80%' },
      opacity: 0, scale: 0.78, stagger: 0.07, duration: 0.7, ease: 'back.out(1.5)', clearProps: 'all',
    });
  }

  // ══════════════════════════════════════════════════════════
  //  FLOATING blobs drift animations
  //  (Moved to CSS to prevent DevTools DOM DOM-spam and improve performance)
  // ══════════════════════════════════════════════════════════


  // ══════════════════════════════════════════════════════════
  //  PARALLAX on hero canvas
  // ══════════════════════════════════════════════════════════
  if (document.querySelector('#hero-three-canvas')) {
    gsap.to('#hero-three-canvas', {
      scrollTrigger: { trigger: '.hero', start: 'top top', end: 'bottom top', scrub: true },
      y: 130, ease: 'none',
    });
  }
});

// ══════════════════════════════════════════════════════════
//  SMOOTH ANCHOR SCROLL — for single-page nav links
// ══════════════════════════════════════════════════════════
document.addEventListener('DOMContentLoaded', () => {
  const NAVBAR_H = parseInt(getComputedStyle(document.documentElement).getPropertyValue('--navbar-height')) || 72;

  // Handle all .nav-anchor clicks
  document.querySelectorAll('.nav-anchor').forEach(link => {
    link.addEventListener('click', function (e) {
      const href = this.getAttribute('href');
      if (!href || !href.startsWith('#')) return;
      const target = document.querySelector(href);
      if (!target) return;
      e.preventDefault();

      // Close mobile menu if open
      const mobileMenu = document.getElementById('mobile-menu');
      const hamburger  = document.getElementById('hamburger-btn');
      if (mobileMenu && mobileMenu.classList.contains('open')) {
        mobileMenu.classList.remove('open');
        if (hamburger) { hamburger.classList.remove('open'); hamburger.setAttribute('aria-expanded', 'false'); }
      }

      // Smooth scroll (respects CSS scroll-margin-top too)
      const top = target.getBoundingClientRect().top + window.scrollY - NAVBAR_H - 12;
      window.scrollTo({ top: Math.max(0, top), behavior: 'smooth' });
    });
  });

  // Highlight active nav anchor on scroll
  const sections = document.querySelectorAll('section[id], div[id="hero"]');
  const navLinks  = document.querySelectorAll('#main-nav-links .nav-anchor');
  if (sections.length && navLinks.length) {
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const id = entry.target.getAttribute('id');
          navLinks.forEach(l => {
            l.classList.toggle('active', l.getAttribute('href') === '#' + id);
          });
        }
      });
    }, { rootMargin: `-${NAVBAR_H + 20}px 0px -55% 0px`, threshold: 0 });

    sections.forEach(s => observer.observe(s));
  }
});
