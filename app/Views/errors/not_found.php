<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="tp-section tp-center">
    <div class="tp-container">
        <p class="tp-eyebrow">Kesalahan 404</p>
        <h1 class="tp-title tp-title-xl">Halaman <em>tidak ditemukan</em></h1>
        <p class="tp-lead mx-auto">
            Alamat yang kamu tuju tidak tersedia atau sudah dipindahkan.
            Yuk, kembali menjelajahi koleksi furniture kami.
        </p>
        <div class="d-flex flex-wrap justify-content-center gap-3 mt-4">
            <a href="<?= base_url() ?>" class="btn-tp">Kembali ke Beranda</a>
            <a href="<?= base_url('katalog') ?>" class="btn-tp-outline">Lihat Katalog</a>
        </div>
    </div>
</section>
<?= $this->endSection() ?>