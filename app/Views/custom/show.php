<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$steps = [
    'submitted'     => 'Terkirim',
    'reviewing'     => 'Ditinjau',
    'quoted'        => 'Penawaran',
    'accepted'      => 'Disetujui',
    'in_production' => 'Produksi',
    'completed'     => 'Selesai',
];
$stepKeys  = array_keys($steps);
$status    = $request['status'];
$isStopped = in_array($status, ['rejected', 'cancelled'], true);
$currentIdx = array_search($status, $stepKeys, true);

$dims = array_filter([$request['length_cm'], $request['width_cm'], $request['height_cm']], static fn ($v) => $v !== null);
$dimText = $dims === []
    ? 'Belum ditentukan'
    : trim_decimal($request['length_cm']) . ' × ' . trim_decimal($request['width_cm']) . ' × ' . trim_decimal($request['height_cm']) . ' cm (P × L × T)';
?>

<section class="tp-section tp-section-cart">
    <div class="tp-container">

        <nav class="tp-breadcrumb" aria-label="Breadcrumb">
            <a href="<?= base_url('pesanan') ?>">Lacak Pesanan</a>
            <span>&rsaquo;</span>
            <strong>#<?= esc($request['request_number']) ?></strong>
        </nav>

        <p class="tp-eyebrow tp-eyebrow-wide">Pengajuan Custom</p>
        <h1 class="tp-title tp-title-xl">#<?= esc($request['request_number']) ?></h1>
        <p class="tp-muted mb-5">Dikirim pada <?= esc(tanggal_id($request['created_at'])) ?></p>

        <div class="tp-cart-layout">

            <!-- ===== KIRI ===== -->
            <div>
                <h2 class="tp-form-section">Status Pengajuan</h2>

                <?php if ($isStopped): ?>
                    <div class="alert alert-danger tp-alert">
                        Pengajuan ini <?= $status === 'rejected' ? 'tidak dapat kami kerjakan' : 'telah dibatalkan' ?>.
                    </div>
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

                <?php if (! empty($request['admin_note'])): ?>
                    <div class="tp-note mt-4">
                        <strong>Catatan dari tim Tiara Perabot:</strong><br>
                        <?= nl2br(esc($request['admin_note'])) ?>
                    </div>
                <?php endif; ?>

                <h2 class="tp-form-section mt-5">Kebutuhanmu</h2>
                <div class="tp-address">
                    <p class="mt-0"><?= nl2br(esc($request['description'])) ?></p>
                </div>

                <?php if (! empty($request['reference_image'])): ?>
                    <h2 class="tp-form-section mt-5">Foto Referensi</h2>
                    <a href="<?= base_url('pengajuan/' . $request['request_number'] . '/foto') ?>" target="_blank" rel="noopener">
                        <img class="tp-ref-photo" src="<?= base_url('pengajuan/' . $request['request_number'] . '/foto') ?>"
                             alt="Foto referensi pengajuan <?= esc($request['request_number'], 'attr') ?>">
                    </a>
                <?php endif; ?>
            </div>

            <!-- ===== KANAN ===== -->
            <aside>
                <div class="tp-summary mb-4">
                    <h2 class="tp-summary-title">Ringkasan</h2>

                    <div class="tp-summary-row">
                        <span>Status</span>
                        <span class="tp-badge <?= custom_status_class($status) ?>"><?= esc(custom_status_label($status)) ?></span>
                    </div>
                    <div class="tp-summary-row">
                        <span>Ukuran</span>
                        <span class="text-end"><?= esc($dimText) ?></span>
                    </div>
                    <div class="tp-summary-row">
                        <span>Budget perkiraan</span>
                        <span><?= $request['estimated_budget'] !== null ? rupiah($request['estimated_budget']) : 'Belum ditentukan' ?></span>
                    </div>

                    <?php if ($request['quoted_price'] !== null): ?>
                        <div class="tp-summary-row tp-summary-total mb-0">
                            <strong>Penawaran Harga</strong>
                            <strong><?= rupiah($request['quoted_price']) ?></strong>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="tp-summary">
                    <h2 class="tp-summary-title">Data Kontak</h2>
                    <div class="tp-kv"><span>Nama</span><strong><?= esc($request['contact_name']) ?></strong></div>
                    <div class="tp-kv"><span>WhatsApp</span><strong><?= esc($request['contact_phone']) ?></strong></div>
                    <?php if (! empty($request['contact_email'])): ?>
                        <div class="tp-kv"><span>Email</span><strong><?= esc($request['contact_email']) ?></strong></div>
                    <?php endif; ?>
                    <div class="tp-kv"><span>Kota / Lokasi</span><strong><?= esc($request['city']) ?></strong></div>
                </div>
            </aside>
        </div>
    </div>
</section>
<?= $this->endSection() ?>