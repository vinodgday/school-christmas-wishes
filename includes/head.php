<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#000000">
    <title><?= e($school['pageTitle']) ?></title>
    <meta name="description" content="<?= e($school['metaDesc']) ?>">

    <!-- Open Graph / Social Sharing -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= e($school['pageTitle']) ?>">
    <meta property="og:description" content="<?= e($school['metaDesc']) ?>">
    <meta property="og:image" content="<?= e(asset($school['gallery'][0]['src'])) ?>">

    <!-- Custom Favicon -->
    <link rel="icon" type="image/svg+xml" href="<?= e(asset('assets/images/favicon.svg')) ?>">
    <link rel="apple-touch-icon" href="<?= e(asset($school['logo'])) ?>">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">

    <!-- Custom 4-Colour Christmas Stylesheet -->
    <link rel="stylesheet" href="<?= e(asset('assets/css/style.css')) ?>">
</head>
