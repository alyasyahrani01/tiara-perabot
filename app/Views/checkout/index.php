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

<section class="tp-section tp-section-cart">
    <div class="tp-container">

        <p class="tp-eyebrow tp-eyebrow-wide">Langkah Terakhir</p>
        <h1 class="tp-title tp-title-xl mb-5">Checkout</h1>

        <form action="<?= base_url('checkout') ?>" method="post" id="checkoutForm" novalidate>
            <?= csrf_field() ?>
            <input type="hidden" name="cart_signature" value="<?= esc($signature, 'attr') ?>">

            <div class="tp-cart-layout">

                <!-- ===== FORM ===== -->
                <div>
                    <h2 class="tp-form-section">Alamat Pengiriman</h2>

                    <div class="tp-form-grid">
                        <div class="tp-field">
                            <label class="tp-label" for="recipient_name">Nama Penerima</label>
                            <input type="text" id="recipient_name" name="recipient_name"
                                   class="tp-input <?= $invalid('recipient_name') ?>"
                                   value="<?= $val('recipient_name') ?>" autocomplete="name">
                            <?= $err('recipient_name') ?>
                        </div>

                        <div class="tp-field">
                            <label class="tp-label" for="recipient_phone">No.HP</label>
                            <input type="tel" id="recipient_phone" name="recipient_phone"
                                   class="tp-input <?= $invalid('recipient_phone') ?>"
                                   value="<?= $val('recipient_phone') ?>" autocomplete="tel">
                            <?= $err('recipient_phone') ?>
                        </div>

                        <div class="tp-field tp-col-full">
                            <label class="tp-label" for="shipping_address">Alamat Lengkap</label>
                            <textarea id="shipping_address" name="shipping_address" rows="3"
                                      class="tp-input <?= $invalid('shipping_address') ?>"
                                      autocomplete="street-address"><?= esc($old['shipping_address'] ?? '') ?></textarea>
                            <?= $err('shipping_address') ?>
                        </div>

                        <div class="tp-field">
                            <label class="tp-label" for="city">Kota</label>
                            <input type="text" id="city" name="city"
                                   class="tp-input <?= $invalid('city') ?>"
                                   value="<?= $val('city') ?>" autocomplete="address-level2">
                            <?= $err('city') ?>
                        </div>

                        <div class="tp-field">
                            <label class="tp-label" for="postal_code">Kode Pos</label>
                            <input type="text" id="postal_code" name="postal_code" inputmode="numeric" maxlength="5"
                                   class="tp-input <?= $invalid('postal_code') ?>"
                                   value="<?= $val('postal_code') ?>" autocomplete="postal-code">
                            <?= $err('postal_code') ?>
                        </div>

                        <div class="tp-field tp-col-full">
                            <label class="tp-label" for="note">Catatan (Opsional)</label>
                            <textarea id="note" name="note" rows="3"
                                      class="tp-input <?= $invalid('note') ?>"
                                      placeholder="mis: hubungi sebelum pengiriman"><?= esc($old['note'] ?? '') ?></textarea>
                            <?= $err('note') ?>
                        </div>
                    </div>

                    <h2 class="tp-form-section mt-5">Metode Pembayaran</h2>

                    <div class="tp-pay-grid">
                        <?php foreach ($methods as $key => $method): ?>
                            <label class="tp-pay <?= ($old['payment_method'] ?? '') === $key ? 'is-selected' : '' ?>">
                                <input type="radio" name="payment_method" value="<?= esc($key, 'attr') ?>"
                                       <?= ($old['payment_method'] ?? '') === $key ? 'checked' : '' ?>>
                                <span class="tp-pay-text">
                                    <strong><?= esc($method[0]) ?></strong>
                                    <small><?= esc($method[1]) ?></small>
                                </span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    <?= $err('payment_method') ?>
                    <p class="tp-hint mt-3">Pembayaran di website ini adalah simulasi untuk demonstrasi.</p>
                </div>

                <!-- ===== RINGKASAN ===== -->
                <aside class="tp-summary">
                    <h2 class="tp-summary-title">Ringkasan Pesanan</h2>

                    <?php foreach ($items as $item): ?>
                        <div class="tp-summary-item">
                            <div>
                                <strong><?= esc($item['product_name']) ?></strong>
                                <small><?= esc($item['variant_name']) ?> &times; <?= (int) $item['quantity'] ?></small>
                            </div>
                            <span><?= rupiah($item['line_total']) ?></span>
                        </div>
                    <?php endforeach; ?>

                    <div class="tp-summary-sep"></div>

                    <div class="tp-summary-row">
                        <span>SubTotal (<?= (int) $summary['count'] ?> Item)</span>
                        <span><?= rupiah($summary['subtotal']) ?></span>
                    </div>
                    <div class="tp-summary-row">
                        <span>Ongkos Kirim &amp; Pasang</span>
                        <span><?= rupiah($summary['shipping']) ?></span>
                    </div>
                    <div class="tp-summary-row tp-summary-total">
                        <strong>Total</strong>
                        <strong><?= rupiah($summary['total']) ?></strong>
                    </div>

                    <button type="submit" class="btn-tp btn-tp-block" id="payButton">Bayar Sekarang</button>
                    <p class="tp-summary-note">Pesananmu tersimpan aman di sistem Tiara Perabot.</p>
                    <a href="<?= base_url('keranjang') ?>" class="tp-summary-back">Kembali ke keranjang</a>
                </aside>

            </div>
        </form>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    (function () {
        'use strict';

        var form   = document.getElementById('checkoutForm');
        var button = document.getElementById('payButton');
        var radios = document.querySelectorAll('input[name="payment_method"]');

        // Tandai kartu metode pembayaran yang dipilih
        function refreshPay() {
            radios.forEach(function (radio) {
                var card = radio.closest('.tp-pay');
                if (card) card.classList.toggle('is-selected', radio.checked);
            });
        }
        radios.forEach(function (radio) { radio.addEventListener('change', refreshPay); });
        refreshPay();

        // Cegah klik ganda pada tombol Bayar Sekarang
        if (form && button) {
            form.addEventListener('submit', function () {
                button.disabled = true;
                button.textContent = 'Memproses...';
            });
        }
    })();
</script>
<?= $this->endSection() ?>