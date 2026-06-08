/**
 * Luxora Portfolio — Theme Toggle
 * Dark / Light mode with localStorage persistence
 */

(function ThemeManager() {
  const STORAGE_KEY = 'luxora-theme';
  const DEFAULT_THEME = 'dark';

  const html    = document.documentElement;
  const buttons = document.querySelectorAll('.theme-toggle');

  // ─── Apply Theme ─────────────────────────────────────────
  function applyTheme(theme) {
    html.setAttribute('data-theme', theme === 'light' ? 'light' : '');
    updateIcons(theme);
    updateParticles(theme);
    update3DColors(theme);
    localStorage.setItem(STORAGE_KEY, theme);
  }

  // ─── Update toggle icons ──────────────────────────────────
  function updateIcons(theme) {
    buttons.forEach(btn => {
      const icon = btn.querySelector('i') || btn.querySelector('span');
      if (!icon) return;
      if (theme === 'light') {
        icon.className = 'fas fa-moon';
        btn.setAttribute('aria-label', 'Switch to dark mode');
        btn.title = 'Switch to dark mode';
      } else {
        icon.className = 'fas fa-sun';
        btn.setAttribute('aria-label', 'Switch to light mode');
        btn.title = 'Switch to light mode';
      }
    });
  }

  // ─── Update tsParticles color ─────────────────────────────
  function updateParticles(theme) {
    const color = theme === 'light' ? '#5B52E0' : '#6C63FF';
    if (window.__luxoraParticles) {
      try {
        window.__luxoraParticles.options.particles.color.value = color;
        window.__luxoraParticles.options.particles.links.color = color;
        window.__luxoraParticles.refresh();
      } catch(e) {}
    }
  }

  // ─── Update Three.js scene colors ────────────────────────
  function update3DColors(theme) {
    if (window.__luxoraThreeScene) {
      try {
        window.__luxoraThreeScene.updateTheme(theme);
      } catch(e) {}
    }
  }

  // ─── Toggle ───────────────────────────────────────────────
  function toggleTheme() {
    const current = localStorage.getItem(STORAGE_KEY) || DEFAULT_THEME;
    const next    = current === 'dark' ? 'light' : 'dark';
    applyTheme(next);
  }

  // ─── Init ─────────────────────────────────────────────────
  function init() {
    const saved = localStorage.getItem(STORAGE_KEY) || DEFAULT_THEME;
    applyTheme(saved);
    buttons.forEach(btn => btn.addEventListener('click', toggleTheme));
  }

  // Run immediately + re-run when DOM is ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }

  // Expose for external use (e.g. after dynamic button injection)
  window.LuxoraTheme = { apply: applyTheme, toggle: toggleTheme };
})();
