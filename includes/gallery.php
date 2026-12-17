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

    <!-- Bootstrap 5 Accessible Photo Lightbox Modal -->
    <div class="modal fade" id="galleryModal" tabindex="-1" aria-labelledby="galleryModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content festive-modal-content">
                <div class="modal-header festive-modal-header">
                    <h3 class="modal-title h5 mb-0" id="galleryModalTitle">School Memory</h3>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close photograph"></button>
                </div>
                <div class="modal-body p-0 position-relative bg-black text-center">
                    <img id="galleryModalImg" src="" alt="" class="img-fluid gallery-modal-img">
                </div>
                <div class="modal-footer festive-modal-footer justify-content-between align-items-center gap-2">
                    <p id="galleryModalCaption" class="small mb-0 text-start flex-grow-1"></p>
                    <div class="d-flex gap-2 flex-shrink-0">
                        <button type="button" id="galleryPrevBtn" class="btn btn-festive-outline btn-sm" aria-label="Previous photograph">
                            &#8592; Prev
                        </button>
                        <button type="button" id="galleryNextBtn" class="btn btn-festive-outline btn-sm" aria-label="Next photograph">
                            Next &#8594;
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
