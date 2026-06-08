/**
 * Luxora Portfolio — Typed.js Initialization
 * Reads roles from a data attribute on the typed element
 */
document.addEventListener('DOMContentLoaded', () => {
  const el = document.getElementById('typed-roles');
  if (!el || typeof Typed === 'undefined') return;

  const rolesAttr = el.dataset.roles;
  let strings = ['Full Stack Developer', 'UI/UX Designer', 'PHP Expert', 'Creative Technologist'];

  try {
    strings = JSON.parse(rolesAttr);
  } catch(e) {}

  new Typed('#typed-roles', {
    strings,
    typeSpeed:    40,
    fadeOut:      true,
    fadeOutClass: 'typed-fade-out',
    fadeOutDelay: 500,
    backDelay:    2000,
    startDelay:   500,
    loop:         true,
    cursorChar:   '|',
  });
});
