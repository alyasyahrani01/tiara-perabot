<?php
$site  = config('Site');
$image = $image ?? 'assets/img/auth-login.jpg';
$flash = [
    'success' => 'success',
    'error'   => 'danger',
    'warning' => 'warning',
    'info'    => 'info',
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Masuk') ?> | <?= esc($site->name) ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= asset_url('assets/css/main.css') ?>" rel="stylesheet">
</head>
<body>

<div class="tp-auth">

    <!-- Sisi kiri: foto -->
    <div class="tp-auth-visual"
         style="background-image: url('<?= base_url($image) ?>');"
         role="img" aria-label="Ruang interior dengan furniture Tiara Perabot"></div>

    <!-- Sisi kanan: form -->
    <div class="tp-auth-panel">
        <div class="tp-auth-box">

            <a class="tp-auth-back" href="<?= base_url() ?>">
                <i class="bi bi-arrow-left"></i> Kembali ke beranda
            </a>

            <?php foreach ($flash as $key => $class): ?>
                <?php $message = session()->getFlashdata($key); ?>
                <?php if (! empty($message)): ?>
                    <div class="alert alert-<?= $class ?> alert-dismissible fade show tp-alert" role="alert">
                        <?= esc(is_array($message) ? implode(' ', $message) : $message) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>

            <?= $this->renderSection('content') ?>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/js/main.js') ?>"></script>
<script>
    // Tombol tampil/sembunyikan kata sandi
    document.querySelectorAll('[data-toggle-password]').forEach(function (button) {
        button.addEventListener('click', function () {
            var input = document.getElementById(button.getAttribute('data-toggle-password'));
            if (!input) return;
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            button.querySelector('i').className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
            button.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        });
    });
</script>
</body>
</html>