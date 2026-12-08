<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $site = config('Site'); ?>

<!-- ===== PENGANTAR ===== -->
<section class="tp-section">
    <div class="tp-container tp-narrow tp-center">
        <p class="tp-eyebrow">Tentang Kami</p>
        <h1 class="tp-title tp-title-xl">Furniture yang dibuat <em>untuk rumahmu</em></h1>
        <p class="tp-lead mx-auto">
            <?= esc($site->name) ?> adalah toko furniture online yang menyediakan perabot kayu jati
            siap beli sekaligus layanan pembuatan furniture custom sesuai ukuran, bentuk, dan finishing
            yang kamu inginkan.
        </p>
    </div>
</section>

<!-- ===== KEUNGGULAN ===== -->
<section class="tp-section tp-section-beige">
    <div class="tp-container">
        <div class="tp-center mb-5">
            <p class="tp-eyebrow">Kenapa Kami</p>
            <h2 class="tp-title">Yang Kami Pegang</h2>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="tp-card">
                    <h3 class="tp-card-title">Bahan &amp; Pengerjaan</h3>
                    <p class="mb-0">
                        Kayu jati Grade A dengan sambungan mortise &amp; tenon, cat water-based
                        anti-jamur, dan engsel stainless steel.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="tp-card">
                    <h3 class="tp-card-title">Harga Transparan</h3>
                    <p class="mb-0">
                        Setiap paket punya ukuran, finishing, dan harga yang jelas.
                        Ongkos kirim dan pasang ditampilkan terpisah, tanpa biaya tersembunyi.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="tp-card">
                    <h3 class="tp-card-title">Status Bisa Dilacak</h3>
                    <p class="mb-0">
                        Pantau pesanan dan pengajuan custommu dari tahap diterima, produksi,
                        sampai selesai lewat halaman Lacak Pesanan.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== KONTAK ===== -->
<section class="tp-section">
    <div class="tp-container tp-narrow">
        <div class="tp-center mb-4">
            <p class="tp-eyebrow">Hubungi Kami</p>
            <h2 class="tp-title">Kontak &amp; Lokasi</h2>
        </div>

        <div class="tp-address">
            <div class="tp-kv"><span>Alamat</span><strong><?= esc($site->address) ?></strong></div>
            <div class="tp-kv"><span>WhatsApp / Telepon</span><strong><?= esc($site->phone) ?></strong></div>
            <div class="tp-kv mb-0"><span>Email</span><strong><?= esc($site->email) ?></strong></div>
        </div>

        <div class="d-flex flex-wrap justify-content-center gap-3 mt-4">
            <a href="<?= base_url('katalog') ?>" class="btn-tp">Lihat Katalog</a>
            <a href="<?= base_url('custom') ?>" class="btn-tp-outline">Ajukan Custom</a>
        </div>
    </div>
</section>
<?= $this->endSection() ?>