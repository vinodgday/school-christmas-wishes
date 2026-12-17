<footer class="site-footer py-4">
    <div class="container">
        <div class="row align-items-center gy-3 text-center text-md-start">
            <div class="col-12 col-md-7 d-flex flex-column flex-sm-row align-items-center justify-content-center justify-content-md-start gap-3">
                <img
                    src="<?= e(asset($school['logo'])) ?>"
                    alt="<?= e($school['name']) ?>"
                    width="44"
                    height="44"
                    class="footer-logo"
                    loading="lazy"
                    onerror="this.onerror=null;this.src='<?= e(asset($school['logoFallback'])) ?>';"
                >
                <div>
                    <p class="footer-school-name mb-0"><?= e($school['name']) ?></p>
                    <p class="footer-school-loc mb-0"><?= e($school['location']) ?></p>
                </div>
            </div>

            <div class="col-12 col-md-5 text-center text-md-end">
                <a
                    href="<?= e($school['website']) ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="footer-link d-inline-block mb-1"
                >
                    Visit Official School Website &#8599;
                </a>
                <p class="footer-credit mb-0">
                    Christmas <?= e((string) $school['year']) ?> &bull; <?= e($school['music']['credit']) ?>
                </p>
            </div>
        </div>
    </div>
</footer>
