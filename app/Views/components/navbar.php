<?php $site = config('Site'); ?>
<header class="tp-header">
    <nav class="navbar navbar-expand-lg tp-navbar">
        <div class="tp-container">

            <!-- Logo -->
            <a class="tp-brand" href="<?= base_url() ?>" aria-label="<?= esc($site->name) ?>">
                <span class="tp-brand-main">Tiara</span>
                <span class="tp-brand-sub">PERABOT</span>
            </a>

            <!-- Tombol menu (HP/tablet) -->
            <button class="navbar-toggler tp-toggler" type="button"
                    data-bs-toggle="collapse" data-bs-target="#tpNav"
                    aria-controls="tpNav" aria-expanded="false" aria-label="Buka menu">
                <i class="bi bi-list"></i>
            </button>

            <div class="collapse navbar-collapse" id="tpNav">

                <!-- Menu utama -->
                <ul class="navbar-nav tp-menu">
                    <li class="nav-item">
                        <a class="nav-link <?= nav_active('') ?>" href="<?= base_url() ?>">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= nav_active('katalog') ?: nav_active('produk') ?>" href="<?= base_url('katalog') ?>">Katalog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= nav_active('testimoni') ?>" href="<?= base_url('testimoni') ?>">Testimoni</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= nav_active('pesanan') ?>" href="<?= base_url('pesanan') ?>">Lacak Pesanan</a>
                    </li>
                </ul>

                <!-- Aksi kanan: keranjang + akun -->
                <?php $cartTotal = cart_count(); ?>
                <div class="tp-actions">
                    <a class="tp-action-link tp-cart" href="<?= base_url('keranjang') ?>" aria-label="Keranjang belanja">
                        <i class="bi bi-cart2"></i>
                        <?php if ($cartTotal > 0): ?>
                            <span class="tp-cart-badge"><?= $cartTotal > 99 ? '99+' : $cartTotal ?></span>
                        <?php endif; ?>
                    </a>

                    <?php if (is_logged_in()): ?>
                        <a class="tp-action-link tp-user" href="<?= base_url('profil') ?>" title="Profil saya">
                            <i class="bi bi-person-circle"></i>
                            <span class="tp-user-name"><?= esc(current_user_name()) ?></span>
                        </a>

                        <!-- Logout memakai POST + CSRF agar aman -->
                        <form action="<?= base_url('logout') ?>" method="post" class="d-inline">
                            <?= csrf_field() ?>
                            <button type="submit" class="tp-action-link tp-logout">
                                <i class="bi bi-box-arrow-right"></i>
                                <span>Logout</span>
                            </button>
                        </form>
                    <?php else: ?>
                        <a class="tp-action-link" href="<?= base_url('login') ?>">
                            <i class="bi bi-person-circle"></i>
                            <span>Masuk</span>
                        </a>
                        <a class="btn-tp btn-tp-sm" href="<?= base_url('register') ?>">Daftar</a>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </nav>
</header>