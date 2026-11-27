import * as THREE from 'three';
import { RoundedBoxGeometry } from 'three/addons/geometries/RoundedBoxGeometry.js';

const host = document.getElementById('scene');
if (host) {
  try {
    init(host);
  } catch (err) {
    // No WebGL: hide the scene and let the text carry the hero.
    host.style.display = 'none';
  }
}

// Draws the app screen so no image files are needed.
function screenTexture() {
  const c = document.createElement('canvas');
  c.width = 512; c.height = 1024;
  const g = c.getContext('2d');
  const rr = (x, y, w, h, r, fill) => {
    g.beginPath(); g.roundRect(x, y, w, h, r); g.fillStyle = fill; g.fill();
  };
  g.fillStyle = '#ffffff'; g.fillRect(0, 0, 512, 1024);
  // header
  rr(0, 0, 512, 230, 0, '#0c3b14');
  g.fillStyle = '#67da03'; g.beginPath(); g.arc(70, 100, 30, 0, 7); g.fill();
  g.fillStyle = '#0c3b14'; g.font = '800 30px Arial'; g.fillText('A', 58, 112);
  g.fillStyle = '#fff';
  g.font = '800 44px Arial'; g.fillText('Afole', 118, 112);
  g.font = '500 24px Arial'; g.fillStyle = '#ffffffb0'; g.fillText('Clean spaces. Better living.', 40, 175);
  // roles
  const cards = [
    ['Customers', 'Request a clean', '#67da03'],
    ['Cleaning businesses', 'Grow your reach', '#e2f6d3'],
    ['Domestic assistants', 'Daily, weekly, monthly', '#b6ef82'],
  ];
  cards.forEach((r, i) => {
    const y = 270 + i * 170;
    rr(36, y, 440, 142, 28, r[2]);
    g.fillStyle = '#0c3b14'; g.font = '800 30px Arial'; g.fillText(r[0], 68, y + 60);
    g.font = '500 25px Arial'; g.globalAlpha = 0.8; g.fillText(r[1], 68, y + 100); g.globalAlpha = 1;
    rr(400, y + 46, 50, 50, 25, '#0c3b14');
    g.fillStyle = '#fff'; g.font = '700 30px Arial'; g.fillText('>', 416, y + 82);
  });
  rr(36, 800, 440, 90, 45, '#26b213');
  g.fillStyle = '#fff'; g.font = '700 30px Arial'; g.fillText('Coming soon', 176, 857);
  const t = new THREE.CanvasTexture(c);
  t.colorSpace = THREE.SRGBColorSpace;
  t.anisotropy = 4;
  return t;
}

