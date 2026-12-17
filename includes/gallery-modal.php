<!-- Bootstrap 5 Accessible Photo Lightbox Modal (Direct child of <body> above backdrop) -->
<div class="modal fade" id="galleryModal" tabindex="-1" aria-labelledby="galleryModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content festive-modal-content">
            <div class="modal-header festive-modal-header align-items-center gap-3">
                <div class="d-flex align-items-center gap-2 min-w-0">
                    <h3 class="modal-title h5 mb-0 text-truncate" id="galleryModalTitle">School Memory</h3>
                    <span id="galleryModalCounter" class="modal-counter-pill flex-shrink-0">1 / 5</span>
                </div>
                <button
                    type="button"
                    id="galleryCloseBtn"
                    class="festive-modal-close ms-auto flex-shrink-0"
                    data-bs-dismiss="modal"
                    aria-label="Close photograph"
                >
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true">
                        <line x1="18" y1="6" x2="6" y2="18"/>
                        <line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            </div>
            <div class="modal-body p-0 position-relative bg-black text-center">
                <img id="galleryModalImg" src="" alt="" class="img-fluid gallery-modal-img">
            </div>
            <div class="modal-footer festive-modal-footer justify-content-between align-items-center gap-3">
                <p id="galleryModalCaption" class="small mb-0 text-start flex-grow-1"></p>
                <div class="d-flex gap-2 flex-shrink-0">
                    <button type="button" id="galleryPrevBtn" class="btn btn-festive-outline btn-sm modal-nav-btn" aria-label="Previous photograph">
                        &#8592; Prev
                    </button>
                    <button type="button" id="galleryNextBtn" class="btn btn-festive-outline btn-sm modal-nav-btn" aria-label="Next photograph">
                        Next &#8594;
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
