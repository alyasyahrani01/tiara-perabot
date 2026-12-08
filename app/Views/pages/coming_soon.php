<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="tp-section tp-center">
    <div class="tp-container">
        <p class="tp-eyebrow"><?= esc($eyebrow ?? 'Segera Hadir') ?></p>
        <h1 class="tp-title tp-title-xl"><?= esc($pageTitle ?? 'Halaman') ?></h1>
        <p class="tp-lead mx-auto">
            Halaman ini sedang disiapkan dan akan dibuat pada fase berikutnya.
        </p>
        <a href="<?= base_url() ?>" class="btn-tp mt-4">Kembali ke Beranda</a>
    </div>
</section>
<?= $this->endSection() ?>