function init(host) {
  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
  renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
  renderer.outputColorSpace = THREE.SRGBColorSpace;
  host.appendChild(renderer.domElement);

  const scene = new THREE.Scene();
  const camera = new THREE.PerspectiveCamera(32, 1, 0.1, 100);
  camera.position.set(0, 0.2, 14.5);

  scene.add(new THREE.AmbientLight(0xffffff, 1.1));
  const key = new THREE.DirectionalLight(0xffffff, 2.2);
  key.position.set(4, 6, 8);
  scene.add(key);
  const rim = new THREE.PointLight(0x67da03, 60, 28);
  rim.position.set(-6, 1, 3);
  scene.add(rim);
  const rim2 = new THREE.PointLight(0x26b213, 40, 28);
  rim2.position.set(6, -3, 3);
  scene.add(rim2);

  const rig = new THREE.Group();
  scene.add(rig);
  rig.scale.setScalar(1.05);

  // Phone
  const body = new THREE.MeshStandardMaterial({ color: 0x0c3b14, roughness: 0.35, metalness: 0.45 });
  const phone = new THREE.Mesh(new RoundedBoxGeometry(2.5, 5.0, 0.28, 6, 0.28), body);
  rig.add(phone);
  const screen = new THREE.Mesh(
    new THREE.PlaneGeometry(2.3, 4.8),
    new THREE.MeshBasicMaterial({ map: screenTexture() })
  );
  screen.position.z = 0.145;
  rig.add(screen);
  const notch = new THREE.Mesh(new RoundedBoxGeometry(0.7, 0.14, 0.04, 3, 0.06), body);
  notch.position.set(0, 2.25, 0.17);
  rig.add(notch);

  // Three role orbs that orbit the phone
  const orbData = [
    { color: 0x67da03, ph: 0 },
    { color: 0x26b213, ph: 2.094 },
    { color: 0xb6ef82, ph: 4.188 },
  ];
  const orbs = orbData.map((o) => {
    const m = new THREE.Mesh(
      new THREE.SphereGeometry(0.34, 32, 24),
      new THREE.MeshStandardMaterial({ color: o.color, roughness: 0.3, metalness: 0.1 })
    );
    m.userData = o;
    scene.add(m);
    return m;
  });

  // Bubbles
  const bubbleMat = new THREE.MeshStandardMaterial({ color: 0x67da03, roughness: 0.05, metalness: 0.1, transparent: true, opacity: 0.32 });
  const bubbles = [];
  for (let i = 0; i < 18; i++) {
    const r = 0.08 + Math.random() * 0.2;
    const m = new THREE.Mesh(new THREE.SphereGeometry(r, 20, 16), bubbleMat);
    const side = Math.random() < 0.5 ? -1 : 1;
    m.position.set(side * (1.9 + Math.random() * 1.0), -2.6 + Math.random() * 5.2, (Math.random() - 0.5) * 2);
    m.userData = { sp: 0.2 + Math.random() * 0.4, ph: Math.random() * 6.28, bx: m.position.x };
    scene.add(m);
    bubbles.push(m);
  }

  const pointer = { x: 0, y: 0 };
  window.addEventListener('pointermove', (ev) => {
    pointer.x = (ev.clientX / window.innerWidth - 0.5) * 2;
    pointer.y = (ev.clientY / window.innerHeight - 0.5) * 2;
  }, { passive: true });

  function resize() {
    const w = host.clientWidth, h = host.clientHeight;
    if (!w || !h) return;
    renderer.setSize(w, h, false);
    camera.aspect = w / h;
    camera.updateProjectionMatrix();
  }
  new ResizeObserver(resize).observe(host);
  resize();

  const clock = new THREE.Clock();
  let visible = true, raf = 0;

  function frame() {
    const t = clock.getElapsedTime();
    const scrollTurn = Math.min(window.scrollY, 1400) * 0.0042;
    rig.rotation.y += ((-0.45 + scrollTurn + Math.sin(t * 0.5) * 0.18 + pointer.x * 0.25) - rig.rotation.y) * 0.08;
    rig.rotation.x += ((pointer.y * 0.07) - rig.rotation.x) * 0.05;
    rig.position.y = Math.sin(t * 0.9) * 0.1;

    orbs.forEach((m) => {
      const a = t * 0.7 + m.userData.ph;
      m.position.set(Math.cos(a) * 3.0, Math.sin(a * 1.3) * 1.4 - 0.4, Math.sin(a) * 1.2 + 0.2);
    });
    bubbles.forEach((m) => {
      const u = m.userData;
      m.position.y += u.sp * 0.012;
      if (m.position.y > 2.8) m.position.y = -2.8;
      m.position.x = u.bx + Math.sin(t * 0.8 + u.ph) * 0.12;
    });

    renderer.render(scene, camera);
    if (visible && !reduce) raf = requestAnimationFrame(frame);
  }

  new IntersectionObserver((entries) => {
    visible = entries[0].isIntersecting;
    if (visible && !reduce) {
      cancelAnimationFrame(raf);
      clock.start();
      raf = requestAnimationFrame(frame);
    }
  }).observe(host);

  frame();
}
