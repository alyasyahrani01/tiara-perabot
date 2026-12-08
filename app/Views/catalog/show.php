<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
// Memecah teks beberapa baris (material, estimasi, garansi) menjadi daftar poin
$lines = static function (?string $text): array {
    return array_values(array_filter(
        array_map('trim', explode("\n", (string) $text)),
        static fn ($line) => $line !== ''
    ));
};

// Paket yang masih ada stok; yang pertama (termurah) dipilih otomatis
$available     = array_values(array_filter($variants, static fn ($v) => (int) $v['stock'] > 0));
$selectedId    = $available[0]['id'] ?? null;
$selectedPrice = $available[0]['price'] ?? 0;
?>

<section class="tp-section tp-section-detail">
    <div class="tp-container">

        <!-- Breadcrumb -->
        <nav class="tp-breadcrumb" aria-label="Breadcrumb">
            <a href="<?= base_url() ?>">Beranda</a>
            <span>&rsaquo;</span>
            <a href="<?= base_url('katalog') ?>">Katalog</a>
            <span>&rsaquo;</span>
            <strong><?= esc($product['name']) ?></strong>
        </nav>

        <div class="tp-detail">

            <!-- ===== GALERI ===== -->
            <div class="tp-gallery">
                <div class="tp-gallery-main">
                    <?php if (! empty($gallery)): ?>
                        <img id="mainImage" src="<?= base_url($gallery[0]) ?>"
                             alt="<?= esc($product['name'], 'attr') ?>">
                    <?php else: ?>
                        <div class="tp-noimg" aria-hidden="true"><i class="bi bi-image"></i></div>
                    <?php endif; ?>
                </div>

                <?php if (count($gallery) > 1): ?>
                    <div class="tp-gallery-thumbs">
                        <?php foreach ($gallery as $index => $path): ?>
                            <button type="button"
                                    class="tp-thumb <?= $index === 0 ? 'is-active' : '' ?>"
                                    data-gallery-src="<?= base_url($path) ?>"
                                    aria-label="Lihat foto <?= $index + 1 ?>">
                                <img src="<?= base_url($path) ?>" alt="" loading="lazy">
                            </button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- ===== INFO PRODUK ===== -->
            <div class="tp-detail-info">
                <p class="tp-eyebrow"><?= esc($product['category_name']) ?></p>
                <h1 class="tp-detail-title"><?= esc($product['name']) ?></h1>
                <p class="tp-detail-desc"><?= esc($product['description']) ?></p>

                <form action="<?= base_url('keranjang/tambah') ?>" method="post" id="addToCartForm">
                    <?= csrf_field() ?>

                    <p class="tp-label">Pilih Paket</p>

                    <?php if (! empty($variants)): ?>
                        <div class="tp-variants">
                            <?php foreach ($variants as $variant): ?>
                                <?php
                                $stock      = (int) $variant['stock'];
                                $isOut      = $stock < 1;
                                $isSelected = ((int) $variant['id'] === (int) $selectedId);
                                $meta       = trim(($variant['dimension'] ?? '') . ' · ' . ($variant['finishing'] ?? ''), ' ·');
                                ?>
                                <label class="tp-variant <?= $isOut ? 'is-disabled' : '' ?> <?= $isSelected ? 'is-selected' : '' ?>">
                                    <input type="radio" name="variant_id"
                                           value="<?= (int) $variant['id'] ?>"
                                           data-price="<?= esc($variant['price'], 'attr') ?>"
                                           <?= $isSelected ? 'checked' : '' ?>
                                           <?= $isOut ? 'disabled' : '' ?>>
                                    <span class="tp-variant-info">
                                        <strong><?= esc($variant['name']) ?></strong>
                                        <small>
                                            <?= esc($meta) ?>
                                            <?php if (! $isOut && $stock <= 3): ?>
                                                <em class="tp-low-stock">· Sisa <?= $stock ?></em>
                                            <?php endif; ?>
                                        </small>
                                    </span>
                                    <span class="tp-variant-price">
                                        <?= $isOut ? 'Stok habis' : rupiah($variant['price']) ?>
                                    </span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="tp-muted">Paket untuk produk ini belum tersedia.</p>
                    <?php endif; ?>

                    <div class="tp-total-box">
                        <span class="tp-total-label">Total Harga</span>
                        <div class="tp-total-row">
                            <strong id="totalPrice"><?= rupiah($selectedPrice) ?></strong>
                            <small>Belum termasuk ongkos kirim &amp; pasang</small>
                        </div>
                    </div>

                    <?php if ($selectedId !== null): ?>
                        <button type="submit" class="btn-tp btn-tp-block">Tambah ke keranjang</button>
                    <?php else: ?>
                        <button type="button" class="btn-tp btn-tp-block" disabled>Stok sedang habis</button>
                    <?php endif; ?>
                </form>

                <div class="tp-custom-hint">
                    <p>Ukuran atau finishing tidak sesuai kebutuhanmu?</p>
                    <a href="<?= base_url('custom') ?>">Butuh custom? Ajukan Disini <i class="bi bi-chevron-right"></i></a>
                </div>
            </div>
        </div>

        <!-- ===== INFORMASI TAMBAHAN ===== -->
        <div class="tp-specs">
            <div class="tp-spec">
                <h2>Material</h2>
                <ul>
                    <?php foreach ($lines($product['material']) as $line): ?>
                        <li><?= esc($line) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="tp-spec">
                <h2>Estimasi Pengerjaan</h2>
                <ul>
                    <?php foreach ($lines($product['production_estimate']) as $line): ?>
                        <li><?= esc($line) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="tp-spec">
                <h2>Garansi</h2>
                <ul>
                    <?php foreach ($lines($product['warranty']) as $line): ?>
                        <li><?= esc($line) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    (function () {
        'use strict';

        // Total harga mengikuti paket yang dipilih (hanya tampilan; harga asli dihitung server)
        var form    = document.getElementById('addToCartForm');
        var totalEl = document.getElementById('totalPrice');

        if (form && totalEl) {
            var formatter = new Intl.NumberFormat('id-ID');
            var radios    = form.querySelectorAll('input[name="variant_id"]');

            var refresh = function () {
                radios.forEach(function (radio) {
                    var card = radio.closest('.tp-variant');
                    if (card) card.classList.toggle('is-selected', radio.checked);
                    if (radio.checked) {
                        totalEl.textContent = 'Rp ' + formatter.format(parseFloat(radio.dataset.price) || 0);
                    }
                });
            };

            radios.forEach(function (radio) { radio.addEventListener('change', refresh); });
        }

        // Ganti foto utama saat thumbnail diklik
        var mainImage = document.getElementById('mainImage');
        var thumbs    = document.querySelectorAll('[data-gallery-src]');

        thumbs.forEach(function (thumb) {
            thumb.addEventListener('click', function () {
                if (mainImage) mainImage.src = thumb.getAttribute('data-gallery-src');
                thumbs.forEach(function (t) { t.classList.remove('is-active'); });
                thumb.classList.add('is-active');
            });
        });
    })();
</script>
<?= $this->endSection() ?>