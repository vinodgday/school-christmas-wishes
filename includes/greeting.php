<section id="greetingSection" class="greeting-section py-5">
    <div class="container py-lg-4">
        <!-- Heirloom School Christmas Greeting Card -->
        <div class="heirloom-card mx-auto mb-5" data-reveal="up">
            <!-- Festive Holly Corners (Christmas Green Leaves + Christmas Red Berries) -->
            <svg class="holly-corner holly-tl" viewBox="0 0 64 64" width="52" height="52" aria-hidden="true">
                <path d="M12,48 C8,30 22,18 36,24 C28,36 24,44 12,48 Z" fill="#0F6B35" stroke="#FFFFFF" stroke-width="1"/>
                <path d="M48,12 C30,8 18,22 24,36 C36,28 44,24 48,12 Z" fill="#198F49" stroke="#FFFFFF" stroke-width="1"/>
                <circle cx="20" cy="24" r="4.5" fill="#C8102E"/>
                <circle cx="27" cy="18" r="4" fill="#E61938"/>
                <circle cx="17" cy="17" r="3.5" fill="#C8102E"/>
            </svg>
            <svg class="holly-corner holly-tr" viewBox="0 0 64 64" width="52" height="52" aria-hidden="true">
                <path d="M12,48 C8,30 22,18 36,24 C28,36 24,44 12,48 Z" fill="#0F6B35" stroke="#FFFFFF" stroke-width="1"/>
                <path d="M48,12 C30,8 18,22 24,36 C36,28 44,24 48,12 Z" fill="#198F49" stroke="#FFFFFF" stroke-width="1"/>
                <circle cx="20" cy="24" r="4.5" fill="#C8102E"/>
                <circle cx="27" cy="18" r="4" fill="#E61938"/>
                <circle cx="17" cy="17" r="3.5" fill="#C8102E"/>
            </svg>
            <svg class="holly-corner holly-bl" viewBox="0 0 64 64" width="52" height="52" aria-hidden="true">
                <path d="M12,48 C8,30 22,18 36,24 C28,36 24,44 12,48 Z" fill="#0F6B35" stroke="#FFFFFF" stroke-width="1"/>
                <path d="M48,12 C30,8 18,22 24,36 C36,28 44,24 48,12 Z" fill="#198F49" stroke="#FFFFFF" stroke-width="1"/>
                <circle cx="20" cy="24" r="4.5" fill="#C8102E"/>
                <circle cx="27" cy="18" r="4" fill="#E61938"/>
                <circle cx="17" cy="17" r="3.5" fill="#C8102E"/>
            </svg>
            <svg class="holly-corner holly-br" viewBox="0 0 64 64" width="52" height="52" aria-hidden="true">
                <path d="M12,48 C8,30 22,18 36,24 C28,36 24,44 12,48 Z" fill="#0F6B35" stroke="#FFFFFF" stroke-width="1"/>
                <path d="M48,12 C30,8 18,22 24,36 C36,28 44,24 48,12 Z" fill="#198F49" stroke="#FFFFFF" stroke-width="1"/>
                <circle cx="20" cy="24" r="4.5" fill="#C8102E"/>
                <circle cx="27" cy="18" r="4" fill="#E61938"/>
                <circle cx="17" cy="17" r="3.5" fill="#C8102E"/>
            </svg>

            <div class="heirloom-inner text-center">
                <div class="crest-medallion mx-auto mb-3">
                    <img
                        src="<?= e(asset($school['logo'])) ?>"
                        alt="<?= e($school['name']) ?> Crest"
                        width="64"
                        height="64"
                        loading="lazy"
                        onerror="this.onerror=null;this.src='<?= e(asset($school['logoFallback'])) ?>';"
                    >
                </div>

                <span class="festive-badge festive-badge-green mb-3 d-inline-block">
                    <?= e($school['greetingCard']['badge']) ?>
                </span>

                <h2 class="section-title mb-3">
                    To Our Entire <?= e($school['name']) ?> Family
                </h2>

                <div class="title-divider mx-auto mb-4" aria-hidden="true">
                    <span></span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="#FFFFFF">
                        <polygon points="12,1 14.8,8.8 23,12 14.8,15.2 12,23 9.2,15.2 1,12 9.2,8.8"/>
                    </svg>
                    <span></span>
                </div>

                <blockquote class="greeting-quote mx-auto mb-4">
                    “<?= e($school['greetingCard']['message']) ?>”
                </blockquote>

                <p class="greeting-signoff mb-0">
                    <?= e($school['greetingCard']['signOff']) ?>
                </p>
            </div>
        </div>

        <!-- 4 Community Dedication Cards -->
        <div class="row g-3 g-md-4 justify-content-center" data-stagger-group>
            <?php foreach ($school['community'] as $member): ?>
                <div class="col-12 col-sm-6 col-lg-3" data-stagger-item>
                    <article class="community-card community-accent-<?= e($member['accent']) ?> h-100">
                        <div class="community-icon-box mb-3" aria-hidden="true">
                            <?php if ($member['icon'] === 'star'): ?>
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l7.1-1.01L12 2z"/>
                                </svg>
                            <?php elseif ($member['icon'] === 'sparkle'): ?>
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 1L14.5 9.5L23 12L14.5 14.5L12 23L9.5 14.5L1 12L9.5 9.5Z"/>
                                </svg>
                            <?php elseif ($member['icon'] === 'heart'): ?>
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                                </svg>
                            <?php else: ?>
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2L6 10h3l-4 7h6v5h2v-5h6l-4-7h3z"/>
                                </svg>
                            <?php endif; ?>
                        </div>
                        <h3 class="community-title mb-2"><?= e($member['role']) ?></h3>
                        <p class="community-text mb-0"><?= e($member['wish']) ?></p>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
