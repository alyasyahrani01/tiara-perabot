<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>
<?php
$errors = session('errors') ?? [];
$old    = session('old') ?? [];
?>

<p class="tp-eyebrow">Bergabung bersama kami</p>
<h1 class="tp-auth-title">Buat Akun</h1>

<form action="<?= base_url('register') ?>" method="post" novalidate>
    <?= csrf_field() ?>

    <div class="tp-field">
        <label class="tp-label" for="name">Nama Lengkap</label>
        <input type="text" id="name" name="name"
               class="tp-input <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
               value="<?= esc($old['name'] ?? '') ?>"
               autocomplete="name" autofocus>
        <?php if (isset($errors['name'])): ?>
            <div class="tp-field-error"><?= esc($errors['name']) ?></div>
        <?php endif; ?>
    </div>

    <div class="tp-field">
        <label class="tp-label" for="identifier">Email atau No.HP</label>
        <input type="text" id="identifier" name="identifier"
               class="tp-input <?= isset($errors['identifier']) ? 'is-invalid' : '' ?>"
               value="<?= esc($old['identifier'] ?? '') ?>"
               autocomplete="username">
        <?php if (isset($errors['identifier'])): ?>
            <div class="tp-field-error"><?= esc($errors['identifier']) ?></div>
        <?php else: ?>
            <div class="tp-hint">Contoh: nama@email.com atau 081234567890</div>
        <?php endif; ?>
    </div>

    <div class="tp-field">
        <label class="tp-label" for="password">Kata Sandi</label>
        <div class="tp-password">
            <input type="password" id="password" name="password"
                   class="tp-input <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                   autocomplete="new-password">
            <button type="button" class="tp-password-toggle" data-toggle-password="password" aria-label="Tampilkan kata sandi">
                <i class="bi bi-eye"></i>
            </button>
        </div>
        <?php if (isset($errors['password'])): ?>
            <div class="tp-field-error"><?= esc($errors['password']) ?></div>
        <?php else: ?>
            <div class="tp-hint">Minimal 8 karakter, kombinasi huruf dan angka.</div>
        <?php endif; ?>
    </div>

    <div class="tp-field">
        <label class="tp-label" for="password_confirm">Konfirmasi Kata Sandi</label>
        <div class="tp-password">
            <input type="password" id="password_confirm" name="password_confirm"
                   class="tp-input <?= isset($errors['password_confirm']) ? 'is-invalid' : '' ?>"
                   autocomplete="new-password">
            <button type="button" class="tp-password-toggle" data-toggle-password="password_confirm" aria-label="Tampilkan kata sandi">
                <i class="bi bi-eye"></i>
            </button>
        </div>
        <?php if (isset($errors['password_confirm'])): ?>
            <div class="tp-field-error"><?= esc($errors['password_confirm']) ?></div>
        <?php endif; ?>
    </div>

    <p class="tp-auth-small mb-3">
        Dengan mendaftar, kamu menyetujui <a href="#">Syarat &amp; Ketentuan</a>
        dan <a href="#">Kebijakan Privasi</a> Tiara Perabot.
    </p>

    <button type="submit" class="btn-tp btn-tp-block">Daftar</button>

    <p class="tp-auth-switch">
        Sudah punya akun?
        <a href="<?= base_url('login') ?>"><strong>Masuk</strong></a>
    </p>
</form>
<?= $this->endSection() ?>