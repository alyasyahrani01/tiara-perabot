<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$errors = session('errors') ?? [];
$old    = session('old') ?? $defaults;
$val    = static fn (string $key): string => esc($old[$key] ?? '', 'attr');
$err    = static function (string $key) use ($errors): string {
    return isset($errors[$key]) ? '<div class="tp-field-error">' . esc($errors[$key]) . '</div>' : '';
};
$invalid = static fn (string $key): string => isset($errors[$key]) ? 'is-invalid' : '';
?>

<section class="tp-section tp-section-detail">
    <div class="tp-container">

        <nav class="tp-breadcrumb" aria-label="Breadcrumb">
            <a href="<?= base_url('katalog') ?>">Katalog</a>
            <span>&rsaquo;</span>
            <strong>Pengajuan Custom</strong>
        </nav>

        <div class="tp-custom-layout">

            <!-- ===== KIRI: PENJELASAN ===== -->
            <div>
                <p class="tp-eyebrow tp-eyebrow-wide">Di Luar Paket Tersedia</p>
                <h1 class="tp-title tp-title-xl">Ajukan<br>Furniture Custom</h1>
                <p class="tp-lead">
                    Punya kebutuhan yang lebih spesifik? Ceritakan visi dan ukuranmu,
                    tim kami akan menyusun penawaran harga yang transparan dan sesuai budget.
                </p>

                <ol class="tp-custom-steps">
                    <li>
                        <span class="tp-step-num">01</span>
                        <div><strong>Isi Formulir</strong><span>Deskripsikan kebutuhanmu dengan detail sebisa mungkin.</span></div>
                    </li>
                    <li>
                        <span class="tp-step-num">02</span>
                        <div><strong>Tim Meninjau</strong><span>Kami akan mempelajari kebutuhanmu dalam 1×24 jam kerja.</span></div>
                    </li>
                    <li>
                        <span class="tp-step-num">03</span>
                        <div><strong>Terima Penawaran</strong><span>Kamu menerima penawaran harga yang transparan dan sesuai budget.</span></div>
                    </li>
                    <li>
                        <span class="tp-step-num">04</span>
                        <div><strong>Konfirmasi &amp; Produksi</strong><span>Setelah kamu setuju, produksi dimulai dan statusnya bisa dilacak.</span></div>
                    </li>
                </ol>
            </div>

            <!-- ===== KANAN: FORM ===== -->
            <form action="<?= base_url('custom') ?>" method="post" enctype="multipart/form-data" id="customForm" novalidate>
                <?= csrf_field() ?>

                <div class="tp-field">
                    <label class="tp-label" for="description">Deskripsi Kebutuhan <span aria-hidden="true">*</span></label>
                    <textarea id="description" name="description" rows="6" maxlength="2000"
                              class="tp-input <?= $invalid('description') ?>"
                              placeholder="Contoh: lemari 3 pintu untuk kamar anak, warna putih tulang, ada rak terbuka di sisi kanan..."><?= esc($old['description'] ?? '') ?></textarea>
                    <?= $err('description') ?>
                </div>

                <div class="tp-form-grid">
                    <div class="tp-field">
                        <label class="tp-label" for="length_cm">Panjang (cm)</label>
                        <input type="text" id="length_cm" name="length_cm" inputmode="decimal"
                               class="tp-input <?= $invalid('length_cm') ?>" value="<?= $val('length_cm') ?>" placeholder="mis. 120">
                        <?= $err('length_cm') ?>
                    </div>
                    <div class="tp-field">
                        <label class="tp-label" for="width_cm">Lebar (cm)</label>
                        <input type="text" id="width_cm" name="width_cm" inputmode="decimal"
                               class="tp-input <?= $invalid('width_cm') ?>" value="<?= $val('width_cm') ?>" placeholder="mis. 60">
                        <?= $err('width_cm') ?>
                    </div>
                    <div class="tp-field">
                        <label class="tp-label" for="height_cm">Tinggi (cm)</label>
                        <input type="text" id="height_cm" name="height_cm" inputmode="decimal"
                               class="tp-input <?= $invalid('height_cm') ?>" value="<?= $val('height_cm') ?>" placeholder="mis. 200">
                        <?= $err('height_cm') ?>
                    </div>
                    <div class="tp-field">
                        <label class="tp-label" for="budget">Budget Perkiraan (Rp)</label>
                        <input type="text" id="budget" name="budget" inputmode="numeric"
                               class="tp-input <?= $invalid('budget') ?>" value="<?= $val('budget') ?>" placeholder="mis. 5000000">
                        <?= $err('budget') ?>
                    </div>
                </div>

                <div class="tp-field">
                    <label class="tp-label" for="reference_image">Foto Referensi (Opsional)</label>
                    <label class="tp-file <?= $invalid('reference_image') ?>" for="reference_image">
                        <input type="file" id="reference_image" name="reference_image" accept="image/jpeg,image/png,image/webp">
                        <i class="bi bi-cloud-arrow-up"></i>
                        <span id="fileName">Pilih foto (JPG, PNG, atau WEBP, maks. 2 MB)</span>
                    </label>
                    <?= $err('reference_image') ?>
                </div>

                <h2 class="tp-form-section tp-form-section-top">Data Kontak</h2>

                <div class="tp-form-grid">
                    <div class="tp-field">
                        <label class="tp-label" for="contact_name">Nama</label>
                        <input type="text" id="contact_name" name="contact_name"
                               class="tp-input <?= $invalid('contact_name') ?>" value="<?= $val('contact_name') ?>" autocomplete="name">
                        <?= $err('contact_name') ?>
                    </div>
                    <div class="tp-field">
                        <label class="tp-label" for="contact_phone">No. WhatsApp</label>
                        <input type="tel" id="contact_phone" name="contact_phone"
                               class="tp-input <?= $invalid('contact_phone') ?>" value="<?= $val('contact_phone') ?>" autocomplete="tel">
                        <?= $err('contact_phone') ?>
                    </div>
                    <div class="tp-field tp-col-full">
                        <label class="tp-label" for="contact_email">Email</label>
                        <input type="email" id="contact_email" name="contact_email"
                               class="tp-input <?= $invalid('contact_email') ?>" value="<?= $val('contact_email') ?>" autocomplete="email">
                        <?= $err('contact_email') ?>
                    </div>
                    <div class="tp-field tp-col-full">
                        <label class="tp-label" for="city">Kota / Lokasi</label>
                        <input type="text" id="city" name="city"
                               class="tp-input <?= $invalid('city') ?>" value="<?= $val('city') ?>" autocomplete="address-level2">
                        <?= $err('city') ?>
                    </div>
                </div>

                <p class="tp-note">
                    Setelah pengajuan dikirim, admin akan meninjau kebutuhanmu dan memberikan penawaran harga
                    melalui sistem Tiara Perabot. Kamu bisa memantau status pengajuan di halaman Lacak Pesanan.
                </p>

                <button type="submit" class="btn-tp btn-tp-block" id="customSubmit">Kirim Pengajuan Custom</button>
            </form>

        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    (function () {
        'use strict';

        var input  = document.getElementById('reference_image');
        var label  = document.getElementById('fileName');
        var form   = document.getElementById('customForm');
        var submit = document.getElementById('customSubmit');
        var MAX    = 2 * 1024 * 1024;
        var DEFAULT_TEXT = 'Pilih foto (JPG, PNG, atau WEBP, maks. 2 MB)';

        // Tampilkan nama file dan cek ukuran sebelum dikirim
        if (input && label) {
            input.addEventListener('change', function () {
                var file = input.files && input.files[0];

                if (!file) {
                    label.textContent = DEFAULT_TEXT;
                    return;
                }
                if (file.size > MAX) {
                    window.alert('Ukuran foto maksimal 2 MB. Silakan pilih foto yang lebih kecil.');
                    input.value = '';
                    label.textContent = DEFAULT_TEXT;
                    return;
                }
                label.textContent = file.name;
            });
        }

        // Cegah klik ganda saat mengirim
        if (form && submit) {
            form.addEventListener('submit', function () {
                submit.disabled = true;
                submit.textContent = 'Mengirim...';
            });
        }
    })();
</script>
<?= $this->endSection() ?>