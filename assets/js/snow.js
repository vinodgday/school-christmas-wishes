/* ==========================================================================
   Delta-Time Normalized Falling Snow Engine (60/120fps Sprite Cached)
   Pure White soft bokeh & crisp 6-point crystal flakes
   ========================================================================== */
(function () {
  'use strict';

  const canvas = document.getElementById('snowCanvas');
  if (!canvas) return;

  const ctx = canvas.getContext('2d', { alpha: true });
  if (!ctx) return;

  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  let width = window.innerWidth;
  let height = window.innerHeight;
  let dpr = Math.min(window.devicePixelRatio || 1, 2);

  // Pre-rendered offscreen sprite stamps for silky-smooth zero-allocation drawing
  function createSoftFlakeSprite(size) {
    const off = document.createElement('canvas');
    off.width = size;
    off.height = size;
    const octx = off.getContext('2d');
    const c = size / 2;
    const grad = octx.createRadialGradient(c, c, 0, c, c, c);
    grad.addColorStop(0, 'rgba(255, 255, 255, 1)');
    grad.addColorStop(0.45, 'rgba(255, 255, 255, 0.72)');
    grad.addColorStop(1, 'rgba(255, 255, 255, 0)');
    octx.fillStyle = grad;
    octx.beginPath();
    octx.arc(c, c, c, 0, Math.PI * 2);
    octx.fill();
    return off;
  }

  function createCrystalSprite(size) {
    const off = document.createElement('canvas');
    off.width = size;
    off.height = size;
    const octx = off.getContext('2d');
    const c = size / 2;
    const r = size * 0.42;

    octx.translate(c, c);
    octx.strokeStyle = 'rgba(255, 255, 255, 0.95)';
    octx.lineWidth = Math.max(1.2, size * 0.06);
    octx.lineCap = 'round';

    for (let i = 0; i < 6; i++) {
      octx.save();
      octx.rotate((Math.PI / 3) * i);
      octx.beginPath();
      octx.moveTo(0, 0);
      octx.lineTo(0, -r);
      octx.moveTo(0, -r * 0.55);
      octx.lineTo(-r * 0.22, -r * 0.76);
      octx.moveTo(0, -r * 0.55);
      octx.lineTo(r * 0.22, -r * 0.76);
      octx.stroke();
      octx.restore();
    }
    return off;
  }

  const softSprite = createSoftFlakeSprite(32);
  const crystalSprite = createCrystalSprite(36);

  const flakes = [];
  const bursts = [];

  function targetFlakeCount() {
    return width < 768 ? 46 : 92;
  }

  function makeFlake(randomY) {
    const depth = Math.random(); // 0 = far, 1 = near
    const isCrystal = depth > 0.72 && Math.random() > 0.55;
    return {
      x: Math.random() * width,
      y: randomY ? Math.random() * height : -20 - Math.random() * 60,
      size: 4 + depth * 11,
      speedY: 24 + depth * 46, // px per second
      driftAmp: 10 + depth * 22,
      driftFreq: 0.4 + Math.random() * 0.75,
      phase: Math.random() * Math.PI * 2,
      alpha: 0.28 + depth * 0.62,
      rot: Math.random() * Math.PI * 2,
      rotSpeed: (Math.random() - 0.5) * 0.85,
      isCrystal: isCrystal
    };
  }

  function syncFlakes() {
    const desired = targetFlakeCount();
    while (flakes.length < desired) {
      flakes.push(makeFlake(true));
    }
    if (flakes.length > desired) {
      flakes.length = desired;
    }
  }

  function resize() {
    width = window.innerWidth;
    height = window.innerHeight;
    dpr = Math.min(window.devicePixelRatio || 1, 2);
    canvas.width = Math.floor(width * dpr);
    canvas.height = Math.floor(height * dpr);
    canvas.style.width = width + 'px';
    canvas.style.height = height + 'px';
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    syncFlakes();
    if (reducedMotion) {
      renderFrame(0, 0);
    }
  }

  let elapsed = 0;
  let lastTime = 0;
  let rafId = null;

  function renderFrame(dt, timeSec) {
    ctx.clearRect(0, 0, width, height);

    for (let i = 0; i < flakes.length; i++) {
      const f = flakes[i];
      if (dt > 0) {
        f.y += f.speedY * dt;
        f.x += Math.sin(timeSec * f.driftFreq + f.phase) * f.driftAmp * dt;
        f.rot += f.rotSpeed * dt;

        if (f.y > height + 24) {
          f.y = -24;
          f.x = Math.random() * width;
        }
        if (f.x > width + 24) f.x = -24;
        if (f.x < -24) f.x = width + 24;
      }

      ctx.globalAlpha = f.alpha;
      const half = f.size * 0.5;
      if (f.isCrystal) {
        ctx.save();
        ctx.translate(f.x, f.y);
        ctx.rotate(f.rot);
        ctx.drawImage(crystalSprite, -half, -half, f.size, f.size);
        ctx.restore();
      } else {
        ctx.drawImage(softSprite, f.x - half, f.y - half, f.size, f.size);
      }
    }

    // Celebratory snowflurry bursts (triggered when all gifts unwrap)
    for (let j = bursts.length - 1; j >= 0; j--) {
      const b = bursts[j];
      b.x += b.vx * dt;
      b.y += b.vy * dt;
      b.vy += 45 * dt;
      b.life -= dt;
      if (b.life <= 0) {
        bursts.splice(j, 1);
        continue;
      }
      ctx.globalAlpha = Math.max(0, Math.min(1, b.life / b.maxLife));
      const s = b.size;
      ctx.drawImage(crystalSprite, b.x - s * 0.5, b.y - s * 0.5, s, s);
    }

    ctx.globalAlpha = 1;
  }

  function tick(now) {
    if (!lastTime) lastTime = now;
    const rawDt = (now - lastTime) / 1000;
    lastTime = now;
    // Cap dt so tab resume never jumps flakes across the screen
    const dt = Math.min(rawDt, 0.05);
    elapsed += dt;

    renderFrame(dt, elapsed);
    rafId = window.requestAnimationFrame(tick);
  }

  function start() {
    if (reducedMotion || rafId !== null) return;
    lastTime = 0;
    rafId = window.requestAnimationFrame(tick);
  }

  function stop() {
    if (rafId !== null) {
      window.cancelAnimationFrame(rafId);
      rafId = null;
    }
  }

  document.addEventListener('visibilitychange', function () {
    if (document.hidden) {
      stop();
    } else {
      start();
    }
  });

  window.addEventListener('resize', resize, { passive: true });
  resize();
  start();

  window.SnowEngine = {
    burst: function () {
      if (reducedMotion) return;
      for (let i = 0; i < 36; i++) {
        const angle = -Math.PI * Math.random();
        const speed = 90 + Math.random() * 190;
        bursts.push({
          x: width * (0.25 + Math.random() * 0.5),
          y: height * 0.45,
          vx: Math.cos(angle) * speed,
          vy: Math.sin(angle) * speed - 60,
          size: 10 + Math.random() * 12,
          life: 1.6 + Math.random() * 0.8,
          maxLife: 2.4
        });
      }
    }
  };
})();
