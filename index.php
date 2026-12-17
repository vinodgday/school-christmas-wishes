<?php
declare(strict_types=1);

require_once __DIR__ . '/config/school.php';

if (PHP_SAPI !== 'cli' && !headers_sent()) {
    header('Content-Type: text/html; charset=UTF-8');
    header('X-Content-Type-Options: nosniff');
}
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/includes/head.php'; ?>
<body class="christmas-body">
    <a class="skip-link" href="#mainContent">Skip to Christmas greeting</a>

    <?php include __DIR__ . '/includes/snow-canvas.php'; ?>
    <?php include __DIR__ . '/includes/header-lights.php'; ?>

    <main id="mainContent" class="page-main">
        <?php include __DIR__ . '/includes/hero.php'; ?>
        <?php include __DIR__ . '/includes/greeting.php'; ?>
        <?php include __DIR__ . '/includes/gifts.php'; ?>
        <?php include __DIR__ . '/includes/gallery.php'; ?>
        <?php include __DIR__ . '/includes/wishes.php'; ?>
    </main>

    <?php include __DIR__ . '/includes/footer.php'; ?>
    <?php include __DIR__ . '/includes/audio-player.php'; ?>
    <?php include __DIR__ . '/includes/gallery-modal.php'; ?>
    <?php include __DIR__ . '/includes/scripts.php'; ?>
</body>
</html>
