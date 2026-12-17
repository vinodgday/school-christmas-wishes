/* ==========================================================================
   Christmas Music Engine (Autoplay-Compliant + Smooth Fade-In / Fade-Out)
   ========================================================================== */
(function () {
  'use strict';

  const audioEl = document.getElementById('bgMusic');
  const toggleBtn = document.getElementById('musicToggleBtn');
  const statusText = document.getElementById('musicStatusText');
  const heroBtn = document.getElementById('heroStartMagicBtn');

  if (!audioEl || !toggleBtn) return;

  const iconPlay = toggleBtn.querySelector('.icon-play');
  const iconPause = toggleBtn.querySelector('.icon-pause');

  let isPlaying = false;
  let userPaused = false;
  let firstGestureConsumed = false;
  let fadeTimer = null;
  let chimeCtx = null;

  const TARGET_VOLUME = 0.55;

  function updateUI(playing) {
    isPlaying = playing;
    toggleBtn.classList.toggle('is-playing', playing);
    toggleBtn.setAttribute('aria-pressed', playing ? 'true' : 'false');
    toggleBtn.setAttribute('aria-label', playing ? 'Pause Christmas carol music' : 'Play Christmas carol music');

    if (iconPlay && iconPause) {
      iconPlay.classList.toggle('d-none', playing);
      iconPause.classList.toggle('d-none', !playing);
    }
    if (statusText) {
      statusText.textContent = playing ? 'Playing' : 'Play Carol';
    }
  }

  function fadeVolume(target, durationMs, onDone) {
    if (fadeTimer) {
      window.clearInterval(fadeTimer);
      fadeTimer = null;
    }
    const startVol = audioEl.volume;
    const steps = Math.max(8, Math.round(durationMs / 35));
    let step = 0;

    fadeTimer = window.setInterval(function () {
      step += 1;
      const t = Math.min(1, step / steps);
      // Smooth sine ease
      const eased = 0.5 - 0.5 * Math.cos(Math.PI * t);
      audioEl.volume = Math.max(0, Math.min(1, startVol + (target - startVol) * eased));

      if (step >= steps) {
        window.clearInterval(fadeTimer);
        fadeTimer = null;
        if (typeof onDone === 'function') onDone();
      }
    }, 35);
  }

  function startMusic(announce) {
    if (isPlaying) return Promise.resolve(true);

    audioEl.volume = 0.01;
    const playPromise = audioEl.play();
    if (playPromise && typeof playPromise.then === 'function') {
      return playPromise
        .then(function () {
          userPaused = false;
          firstGestureConsumed = true;
          updateUI(true);
          fadeVolume(TARGET_VOLUME, 1400);
          if (announce && window.FestiveToast) {
            window.FestiveToast('Christmas carol playing');
          }
          return true;
        })
        .catch(function () {
          updateUI(false);
          return false;
        });
    }
    return Promise.resolve(false);
  }

  function pauseMusic(announce) {
    userPaused = true;
    updateUI(false);
    fadeVolume(0.01, 420, function () {
      audioEl.pause();
      if (announce && window.FestiveToast) {
        window.FestiveToast('Music paused');
      }
    });
  }

  toggleBtn.addEventListener('click', function () {
    firstGestureConsumed = true;
    if (isPlaying) {
      pauseMusic(true);
    } else {
      startMusic(true);
    }
  });

  if (heroBtn) {
    heroBtn.addEventListener('click', function () {
      firstGestureConsumed = true;
      if (!isPlaying) {
        startMusic(true);
      }
      const greeting = document.getElementById('greetingSection');
      if (greeting) {
        greeting.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  }

  // Start smoothly on the visitor's first page interaction (strictly post-gesture)
  function onFirstVisitorGesture(event) {
    if (firstGestureConsumed || userPaused || isPlaying) return;
    if (event.target && event.target.closest && event.target.closest('#musicToggleBtn')) return;
    firstGestureConsumed = true;
    startMusic(false);
  }

  document.addEventListener('pointerdown', onFirstVisitorGesture, { once: true, passive: true });
  document.addEventListener('keydown', onFirstVisitorGesture, { once: true });

  // Gentle festive bell chime when opening a gift (only if audio is active)
  function playGiftChime() {
    if (!isPlaying) return;
    try {
      const AudioCtx = window.AudioContext || window.webkitAudioContext;
      if (!AudioCtx) return;
      if (!chimeCtx) chimeCtx = new AudioCtx();
      if (chimeCtx.state === 'suspended') chimeCtx.resume();

      const now = chimeCtx.currentTime;
      const notes = [783.99, 987.77, 1174.66]; // G5 - B5 - D6 sparkle triad
      notes.forEach(function (freq, idx) {
        const osc = chimeCtx.createOscillator();
        const gain = chimeCtx.createGain();
        osc.type = 'sine';
        osc.frequency.setValueAtTime(freq, now + idx * 0.065);

        gain.gain.setValueAtTime(0.0001, now + idx * 0.065);
        gain.gain.exponentialRampToValueAtTime(0.08, now + idx * 0.065 + 0.015);
        gain.gain.exponentialRampToValueAtTime(0.0001, now + idx * 0.065 + 0.45);

        osc.connect(gain);
        gain.connect(chimeCtx.destination);
        osc.start(now + idx * 0.065);
        osc.stop(now + idx * 0.065 + 0.48);
      });
    } catch (_) {
      // Silently ignore if Web Audio is unavailable
    }
  }

  window.ChristmasMusic = {
    start: startMusic,
    pause: pauseMusic,
    playChime: playGiftChime
  };
})();
