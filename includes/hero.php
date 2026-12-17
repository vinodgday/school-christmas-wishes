<section id="heroStage" class="hero-section position-relative d-flex align-items-center">
    <div class="hero-radial-backdrop" aria-hidden="true"></div>

    <div class="container position-relative z-2 py-4 py-lg-5">
        <div class="row align-items-center gy-4 gy-lg-5">
            <!-- Bespoke Animated Christmas Tree Showcase -->
            <div class="col-12 col-lg-6 order-1 order-lg-2 text-center">
                <div class="tree-stage mx-auto">
                    <div class="tree-glow-ring" aria-hidden="true"></div>

                    <svg
                        id="christmasTreeSvg"
                        class="christmas-tree-svg"
                        viewBox="0 0 420 510"
                        role="img"
                        aria-labelledby="treeTitle treeDesc"
                    >
                        <title id="treeTitle">Animated Christmas Tree for <?= e($school['name']) ?></title>
                        <desc id="treeDesc">A lush layered Christmas Green tree with a glowing White Bethlehem star, White snow garlands, Christmas Red and White ornaments, twinkling lights, and wrapped gifts at the base.</desc>

                        <defs>
                            <radialGradient id="starGlowGrad" cx="50%" cy="50%" r="50%">
                                <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.95"/>
                                <stop offset="45%" stop-color="#FFFFFF" stop-opacity="0.35"/>
                                <stop offset="100%" stop-color="#FFFFFF" stop-opacity="0"/>
                            </radialGradient>
                            <linearGradient id="treeTierLight" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" stop-color="#198F49"/>
                                <stop offset="60%" stop-color="#0F6B35"/>
                                <stop offset="100%" stop-color="#073B1C"/>
                            </linearGradient>
                            <linearGradient id="treeTierDeep" x1="0%" y1="0%" x2="0%" y2="100%">
                                <stop offset="0%" stop-color="#0F6B35"/>
                                <stop offset="100%" stop-color="#073B1C"/>
                            </linearGradient>
                            <linearGradient id="redOrnamentGrad" x1="30%" y1="25%" x2="80%" y2="85%">
                                <stop offset="0%" stop-color="#E61938"/>
                                <stop offset="55%" stop-color="#C8102E"/>
                                <stop offset="100%" stop-color="#8B0015"/>
                            </linearGradient>
                        </defs>

                        <!-- Snow Ground Cushion -->
                        <ellipse cx="210" cy="468" rx="158" ry="22" fill="#FFFFFF" opacity="0.14"/>
                        <ellipse cx="210" cy="464" rx="126" ry="13" fill="#FFFFFF" opacity="0.2"/>

                        <!-- Sleek Black & Christmas Red Planter Stand (Zero Brown) -->
                        <g class="tree-base">
                            <rect x="184" y="408" width="52" height="30" rx="4" fill="#111111" stroke="#FFFFFF" stroke-opacity="0.3" stroke-width="1.5"/>
                            <path d="M168,426 L252,426 L242,462 L178,462 Z" fill="#C8102E" stroke="#FFFFFF" stroke-width="2"/>
                            <rect x="164" y="421" width="92" height="10" rx="5" fill="#000000" stroke="#FFFFFF" stroke-width="1.5"/>
                            <path d="M204,431 L216,431 L216,462 L204,462 Z" fill="#FFFFFF"/>
                            <path d="M174,444 L246,444" stroke="#FFFFFF" stroke-width="2.5"/>
                        </g>

                        <!-- 5 Lush Evergreen Tiers with Snow-Dusted Highlights -->
                        <g class="tree-boughs">
                            <!-- Tier 5 (Bottom) -->
                            <g class="tree-tier" data-tier="5">
                                <path d="M210,274 L60,418 Q135,436 210,420 Q285,436 360,418 Z" fill="url(#treeTierDeep)" stroke="#FFFFFF" stroke-opacity="0.28" stroke-width="1.4"/>
                                <path d="M62,417 Q108,424 148,412 Q180,421 210,416 Q244,422 278,412 Q318,423 358,417" fill="none" stroke="#FFFFFF" stroke-width="3.2" stroke-linecap="round" opacity="0.88"/>
                            </g>

                            <!-- Tier 4 -->
                            <g class="tree-tier" data-tier="4">
                                <path d="M210,218 L84,350 Q148,366 210,352 Q272,366 336,350 Z" fill="url(#treeTierLight)" stroke="#FFFFFF" stroke-opacity="0.28" stroke-width="1.4"/>
                                <path d="M86,349 Q124,356 160,344 Q186,352 210,348 Q238,354 266,345 Q300,355 334,349" fill="none" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round" opacity="0.88"/>
                            </g>

                            <!-- Tier 3 -->
                            <g class="tree-tier" data-tier="3">
                                <path d="M210,164 L108,284 Q160,298 210,286 Q260,298 312,284 Z" fill="url(#treeTierDeep)" stroke="#FFFFFF" stroke-opacity="0.3" stroke-width="1.4"/>
                                <path d="M110,283 Q144,290 174,280 Q192,286 210,282 Q232,288 256,280 Q284,289 310,283" fill="none" stroke="#FFFFFF" stroke-width="2.8" stroke-linecap="round" opacity="0.9"/>
                            </g>

                            <!-- Tier 2 -->
                            <g class="tree-tier" data-tier="2">
                                <path d="M210,114 L132,218 Q170,230 210,220 Q250,230 288,218 Z" fill="url(#treeTierLight)" stroke="#FFFFFF" stroke-opacity="0.3" stroke-width="1.4"/>
                                <path d="M134,217 Q162,223 186,214 Q210,221 236,214 Q262,222 286,217" fill="none" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round" opacity="0.9"/>
                            </g>

                            <!-- Tier 1 (Top Crown) -->
                            <g class="tree-tier" data-tier="1">
                                <path d="M210,66 L156,154 Q183,164 210,156 Q237,164 264,154 Z" fill="url(#treeTierLight)" stroke="#FFFFFF" stroke-opacity="0.35" stroke-width="1.4"/>
                                <path d="M158,153 Q184,160 210,153 Q236,160 262,153" fill="none" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round" opacity="0.94"/>
                            </g>
                        </g>

                        <!-- Draped White Festive Garlands -->
                        <g class="tree-garlands" fill="none" stroke="#FFFFFF" stroke-linecap="round" stroke-dasharray="1 10" stroke-width="4" opacity="0.86">
                            <path d="M168,142 Q210,170 254,138"/>
                            <path d="M142,205 Q210,242 282,198"/>
                            <path d="M118,270 Q210,316 306,262"/>
                            <path d="M92,336 Q210,390 330,328"/>
                        </g>

                        <!-- Glossy Red & White Bauble Ornaments -->
                        <g class="tree-ornaments">
                            <?php
                            $ornaments = [
                                ['cx' => 194, 'cy' => 136, 'r' => 7.5, 'type' => 'red'],
                                ['cx' => 232, 'cy' => 144, 'r' => 6.5, 'type' => 'white'],
                                ['cx' => 172, 'cy' => 198, 'r' => 8.5, 'type' => 'white'],
                                ['cx' => 214, 'cy' => 192, 'r' => 9,   'type' => 'red'],
                                ['cx' => 252, 'cy' => 204, 'r' => 7.5, 'type' => 'red'],
                                ['cx' => 148, 'cy' => 262, 'r' => 9.5, 'type' => 'red'],
                                ['cx' => 194, 'cy' => 256, 'r' => 8,   'type' => 'white'],
                                ['cx' => 242, 'cy' => 268, 'r' => 9.5, 'type' => 'red'],
                                ['cx' => 278, 'cy' => 258, 'r' => 7.5, 'type' => 'white'],
                                ['cx' => 122, 'cy' => 330, 'r' => 10,  'type' => 'white'],
                                ['cx' => 172, 'cy' => 324, 'r' => 10.5,'type' => 'red'],
                                ['cx' => 224, 'cy' => 332, 'r' => 9,   'type' => 'white'],
                                ['cx' => 276, 'cy' => 322, 'r' => 10.5,'type' => 'red'],
                                ['cx' => 104, 'cy' => 394, 'r' => 10.5,'type' => 'red'],
                                ['cx' => 160, 'cy' => 396, 'r' => 9,   'type' => 'white'],
                                ['cx' => 216, 'cy' => 388, 'r' => 11,  'type' => 'red'],
                                ['cx' => 274, 'cy' => 396, 'r' => 9.5, 'type' => 'white'],
                                ['cx' => 318, 'cy' => 392, 'r' => 10,  'type' => 'red'],
                            ];
                            foreach ($ornaments as $orn):
                                $fill = $orn['type'] === 'red' ? 'url(#redOrnamentGrad)' : '#FFFFFF';
                                $capFill = $orn['type'] === 'red' ? '#FFFFFF' : '#C8102E';
                            ?>
                                <g class="tree-bauble">
                                    <rect x="<?= $orn['cx'] - 2.5 ?>" y="<?= $orn['cy'] - $orn['r'] - 3 ?>" width="5" height="4" rx="1" fill="<?= $capFill ?>"/>
                                    <circle cx="<?= $orn['cx'] ?>" cy="<?= $orn['cy'] ?>" r="<?= $orn['r'] ?>" fill="<?= $fill ?>" stroke="#000000" stroke-opacity="0.28" stroke-width="1"/>
                                    <circle cx="<?= $orn['cx'] - $orn['r'] * 0.32 ?>" cy="<?= $orn['cy'] - $orn['r'] * 0.32 ?>" r="<?= max(1.6, $orn['r'] * 0.24) ?>" fill="#FFFFFF" opacity="0.82"/>
                                </g>
                            <?php endforeach; ?>
                        </g>

                        <!-- 24 Glowing Fairy Lights (Alternating White, Red, Green) -->
                        <g class="tree-fairy-lights">
                            <?php
                            $treeLights = [
                                ['x' => 210, 'y' => 106, 'c' => 'white'],
                                ['x' => 186, 'y' => 126, 'c' => 'red'],
                                ['x' => 228, 'y' => 128, 'c' => 'green'],
                                ['x' => 160, 'y' => 168, 'c' => 'green'],
                                ['x' => 204, 'y' => 166, 'c' => 'white'],
                                ['x' => 248, 'y' => 174, 'c' => 'red'],
                                ['x' => 148, 'y' => 214, 'c' => 'red'],
                                ['x' => 190, 'y' => 222, 'c' => 'green'],
                                ['x' => 236, 'y' => 218, 'c' => 'white'],
                                ['x' => 274, 'y' => 214, 'c' => 'red'],
                                ['x' => 126, 'y' => 278, 'c' => 'white'],
                                ['x' => 174, 'y' => 282, 'c' => 'red'],
                                ['x' => 222, 'y' => 284, 'c' => 'green'],
                                ['x' => 264, 'y' => 278, 'c' => 'white'],
                                ['x' => 298, 'y' => 274, 'c' => 'red'],
                                ['x' => 102, 'y' => 348, 'c' => 'green'],
                                ['x' => 150, 'y' => 352, 'c' => 'white'],
                                ['x' => 200, 'y' => 356, 'c' => 'red'],
                                ['x' => 252, 'y' => 352, 'c' => 'green'],
                                ['x' => 302, 'y' => 346, 'c' => 'white'],
                                ['x' => 84,  'y' => 410, 'c' => 'red'],
                                ['x' => 136, 'y' => 412, 'c' => 'green'],
                                ['x' => 252, 'y' => 412, 'c' => 'red'],
                                ['x' => 334, 'y' => 410, 'c' => 'green'],
                            ];
                            $lightHex = [
                                'white' => '#FFFFFF',
                                'red'   => '#E61938',
                                'green' => '#198F49',
                            ];
                            foreach ($treeLights as $lIdx => $tl):
                                $hex = $lightHex[$tl['c']];
                            ?>
                                <g class="tree-bulb bulb-<?= e($tl['c']) ?>" data-light-idx="<?= $lIdx ?>">
                                    <circle class="tree-bulb-halo" cx="<?= $tl['x'] ?>" cy="<?= $tl['y'] ?>" r="11" fill="<?= $hex ?>" opacity="0.28"/>
                                    <circle class="tree-bulb-core" cx="<?= $tl['x'] ?>" cy="<?= $tl['y'] ?>" r="3.6" fill="<?= $hex ?>"/>
                                    <circle cx="<?= $tl['x'] ?>" cy="<?= $tl['y'] ?>" r="1.5" fill="#FFFFFF" opacity="0.88"/>
                                </g>
                            <?php endforeach; ?>
                        </g>

                        <!-- Miniature Gift Boxes Under the Tree -->
                        <g class="tree-mini-gifts">
                            <!-- Left Red Gift -->
                            <rect x="110" y="428" width="38" height="32" rx="4" fill="#C8102E" stroke="#FFFFFF" stroke-width="1.5"/>
                            <rect x="126" y="428" width="6" height="32" fill="#FFFFFF"/>
                            <rect x="108" y="422" width="42" height="8" rx="3" fill="#8B0015" stroke="#FFFFFF" stroke-width="1.4"/>
                            <!-- Right Green Gift -->
                            <rect x="268" y="426" width="44" height="34" rx="4" fill="#0F6B35" stroke="#FFFFFF" stroke-width="1.5"/>
                            <rect x="287" y="426" width="6" height="34" fill="#FFFFFF"/>
                            <rect x="265" y="420" width="50" height="8" rx="3" fill="#073B1C" stroke="#FFFFFF" stroke-width="1.4"/>
                            <!-- Front White Mini Gift -->
                            <rect x="242" y="440" width="30" height="24" rx="3" fill="#FFFFFF" stroke="#000000" stroke-width="1.4"/>
                            <rect x="254" y="440" width="6" height="24" fill="#C8102E"/>
                            <rect x="240" y="435" width="34" height="6" rx="2" fill="#FFFFFF" stroke="#C8102E" stroke-width="1.3"/>
                        </g>

                        <!-- Interactive Radiant White Bethlehem Star Topper -->
                        <g
                            id="treeStar"
                            class="tree-star-trigger"
                            role="button"
                            tabindex="0"
                            aria-label="Sparkle the Christmas tree lights"
                        >
                            <circle id="starHalo" cx="210" cy="44" r="34" fill="url(#starGlowGrad)"/>
                            <path
                                d="M210,12 L216.5,35.5 L240,42 L216.5,48.5 L210,72 L203.5,48.5 L180,42 L203.5,35.5 Z"
                                fill="#FFFFFF"
                            />
                            <path
                                d="M210,23 L214,38 L229,42 L214,46 L210,61 L206,46 L191,42 L206,38 Z"
                                fill="#FFFFFF"
                            />
                            <circle cx="210" cy="42" r="4.5" fill="#C8102E" opacity="0.22"/>
                        </g>
                    </svg>

                    <!-- Interactive Light Mode Control Pill -->
                    <div class="tree-controls mt-2 d-inline-flex align-items-center gap-2">
                        <button
                            type="button"
                            id="lightModeBtn"
                            class="btn btn-tree-pill"
                            aria-label="Switch Christmas tree light mode"
                        >
                            <span class="light-pill-dot" aria-hidden="true"></span>
                            <span>Lights: <strong id="lightModeLabel">Gentle Twinkle</strong></span>
                        </button>
                        <span class="tree-hint-text d-none d-sm-inline">Tap star or button</span>
                    </div>
                </div>
            </div>

            <!-- Festive Greeting Headline & School Identity -->
            <div class="col-12 col-lg-6 order-2 order-lg-1 text-center text-lg-start hero-copy-col">
                <div class="school-hero-pill d-inline-flex align-items-center gap-2 mb-3">
                    <img
                        src="<?= e(asset($school['logo'])) ?>"
                        alt="<?= e($school['name']) ?> Logo"
                        class="hero-pill-logo"
                        width="32"
                        height="32"
                        onerror="this.onerror=null;this.src='<?= e(asset($school['logoFallback'])) ?>';"
                    >
                    <span class="school-pill-name"><?= e($school['name']) ?> &bull; <?= e($school['subtitle']) ?></span>
                </div>

                <p class="hero-script-eyebrow mb-2"><?= e($school['eyebrow']) ?> <?= e((string) $school['year']) ?></p>

                <h1 class="hero-headline mb-3">
                    <?= e($school['headline']) ?>
                </h1>

                <p class="hero-subheadline mb-4 mx-auto mx-lg-0">
                    <?= e($school['subheadline']) ?>
                </p>

                <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center justify-content-lg-start align-items-stretch align-items-sm-center">
                    <button type="button" id="heroStartMagicBtn" class="btn btn-christmas-red btn-lg px-4 py-3">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" class="me-2" aria-hidden="true">
                            <path d="M12 3v10.55A4 4 0 1 0 14 17V7h4V3h-6z"/>
                        </svg>
                        <span>Play Carol &amp; Celebrate</span>
                    </button>

                    <a href="#giftsSection" class="btn btn-christmas-green btn-lg px-4 py-3">
                        <span>Unwrap School Gifts</span>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" class="ms-2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m0 0-5-5m5 5 5-5"/>
                        </svg>
                    </a>
                </div>

                <div class="hero-meta-strip mt-4 pt-3 d-flex flex-wrap justify-content-center justify-content-lg-start gap-3">
                    <span class="meta-chip"><span class="chip-dot chip-red"></span> Teachers &amp; Staff</span>
                    <span class="meta-chip"><span class="chip-dot chip-green"></span> Beloved Students</span>
                    <span class="meta-chip"><span class="chip-dot chip-white"></span> Cherished Parents</span>
                </div>
            </div>
        </div>
    </div>
</section>
