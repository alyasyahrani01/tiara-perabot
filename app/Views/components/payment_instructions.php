<?php
$site   = config('Site');
$method = $order['payment_method'];
$status = $order['payment_status'];
$total  = rupiah($order['total']);
?>
<div class="tp-pay-box">
    <p class="tp-pay-sim">
        <i class="bi bi-info-circle"></i>
        Pembayaran ini hanya <strong>simulasi</strong> untuk demonstrasi. Tidak ada transaksi bank yang sebenarnya.
    </p>

    <h3 class="tp-pay-title">
        <?= esc(payment_method_label($method)) ?>
        <span class="tp-badge <?= status_class($status) ?>"><?= esc(payment_status_label($status)) ?></span>
    </h3>

    <?php if ($status === 'paid'): ?>
        <p class="mb-0">
            Pembayaran sudah dikonfirmasi pada <strong><?= esc(tanggal_id($order['paid_at'])) ?></strong>.
            Terima kasih!
        </p>

    <?php elseif ($status === 'cod_pending'): ?>
        <p class="mb-2">
            Kamu memilih bayar di tempat. Siapkan pembayaran sebesar <strong><?= $total ?></strong>
            saat furniture tiba dan dipasang.
        </p>
        <p class="mb-0 tp-muted small">Tim kami akan menghubungi nomor penerima untuk konfirmasi jadwal.</p>

    <?php elseif ($status === 'waiting_payment'): ?>

        <?php if ($method === 'transfer_bank'): ?>
            <p class="mb-3">Transfer tepat sebesar <strong><?= $total ?></strong> ke salah satu rekening (dummy) berikut:</p>
            <ul class="tp-bank-list">
                <?php foreach ($site->bankAccounts as $bank): ?>
                    <li>
                        <strong><?= esc($bank['bank']) ?></strong>
                        <span><?= esc($bank['number']) ?></span>
                        <small>a.n. <?= esc($bank['name']) ?></small>
                    </li>
                <?php endforeach; ?>
            </ul>
            <p class="mb-3 tp-muted small">Cantumkan nomor pesanan <strong><?= esc($order['order_number']) ?></strong> pada berita transfer.</p>

        <?php elseif ($method === 'virtual_account'): ?>
            <p class="mb-2">Bayar sebesar <strong><?= $total ?></strong> ke nomor Virtual Account (dummy) berikut:</p>
            <p class="tp-va-number"><?= esc(implode(' ', str_split((string) $order['payment_reference'], 4))) ?></p>

        <?php elseif ($method === 'qris'): ?>
            <p class="mb-3">Scan kode QRIS (dummy) berikut untuk membayar <strong><?= $total ?></strong>:</p>
            <div class="tp-qris" aria-label="Kode QRIS simulasi">
                <i class="bi bi-qr-code"></i>
                <small><?= esc($order['payment_reference']) ?></small>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('pesanan/' . $order['order_number'] . '/bayar') ?>" method="post">
            <?= csrf_field() ?>
            <button type="submit" class="btn-tp btn-tp-sm">Konfirmasi Pembayaran (Simulasi)</button>
        </form>
        <p class="mt-2 mb-0 tp-muted small">Tekan tombol ini untuk mensimulasikan pembayaran berhasil.</p>

    <?php else: ?>
        <p class="mb-0">Status pembayaran: <?= esc(payment_status_label($status)) ?>.</p>
    <?php endif; ?>
</div>