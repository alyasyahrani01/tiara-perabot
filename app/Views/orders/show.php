<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$steps = [
    'pending'       => 'Pesanan Diterima',
    'processing'    => 'Diproses',
    'in_production' => 'Dalam Produksi',
    'shipped'       => 'Dikirim',
    'completed'     => 'Selesai',
];
$stepKeys    = array_keys($steps);
$isCancelled = $order['order_status'] === 'cancelled';
$currentIdx  = array_search($order['order_status'], $stepKeys, true);
$itemCount   = array_sum(array_map(static fn ($i) => (int) $i['quantity'], $items));
$oldReview   = session('old_review') ?? [];
?>

<section class="tp-section tp-section-cart">
    <div class="tp-container">

        <nav class="tp-breadcrumb" aria-label="Breadcrumb">
            <a href="<?= base_url('pesanan') ?>">Lacak Pesanan</a>
            <span>&rsaquo;</span>
            <strong>#<?= esc($order['order_number']) ?></strong>
        </nav>

        <p class="tp-eyebrow tp-eyebrow-wide">Detail Pesanan</p>
        <h1 class="tp-title tp-title-xl">#<?= esc($order['order_number']) ?></h1>
        <p class="tp-muted mb-5">Dibuat pada <?= esc(tanggal_id($order['created_at'])) ?></p>

        <div class="tp-cart-layout">

            <!-- ===== KIRI ===== -->
            <div>

                <!-- Status pesanan -->
                <h2 class="tp-form-section">Status Pesanan</h2>
                <?php if ($isCancelled): ?>
                    <div class="alert alert-danger tp-alert">Pesanan ini telah dibatalkan.</div>
                <?php else: ?>
                    <ol class="tp-timeline">
                        <?php foreach ($steps as $key => $label): ?>
                            <?php
                            $idx   = array_search($key, $stepKeys, true);
                            $class = $idx < $currentIdx ? 'is-done' : ($idx === $currentIdx ? 'is-current' : '');
                            ?>
                            <li class="<?= $class ?>">
                                <span class="tp-dot"><?= $idx < $currentIdx ? '<i class="bi bi-check-lg"></i>' : $idx + 1 ?></span>
                                <span class="tp-step-label"><?= esc($label) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                <?php endif; ?>

                <!-- Barang -->
                <h2 class="tp-form-section mt-5">Barang Dipesan</h2>
                <div class="tp-cart-list">
                    <?php foreach ($items as $item): ?>
                        <?php $meta = trim(implode(' · ', array_filter([$item['variant_name'], $item['dimension'], $item['finishing']])), ' ·'); ?>
                        <article class="tp-order-item">
                            <div>
                                <strong class="tp-cart-name"><?= esc($item['product_name']) ?></strong>
                                <p class="tp-cart-meta mb-0"><?= esc($meta) ?></p>
                                <small class="tp-muted"><?= rupiah($item['unit_price']) ?> &times; <?= (int) $item['quantity'] ?></small>
                            </div>
                            <strong class="tp-cart-price"><?= rupiah($item['subtotal']) ?></strong>
                        </article>
                    <?php endforeach; ?>
                </div>

                <!-- Alamat -->
                <h2 class="tp-form-section mt-5">Alamat Pengiriman</h2>
                <div class="tp-address">
                    <strong><?= esc($order['recipient_name']) ?></strong>
                    <span><?= esc($order['recipient_phone']) ?></span>
                    <p><?= nl2br(esc($order['shipping_address'])) ?></p>
                    <p><?= esc($order['city']) ?> <?= esc($order['postal_code']) ?></p>
                    <?php if (! empty($order['note'])): ?>
                        <p class="tp-muted mb-0">Catatan: <?= esc($order['note']) ?></p>
                    <?php endif; ?>
                </div>

                <!-- Ulasan (hanya untuk pesanan selesai) -->
                <?php if ($order['order_status'] === 'completed' && ! empty($reviewable)): ?>
                    <h2 class="tp-form-section mt-5" id="ulasan">Ulasan Produk</h2>
                    <p class="tp-muted small mb-3">Pesananmu sudah selesai. Bagikan pengalamanmu agar membantu pelanggan lain.</p>

                    <div class="tp-review-list">
                        <?php foreach ($reviewable as $product): ?>
                            <?php
                            $pid    = (int) $product['product_id'];
                            $review = $reviews[$pid] ?? null;
                            $isOld  = (int) ($oldReview['product_id'] ?? 0) === $pid;
                            $oldRating  = $isOld ? (int) ($oldReview['rating'] ?? 0) : 0;
                            $oldComment = $isOld ? (string) ($oldReview['comment'] ?? '') : '';
                            ?>
                            <div class="tp-review-box">
                                <strong class="tp-cart-name"><?= esc($product['product_name']) ?></strong>

                                <?php if ($review !== null): ?>
                                    <div class="tp-review-done">
                                        <?= star_rating((int) $review['rating']) ?>
                                        <p>&ldquo;<?= esc($review['comment']) ?>&rdquo;</p>
                                        <small class="tp-muted">
                                            <i class="bi bi-check-circle"></i> Ulasanmu terkirim pada <?= esc(tanggal_id($review['created_at'], false)) ?>
                                        </small>
                                    </div>
                                <?php else: ?>
                                    <form action="<?= base_url('pesanan/' . $order['order_number'] . '/ulasan') ?>" method="post" novalidate>
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="product_id" value="<?= $pid ?>">

                                        <p class="tp-label mt-2 mb-1">Rating</p>
                                        <div class="tp-rate">
                                            <?php for ($i = 5; $i >= 1; $i--): ?>
                                                <input type="radio" id="rate-<?= $pid ?>-<?= $i ?>" name="rating" value="<?= $i ?>"
                                                       <?= $oldRating === $i ? 'checked' : '' ?>>
                                                <label for="rate-<?= $pid ?>-<?= $i ?>" title="<?= $i ?> bintang">
                                                    <i class="bi bi-star-fill"></i>
                                                    <span class="visually-hidden"><?= $i ?> bintang</span>
                                                </label>
                                            <?php endfor; ?>
                                        </div>

                                        <label class="tp-label mt-3" for="comment-<?= $pid ?>">Ulasan</label>
                                        <textarea id="comment-<?= $pid ?>" name="comment" rows="3" maxlength="1000"
                                                  class="tp-input"
                                                  placeholder="Ceritakan kualitas, finishing, dan pengerjaannya..."><?= esc($oldComment) ?></textarea>

                                        <button type="submit" class="btn-tp btn-tp-sm mt-3">Kirim Ulasan</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- ===== KANAN ===== -->
            <aside>
                <div class="tp-summary mb-4">
                    <h2 class="tp-summary-title">Ringkasan Pembayaran</h2>
                    <div class="tp-summary-row">
                        <span>SubTotal (<?= $itemCount ?> Item)</span>
                        <span><?= rupiah($order['subtotal']) ?></span>
                    </div>
                    <div class="tp-summary-row">
                        <span>Ongkos Kirim &amp; Pasang</span>
                        <span><?= rupiah($order['shipping_cost']) ?></span>
                    </div>
                    <div class="tp-summary-row tp-summary-total mb-0">
                        <strong>Total</strong>
                        <strong><?= rupiah($order['total']) ?></strong>
                    </div>
                </div>

                <?= view('components/payment_instructions', ['order' => $order]) ?>
            </aside>
        </div>
    </div>
</section>
<?= $this->endSection() ?>