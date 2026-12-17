<!-- Draped Christmas Light Garland + Sticky Translucent School Navigation -->
<header class="site-header">
    <!-- Top Draped Fairy Lights Garland -->
    <div class="top-garland-wrap" aria-hidden="true">
        <svg class="top-garland-svg" viewBox="0 0 1200 72" preserveAspectRatio="none">
            <!-- Black festive wire -->
            <path d="M0,10 Q150,48 300,14 Q450,48 600,14 Q750,48 900,14 Q1050,48 1200,10"
                  fill="none" stroke="#FFFFFF" stroke-opacity="0.22" stroke-width="2"/>
            <?php
            $garlandBulbs = [
                ['x' => 55,   'y' => 24, 'color' => 'red'],
                ['x' => 115,  'y' => 33, 'color' => 'white'],
                ['x' => 175,  'y' => 34, 'color' => 'green'],
                ['x' => 235,  'y' => 26, 'color' => 'red'],
                ['x' => 300,  'y' => 16, 'color' => 'white'],
                ['x' => 365,  'y' => 26, 'color' => 'green'],
                ['x' => 425,  'y' => 34, 'color' => 'red'],
                ['x' => 485,  'y' => 33, 'color' => 'white'],
                ['x' => 545,  'y' => 24, 'color' => 'green'],
                ['x' => 600,  'y' => 16, 'color' => 'red'],
                ['x' => 655,  'y' => 24, 'color' => 'white'],
                ['x' => 715,  'y' => 33, 'color' => 'green'],
                ['x' => 775,  'y' => 34, 'color' => 'red'],
                ['x' => 835,  'y' => 26, 'color' => 'white'],
                ['x' => 900,  'y' => 16, 'color' => 'green'],
                ['x' => 965,  'y' => 26, 'color' => 'red'],
                ['x' => 1025, 'y' => 34, 'color' => 'white'],
                ['x' => 1085, 'y' => 33, 'color' => 'green'],
                ['x' => 1145, 'y' => 24, 'color' => 'red'],
            ];
            $fillMap = [
                'red'   => '#E61938',
                'green' => '#198F49',
                'white' => '#FFFFFF',
            ];
            foreach ($garlandBulbs as $idx => $bulb):
                $fill = $fillMap[$bulb['color']];
                $cx = $bulb['x'];
                $cy = $bulb['y'];
            ?>
                <g class="garland-bulb-group bulb-<?= e($bulb['color']) ?>" data-bulb-index="<?= $idx ?>">
                    <rect x="<?= $cx - 3 ?>" y="<?= $cy - 5 ?>" width="6" height="6" rx="1" fill="#111111" stroke="#FFFFFF" stroke-opacity="0.35" stroke-width="0.7"/>
                    <circle cx="<?= $cx ?>" cy="<?= $cy + 9 ?>" r="14" fill="<?= $fill ?>" opacity="0.24" class="bulb-halo"/>
                    <ellipse cx="<?= $cx ?>" cy="<?= $cy + 8 ?>" rx="5.5" ry="7.8" fill="<?= $fill ?>" class="bulb-core"/>
                    <ellipse cx="<?= $cx - 1.6 ?>" cy="<?= $cy + 5.6 ?>" rx="1.6" ry="2.6" fill="#FFFFFF" opacity="0.72"/>
                </g>
            <?php endforeach; ?>
        </svg>
    </div>

    <nav class="navbar navbar-expand-lg school-navbar" aria-label="Primary navigation">
        <div class="container">
            <a class="navbar-brand school-brand d-flex align-items-center gap-2 gap-sm-3" href="#heroStage">
                <span class="brand-crest-wrap">
                    <img
                        src="<?= e(asset($school['logo'])) ?>"
                        alt="<?= e($school['name']) ?> Crest"
                        class="brand-crest-img"
                        width="42"
                        height="42"
                        onerror="this.onerror=null;this.src='<?= e(asset($school['logoFallback'])) ?>';"
                    >
                </span>
                <span class="brand-text-wrap">
                    <span class="brand-name d-block"><?= e($school['name']) ?></span>
                    <span class="brand-sub d-block"><?= e($school['subtitle']) ?></span>
                </span>
            </a>

            <div class="d-flex align-items-center gap-2 order-lg-3">
                <button
                    type="button"
                    id="navLightsBtn"
                    class="btn btn-festive-outline btn-sm d-none d-sm-inline-flex align-items-center gap-2"
                    aria-label="Cycle Christmas tree light pattern"
                >
                    <span class="status-dot" aria-hidden="true"></span>
                    <span>Lights</span>
                </button>
                <button
                    class="navbar-toggler festive-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#festiveNavMenu"
                    aria-controls="festiveNavMenu"
                    aria-expanded="false"
                    aria-label="Toggle navigation"
                >
                    <span class="toggler-line"></span>
                    <span class="toggler-line"></span>
                    <span class="toggler-line"></span>
                </button>
            </div>

            <div class="collapse navbar-collapse justify-content-end order-lg-2 me-lg-3" id="festiveNavMenu">
                <ul class="navbar-nav gap-lg-2 py-3 py-lg-0 text-center">
                    <li class="nav-item"><a class="nav-link festive-nav-link" href="#greetingSection">Greeting</a></li>
                    <li class="nav-item"><a class="nav-link festive-nav-link" href="#giftsSection">Open Gifts</a></li>
                    <li class="nav-item"><a class="nav-link festive-nav-link" href="#gallerySection">Memories</a></li>
                    <li class="nav-item"><a class="nav-link festive-nav-link" href="#wishesSection">Warm Wishes</a></li>
                </ul>
            </div>
        </div>
    </nav>
</header>
