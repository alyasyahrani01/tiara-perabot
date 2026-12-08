<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$hasItems     = ! empty($items);
$hasAvailable = $summary['count'] > 0;
$hasOutOfStock = false;

foreach ($items as $item) {
    if ($item['out_of_stock']) {
        $hasOutOfStock = true;
        break;
    }
}
?>

<section class="tp-section tp-section-cart">
    <div class="tp-container">

        <p class="tp-eyebrow tp-eyebrow-wide"><?= $hasItems ? count($items) . ' Produk' : 'Belanja' ?></p>
        <h1 class="tp-title tp-title-xl mb-5">Keranjang Belanja</h1>

        <?php if ($hasItems): ?>
            <div class="tp-cart-layout">

                <!-- ===== DAFTAR BARANG ===== -->
                <div class="tp-cart-list">
                    <?php foreach ($items as $item): ?>
                        <?php $meta = trim(implode(' · ', array_filter([$item['variant_name'], $item['dimension'], $item['finishing']])), ' ·'); ?>
                        <article class="tp-cart-item <?= $item['out_of_stock'] ? 'is-out' : '' ?>">

                            <a href="<?= base_url('produk/' . $item['slug']) ?>" class="tp-cart-thumb">
                                <?php if (image_exists($item['main_image'])): ?>
                                    <img src="<?= base_url($item['main_image']) ?>" alt="<?= esc($item['product_name'], 'attr') ?>">
                                <?php else: ?>
                                    <span class="tp-noimg" aria-hidden="true"><i class="bi bi-image"></i></span>
                                <?php endif; ?>
                            </a>

                            <div class="tp-cart-body">
                                <a href="<?= base_url('produk/' . $item['slug']) ?>" class="tp-cart-name"><?= esc($item['product_name']) ?></a>
                                <p class="tp-cart-meta"><?= esc($meta) ?></p>

                                <?php if ($item['out_of_stock']): ?>
                                    <p class="tp-cart-warn"><i class="bi bi-exclamation-circle"></i> Stok habis. Hapus barang ini untuk melanjutkan.</p>
                                <?php else: ?>
                                    <form action="<?= base_url('keranjang/ubah') ?>" method="post" class="tp-qty">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="variant_id" value="<?= (int) $item['variant_id'] ?>">
                                        <button type="submit" name="action" value="minus" aria-label="Kurangi jumlah"
                                                <?= $item['quantity'] <= 1 ? 'disabled' : '' ?>>&minus;</button>
                                        <span aria-live="polite"><?= (int) $item['quantity'] ?></span>
                                        <button type="submit" name="action" value="plus" aria-label="Tambah jumlah"
                                                <?= $item['quantity'] >= min($item['stock'], \App\Libraries\CartService::MAX_QTY) ? 'disabled' : '' ?>>+</button>
                                    </form>
                                <?php endif; ?>
                            </div>

                            <div class="tp-cart-side">
                                <strong class="tp-cart-price">
                                    <?= $item['out_of_stock'] ? '&mdash;' : rupiah($item['line_total']) ?>
                                </strong>
                                <?php if ($item['quantity'] > 1 && ! $item['out_of_stock']): ?>
                                    <small class="tp-muted"><?= rupiah($item['price']) ?> / unit</small>
                                <?php endif; ?>

                                <form action="<?= base_url('keranjang/hapus') ?>" method="post"
                                      data-confirm="Hapus barang ini dari keranjang?">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="variant_id" value="<?= (int) $item['variant_id'] ?>">
                                    <button type="submit" class="tp-cart-remove" aria-label="Hapus dari keranjang">
                                        <i class="bi bi-trash3"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <!-- ===== RINGKASAN ===== -->
                <aside class="tp-summary">
                    <h2 class="tp-summary-title">Ringkasan Pesanan</h2>

                    <div class="tp-summary-row">
                        <span>SubTotal (<?= (int) $summary['count'] ?> Item)</span>
                        <span><?= rupiah($summary['subtotal']) ?></span>
                    </div>
                    <div class="tp-summary-row">
                        <span>Ongkos Kirim &amp; Pasang</span>
                        <span><?= rupiah($summary['shipping']) ?></span>
                    </div>

                    <div class="tp-summary-row tp-summary-total">
                        <strong>Total</strong>
                        <strong><?= rupiah($summary['total']) ?></strong>
                    </div>

                    <?php if ($hasAvailable && ! $hasOutOfStock): ?>
                        <a href="<?= base_url('checkout') ?>" class="btn-tp btn-tp-block">Lanjut Ke Checkout</a>
                    <?php else: ?>
                        <button type="button" class="btn-tp btn-tp-block" disabled>Lanjut Ke Checkout</button>
                    <?php endif; ?>

                    <?php if (! is_logged_in()): ?>
                        <p class="tp-summary-note">Kamu akan diarahkan ke halaman masuk sebelum checkout.</p>
                    <?php endif; ?>

                    <a href="<?= base_url('katalog') ?>" class="tp-summary-back">Lanjut Belanja</a>
                </aside>
            </div>

        <?php else: ?>
            <div class="tp-empty">
                <i class="bi bi-cart2"></i>
                <h2>Keranjangmu masih kosong</h2>
                <p>Yuk, pilih furniture favoritmu dari koleksi kami.</p>
                <a href="<?= base_url('katalog') ?>" class="btn-tp">Lihat Katalog</a>
            </div>
        <?php endif; ?>

    </div>
</section>
<?= $this->endSection() ?>