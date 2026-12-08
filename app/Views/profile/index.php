<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$errors   = session('errors') ?? [];
$pwErrors = session('pw_errors') ?? [];
$old      = session('old') ?? [
    'name'  => $user['name'],
    'email' => $user['email'] ?? '',
    'phone' => $user['phone'] ?? '',
];

$val = static fn (string $key): string => esc($old[$key] ?? '', 'attr');

$err = static function (array $bag, string $key): string {
    return isset($bag[$key]) ? '<div class="tp-field-error">' . esc($bag[$key]) . '</div>' : '';
};
$invalid = static fn (array $bag, string $key): string => isset($bag[$key]) ? 'is-invalid' : '';

$initial = mb_strtoupper(mb_substr($user['name'], 0, 1));
?>

<section class="tp-section tp-section-cart">
    <div class="tp-container">

        <p class="tp-eyebrow tp-eyebrow-wide">Akun Saya</p>
        <h1 class="tp-title tp-title-xl mb-5">Profil Saya</h1>

        <div class="tp-cart-layout">

            <!-- ===== KIRI: FORM ===== -->
            <div>

                <!-- Data akun -->
                <h2 class="tp-form-section">Data Akun</h2>

                <form action="<?= base_url('profil') ?>" method="post" novalidate>
                    <?= csrf_field() ?>

                    <div class="tp-form-grid">
                        <div class="tp-field tp-col-full">
                            <label class="tp-label" for="name">Nama Lengkap</label>
                            <input type="text" id="name" name="name"
                                   class="tp-input <?= $invalid($errors, 'name') ?>"
                                   value="<?= $val('name') ?>" autocomplete="name">
                            <?= $err($errors, 'name') ?>
                        </div>

                        <div class="tp-field">
                            <label class="tp-label" for="email">Email</label>
                            <input type="email" id="email" name="email"
                                   class="tp-input <?= $invalid($errors, 'email') ?>"
                                   value="<?= $val('email') ?>" autocomplete="email">
                            <?= $err($errors, 'email') ?>
                        </div>

                        <div class="tp-field">
                            <label class="tp-label" for="phone">No.HP</label>
                            <input type="tel" id="phone" name="phone"
                                   class="tp-input <?= $invalid($errors, 'phone') ?>"
                                   value="<?= $val('phone') ?>" autocomplete="tel">
                            <?= $err($errors, 'phone') ?>
                        </div>
                    </div>

                    <p class="tp-hint mb-3">
                        Email atau No.HP dipakai untuk masuk. Isi minimal salah satunya.
                    </p>

                    <button type="submit" class="btn-tp">Simpan Perubahan</button>
                </form>

                <!-- Ubah kata sandi -->
                <h2 class="tp-form-section mt-5" id="password">Ubah Kata Sandi</h2>

                <form action="<?= base_url('profil/password') ?>" method="post" novalidate>
                    <?= csrf_field() ?>

                    <div class="tp-field">
                        <label class="tp-label" for="current_password">Kata Sandi Saat Ini</label>
                        <div class="tp-password">
                            <input type="password" id="current_password" name="current_password"
                                   class="tp-input <?= $invalid($pwErrors, 'current_password') ?>"
                                   autocomplete="current-password">
                            <button type="button" class="tp-password-toggle" data-toggle-password="current_password" aria-label="Tampilkan kata sandi">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <?= $err($pwErrors, 'current_password') ?>
                    </div>

                    <div class="tp-field">
                        <label class="tp-label" for="new_password">Kata Sandi Baru</label>
                        <div class="tp-password">
                            <input type="password" id="new_password" name="new_password"
                                   class="tp-input <?= $invalid($pwErrors, 'new_password') ?>"
                                   autocomplete="new-password">
                            <button type="button" class="tp-password-toggle" data-toggle-password="new_password" aria-label="Tampilkan kata sandi">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <?php if (isset($pwErrors['new_password'])): ?>
                            <?= $err($pwErrors, 'new_password') ?>
                        <?php else: ?>
                            <div class="tp-hint">Minimal 8 karakter, kombinasi huruf dan angka.</div>
                        <?php endif; ?>
                    </div>

                    <div class="tp-field">
                        <label class="tp-label" for="new_password_confirm">Konfirmasi Kata Sandi Baru</label>
                        <div class="tp-password">
                            <input type="password" id="new_password_confirm" name="new_password_confirm"
                                   class="tp-input <?= $invalid($pwErrors, 'new_password_confirm') ?>"
                                   autocomplete="new-password">
                            <button type="button" class="tp-password-toggle" data-toggle-password="new_password_confirm" aria-label="Tampilkan kata sandi">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <?= $err($pwErrors, 'new_password_confirm') ?>
                    </div>

                    <button type="submit" class="btn-tp-outline">Ubah Kata Sandi</button>
                </form>
            </div>

            <!-- ===== KANAN: RINGKASAN AKUN ===== -->
            <aside>
                <div class="tp-profile-card">
                    <div class="tp-avatar" aria-hidden="true"><?= esc($initial) ?></div>
                    <h2 class="tp-profile-name"><?= esc($user['name']) ?></h2>

                    <?php if (! empty($user['email'])): ?>
                        <p class="tp-profile-line"><i class="bi bi-envelope"></i> <?= esc($user['email']) ?></p>
                    <?php endif; ?>
                    <?php if (! empty($user['phone'])): ?>
                        <p class="tp-profile-line"><i class="bi bi-telephone"></i> <?= esc($user['phone']) ?></p>
                    <?php endif; ?>
                    <p class="tp-profile-line tp-muted">
                        <i class="bi bi-calendar3"></i> Bergabung sejak <?= esc(tanggal_id($user['created_at'], false)) ?>
                    </p>

                    <div class="tp-profile-stats">
                        <div><strong><?= (int) $orderCount ?></strong><span>Pesanan</span></div>
                        <div><strong><?= (int) $requestCount ?></strong><span>Pengajuan Custom</span></div>
                    </div>

                    <nav class="tp-profile-links" aria-label="Pintasan akun">
                        <a href="<?= base_url('pesanan') ?>"><i class="bi bi-box-seam"></i> Lacak Pesanan <i class="bi bi-chevron-right"></i></a>
                        <a href="<?= base_url('keranjang') ?>"><i class="bi bi-cart2"></i> Keranjang Belanja <i class="bi bi-chevron-right"></i></a>
                        <a href="<?= base_url('custom') ?>"><i class="bi bi-pencil-square"></i> Ajukan Custom <i class="bi bi-chevron-right"></i></a>
                    </nav>
                </div>
            </aside>

        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Tombol tampil/sembunyikan kata sandi
    document.querySelectorAll('[data-toggle-password]').forEach(function (button) {
        button.addEventListener('click', function () {
            var input = document.getElementById(button.getAttribute('data-toggle-password'));
            if (!input) return;
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            button.querySelector('i').className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
            button.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        });
    });
</script>
<?= $this->endSection() ?>