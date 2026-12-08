<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
// Membuat URL katalog dengan mempertahankan filter lain yang sedang aktif
$buildUrl = static function (array $override) use ($current): string {
    $params = array_merge($current, $override);
    $params = array_filter($params, static fn ($v) => $v !== '' && $v !== null && $v !== []);
    $query  = http_build_query($params);

    return base_url('katalog') . ($query !== '' ? '?' . $query : '');
};

$hasFilter = $current['kategori'] !== '' || $current['q'] !== '' || ! empty($current['harga']);
?>

<section class="tp-section tp-section-catalog">
    <div class="tp-container">

        <p class="tp-eyebrow">Koleksi Lengkap</p>
        <h1 class="tp-title tp-title-xl mb-5">Katalog Produk</h1>

        <form method="get" action="<?= base_url('katalog') ?>" id="filterForm">
            <?php if ($current['kategori'] !== ''): ?>
                <input type="hidden" name="kategori" value="<?= esc($current['kategori'], 'attr') ?>">
            <?php endif; ?>

            <div class="tp-catalog">

                <!-- ===== SIDEBAR ===== -->
                <aside class="tp-sidebar">
                    <h2 class="tp-side-title">Kategori</h2>
                    <nav class="tp-cat-list" aria-label="Kategori produk">
                        <a href="<?= esc($buildUrl(['kategori' => '']), 'attr') ?>"
                           class="tp-cat-link <?= $current['kategori'] === '' ? 'active' : '' ?>">Semua</a>
                        <?php foreach ($categories as $category): ?>
                            <a href="<?= esc($buildUrl(['kategori' => $category['slug']]), 'attr') ?>"
                               class="tp-cat-link <?= $current['kategori'] === $category['slug'] ? 'active' : '' ?>">
                                <?= esc($category['name']) ?>
                            </a>
                        <?php endforeach; ?>
                    </nav>

                    <div class="tp-price-box">
                        <h2 class="tp-side-title">Rentang Harga</h2>
                        <?php foreach ($priceRanges as $key => $range): ?>
                            <label class="tp-check">
                                <input type="checkbox" name="harga[]" value="<?= esc($key, 'attr') ?>"
                                       data-autosubmit
                                       <?= in_array($key, $current['harga'], true) ? 'checked' : '' ?>>
                                <span><?= esc($range[0]) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>

                    <?php if ($hasFilter): ?>
                        <a href="<?= base_url('katalog') ?>" class="tp-reset">
                            <i class="bi bi-x-circle"></i> Reset filter
                        </a>
                    <?php endif; ?>
                </aside>

                <!-- ===== DAFTAR PRODUK ===== -->
                <div class="tp-catalog-main">
                    <div class="tp-catalog-head">
                        <p class="tp-result-count">Menampilkan <?= count($products) ?> Produk</p>

                        <div class="tp-search">
                            <input type="search" name="q" class="tp-input"
                                   placeholder="Cari produk..." maxlength="100"
                                   value="<?= esc($current['q'], 'attr') ?>"
                                   aria-label="Cari produk">
                            <button type="submit" class="tp-search-btn" aria-label="Cari">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </div>

                    <?php if (! empty($products)): ?>
                        <div class="tp-grid-3">
                            <?php foreach ($products as $product): ?>
                                <?= view('components/product_card', ['product' => $product, 'showPrice' => true]) ?>    
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="tp-empty">
                            <i class="bi bi-search"></i>
                            <h2>Produk tidak ditemukan</h2>
                            <p>Coba ubah kata kunci atau kurangi filter yang dipilih.</p>
                            <a href="<?= base_url('katalog') ?>" class="btn-tp btn-tp-sm">Reset filter</a>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </form>
    </div>
</section>
<?= $this->endSection() ?>