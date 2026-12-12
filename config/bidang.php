<?php

/**
 * Pengelompokan portofolio per bidang, dipakai saringan beranda dan /portofolio.
 *
 * Proyek boleh menulis 'bidang' => 'usaha' langsung di config/portfolios.php.
 * Bila tidak, bidang dicari dari potongan slug di bawah, lalu dari kata kunci
 * pada deskripsi, dan terakhir jatuh ke 'platform'. Jadi proyek baru tetap
 * masuk kelompok tanpa menyentuh berkas ini.
 */
return [

    'urutan' => ['pemerintah', 'keuangan', 'perjalanan', 'usaha', 'platform'],

    'slug' => [
        'invesnow' => 'keuangan', 'reksadana' => 'keuangan', 'lotus' => 'keuangan', 'lif-' => 'keuangan',
        'sekuritas' => 'keuangan', 'saksama' => 'keuangan', 'scalping' => 'keuangan', 'sirait' => 'keuangan', 'materai' => 'keuangan',
        'lensawarga' => 'platform', 'rakcloud' => 'platform', 'streamvideo' => 'platform', 'mapbyyou' => 'platform',
        'konvertin' => 'usaha', 'pratamainnovation' => 'usaha', 'rossieannacraft' => 'usaha', 'hamzland' => 'usaha',
        'rizqibarokah' => 'usaha', 'posbuku' => 'usaha', 'kasora' => 'usaha', 'papincam' => 'usaha', 'papin-cam' => 'usaha', 'bake' => 'usaha',
        'hamzumrah' => 'perjalanan', 'zhafirah' => 'perjalanan', 'wezata' => 'perjalanan', 'jatrav' => 'perjalanan',
        'liburania' => 'perjalanan', 'foftravellers' => 'perjalanan', 'amarta' => 'perjalanan',
        'dashai' => 'pemerintah',
    ],

    'kata' => [
        'pemerintah' => '/kementerian|kemen[a-z]+|pemda|pemerintah|direktorat|universitas|dinas|bappeda/i',
        'keuangan'   => '/reksa dana|investasi|saham|trading|sekuritas|hukum|meterai|bank/i',
        'perjalanan' => '/umrah|umroh|haji|wisata|travel|tur |tiket|rental|sewa mobil/i',
        'usaha'      => '/toko|penjualan|katalog|kasir|usaha|properti|kue|roti|fotografi|company profile/i',
    ],

    // Layar pembuka beranda: membuktikan judul "dari kementerian sampai toko kebaya".
    // [slug, nomor gambar]; slug yang sudah tidak ada dilewati dan diganti proyek lain.
    'pembuka' => [
        ['gdi-laravel', 2],
        ['hamzumrah-portal-nuxt-nest', 0],
        ['rizqibarokah-nuxt-nest', 1],
    ],

    // Sampul yang lebih mewakili daripada gambar pertama (halaman depan, bukan tabel dalam).
    // Dipakai hanya bila berkasnya memang terdaftar di 'images' proyek itu.
    'sampul' => [
        'invesnow-laravel-vue' => 'invesnow3.png',
        'sengguh-phalcon' => 'sengguh2.png',
        'simbajanesa-laravel' => 'simbajanesa3.png',
        'gdi-laravel' => 'gdi3.png',
        'e-sppd-laravel' => 'esppd2.png',
        'catatan-akuntabilitas-ci4' => 'catatan akuntabilitas3.png',
        'posbuku-nuxt-nest' => 'posbuku2.png',
        'wezata-flutter-go' => 'wezata2.png',
    ],

    // Contoh nyata di bagian "Yang kami buat".
    'contoh' => [
        'profil'  => ['pratamainnovation-nuxt-laravel', 'sirait-nuxt-nest'],
        'booking' => ['foftravellers-next-nest', 'hamzumrah-portal-nuxt-nest'],
        'toko'    => ['rossieannacraft-nuxt-laravel', 'rizqibarokah-nuxt-nest'],
        'ponsel'  => ['e-kemendag-flutter', 'wezata-flutter-go'],
        'sistem'  => ['e-sppd-laravel', 'hamzumrah-admin-nuxt-nest'],
    ],
];
