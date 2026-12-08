<?php
// Halaman ini ditampilkan CodeIgniter saat terjadi error di mode production.
// Sengaja tidak memakai helper/layout agar tetap aman walau sistem sedang bermasalah.
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Terjadi Kesalahan | Tiara Perabot</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: #efe5dc;
            color: #3b1a1a;
            font-family: 'Poppins', system-ui, -apple-system, 'Segoe UI', sans-serif;
            font-weight: 300;
            text-align: center;
        }
        .box { max-width: 480px; }
        .eyebrow { margin: 0 0 12px; font-size: 12px; letter-spacing: .3em; text-transform: uppercase; color: #9a8078; }
        h1 { margin: 0 0 14px; font-family: 'Playfair Display', Georgia, serif; font-weight: 500; font-size: 34px; color: #4b0c12; }
        p { margin: 0 0 26px; line-height: 1.8; }
        a {
            display: inline-block;
            padding: 12px 28px;
            background: #4b0c12;
            color: #f7f1ea;
            text-decoration: none;
            font-weight: 500;
            letter-spacing: .05em;
            font-size: 14px;
        }
        a:hover { background: #38080d; }
    </style>
</head>
<body>
    <div class="box">
        <p class="eyebrow">Kesalahan Sistem</p>
        <h1>Ups, ada yang tidak beres</h1>
        <p>
            Terjadi kesalahan saat memproses permintaanmu. Silakan muat ulang halaman
            atau kembali ke beranda. Jika berlanjut, hubungi kami.
        </p>
        <a href="/">Kembali ke Beranda</a>
    </div>
</body>
</html>