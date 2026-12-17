<section id="wishesSection" class="wishes-finale position-relative overflow-hidden py-5">
    <div class="container position-relative z-2 py-4 py-lg-5 text-center" data-reveal="up">
        <span class="festive-badge festive-badge-green mb-3 d-inline-block">
            <?= e($school['finalWishes']['eyebrow']) ?>
        </span>

        <h2 class="finale-heading mx-auto mb-3">
            <?= e($school['finalWishes']['heading']) ?>
        </h2>

        <p class="finale-message mx-auto mb-4">
            <?= e($school['finalWishes']['message']) ?>
        </p>

        <div class="d-flex flex-column flex-sm-row justify-content-center align-items-stretch align-items-sm-center gap-3 mb-5 pb-4">
            <button
                type="button"
                id="shareGreetingBtn"
                class="btn btn-christmas-red btn-lg px-4 py-3"
                data-share-title="<?= e($school['finalWishes']['shareTitle']) ?>"
                data-share-text="<?= e($school['finalWishes']['shareText']) ?>"
            >
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" class="me-2" aria-hidden="true">
                    <circle cx="18" cy="5" r="3"/>
                    <circle cx="6" cy="12" r="3"/>
                    <circle cx="18" cy="19" r="3"/>
                    <line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/>
                    <line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/>
                </svg>
                <span>Share Christmas Wishes</span>
            </button>

            <a href="#heroStage" class="btn btn-festive-outline btn-lg px-4 py-3">
                <span>Back to the Tree &#8593;</span>
            </a>
        </div>
    </div>

    <!-- Atmospheric Snow-Dusted Christmas Green Pine Silhouettes -->
    <div class="pine-horizon" aria-hidden="true">
        <svg viewBox="0 0 1200 130" preserveAspectRatio="none" class="pine-horizon-svg">
            <path d="M0,130 L0,96 L32,48 L64,96 L96,60 L132,102 L170,38 L210,98 L250,64 L292,104 L334,42 L378,100 L422,56 L464,102 L512,34 L560,98 L606,58 L648,100 L692,40 L738,98 L784,62 L826,102 L872,36 L918,100 L964,58 L1008,102 L1054,44 L1098,100 L1144,54 L1200,104 L1200,130 Z" fill="#073B1C"/>
            <path d="M0,130 L0,108 L48,74 L94,110 L144,72 L192,110 L248,68 L302,112 L354,76 L406,112 L462,64 L516,110 L570,74 L624,112 L682,66 L736,110 L792,76 L844,110 L902,68 L956,112 L1012,72 L1068,110 L1124,68 L1200,112 L1200,130 Z" fill="#0F6B35" opacity="0.82"/>
            <path d="M0,130 Q300,112 600,122 Q900,112 1200,124 L1200,130 Z" fill="#FFFFFF" opacity="0.22"/>
        </svg>
    </div>
</section>
