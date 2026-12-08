<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>
<?php
$errors = session('errors') ?? [];
$old    = session('old') ?? [];
?>

<p class="tp-eyebrow">Selamat datang kembali</p>
<h1 class="tp-auth-title">Masuk</h1>

<form action="<?= base_url('login') ?>" method="post" novalidate>
    <?= csrf_field() ?>

    <div class="tp-field">
        <label class="tp-label" for="identifier">Email atau No.HP</label>
        <input type="text" id="identifier" name="identifier"
               class="tp-input <?= isset($errors['identifier']) ? 'is-invalid' : '' ?>"
               value="<?= esc($old['identifier'] ?? '') ?>"
               autocomplete="username" autofocus>
        <?php if (isset($errors['identifier'])): ?>
            <div class="tp-field-error"><?= esc($errors['identifier']) ?></div>
        <?php endif; ?>
    </div>

    <div class="tp-field">
        <label class="tp-label" for="password">Kata Sandi</label>
        <div class="tp-password">
            <input type="password" id="password" name="password"
                   class="tp-input <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                   autocomplete="current-password">
            <button type="button" class="tp-password-toggle" data-toggle-password="password" aria-label="Tampilkan kata sandi">
                <i class="bi bi-eye"></i>
            </button>
        </div>
        <?php if (isset($errors['password'])): ?>
            <div class="tp-field-error"><?= esc($errors['password']) ?></div>
        <?php endif; ?>
    </div>

    <div class="text-end mb-3">
        <a href="#" class="tp-auth-small">Lupa Kata Sandi?</a>
    </div>

    <button type="submit" class="btn-tp btn-tp-block">Masuk</button>

    <p class="tp-auth-switch">
        Belum punya akun?
        <a href="<?= base_url('register') ?>"><strong>Daftar Sekarang</strong></a>
    </p>
</form>
<?= $this->endSection() ?>