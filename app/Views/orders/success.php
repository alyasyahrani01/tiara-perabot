<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="tp-section">
    <div class="tp-container tp-narrow tp-center">

        <div class="tp-success-icon"><i class="bi bi-check-circle"></i></div>
        <h1 class="tp-title tp-title-xl">Pesanan Diterima!</h1>

        <p class="tp-muted mb-1">Nomor pesanan kamu:</p>
        <p class="tp-order-number">#<?= esc($order['order_number']) ?></p>

        <p class="tp-lead mx-auto">
            <?php if ($order['payment_method'] === 'cod'): ?>
                Tim kami akan menghubungimu untuk konfirmasi. Siapkan pembayaran saat furniture tiba.
            <?php else: ?>
                Setelah pembayaran dikonfirmasi, pengerjaan akan segera dimulai.
            <?php endif; ?>
            Pantau statusnya di halaman Lacak Pesanan.
        </p>

        <div class="tp-left mt-4">
            <?= view('components/payment_instructions', ['order' => $order]) ?>
        </div>

        <div class="d-flex flex-wrap justify-content-center gap-3 mt-4">
            <a href="<?= base_url('pesanan/' . $order['order_number']) ?>" class="btn-tp">Lacak Status Pesanan</a>
            <a href="<?= base_url('katalog') ?>" class="btn-tp-outline">Lanjut Belanja</a>
        </div>

    </div>
</section>
<?= $this->endSection() ?>