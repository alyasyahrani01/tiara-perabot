<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- ===== HERO ===== -->
<?php $heroStyle = image_exists('assets/img/hero.jpg')
    ? "background-image: url('" . base_url('assets/img/hero.jpg') . "');"
    : ''; ?>
<section class="tp-hero" style="<?= $heroStyle ?>">
    <div class="tp-container">
        <div class="tp-hero-content">
            <p class="tp-hero-eyebrow">Furniture Custom Indonesia</p>
            <h1 class="tp-hero-title">Ruang yang <em>berbicara</em> tentang dirimu.</h1>
            <p class="tp-hero-text">
                Pesan furniture custom dengan paket harga transparan.
                Tidak ada biaya tersembunyi, semua sesuai kebutuhanmu.
            </p>
            <div class="d-flex flex-wrap gap-3">
                <a href="<?= base_url('katalog') ?>" class="btn-tp">
                    Lihat Katalog <i class="bi bi-arrow-right ms-2"></i>
                </a>
                <a href="<?= base_url('custom') ?>" class="btn-tp-ghost">Ajukan Custom</a>
            </div>
        </div>
    </div>
</section>

<!-- ===== KATEGORI PRODUK ===== -->
<section class="tp-section">
    <div class="tp-container">
        <div class="tp-section-head">
            <div>
                <p class="tp-eyebrow">Koleksi</p>
                <h2 class="tp-title mb-0">Kategori Produk</h2>
            </div>
            <a href="<?= base_url('katalog') ?>" class="tp-link-more">Lihat Semua</a>
        </div>

        <?php if (! empty($categories)): ?>
            <div class="tp-grid-4">
                <?php foreach ($categories as $category): ?>
                    <a href="<?= base_url('katalog') . '?kategori=' . rawurlencode($category['slug']) ?>" class="tp-product">
                        <div class="tp-product-media">
                            <?php if (image_exists($category['image'] ?? null)): ?>
                                <img src="<?= base_url($category['image']) ?>"
                                     alt="<?= esc($category['name'], 'attr') ?>" loading="lazy">
                            <?php else: ?>
                                <div class="tp-noimg" aria-hidden="true"><i class="bi bi-image"></i></div>
                            <?php endif; ?>
                            <div class="tp-product-caption">
                                <span class="tp-product-name"><?= esc($category['name']) ?></span>
                                <span class="tp-product-cat">Lihat koleksi</span>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="tp-muted">Belum ada kategori.</p>
        <?php endif; ?>
    </div>
</section>

<!-- ===== PRODUK UNGGULAN ===== -->
<section class="tp-section tp-section-beige">
    <div class="tp-container">
        <div class="tp-center mb-4">
            <p class="tp-eyebrow">Pilihan Terbaik</p>
            <h2 class="tp-title">Produk Unggulan</h2>
        </div>

        <?php if (! empty($featured)): ?>
            <div class="tp-grid-4">
                <?php foreach ($featured as $product): ?>
                    <?= view('components/product_card', ['product' => $product]) ?>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="tp-center tp-muted">Belum ada produk unggulan.</p>
        <?php endif; ?>

        <div class="tp-center mt-5">
            <a href="<?= base_url('katalog') ?>" class="btn-tp-outline">Lihat semua produk</a>
        </div>
    </div>
</section>

<!-- ===== AJAKAN CUSTOM ===== -->
<section class="tp-section">
    <div class="tp-container">
        <div class="tp-cta">
            <div class="tp-cta-text">
                <p class="tp-cta-eyebrow">Punya ide sendiri?</p>
                <h2 class="tp-cta-title">Wujudkan Furniture <em>Impianmu</em></h2>
                <p class="tp-cta-desc">
                    Tidak menemukan yang kamu cari? Ajukan kebutuhan custommu dan tim kami
                    akan memberikan penawaran terbaik dalam 1×24 jam.
                </p>
            </div>
            <a href="<?= base_url('custom') ?>" class="btn-tp-light">Ajukan Pengajuan Custom</a>
        </div>
    </div>
</section>

<?= $this->endSection() ?>