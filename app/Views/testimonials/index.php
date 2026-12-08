<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- ===== HASIL KERJA ===== -->
<section class="tp-section">
    <div class="tp-container">

        <div class="tp-center mb-5">
            <p class="tp-eyebrow">Hasil Nyata</p>
            <h1 class="tp-title tp-title-xl">Hasil Kerja &amp;<br>Testimoni Pelanggan</h1>
            <p class="tp-lead mx-auto">
                Setiap furniture yang kami buat adalah cerita nyata dari kepercayaan pelanggan.
                Inilah sebagian dari karya yang pernah kami hadirkan.
            </p>
        </div>

        <?php if (! empty($works)): ?>
            <div class="tp-grid-3">
                <?php foreach ($works as $product): ?>
                    <?= view('components/product_card', ['product' => $product]) ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>
</section>

<!-- ===== ULASAN PELANGGAN ===== -->
<section class="tp-section tp-section-reviews">
    <div class="tp-container">

        <div class="tp-center mb-5">
            <p class="tp-eyebrow">Kata Mereka</p>
            <h2 class="tp-title tp-title-upper">Ulasan Pelanggan</h2>

            <?php if ($total > 0): ?>
                <p class="tp-rating-summary">
                    <?= star_rating((int) round($average)) ?>
                    <strong><?= number_format($average, 1, ',', '.') ?></strong> dari 5
                    <span>&middot; <?= $total ?> ulasan</span>
                </p>
            <?php endif; ?>
        </div>

        <?php if (! empty($reviews)): ?>
            <div class="tp-review-grid">
                <?php foreach ($reviews as $review): ?>
                    <article class="tp-review-card">
                        <?= star_rating((int) $review['rating']) ?>
                        <blockquote>&ldquo;<?= esc($review['comment']) ?>&rdquo;</blockquote>

                        <div class="tp-review-by">
                            <strong><?= esc($review['user_name']) ?></strong>
                            <?php if (! empty($review['location'])): ?>
                                <span><?= esc($review['location']) ?></span>
                            <?php endif; ?>
                            <?php if (! empty($review['product_name'])): ?>
                                <a href="<?= base_url('produk/' . $review['product_slug']) ?>" class="tp-review-product">
                                    <?= esc($review['product_name']) ?>
                                </a>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="tp-empty">
                <i class="bi bi-chat-quote"></i>
                <h2>Belum ada ulasan</h2>
                <p>Jadilah yang pertama memberikan ulasan setelah pesananmu selesai.</p>
            </div>
        <?php endif; ?>

    </div>
</section>

<!-- ===== AJAKAN ===== -->
<section class="tp-section">
    <div class="tp-container tp-center">
        <p class="tp-eyebrow">Giliran Kamu</p>
        <h2 class="tp-title">Siap Punya Furniture Custom?</h2>
        <p class="tp-lead mx-auto">
            Bergabunglah dengan ratusan pelanggan yang sudah merasakan perbedaan
            furniture custom Tiara Perabot.
        </p>
        <a href="<?= base_url('katalog') ?>" class="btn-tp mt-3">
            Lihat Katalog <i class="bi bi-arrow-right ms-2"></i>
        </a>
    </div>
</section>

<?= $this->endSection() ?>