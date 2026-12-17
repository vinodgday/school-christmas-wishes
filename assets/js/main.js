/* ==========================================================================
   Mount Carmel School Christmas Wishes — Silky GSAP & Interaction Controller
   ========================================================================== */
(function () {
  'use strict';

  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const hasGsap = typeof window.gsap !== 'undefined';
  const hasScrollTrigger = hasGsap && typeof window.ScrollTrigger !== 'undefined';

  if (hasGsap && hasScrollTrigger) {
    window.gsap.registerPlugin(window.ScrollTrigger);
  }

  // Accessible Toast Helper
  const toastEl = document.getElementById('festiveToast');
  let toastTimer = null;
  window.FestiveToast = function (message) {
    if (!toastEl) return;
    toastEl.textContent = message;
    toastEl.classList.add('is-visible');
    if (toastTimer) window.clearTimeout(toastTimer);
    toastTimer = window.setTimeout(function () {
      toastEl.classList.remove('is-visible');
    }, 2800);
  };

  // ========================================================================
  // 1. Silky GSAP Entrance & Ambient Animations
  // ========================================================================
  function initHeroAnimations() {
    if (!hasGsap || reducedMotion) return;

    const tl = window.gsap.timeline({ defaults: { ease: 'power3.out' } });

    tl.from('#christmasTreeSvg', {
      y: 26,
      opacity: 0,
      scale: 0.96,
      duration: 1.05,
      clearProps: 'transform'
    })
      .from('.school-hero-pill, .hero-script-eyebrow, .hero-headline, .hero-subheadline', {
        y: 22,
        opacity: 0,
        duration: 0.85,
        stagger: 0.09,
        clearProps: 'transform'
      }, '-=0.72')
      .from('.hero-copy-col .btn, .hero-meta-strip', {
        y: 16,
        opacity: 0,
        duration: 0.7,
        stagger: 0.08,
        clearProps: 'transform'
      }, '-=0.45');

    // Gentle breathing star halo
    window.gsap.to('#starHalo', {
      scale: 1.24,
      opacity: 0.92,
      transformOrigin: '50% 50%',
      duration: 2.2,
      repeat: -1,
      yoyo: true,
      ease: 'sine.inOut'
    });

    // Subtle floating festive SVG ornaments
    window.gsap.utils.toArray('.float-ornament').forEach(function (el, idx) {
      window.gsap.to(el, {
        y: idx % 2 === 0 ? -14 : 14,
        x: idx % 2 === 0 ? 7 : -7,
        rotation: idx % 2 === 0 ? 7 : -7,
        duration: 4.5 + idx * 0.7,
        repeat: -1,
        yoyo: true,
        ease: 'sine.inOut'
      });
    });

    // Gentle sway on tree baubles
    window.gsap.utils.toArray('.tree-bauble').forEach(function (bauble, idx) {
      window.gsap.to(bauble, {
        rotation: idx % 2 === 0 ? 2.4 : -2.4,
        transformOrigin: '50% 0%',
        duration: 2.8 + (idx % 4) * 0.45,
        repeat: -1,
        yoyo: true,
        ease: 'sine.inOut'
      });
    });
  }

  // ========================================================================
  // 2. Organic Sine-Wave Christmas Lights Controller (3 Smooth Modes)
  // ========================================================================
  const lightModes = [
    { key: 'twinkle', label: 'Gentle Twinkle' },
    { key: 'cascade', label: 'Festive Cascade' },
    { key: 'sparkle', label: 'Holiday Sparkle' }
  ];
  let currentLightModeIdx = 0;
  let lightTweens = [];

  function clearLightTweens() {
    lightTweens.forEach(function (tw) {
      if (tw && tw.kill) tw.kill();
    });
    lightTweens = [];
  }

  function applyLightPattern(modeKey) {
    if (!hasGsap || reducedMotion) return;
    clearLightTweens();

    const treeBulbs = window.gsap.utils.toArray('.tree-bulb');
    const garlandBulbs = window.gsap.utils.toArray('.garland-bulb-group');

    if (modeKey === 'twinkle') {
      treeBulbs.forEach(function (b, idx) {
        const core = b.querySelector('.tree-bulb-core');
        const halo = b.querySelector('.tree-bulb-halo');
        const delay = (idx % 5) * 0.32;
        lightTweens.push(window.gsap.to(core, {
          opacity: 0.35,
          duration: 1.45,
          delay: delay,
          repeat: -1,
          yoyo: true,
          ease: 'sine.inOut'
        }));
        lightTweens.push(window.gsap.to(halo, {
          scale: 1.45,
          opacity: 0.52,
          transformOrigin: '50% 50%',
          duration: 1.45,
          delay: delay,
          repeat: -1,
          yoyo: true,
          ease: 'sine.inOut'
        }));
      });

      garlandBulbs.forEach(function (gb, idx) {
        const halo = gb.querySelector('.bulb-halo');
        const core = gb.querySelector('.bulb-core');
        const d = (idx % 3) * 0.45;
        lightTweens.push(window.gsap.to(core, {
          opacity: 0.45,
          duration: 1.6,
          delay: d,
          repeat: -1,
          yoyo: true,
          ease: 'sine.inOut'
        }));
        lightTweens.push(window.gsap.to(halo, {
          opacity: 0.5,
          scale: 1.25,
          transformOrigin: '50% 50%',
          duration: 1.6,
          delay: d,
          repeat: -1,
          yoyo: true,
          ease: 'sine.inOut'
        }));
      });
    } else if (modeKey === 'cascade') {
      treeBulbs.forEach(function (b, idx) {
        const core = b.querySelector('.tree-bulb-core');
        const halo = b.querySelector('.tree-bulb-halo');
        const delay = idx * 0.08;
        lightTweens.push(window.gsap.fromTo(core, { opacity: 0.28 }, {
          opacity: 1,
          duration: 0.75,
          delay: delay,
          repeat: -1,
          yoyo: true,
          ease: 'power2.inOut'
        }));
        lightTweens.push(window.gsap.fromTo(halo, { opacity: 0.12, scale: 0.85 }, {
          opacity: 0.62,
          scale: 1.55,
          transformOrigin: '50% 50%',
          duration: 0.75,
          delay: delay,
          repeat: -1,
          yoyo: true,
          ease: 'power2.inOut'
        }));
      });

      garlandBulbs.forEach(function (gb, idx) {
        const halo = gb.querySelector('.bulb-halo');
        lightTweens.push(window.gsap.fromTo(halo, { opacity: 0.15 }, {
          opacity: 0.65,
          duration: 0.85,
          delay: idx * 0.07,
          repeat: -1,
          yoyo: true,
          ease: 'sine.inOut'
        }));
      });
    } else {
      // Holiday Sparkle
      treeBulbs.forEach(function (b, idx) {
        const core = b.querySelector('.tree-bulb-core');
        const halo = b.querySelector('.tree-bulb-halo');
        const dur = 0.55 + (idx % 4) * 0.18;
        lightTweens.push(window.gsap.to(core, {
          opacity: 0.2,
          duration: dur,
          delay: (idx * 0.13) % 1.1,
          repeat: -1,
          yoyo: true,
          ease: 'power1.inOut'
        }));
        lightTweens.push(window.gsap.to(halo, {
          opacity: 0.65,
          scale: 1.6,
          transformOrigin: '50% 50%',
          duration: dur,
          delay: (idx * 0.13) % 1.1,
          repeat: -1,
          yoyo: true,
          ease: 'power1.inOut'
        }));
      });
    }
  }

  function cycleLightMode() {
    currentLightModeIdx = (currentLightModeIdx + 1) % lightModes.length;
    const mode = lightModes[currentLightModeIdx];
    const labelEl = document.getElementById('lightModeLabel');
    if (labelEl) labelEl.textContent = mode.label;

    applyLightPattern(mode.key);

    if (hasGsap && !reducedMotion) {
      window.gsap.fromTo('#treeStar', { scale: 1 }, {
        scale: 1.24,
        rotation: 22,
        duration: 0.45,
        yoyo: true,
        repeat: 1,
        ease: 'power2.out'
      });
    }

    if (window.FestiveToast) {
      window.FestiveToast('Tree lights: ' + mode.label);
    }
  }

  const treeStar = document.getElementById('treeStar');
  const lightModeBtn = document.getElementById('lightModeBtn');
  const navLightsBtn = document.getElementById('navLightsBtn');

  if (treeStar) {
    treeStar.addEventListener('click', cycleLightMode);
    treeStar.addEventListener('keydown', function (ev) {
      if (ev.key === 'Enter' || ev.key === ' ') {
        ev.preventDefault();
        cycleLightMode();
      }
    });
  }
  if (lightModeBtn) lightModeBtn.addEventListener('click', cycleLightMode);
  if (navLightsBtn) navLightsBtn.addEventListener('click', cycleLightMode);

  // ========================================================================
  // 3. Safe ScrollTrigger Section Reveals (Never stuck invisible)
  // ========================================================================
  function initScrollReveals() {
    if (!hasGsap || !hasScrollTrigger || reducedMotion) return;

    window.gsap.utils.toArray('[data-reveal]').forEach(function (el) {
      window.gsap.from(el, {
        y: 30,
        opacity: 0,
        duration: 0.85,
        ease: 'power3.out',
        immediateRender: false,
        clearProps: 'transform,opacity',
        scrollTrigger: {
          trigger: el,
          start: 'top 88%',
          once: true
        }
      });
    });

    window.gsap.utils.toArray('[data-stagger-group]').forEach(function (group) {
      const items = group.querySelectorAll('[data-stagger-item]');
      if (!items.length) return;
      window.gsap.from(items, {
        y: 26,
        opacity: 0,
        duration: 0.78,
        stagger: 0.1,
        ease: 'power3.out',
        immediateRender: false,
        clearProps: 'transform,opacity',
        scrollTrigger: {
          trigger: group,
          start: 'top 88%',
          once: true
        }
      });
    });
  }

  // ========================================================================
  // 4. Interactive Gift Boxes (Smooth Lid Pop + 18-Particle Burst)
  // ========================================================================
  const giftSlots = Array.prototype.slice.call(document.querySelectorAll('[data-gift-card]'));
  const progressText = document.getElementById('giftProgressText');
  const resetGiftsBtn = document.getElementById('resetGiftsBtn');
  const allGiftsBanner = document.getElementById('allGiftsBanner');
  let openedCount = 0;

  function spawnGiftParticles(container) {
    if (!container || reducedMotion) return;
    container.innerHTML = '';
    const palette = ['#E61938', '#198F49', '#FFFFFF'];

    for (let i = 0; i < 18; i++) {
      const p = document.createElement('span');
      p.className = 'burst-particle';
      p.style.backgroundColor = palette[i % palette.length];
      const size = 6 + Math.random() * 6;
      p.style.width = size + 'px';
      p.style.height = size + 'px';
      container.appendChild(p);

      const angle = (Math.PI * 2 * i) / 18 + (Math.random() - 0.5) * 0.25;
      const dist = 58 + Math.random() * 68;

      if (hasGsap) {
        window.gsap.fromTo(p,
          { x: 0, y: 0, scale: 0.4, opacity: 1 },
          {
            x: Math.cos(angle) * dist,
            y: Math.sin(angle) * dist - 24,
            scale: 1,
            opacity: 0,
            duration: 0.85 + Math.random() * 0.25,
            ease: 'power3.out',
            onComplete: function () {
              p.remove();
            }
          }
        );
      } else {
        p.remove();
      }
    }
  }

  function updateGiftCounter() {
    if (progressText) {
      progressText.textContent = openedCount + ' of ' + giftSlots.length + ' Gifts Unwrapped';
    }
    if (resetGiftsBtn) {
      resetGiftsBtn.classList.toggle('d-none', openedCount === 0);
    }
    if (allGiftsBanner) {
      const allOpen = openedCount === giftSlots.length && giftSlots.length > 0;
      const wasHidden = allGiftsBanner.classList.contains('d-none');
      allGiftsBanner.classList.toggle('d-none', !allOpen);
      if (allOpen && wasHidden) {
        if (hasGsap && !reducedMotion) {
          window.gsap.fromTo(allGiftsBanner,
            { y: 20, opacity: 0, scale: 0.96 },
            { y: 0, opacity: 1, scale: 1, duration: 0.7, ease: 'power3.out' }
          );
        }
        if (window.SnowEngine) window.SnowEngine.burst();
        if (window.FestiveToast) window.FestiveToast('All 4 Christmas gifts unwrapped!');
      }
    }
  }

  function openGift(slot) {
    if (slot.classList.contains('is-opened')) return;

    const btn = slot.querySelector('.gift-box-btn');
    const lid = slot.querySelector('.gift-lid');
    const panel = slot.querySelector('.gift-message-panel');
    const particles = slot.querySelector('.gift-particles');

    slot.classList.add('is-opened');
    if (btn) btn.setAttribute('aria-expanded', 'true');
    if (panel) panel.setAttribute('aria-hidden', 'false');

    openedCount += 1;
    updateGiftCounter();

    if (window.ChristmasMusic) window.ChristmasMusic.playChime();
    spawnGiftParticles(particles);

    if (hasGsap && !reducedMotion) {
      if (lid) {
        window.gsap.to(lid, {
          y: -36,
          x: -8,
          rotation: -26,
          opacity: 0,
          duration: 0.45,
          ease: 'power3.out'
        });
      }
      if (panel) {
        window.gsap.fromTo(panel,
          { y: 20, opacity: 0, scale: 0.94 },
          { y: 0, opacity: 1, scale: 1, duration: 0.6, ease: 'back.out(1.4)' }
        );
      }
    } else {
      if (lid) lid.style.opacity = '0';
      if (panel) {
        panel.style.opacity = '1';
        panel.style.transform = 'none';
      }
    }
  }

  function resetAllGifts() {
    openedCount = 0;
    giftSlots.forEach(function (slot) {
      slot.classList.remove('is-opened');
      const btn = slot.querySelector('.gift-box-btn');
      const lid = slot.querySelector('.gift-lid');
      const panel = slot.querySelector('.gift-message-panel');

      if (btn) btn.setAttribute('aria-expanded', 'false');
      if (panel) {
        panel.setAttribute('aria-hidden', 'true');
        panel.style.opacity = '';
        panel.style.transform = '';
      }
      if (hasGsap && lid) {
        window.gsap.set(lid, { clearProps: 'all' });
      }
    });
    updateGiftCounter();
  }

  giftSlots.forEach(function (slot) {
    const btn = slot.querySelector('.gift-box-btn');
    if (!btn) return;
    btn.addEventListener('click', function () {
      openGift(slot);
    });
  });

  if (resetGiftsBtn) {
    resetGiftsBtn.addEventListener('click', resetAllGifts);
  }

  // ========================================================================
  // 5. Gallery Bootstrap Lightbox Modal with Prev/Next Navigation
  // ========================================================================
  const galleryButtons = Array.prototype.slice.call(document.querySelectorAll('[data-gallery-index]'));
  const modalEl = document.getElementById('galleryModal');
  const modalTitle = document.getElementById('galleryModalTitle');
  const modalCounter = document.getElementById('galleryModalCounter');
  const modalImg = document.getElementById('galleryModalImg');
  const modalCaption = document.getElementById('galleryModalCaption');
  const closeBtn = document.getElementById('galleryCloseBtn');
  const prevBtn = document.getElementById('galleryPrevBtn');
  const nextBtn = document.getElementById('galleryNextBtn');
  let activeGalleryIndex = 0;
  let bsModal = null;

  function showGalleryItem(idx) {
    if (!galleryButtons.length) return;
    activeGalleryIndex = (idx + galleryButtons.length) % galleryButtons.length;
    const item = galleryButtons[activeGalleryIndex];
    const src = item.getAttribute('data-gallery-src') || '';
    const fallback = item.getAttribute('data-gallery-fallback') || '';
    const title = item.getAttribute('data-gallery-title') || '';
    const caption = item.getAttribute('data-gallery-caption') || '';

    if (modalTitle) modalTitle.textContent = title;
    if (modalCounter) modalCounter.textContent = (activeGalleryIndex + 1) + ' / ' + galleryButtons.length;
    if (modalCaption) modalCaption.textContent = caption;
    if (modalImg) {
      modalImg.onerror = function () {
        modalImg.onerror = null;
        if (fallback) modalImg.src = fallback;
      };
      modalImg.src = src;
      modalImg.alt = title;
    }
  }

  if (modalEl && galleryButtons.length) {
    // Guarantee modal stays directly on <body> above Bootstrap backdrop
    if (modalEl.parentElement !== document.body) {
      document.body.appendChild(modalEl);
    }

    galleryButtons.forEach(function (btn, idx) {
      btn.addEventListener('click', function () {
        showGalleryItem(idx);
        if (typeof window.bootstrap !== 'undefined') {
          if (!bsModal) bsModal = window.bootstrap.Modal.getOrCreateInstance(modalEl);
          bsModal.show();
        }
      });
    });

    if (closeBtn) {
      closeBtn.addEventListener('click', function () {
        if (bsModal) bsModal.hide();
      });
    }
    if (prevBtn) prevBtn.addEventListener('click', function () { showGalleryItem(activeGalleryIndex - 1); });
    if (nextBtn) nextBtn.addEventListener('click', function () { showGalleryItem(activeGalleryIndex + 1); });

    modalEl.addEventListener('keydown', function (ev) {
      if (ev.key === 'ArrowLeft') showGalleryItem(activeGalleryIndex - 1);
      if (ev.key === 'ArrowRight') showGalleryItem(activeGalleryIndex + 1);
      if (ev.key === 'Escape' && bsModal) bsModal.hide();
    });

    // Touch swipe support on mobile lightbox image
    let touchStartX = 0;
    if (modalImg) {
      modalImg.addEventListener('touchstart', function (ev) {
        if (ev.changedTouches && ev.changedTouches[0]) {
          touchStartX = ev.changedTouches[0].clientX;
        }
      }, { passive: true });
      modalImg.addEventListener('touchend', function (ev) {
        if (!ev.changedTouches || !ev.changedTouches[0]) return;
        const dx = ev.changedTouches[0].clientX - touchStartX;
        if (Math.abs(dx) > 42) {
          showGalleryItem(dx > 0 ? activeGalleryIndex - 1 : activeGalleryIndex + 1);
        }
      }, { passive: true });
    }
  }

  // ========================================================================
  // 6. Share Greeting Link & Collapse Mobile Navbar on Anchor Tap
  // ========================================================================
  const shareBtn = document.getElementById('shareGreetingBtn');
  if (shareBtn) {
    shareBtn.addEventListener('click', async function () {
      const title = shareBtn.getAttribute('data-share-title') || document.title;
      const text = shareBtn.getAttribute('data-share-text') || '';
      const url = window.location.href;

      if (navigator.share) {
        try {
          await navigator.share({ title: title, text: text, url: url });
          return;
        } catch (_) {
          // User cancelled or fallback to clipboard
        }
      }

      if (navigator.clipboard && navigator.clipboard.writeText) {
        try {
          await navigator.clipboard.writeText(url);
          if (window.FestiveToast) window.FestiveToast('Greeting link copied to clipboard!');
          return;
        } catch (_) {}
      }

      if (window.FestiveToast) window.FestiveToast('Share this link: ' + url);
    });
  }

  const navMenu = document.getElementById('festiveNavMenu');
  if (navMenu) {
    navMenu.querySelectorAll('a.nav-link').forEach(function (link) {
      link.addEventListener('click', function () {
        if (navMenu.classList.contains('show') && typeof window.bootstrap !== 'undefined') {
          const instance = window.bootstrap.Collapse.getInstance(navMenu);
          if (instance) instance.hide();
        }
      });
    });
  }

  // Boot animations cleanly
  initHeroAnimations();
  applyLightPattern(lightModes[currentLightModeIdx].key);
  initScrollReveals();
})();
