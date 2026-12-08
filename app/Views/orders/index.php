<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $nothing = empty($orders) && empty($requests); ?>

<section class="tp-section tp-section-cart">
    <div class="tp-container">

        <p class="tp-eyebrow tp-eyebrow-wide">Pesananmu</p>
        <h1 class="tp-title tp-title-xl mb-5">Lacak Pesanan</h1>

        <?php if ($nothing): ?>
            <div class="tp-empty">
                <i class="bi bi-box-seam"></i>
                <h2>Belum ada pesanan</h2>
                <p>Pesanan dan pengajuan custom yang kamu buat akan muncul di sini.</p>
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="<?= base_url('katalog') ?>" class="btn-tp">Lihat Katalog</a>
                    <a href="<?= base_url('custom') ?>" class="btn-tp-outline">Ajukan Custom</a>
                </div>
            </div>
        <?php endif; ?>

        <?php if (! empty($orders)): ?>
            <h2 class="tp-form-section tp-list-heading">Pesanan Produk</h2>
            <div class="tp-order-list">
                <?php foreach ($orders as $order): ?>
                    <article class="tp-order-card">
                        <div class="tp-order-head">
                            <div>
                                <strong class="tp-order-no">#<?= esc($order['order_number']) ?></strong>
                                <small><?= esc(tanggal_id($order['created_at'])) ?></small>
                            </div>
                            <div class="tp-order-badges">
                                <span class="tp-badge <?= status_class($order['order_status']) ?>">
                                    <?= esc(order_status_label($order['order_status'])) ?>
                                </span>
                                <span class="tp-badge <?= status_class($order['payment_status']) ?>">
                                    <?= esc(payment_status_label($order['payment_status'])) ?>
                                </span>
                            </div>
                        </div>

                        <div class="tp-order-foot">
                            <div>
                                <span class="tp-muted">
                                    <?= (int) ($counts[(int) $order['id']] ?? 0) ?> barang &middot;
                                    <?= esc(payment_method_label($order['payment_method'])) ?>
                                </span>
                                <strong class="tp-order-total"><?= rupiah($order['total']) ?></strong>
                            </div>
                            <a href="<?= base_url('pesanan/' . $order['order_number']) ?>" class="btn-tp-outline btn-tp-sm">Lihat Detail</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (! empty($requests)): ?>
            <h2 class="tp-form-section tp-list-heading <?= ! empty($orders) ? 'mt-5' : '' ?>">Pengajuan Custom</h2>
            <div class="tp-order-list">
                <?php foreach ($requests as $request): ?>
                    <article class="tp-order-card">
                        <div class="tp-order-head">
                            <div>
                                <strong class="tp-order-no">#<?= esc($request['request_number']) ?></strong>
                                <small><?= esc(tanggal_id($request['created_at'])) ?></small>
                            </div>
                            <div class="tp-order-badges">
                                <span class="tp-badge <?= custom_status_class($request['status']) ?>">
                                    <?= esc(custom_status_label($request['status'])) ?>
                                </span>
                            </div>
                        </div>

                        <div class="tp-order-foot">
                            <div>
                                <span class="tp-muted tp-clamp"><?= esc(mb_strimwidth($request['description'], 0, 90, '…')) ?></span>
                                <?php if ($request['quoted_price'] !== null): ?>
                                    <strong class="tp-order-total">Penawaran: <?= rupiah($request['quoted_price']) ?></strong>
                                <?php endif; ?>
                            </div>
                            <a href="<?= base_url('pengajuan/' . $request['request_number']) ?>" class="btn-tp-outline btn-tp-sm">Lihat Detail</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>
</section>
<?= $this->endSection() ?>