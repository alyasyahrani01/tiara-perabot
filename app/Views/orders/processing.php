<?php
$site       = config('Site');
$successUrl = base_url('pesanan/berhasil/' . $order['order_number']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title><?= esc($title ?? 'Memproses Pesanan') ?> | <?= esc($site->name) ?></title>

    <!-- Cadangan jika JavaScript dimatikan: lanjut otomatis setelah 4 detik -->
    <noscript><meta http-equiv="refresh" content="4;url=<?= esc($successUrl, 'attr') ?>"></noscript>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= asset_url('assets/css/main.css') ?>" rel="stylesheet">
</head>
<body data-next="<?= esc($successUrl, 'attr') ?>">

<main class="tp-loading" role="status" aria-live="polite">
    <div class="tp-loading-card">

        <div class="tp-loader" aria-hidden="true">
            <span class="tp-loader-ring"></span>
            <i class="bi bi-bag-check"></i>
        </div>

        <p class="tp-eyebrow">Mohon tunggu</p>
        <h1 class="tp-loading-title">Memproses <em>pesananmu</em></h1>
        <p class="tp-loading-order">#<?= esc($order['order_number']) ?></p>

        <ul class="tp-loading-steps">
            <li data-step><span class="tp-step-ico"><i class="bi bi-check-lg"></i></span> Memverifikasi data pesanan</li>
            <li data-step><span class="tp-step-ico"><i class="bi bi-check-lg"></i></span> Menyiapkan nomor pesanan</li>
            <li data-step><span class="tp-step-ico"><i class="bi bi-check-lg"></i></span> Menyelesaikan pesanan</li>
        </ul>

        <div class="tp-progress" aria-hidden="true"><span></span></div>

        <p class="tp-muted small mb-2">Jangan menutup halaman ini.</p>
        <a href="<?= esc($successUrl, 'attr') ?>" class="tp-loading-skip">Lanjutkan sekarang</a>
    </div>
</main>

<script>
    (function () {
        'use strict';

        var nextUrl = document.body.getAttribute('data-next');
        var steps   = document.querySelectorAll('[data-step]');
        var reduce  = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var total   = reduce ? 1500 : 3600;
        var stepGap = total / steps.length;

        // Aktifkan langkah satu per satu; langkah sebelumnya ditandai selesai
        steps.forEach(function (el, i) {
            setTimeout(function () {
                if (i > 0) {
                    steps[i - 1].classList.remove('is-active');
                    steps[i - 1].classList.add('is-done');
                }
                el.classList.add('is-active');
            }, i * stepGap);
        });

        // Semua langkah selesai, lalu pindah ke halaman sukses
        setTimeout(function () {
            steps.forEach(function (el) {
                el.classList.remove('is-active');
                el.classList.add('is-done');
            });
            setTimeout(function () {
                window.location.replace(nextUrl);
            }, 350);
        }, total);
    })();
</script>
</body>
</html>