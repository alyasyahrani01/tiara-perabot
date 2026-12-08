/**
 * TIARA PERABOT - JavaScript utama
 * Dimuat di semua halaman lewat layouts/main.php
 */
(function () {
    'use strict';

    // 1) Bayangan tipis pada navbar saat halaman di-scroll
    var navbar = document.querySelector('.tp-navbar');
    function handleScroll() {
        if (!navbar) return;
        navbar.classList.toggle('is-scrolled', window.scrollY > 8);
    }
    window.addEventListener('scroll', handleScroll, { passive: true });
    handleScroll();

    // 2) Pesan flash hilang otomatis setelah 6 detik
    //    (hanya alert yang memiliki atribut data-autodismiss)
    document.querySelectorAll('.tp-alert[data-autodismiss]').forEach(function (alertEl) {
        setTimeout(function () {
            if (window.bootstrap && document.body.contains(alertEl)) {
                window.bootstrap.Alert.getOrCreateInstance(alertEl).close();
            }
        }, 6000);
    });

    // 3) Konfirmasi sebelum submit form yang punya atribut data-confirm
    //    Contoh: <form data-confirm="Hapus produk ini dari keranjang?">
    document.addEventListener('submit', function (event) {
        var message = event.target.getAttribute('data-confirm');
        if (message && !window.confirm(message)) {
            event.preventDefault();
        }
    });

    // 4) Kirim form otomatis saat input ber-atribut data-autosubmit berubah
    //    (dipakai untuk filter harga di katalog)
    document.querySelectorAll('[data-autosubmit]').forEach(function (input) {
        input.addEventListener('change', function () {
            if (input.form) {
                input.form.submit();
            }
        });
    });
})();