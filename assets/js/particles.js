/**
 * Luxora Portfolio — Three.js + tsParticles Background
 * 3D particle cloud, wireframe geometry, mouse parallax
 */

// ─── Three.js Hero Background ──────────────────────────────────────────────

function initThreeScene() {
  // Disable heavy 3D canvas on mobile for performance
  if (window.innerWidth <= 768) return;

  const canvas = document.getElementById('hero-three-canvas');
  if (!canvas || typeof THREE === 'undefined') return;

  const scene    = new THREE.Scene();
  const camera   = new THREE.PerspectiveCamera(75, canvas.clientWidth / canvas.clientHeight, 0.1, 1000);
  const renderer = new THREE.WebGLRenderer({ canvas, alpha: true, antialias: true });

  renderer.setSize(canvas.clientWidth, canvas.clientHeight);
  renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
  renderer.setClearColor(0x000000, 0);

  camera.position.z = 5;

  // ─── Particle Cloud (3000 particles) ─────────────────────
  const particleCount = 3000;
  const positions     = new Float32Array(particleCount * 3);
  const colors        = new Float32Array(particleCount * 3);

  const style = getComputedStyle(document.documentElement);
  const getVar = (name, fallback) => (style.getPropertyValue(name) || fallback).trim();

  const colorA = new THREE.Color(getVar('--accent-primary', '#8B5CF6'));
  const colorB = new THREE.Color(getVar('--accent-secondary', '#A78BFA'));
  const colorC = new THREE.Color(getVar('--accent-tertiary', '#C4B5FD'));

  for (let i = 0; i < particleCount; i++) {
    positions[i * 3]     = (Math.random() - 0.5) * 20;
    positions[i * 3 + 1] = (Math.random() - 0.5) * 20;
    positions[i * 3 + 2] = (Math.random() - 0.5) * 20;

    const t   = Math.random();
    const col = t < 0.5 ? colorA.clone().lerp(colorB, t * 2) : colorB.clone().lerp(colorC, (t - 0.5) * 2);
    colors[i * 3]     = col.r;
    colors[i * 3 + 1] = col.g;
    colors[i * 3 + 2] = col.b;
  }

  const particleGeo  = new THREE.BufferGeometry();
  particleGeo.setAttribute('position', new THREE.BufferAttribute(positions, 3));
  particleGeo.setAttribute('color',    new THREE.BufferAttribute(colors, 3));

  const particleMat = new THREE.PointsMaterial({
    size:         0.03,
    vertexColors: true,
    transparent:  true,
    opacity:      0.40,
    sizeAttenuation: true,
  });

  const particles = new THREE.Points(particleGeo, particleMat);
  scene.add(particles);

  // ─── Wireframe Icosahedron ────────────────────────────────
  const icoGeo = new THREE.IcosahedronGeometry(2.5, 1);
  const icoMat = new THREE.MeshBasicMaterial({
    color:     new THREE.Color(getVar('--accent-primary', '#8B5CF6')),
    wireframe: true,
    opacity:   0.18,
    transparent: true,
  });
  const icosahedron = new THREE.Mesh(icoGeo, icoMat);
  scene.add(icosahedron);

  // ─── Wireframe Torus Knot ─────────────────────────────────
  const torusGeo = new THREE.TorusKnotGeometry(1.2, 0.35, 100, 16);
  const torusMat = new THREE.MeshBasicMaterial({
    color:     new THREE.Color(getVar('--accent-secondary', '#A78BFA')),
    wireframe: true,
    opacity:   0.12,
    transparent: true,
  });
  const torusKnot = new THREE.Mesh(torusGeo, torusMat);
  torusKnot.position.set(4, -1, -3);
  scene.add(torusKnot);

  // ─── Mouse Parallax ───────────────────────────────────────
  let mouseX = 0, mouseY = 0;
  let targetX = 0, targetY = 0;

  document.addEventListener('mousemove', (e) => {
    mouseX = (e.clientX / window.innerWidth  - 0.5) * 2;
    mouseY = (e.clientY / window.innerHeight - 0.5) * 2;
  });

  // ─── Resize ───────────────────────────────────────────────
  window.addEventListener('resize', () => {
    const w = canvas.clientWidth, h = canvas.clientHeight;
    camera.aspect = w / h;
    camera.updateProjectionMatrix();
    renderer.setSize(w, h);
  });

  // ─── Update Theme Colors ─────────────────────────────────
  function updateTheme(theme) {
    const newStyle = getComputedStyle(document.documentElement);
    const primary = (newStyle.getPropertyValue('--accent-primary') || (theme === 'light' ? '#6D28D9' : '#8B5CF6')).trim();
    icoMat.color.set(new THREE.Color(primary));
    particleMat.opacity = theme === 'light' ? 0.45 : 0.75;
  }

  // Expose
  window.__luxoraThreeScene = { updateTheme };

  // ─── Animation Loop ───────────────────────────────────────
  const clock = new THREE.Clock();
  function animate() {
    requestAnimationFrame(animate);
    const elapsed = clock.getElapsedTime();

    // Smooth mouse follow
    targetX += (mouseX - targetX) * 0.05;
    targetY += (mouseY - targetY) * 0.05;

    // Rotate particles + geo
    particles.rotation.y =  elapsed * 0.04 + targetX * 0.3;
    particles.rotation.x = -elapsed * 0.02 + targetY * 0.1;

    icosahedron.rotation.y = elapsed * 0.12;
    icosahedron.rotation.x = elapsed * 0.08;

    torusKnot.rotation.y = elapsed * 0.15;
    torusKnot.rotation.x = elapsed * 0.10;

    // Camera drift
    camera.position.x += (targetX * 0.5 - camera.position.x) * 0.03;
    camera.position.y += (-targetY * 0.3 - camera.position.y) * 0.03;

    renderer.render(scene, camera);
  }
  animate();
}

// ─── tsParticles Overlay ──────────────────────────────────────────────────────

async function initTsParticles() {
  if (typeof tsParticles === 'undefined') return;
  // Disable heavy particles overlay on mobile for performance
  if (window.innerWidth <= 768) return;

  const style = getComputedStyle(document.documentElement);
  const color = (style.getPropertyValue('--particle-color') || '#8B5CF6').trim();

  try {
    const instance = await tsParticles.load('tsparticles', {
      fpsLimit: 60,
      interactivity: {
        events: {
          onHover: { enable: true, mode: 'repulse' },
          onClick: { enable: true, mode: 'push' },
        },
        modes: {
          repulse: { distance: 80, duration: 0.4 },
          push:    { quantity: 3 },
        },
      },
      particles: {
        color:  { value: color },
        links:  { color, distance: 150, enable: true, opacity: 0.08, width: 1 },
        move:   { enable: true, speed: 0.2, random: true, straight: false },
        number: { density: { enable: true, area: 900 }, value: 50 },
        opacity:{ value: { min: 0.05, max: 0.20 }, animation: { enable: true, speed: 0.5, minimumValue: 0.05 } },
        shape:  { type: 'circle' },
        size:   { value: { min: 1, max: 2 }, animation: { enable: true, speed: 1.5 } },
      },
      detectRetina: true,
    });
    window.__luxoraParticles = instance;
  } catch(e) {
    console.warn('tsParticles init failed:', e);
  }
}

// ─── Init on DOMContentLoaded ─────────────────────────────────────────────────

document.addEventListener('DOMContentLoaded', () => {
  initThreeScene();
  initTsParticles();
});
