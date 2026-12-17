<section id="giftsSection" class="gifts-section py-5">
    <div class="container py-lg-4">
        <div class="text-center mb-4 mb-lg-5" data-reveal="up">
            <span class="festive-badge festive-badge-red mb-2 d-inline-block">Interactive Surprise</span>
            <h2 class="section-title mb-2">Unwrap Your Christmas Surprises</h2>
            <p class="section-subtitle mx-auto mb-3">
                Tap each festive gift box to pop open the ribbon and reveal a special holiday blessing for our school community.
            </p>

            <div class="d-inline-flex flex-wrap align-items-center justify-content-center gap-2">
                <span id="giftProgressPill" class="gift-progress-pill" aria-live="polite">
                    <span class="progress-star" aria-hidden="true">&#10022;</span>
                    <span id="giftProgressText">0 of <?= count($school['gifts']) ?> Gifts Unwrapped</span>
                </span>
                <button type="button" id="resetGiftsBtn" class="btn btn-festive-outline btn-sm d-none">
                    Wrap All Again
                </button>
            </div>
        </div>

        <div class="row g-4 justify-content-center" data-stagger-group>
            <?php foreach ($school['gifts'] as $index => $gift): ?>
                <div class="col-12 col-sm-6 col-lg-3" data-stagger-item>
                    <div class="gift-slot gift-theme-<?= e($gift['theme']) ?> h-100" data-gift-card data-gift-id="<?= e($gift['id']) ?>">
                        <!-- Particle burst stage -->
                        <div class="gift-particles" aria-hidden="true"></div>

                        <!-- Revealed Message Card (slides smoothly out on open) -->
                        <div
                            id="gift-reveal-<?= e($gift['id']) ?>"
                            class="gift-message-panel"
                            aria-hidden="true"
                        >
                            <span class="gift-reveal-badge"><?= e($gift['badge']) ?></span>
                            <h3 class="gift-reveal-title"><?= e($gift['title']) ?></h3>
                            <p class="gift-reveal-text"><?= e($gift['message']) ?></p>
                            <span class="gift-reveal-tag"><?= e($gift['blessing']) ?></span>
                        </div>

                        <!-- Interactive Gift Box Button -->
                        <button
                            type="button"
                            class="gift-box-btn"
                            aria-expanded="false"
                            aria-controls="gift-reveal-<?= e($gift['id']) ?>"
                            aria-label="Open gift box <?= $index + 1 ?>: <?= e($gift['recipient']) ?>"
                        >
                            <span class="gift-stage-visual" aria-hidden="true">
                                <!-- Lid + Satin Bow -->
                                <span class="gift-lid">
                                    <span class="gift-bow">
                                        <span class="bow-loop bow-left"></span>
                                        <span class="bow-loop bow-right"></span>
                                        <span class="bow-knot"></span>
                                    </span>
                                    <span class="gift-lid-band"></span>
                                </span>
                                <!-- Box Base -->
                                <span class="gift-body">
                                    <span class="gift-ribbon-v"></span>
                                    <span class="gift-ribbon-h"></span>
                                    <span class="gift-recipient-tag"><?= e($gift['recipient']) ?></span>
                                </span>
                            </span>

                            <span class="gift-tap-label">
                                <span class="tap-closed-text">Tap to Unwrap</span>
                                <span class="tap-opened-text">Unwrapped &#10003;</span>
                            </span>
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Celebration Banner (revealed when all 4 gifts are opened) -->
        <div id="allGiftsBanner" class="all-gifts-banner mt-4 mt-lg-5 text-center d-none" role="status" aria-live="polite">
            <div class="banner-star mb-2" aria-hidden="true">&#10022; &#10022; &#10022;</div>
            <h3 class="banner-title mb-2">Every Christmas Blessing Unwrapped!</h3>
            <p class="banner-text mb-0">
                May peace, wonder, love, and hope shine over <?= e($school['name']) ?> all through <?= e((string) $school['newYear']) ?>.
            </p>
        </div>
    </div>
</section>
