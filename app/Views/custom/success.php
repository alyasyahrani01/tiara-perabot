<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="tp-section">
    <div class="tp-container tp-narrow tp-center">

        <div class="tp-success-icon"><i class="bi bi-check-circle"></i></div>
        <h1 class="tp-title tp-title-xl">Pengajuan Terkirim!</h1>

        <p class="tp-muted mb-1">Nomor pengajuan kamu:</p>
        <p class="tp-order-number">#<?= esc($request['request_number']) ?></p>

        <p class="tp-lead mx-auto">
            Terima kasih! Tim kami akan meninjau kebutuhanmu dan memberikan penawaran
            dalam 1×24 jam kerja. Pantau statusnya di halaman Lacak Pesanan.
        </p>

        <div class="d-flex flex-wrap justify-content-center gap-3 mt-4">
            <a href="<?= base_url('pengajuan/' . $request['request_number']) ?>" class="btn-tp">Lacak Status Pengajuan</a>
            <a href="<?= base_url() ?>" class="btn-tp-outline">Kembali ke Beranda</a>
        </div>

    </div>
</section>
<?= $this->endSection() ?>