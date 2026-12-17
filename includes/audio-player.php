<!-- Christmas Background Music (starts ONLY after visitor interaction) -->
<audio id="bgMusic" loop preload="metadata">
    <source src="<?= e(asset($school['music']['src'])) ?>" type="audio/mpeg">
</audio>

<!-- Floating Persistent Play/Pause Music Controller -->
<div class="music-dock" role="region" aria-label="Christmas music player">
    <button
        type="button"
        id="musicToggleBtn"
        class="music-pill-btn"
        aria-pressed="false"
        aria-label="Play Christmas carol music"
    >
        <span class="music-icon-circle" aria-hidden="true">
            <svg class="icon-play" width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                <polygon points="7,4 20,12 7,20"/>
            </svg>
            <svg class="icon-pause d-none" width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                <rect x="6" y="4" width="4" height="16" rx="1"/>
                <rect x="14" y="4" width="4" height="16" rx="1"/>
            </svg>
        </span>

        <span class="music-eq" aria-hidden="true">
            <span></span><span></span><span></span><span></span>
        </span>

        <span class="music-label-wrap text-start">
            <span id="musicStatusText" class="music-status-text d-block">Play Carol</span>
            <span class="music-track-name d-none d-sm-block"><?= e($school['music']['title']) ?></span>
        </span>
    </button>
</div>

<!-- Accessible Live Toast Feedback -->
<div id="festiveToast" class="festive-toast" role="status" aria-live="polite" aria-atomic="true"></div>
