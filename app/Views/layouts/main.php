<?php $site = config('Site'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= esc($site->description) ?>">
    <title><?= esc($title ?? 'Beranda') ?> | <?= esc($site->name) ?></title>

    <!-- Font: Playfair Display (judul) & Poppins (teks) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- CSS utama Tiara Perabot (dimuat paling akhir agar menimpa Bootstrap) -->
    <link href="<?= asset_url('assets/css/main.css') ?>" rel="stylesheet">

    <?= $this->renderSection('styles') ?>
</head>
<body>

    <?= $this->include('components/navbar') ?>

    <main class="tp-main">
        <?= $this->include('components/flash_message') ?>
        <?= $this->renderSection('content') ?>
    </main>

    <?= $this->include('components/footer') ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= asset_url('assets/js/main.js') ?>"></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>