<section id="gallerySection" class="gallery-section py-5">
    <div class="container py-lg-4">
        <div class="text-center mb-4 mb-lg-5" data-reveal="up">
            <span class="festive-badge festive-badge-white mb-2 d-inline-block">Cherished Snapshots</span>
            <h2 class="section-title mb-2">Festive Campus &amp; School Memories</h2>
            <p class="section-subtitle mx-auto mb-0">
                Glimpses of togetherness, smiles, and our <?= e($school['name']) ?> campus — tap any photograph for a closer look.
            </p>
        </div>

        <div class="row g-3 g-md-4" data-stagger-group>
            <?php foreach ($school['gallery'] as $gIdx => $photo):
                $colClass = !empty($photo['featured']) ? 'col-12 col-lg-8' : 'col-12 col-sm-6 col-lg-4';
                $frameClass = !empty($photo['featured']) ? 'gallery-card-featured' : '';
            ?>
                <div class="<?= $colClass ?>" data-stagger-item>
                    <button
                        type="button"
                        class="gallery-card <?= $frameClass ?> w-100 text-start"
                        data-gallery-index="<?= $gIdx ?>"
                        data-gallery-src="<?= e(asset($photo['src'])) ?>"
                        data-gallery-fallback="<?= e($photo['fallback']) ?>"
                        data-gallery-title="<?= e($photo['title']) ?>"
                        data-gallery-caption="<?= e($photo['caption']) ?>"
                        aria-label="View photograph: <?= e($photo['title']) ?>"
                    >
                        <div class="gallery-media-wrap">
                            <img
                                src="<?= e(asset($photo['src'])) ?>"
                                alt="<?= e($photo['title']) ?>"
                                class="gallery-img"
                                loading="lazy"
                                decoding="async"
                                onerror="this.onerror=null;this.src='<?= e($photo['fallback']) ?>';"
                            >
                            <div class="gallery-zoom-pill" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                    <circle cx="11" cy="11" r="7"/>
                                    <path d="M21 21l-4.35-4.35M11 8v6M8 11h6"/>
                                </svg>
                            </div>
                        </div>
                        <div class="gallery-caption-bar">
                            <h3 class="gallery-card-title mb-1"><?= e($photo['title']) ?></h3>
                            <p class="gallery-card-text mb-0"><?= e($photo['caption']) ?></p>
                        </div>
                    </button>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
