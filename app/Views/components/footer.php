<?php
$site     = config('Site');
$phoneRaw = preg_replace('/[^0-9+]/', '', $site->phone);
?>
<footer class="tp-footer">
    <div class="tp-container">
        <div class="row gy-5">

            <!-- Deskripsi -->
            <div class="col-lg-6">
                <h2 class="tp-footer-brand"><?= esc($site->name) ?></h2>
                <p class="tp-footer-text"><?= esc($site->description) ?></p>
            </div>

            <!-- Navigasi -->
            <div class="col-6 col-lg-3">
                <h3 class="tp-footer-heading">Navigasi</h3>
                <ul class="tp-footer-list">
                    <li><a href="<?= base_url() ?>">Beranda</a></li>
                    <li><a href="<?= base_url('katalog') ?>">Katalog</a></li>
                    <li><a href="<?= base_url('tentang') ?>">Tentang Kami</a></li>
                    <li><a href="<?= base_url('pesanan') ?>">Lacak Pesanan</a></li>
                    <li><a href="<?= base_url('custom') ?>">Pengajuan Custom</a></li>
                </ul>
            </div>

            <!-- Kontak -->
            <div class="col-6 col-lg-3">
                <h3 class="tp-footer-heading">Kontak</h3>
                <ul class="tp-footer-list">
                    <li><a href="mailto:<?= esc($site->email, 'attr') ?>"><?= esc($site->email) ?></a></li>
                    <li><a href="tel:<?= esc($phoneRaw, 'attr') ?>"><?= esc($site->phone) ?></a></li>
                    <li><?= esc($site->address) ?></li>
                </ul>
            </div>

        </div>
    </div>

    <div class="tp-footer-bottom">
        &copy; <?= date('Y') ?> <?= esc($site->name) ?>. Semua hak dilindungi.
    </div>
</footer>