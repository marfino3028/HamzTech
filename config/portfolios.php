<?php

/**
 * Sumber data tunggal portofolio HamzTech.
 *
 * Dipakai oleh routes/web.php (home & about) dan PortofolioController
 * (index & show). Sebelumnya data ini terduplikasi di 4 tempat — sekarang
 * cukup edit di sini saja.
 *
 * Field per proyek:
 *   title  => nama tampil
 *   slug   => dipakai di URL /portofolio/{slug}
 *   image  => gambar cover (kartu di grid)
 *   images => daftar screenshot untuk halaman detail
 *   desc   => deskripsi
 *   tech   => tumpukan teknologi (badge)
 *   url    => tautan live (web/Play Store/App Store), boleh null
 *   type   => 'web' | 'mobile'
 *
 * Catatan gambar: semua screenshot kini PNG asli. Proyek yang belum punya
 * screenshot diparkir di blok komentar paling bawah (restore saat sudah ada).
 */

return [

    // ===== Web publik (screenshot asli) =====

    'invesnow-laravel-vue' => [
        'title' => 'Invesnow',
        'slug' => 'invesnow-laravel-vue',
        'image' => 'invesnow1.png',
        'images' => ['invesnow1.png', 'invesnow2.png', 'invesnow3.png'],
        'desc' => 'Platform investasi saham & reksa dana di Indonesia. Invesnow adalah agen reksa dana yang berlisensi dan diawasi Otoritas Jasa Keuangan (OJK). Dilengkapi pasar modal dan informasi keuangan, menyediakan banyak pilihan produk reksa dana dari manajer investasi terkemuka di Indonesia.',
        'desc_en' => 'A stock and mutual fund investment platform in Indonesia. Invesnow is a mutual fund agent licensed and supervised by the Financial Services Authority (OJK). It includes capital market and financial information, offering a wide selection of mutual fund products from leading investment managers in Indonesia.',
        'tech' => 'Laravel + Vue',
        'url' => 'https://invesnow.id',
        'type' => 'web',
    ],

    'sengguh-phalcon' => [
        'title' => 'Sengguh',
        'slug' => 'sengguh-phalcon',
        'image' => 'sengguh1.png',
        'images' => ['sengguh1.png', 'sengguh2.png', 'sengguh3.png'],
        'desc' => 'Sistem Evaluasi Pertanggungjawaban Pembangunan Daerah (Sengguh) milik BAPPEDA DIY, pembaruan dari aplikasi monev Jogja Kendali. Telah diakses lebih dari 4 juta hits dan dimanfaatkan 81+ pengguna anggaran, 5 kabupaten/kota, 9896+ ASN, serta 55 anggota legislatif DPRD DIY.',
        'desc_en' => 'A Regional Development Accountability Evaluation System (Sengguh) owned by BAPPEDA DIY, an upgrade of the Jogja Kendali monitoring & evaluation application. It has been accessed over 4 million times and used by 81+ budget users, 5 regencies/cities, 9,896+ civil servants, and 55 DIY regional legislative council members.',
        'tech' => 'Phalcon + Vue',
        'url' => 'https://sengguh.jogjaprov.go.id',
        'type' => 'web',
    ],

    'simbajanesa-laravel' => [
        'title' => 'Simbajanesa',
        'slug' => 'simbajanesa-laravel',
        'image' => 'simbajanesa1.png',
        'images' => ['simbajanesa1.png', 'simbajanesa2.png', 'simbajanesa3.png'],
        'desc' => 'Sistem e-procurement Universitas Negeri Surabaya. Pelaksanaan proses pengadaan barang dan jasa dengan metode quotation dan tender dilaksanakan secara elektronik menggunakan aplikasi SIMBAJANESA.',
        'desc_en' => 'The e-procurement system of Surabaya State University (UNESA). The procurement of goods and services via quotation and tender methods is carried out electronically using the SIMBAJANESA application.',
        'tech' => 'Laravel',
        'url' => 'https://simbajanesa.unesa.ac.id',
        'type' => 'web',
    ],

    'exim-ci3' => [
        'title' => 'Exim',
        'slug' => 'exim-ci3',
        'image' => 'exim1.png',
        'images' => ['exim1.png', 'exim2.png', 'exim3.png'],
        'desc' => 'Sistem informasi ekspor impor di Kementerian Perdagangan. Membantu menentukan negara tujuan ekspor berdasarkan skema Free Trade Agreement (FTA) / Preferential Trade Agreement (PTA) / Comprehensive Economic Partnership.',
        'desc_en' => 'An export-import information system at the Ministry of Trade. It helps determine export destination countries based on Free Trade Agreement (FTA) / Preferential Trade Agreement (PTA) / Comprehensive Economic Partnership schemes.',
        'tech' => 'CodeIgniter 3',
        'url' => 'https://exim.kemendag.go.id',
        'type' => 'web',
    ],

    'hambatan-perdangangan-ci4' => [
        'title' => 'Hambatan Perdagangan',
        'slug' => 'hambatan-perdangangan-ci4',
        'image' => 'dpp1.png',
        'images' => ['dpp1.png', 'dpp2.png', 'dpp3.png'],
        'desc' => 'Database hambatan perdagangan dari Ditjen Perdagangan Luar Negeri (Daglu), Kementerian Perdagangan. CMS untuk mencatat dan mengelola informasi hambatan perdagangan.',
        'desc_en' => 'A trade barriers database from the Directorate General of Foreign Trade (Daglu), Ministry of Trade. A CMS to record and manage trade barrier information.',
        'tech' => 'CodeIgniter 4',
        'url' => 'https://www.kemendag.go.id/dpp/public',
        'type' => 'web',
    ],

    'gdi-laravel' => [
        'title' => 'Good Design Indonesia',
        'slug' => 'gdi-laravel',
        'image' => 'gdi1.png',
        'images' => ['gdi1.png', 'gdi2.png', 'gdi3.png'],
        'desc' => 'Sistem penjurian Good Design Indonesia di Kementerian Perdagangan — penghargaan nasional untuk karya desain terbaik di Indonesia sejak 2017. Pemenang berkesempatan ikut Good Design Award di Tokyo, Jepang.',
        'desc_en' => 'The Good Design Indonesia judging system at the Ministry of Trade — a national award for the best design works in Indonesia since 2017. Winners get the chance to take part in the Good Design Award in Tokyo, Japan.',
        'tech' => 'Laravel',
        'url' => 'https://iddc.kemendag.go.id/gdi',
        'type' => 'web',
    ],

    'e-sppd-laravel' => [
        'title' => 'E-SPPD',
        'slug' => 'e-sppd-laravel',
        'image' => 'esppd1.png',
        'images' => ['esppd1.png', 'esppd2.png'],
        'desc' => 'Aplikasi pelaporan perjalanan dinas berbasis web di Kementerian Perdagangan. Digunakan untuk membuat laporan perjalanan dinas pegawai.',
        'desc_en' => 'A web-based official travel reporting application at the Ministry of Trade. Used to create official business trip reports for staff.',
        'tech' => 'Laravel',
        'url' => 'https://esppd.kemendag.go.id',
        'type' => 'web',
    ],

    'catatan-akuntabilitas-ci4' => [
        'title' => 'Catatan Akuntabilitas (Catalis)',
        'slug' => 'catatan-akuntabilitas-ci4',
        'image' => 'catatan akuntabilitas1.png',
        'images' => ['catatan akuntabilitas1.png', 'catatan akuntabilitas2.png', 'catatan akuntabilitas3.png'],
        'desc' => 'CMS catatan akuntabilitas (Catalis) di Kementerian Perdagangan pada Biro Advokasi Perdagangan.',
        'desc_en' => 'An accountability records CMS (Catalis) at the Ministry of Trade, under the Trade Advocacy Bureau.',
        'tech' => 'CodeIgniter 4',
        'url' => 'https://intra.kemendag.go.id/app/catalis/public',
        'type' => 'web',
    ],

    'mapbyyou-laravel' => [
        'title' => 'MapByYou',
        'slug' => 'mapbyyou-laravel',
        'image' => 'mapbyyou1.png',
        'images' => ['mapbyyou1.png', 'mapbyyou2.png'],
        'desc' => 'Platform geolocation untuk membuat dan menampilkan lokasi. Menampilkan lokasi tiap role dan tiap project dengan pemetaan berbasis peta.',
        'desc_en' => 'A geolocation platform to create and display locations. It shows the location of each role and each project with map-based mapping.',
        'tech' => 'Laravel',
        'url' => 'https://mapbyyou.com',
        'type' => 'web',
    ],

    'booking-wezata-go-svelte' => [
        'title' => 'Booking Wezata',
        'slug' => 'booking-wezata-go-svelte',
        'image' => 'bookingwezata1.png',
        'images' => ['bookingwezata1.png', 'bookingwezata2.png', 'bookingwezata3.png'],
        'desc' => 'Web pemesanan tiket liburan & wisata. Pengguna dapat memesan tiket wisata secara online.',
        'desc_en' => 'A holiday and tourism ticket booking website. Users can book tour tickets online.',
        'tech' => 'Go + Svelte',
        'url' => 'http://booking.wezata.com',
        'type' => 'web',
    ],

    'zhafirah-cms-php' => [
        'title' => 'Zhafirah CMS',
        'slug' => 'zhafirah-cms-php',
        'image' => 'zhafirahcms1.png',
        'images' => ['zhafirahcms1.png', 'zhafirahcms2.png', 'zhafirahcms3.png'],
        'desc' => 'Web CMS untuk mengatur transaksi travel haji & umroh: paket, keberangkatan, pendaftaran, laporan, serta pengaturan marketing rate dollar.',
        'desc_en' => 'A web CMS to manage Hajj & Umrah travel transactions: packages, departures, registrations, reports, and dollar marketing rate settings.',
        'tech' => 'PHP 5.4',
        'url' => 'https://zhafirah.technocare.id',
        'type' => 'web',
    ],

    'zhafirah-portal-php' => [
        'title' => 'Zhafirah Portal',
        'slug' => 'zhafirah-portal-php',
        'image' => 'zhafirahportal1.png',
        'images' => ['zhafirahportal1.png', 'zhafirahportal2.png', 'zhafirahportal3.png'],
        'desc' => 'Web portal bagi peserta haji untuk membeli paket umroh maupun haji, serta menabung untuk keberangkatan.',
        'desc_en' => 'A web portal for pilgrims to purchase Umrah or Hajj packages and save up for their departure.',
        'tech' => 'PHP 5.4',
        'url' => 'https://zhafirah.technocare.id/zhafirah',
        'type' => 'web',
    ],

    'ekohort-ci3' => [
        'title' => 'e-Kohort Kemenkes',
        'slug' => 'ekohort-ci3',
        'image' => 'ekohort1.png',
        'images' => ['ekohort1.png'],
        'desc' => 'Aplikasi e-Kohort Direktorat Kesehatan Keluarga, Kementerian Kesehatan RI, untuk mencatat dan memantau kesehatan ibu hamil mulai dari masa kehamilan hingga persalinan. Dikembangkan dengan dukungan USAID (Kesehatan Ibu dan Anak) dan UNFPA (Kesehatan Reproduksi).',
        'desc_en' => 'The e-Kohort application of the Directorate of Family Health, Indonesian Ministry of Health, to record and monitor the health of pregnant women from pregnancy through childbirth. Developed with support from USAID (Maternal and Child Health) and UNFPA (Reproductive Health).',
        'tech' => 'CodeIgniter 3',
        'url' => 'https://ekohort.kemkes.go.id',
        'type' => 'web',
    ],

    'konvertin-nuxt-nest' => [
        'title' => 'Konvertin',
        'slug' => 'konvertin-nuxt-nest',
        'image' => 'konvertin1.png',
        'images' => ['konvertin1.png', 'konvertin2.png', 'konvertin3.png'],
        'desc' => 'Website SaaS all-in-one untuk jualan produk digital maupun fisik: landing page, checkout, online store, affiliate, LMS, email marketing, WhatsApp gateway, hingga tracking pixel dalam satu dashboard.',
        'desc_en' => 'An all-in-one SaaS website for selling digital and physical products: landing pages, checkout, online store, affiliate, LMS, email marketing, WhatsApp gateway, and tracking pixels in one dashboard.',
        'tech' => 'Nuxt.js + NestJS',
        'url' => 'https://konvertin.id',
        'type' => 'web',
    ],

    'technocare-nuxt-nest' => [
        'title' => 'Technocare',
        'slug' => 'technocare-nuxt-nest',
        'image' => 'technocare1.png',
        'images' => ['technocare1.png', 'technocare2.png', 'technocare3.png'],
        'desc' => 'Company profile Technocare untuk produk-produk aplikasi kesehatan: sistem manajemen klinik dan rumah sakit untuk pendaftaran pasien, rekam medis, farmasi, dan laporan faskes, lengkap dengan halaman modul, layanan, harga, dan berita.',
        'desc_en' => 'The Technocare company profile for its health application products: a clinic and hospital management system for patient registration, medical records, pharmacy, and facility reports, complete with module, service, pricing, and news pages.',
        'tech' => 'Nuxt.js + NestJS',
        'url' => 'https://technocare.id',
        'type' => 'web',
    ],

    'knowledge-technocare-nuxt-nest' => [
        'title' => 'Knowledge Base Technocare',
        'slug' => 'knowledge-technocare-nuxt-nest',
        'image' => 'knowledgetechnocare1.png',
        'images' => ['knowledgetechnocare1.png', 'knowledgetechnocare2.png', 'knowledgetechnocare3.png'],
        'desc' => 'Learning management system untuk pengguna produk aplikasi kesehatan Technocare. Berisi panduan per modul (worklist dokter & perawat, farmasi, laboratorium, radiologi, hemodialisa, dan lainnya) yang dapat diakses oleh pengguna yang memiliki akun.',
        'desc_en' => 'A learning management system for users of Technocare health application products. It contains guides per module (doctor & nurse worklist, pharmacy, laboratory, radiology, hemodialysis, and more) accessible to users with an account.',
        'tech' => 'Nuxt.js + NestJS',
        'url' => 'https://knowledge.technocare.id',
        'type' => 'web',
    ],

    'pratamainnovation-nuxt-laravel' => [
        'title' => 'Pratama Tech Innovations',
        'slug' => 'pratamainnovation-nuxt-laravel',
        'image' => 'pratamainnovation1.png',
        'images' => ['pratamainnovation1.png', 'pratamainnovation2.png', 'pratamainnovation3.png'],
        'desc' => 'Company profile software house Pratama Tech Innovations: layanan pengembangan web & mobile app, UI/UX design, dan IT outsourcing, dilengkapi galeri portofolio, koleksi, dan artikel.',
        'desc_en' => 'The company profile of the Pratama Tech Innovations software house: web & mobile app development, UI/UX design, and IT outsourcing services, with a portfolio gallery, collection, and articles.',
        'tech' => 'Nuxt.js + Laravel',
        'url' => 'https://pratamainnovation.com',
        'type' => 'web',
    ],

    'rossieannacraft-nuxt-laravel' => [
        'title' => 'Rossie Anna Craft',
        'slug' => 'rossieannacraft-nuxt-laravel',
        'image' => 'rossieannacraft1.png',
        'images' => ['rossieannacraft1.png', 'rossieannacraft2.png', 'rossieannacraft3.png'],
        'desc' => 'Website katalog dan penjualan Fudao Scrunchie, aksesori ikat rambut handcrafted berbahan satin silk. Tersedia untuk pembelian satuan, hampers, hingga souvenir pernikahan, dengan pemesanan lewat WhatsApp dan Shopee.',
        'desc_en' => 'A catalog and sales website for Fudao Scrunchie, handcrafted satin silk hair ties. Available for single purchase, hampers, and wedding souvenirs, with ordering via WhatsApp and Shopee.',
        'tech' => 'Nuxt.js + Laravel',
        'url' => 'https://rossieannacraft.com',
        'type' => 'web',
    ],

    'sirait-nuxt-nest' => [
        'title' => 'Sirait & Co',
        'slug' => 'sirait-nuxt-nest',
        'image' => 'sirait1.png',
        'images' => ['sirait1.png', 'sirait2.png', 'sirait3.png'],
        'desc' => 'Website dan aplikasi klien kantor hukum Sirait & Co. Klien dapat mendaftar, menyampaikan kronologi perkara dan berkas, menjadwalkan konsultasi, serta menandatangani surat kuasa secara digital, dengan pemantauan tahapan hukum dari awal sampai selesai.',
        'desc_en' => 'A client website and app for the Sirait & Co law office. Clients can register, submit case chronologies and documents, book consultations, and sign powers of attorney digitally, while tracking each legal stage from start to finish.',
        'tech' => 'Nuxt.js + NestJS',
        'url' => 'https://sirait.co',
        'type' => 'web',
    ],

    'posbuku-nuxt-nest' => [
        'title' => 'Pos Buku',
        'slug' => 'posbuku-nuxt-nest',
        'image' => 'posbuku1.png',
        'images' => ['posbuku1.png', 'posbuku2.png', 'posbuku3.png'],
        'desc' => 'Website katalog buku perpustakaan: jelajahi koleksi, lihat detail dan ulasan buku, serta ikuti komunitas pembaca.',
        'desc_en' => 'A library book catalogue website: browse the collection, view book details and reviews, and join the reader community.',
        'tech' => 'Nuxt.js + NestJS',
        'url' => 'https://posbuku.com',
        'type' => 'web',
    ],

    'dashai-ekpkd-nuxt-nest' => [
        'title' => 'DashAI EKPKD',
        'slug' => 'dashai-ekpkd-nuxt-nest',
        'image' => 'ekpkd1.png',
        'images' => ['ekpkd1.png', 'ekpkd2.png'],
        'desc' => 'AI-sisten Otda: asisten AI eksekutif dan dasbor evaluasi untuk Direktorat Jenderal Otonomi Daerah, Kementerian Dalam Negeri. Pengguna, admin daerah, dan admin OPD dapat bertanya, menganalisis data tiap pemerintah daerah maupun pusat, dan menyusun bahan keputusan. Masuk dengan akun instansi atau Google.',
        'desc_en' => 'AI-sisten Otda: an executive AI assistant and evaluation dashboard for the Directorate General of Regional Autonomy, Ministry of Home Affairs. Users, regional admins, and agency admins can ask questions, analyse data from each regional and central government, and prepare decision material. Sign-in uses an agency account or Google.',
        'tech' => 'Nuxt.js + NestJS',
        'url' => 'https://ekpkd.dashai.id',
        'type' => 'web',
    ],

    'dashai-keuda-nuxt-nest' => [
        'title' => 'DashAI Keuda',
        'slug' => 'dashai-keuda-nuxt-nest',
        'image' => 'keuda1.png',
        'images' => ['keuda1.png', 'keuda2.png'],
        'desc' => 'Dasbor eksekutif dan asisten AI untuk Direktorat Jenderal Bina Keuangan Daerah, Kementerian Dalam Negeri. Memantau APBD dan realisasinya di seluruh daerah, Pendapatan Asli Daerah, dan kemandirian fiskal, menjawab pertanyaan dengan rujukan sumber data, serta menyiapkan draf bahan evaluasi Raperda APBD.',
        'desc_en' => 'An executive dashboard and AI assistant for the Directorate General of Regional Finance, Ministry of Home Affairs. It monitors regional budgets (APBD) and their realisation across all regions, local own-source revenue, and fiscal independence, answers questions with cited data sources, and drafts material for evaluating regional budget bylaws.',
        'tech' => 'Nuxt.js + NestJS',
        'url' => 'https://keuda.dashai.id',
        'type' => 'web',
    ],

    'dashai-jambiprov-nuxt-nest' => [
        'title' => 'DashAI Pemda Provinsi Jambi',
        'slug' => 'dashai-jambiprov-nuxt-nest',
        'image' => 'jambiprov1.png',
        'images' => ['jambiprov1.png'],
        'desc' => 'Asisten AI eksekutif untuk Pemerintah Provinsi Jambi. Pimpinan dan OPD dapat bertanya, memahami, dan menganalisis data perencanaan, anggaran, dan kinerja daerah dalam bahasa sehari-hari, lalu menyusun bahan keputusan. Satu platform DashAI Pemda yang disesuaikan identitas tiap daerah.',
        'desc_en' => 'An executive AI assistant for the Jambi Provincial Government. Leaders and agencies can ask about, understand, and analyse regional planning, budget, and performance data in everyday language, then prepare decision material. One DashAI Pemda platform, branded for each region.',
        'tech' => 'Nuxt.js + NestJS',
        'url' => 'https://jambiprov.dashai.id',
        'type' => 'web',
    ],

    'dashai-nttprov-nuxt-nest' => [
        'title' => 'DashAI Pemda Provinsi NTT',
        'slug' => 'dashai-nttprov-nuxt-nest',
        'image' => 'nttprov1.png',
        'images' => ['nttprov1.png'],
        'desc' => 'Asisten AI eksekutif untuk Pemerintah Provinsi Nusa Tenggara Timur. Pimpinan dan OPD dapat bertanya, memahami, dan menganalisis data perencanaan, anggaran, dan kinerja daerah dalam bahasa sehari-hari, lalu menyusun bahan keputusan.',
        'desc_en' => 'An executive AI assistant for the East Nusa Tenggara (NTT) Provincial Government. Leaders and agencies can ask about, understand, and analyse regional planning, budget, and performance data in everyday language, then prepare decision material.',
        'tech' => 'Nuxt.js + NestJS',
        'url' => 'https://nttprov.dashai.id',
        'type' => 'web',
    ],

    'hamzland-nuxt-nest' => [
        'title' => 'HamzLand',
        'slug' => 'hamzland-nuxt-nest',
        'image' => 'hamzland1.png',
        'images' => ['hamzland1.png', 'hamzland2.png', 'hamzland3.png', 'hamzland4.png'],
        'desc' => 'Website properti untuk rumah, villa, apartemen, dan townhouse bergaya Eropa dan Jepang, dijual maupun disewakan di 9 kota. Pencarian berdasarkan lokasi, tipe, dan harga, koleksi gaya, profil agen, galeri foto, simulasi KPR, dan konsultasi. Dilengkapi panel admin untuk mengelola listing, leads, dan keuangan.',
        'desc_en' => 'A property website for European- and Japanese-style houses, villas, apartments, and townhouses for sale or rent across 9 cities. It offers search by location, type, and price, style collections, agent profiles, photo galleries, a mortgage (KPR) simulator, and consultation, plus an admin panel for listings, leads, and finances.',
        'tech' => 'Nuxt.js + NestJS',
        'url' => 'https://hamzland.hamztech.my.id',
        'type' => 'web',
    ],

    'hamzumrah-portal-nuxt-nest' => [
        'title' => 'HamzUmrah — Portal Jamaah Umroh & Haji',
        'slug' => 'hamzumrah-portal-nuxt-nest',
        'image' => 'hamzumrah1.png',
        'images' => ['hamzumrah1.png', 'hamzumrah2.png', 'hamzumrah3.png', 'hamzumrah4.png'],
        'desc' => 'Portal travel umroh dan haji plus: cari paket per bulan dan bandara, jadwal terdekat dengan sisa kursi real-time, detail paket dengan jarak hotel ke Masjidil Haram dan Nabawi dalam meter, itinerary harian, dan harga per tipe kamar (paket haji dalam dolar dengan kurs otomatis). Jamaah memesan online, mengunggah bukti transfer, melengkapi KTP, paspor, pas foto, dan vaksin dari HP, memantau cicilan, serta membuka tabungan umroh.',
        'desc_en' => 'A Hajj and Umrah travel portal: search packages by month and departure airport, see upcoming departures with live seat counts, and compare packages by hotel distance to the Grand Mosque and the Prophet\'s Mosque in metres, daily itineraries, and room-type prices (Hajj packages priced in US dollars with automatic conversion). Pilgrims book online, upload transfer receipts, submit ID, passport, photo, and vaccine documents from their phone, track instalments, and open an Umrah savings plan.',
        'tech' => 'Nuxt.js + NestJS',
        'url' => 'https://portalhajiumroh.hamztech.my.id',
        'type' => 'web',
    ],

    'hamzumrah-admin-nuxt-nest' => [
        'title' => 'HamzUmrah — Admin Travel Umroh & Haji',
        'slug' => 'hamzumrah-admin-nuxt-nest',
        'image' => 'hamzumrahadmin1.png',
        'images' => ['hamzumrahadmin1.png', 'hamzumrahadmin2.png', 'hamzumrahadmin3.png', 'hamzumrahadmin4.png'],
        'desc' => 'Panel kantor travel umroh dan haji dengan peran superadmin, operasional, keuangan, dan marketing. Mengelola paket, jadwal keberangkatan dan kuota kursi, manifest jamaah (CSV) dengan pembagian kamar otomatis, verifikasi bukti transfer dan kwitansi, kelengkapan dokumen dan peringatan paspor, tabungan umroh, CRM calon jamaah, komisi marketing dengan tautan referal, serta arus kas, margin per keberangkatan, dan piutang.',
        'desc_en' => 'An office panel for a Hajj and Umrah travel agency with superadmin, operations, finance, and marketing roles. It manages packages, departures and seat quotas, pilgrim manifests (CSV) with automatic room allocation, transfer-receipt verification and printable receipts, document completeness with passport-expiry warnings, Umrah savings, a prospect CRM, marketing commissions with referral links, plus cash flow, per-departure margins, and receivables.',
        'tech' => 'Nuxt.js + NestJS',
        'url' => 'https://adminhajiumroh.hamztech.my.id',
        'type' => 'web',
    ],

    'rakcloud-nuxt-nest' => [
        'title' => 'RakCloud',
        'slug' => 'rakcloud-nuxt-nest',
        'image' => 'rakcloud1.png',
        'images' => ['rakcloud1.png', 'rakcloud2.png', 'rakcloud3.png'],
        'desc' => 'Layanan server container yang terasa seperti VPS sendiri: akses root, port 443 dan nginx sendiri, Docker, paket bulanan maupun pay-as-you-go, serta pembayaran QRIS. Dilengkapi panel klien, panel admin, dan RakCloud AI, gateway API model AI dengan tagihan dalam Rupiah.',
        'desc_en' => 'A container server service that feels like your own VPS: root access, your own port 443 and nginx, Docker, monthly or pay-as-you-go plans, and QRIS payments. It comes with a client panel, an admin panel, and RakCloud AI, an AI model API gateway billed in Rupiah.',
        'tech' => 'Nuxt.js + NestJS',
        'url' => 'https://rakcloud.hamztech.my.id',
        'type' => 'web',
    ],

    'streamvideo-next-nest' => [
        'title' => 'StreamVideo',
        'slug' => 'streamvideo-next-nest',
        'image' => 'streamvideo1.png',
        'images' => ['streamvideo1.png'],
        'desc' => 'Backend dan CMS untuk aplikasi drama pendek: kelola serial dan episode, unggah banyak episode sekaligus dengan kompresi FFmpeg ke HLS, streaming bertoken, buka episode lewat iklan atau langganan, serta pembayaran DOKU.',
        'desc_en' => 'The backend and CMS for a short drama app: manage series and episodes, bulk upload episodes with FFmpeg compression to HLS, token-protected streaming, unlock episodes through ads or a subscription, and DOKU payments.',
        'tech' => 'Next.js + NestJS',
        'url' => null,
        'type' => 'web',
    ],

    'rizqibarokah-nuxt-nest' => [
        'title' => 'Grosir Rizqi Barokah',
        'slug' => 'rizqibarokah-nuxt-nest',
        'image' => 'rizqibarokah1.png',
        'images' => ['rizqibarokah1.png', 'rizqibarokah2.png', 'rizqibarokah3.png'],
        'desc' => 'Website katalog dan penjualan busana wanita dan busana adat dari Klaten, dengan harga grosir dan checkout lewat WhatsApp. Dilengkapi CMS untuk mengelola kategori, warna, ukuran, dan stok sendiri.',
        'desc_en' => 'A catalogue and sales website for women\'s and traditional clothing from Klaten, with wholesale pricing and checkout via WhatsApp. It includes a CMS to manage categories, colours, sizes, and stock.',
        'tech' => 'Nuxt.js + NestJS',
        'url' => 'https://rizqibarokah.my.id',
        'type' => 'web',
    ],

    'lif-reksadana-nuxt-laravel' => [
        'title' => 'LiF Reksa Dana Online',
        'slug' => 'lif-reksadana-nuxt-laravel',
        'image' => 'lif1.png',
        'images' => ['lif1.png', 'lif2.png', 'lif3.png'],
        'desc' => 'Platform reksa dana online untuk PT LiF Manajemen Investasi: buka rekening dari ponsel dengan eKYC (e-KTP dan swafoto) berbasis AI, beli dan jual reksa dana, bandingkan produk, simulasi investasi, serta CMS untuk tim operasional dan keuangan.',
        'desc_en' => 'An online mutual fund platform for PT LiF Manajemen Investasi: open an account from a phone with AI-based eKYC (e-KTP and selfie), buy and sell mutual funds, compare products, run investment simulations, plus a CMS for the operations and finance teams.',
        'tech' => 'Nuxt.js + Laravel + Python AI',
        'url' => 'https://demo.hamztech.my.id',
        'type' => 'web',
    ],

    'danapathi-reksadana-nuxt-laravel' => [
        'title' => 'Danapathi Reksa Dana Online',
        'slug' => 'danapathi-reksadana-nuxt-laravel',
        'image' => 'danapathi1.png',
        'images' => ['danapathi1.png', 'danapathi2.png', 'danapathi3.png'],
        'desc' => 'Platform reksa dana online untuk Danapathi Asset Management: buka rekening 100% online dengan verifikasi e-KTP, swafoto, dan tanda tangan digital, grafik NAV tiap produk, perbandingan reksa dana dan manajer investasi, serta CMS untuk transaksi dan KYC.',
        'desc_en' => 'An online mutual fund platform for Danapathi Asset Management: open an account fully online with e-KTP, selfie, and digital signature verification, NAV charts for every product, mutual fund and investment manager comparison, plus a CMS for transactions and KYC.',
        'tech' => 'Nuxt.js + Laravel + Python AI',
        'url' => 'https://danapathidemo.hamztech.my.id',
        'type' => 'web',
    ],

    'scalping-mantap-bot-python' => [
        'title' => 'Scalping Mantap Bot',
        'slug' => 'scalping-mantap-bot-python',
        'image' => 'scalpingbot1.png',
        'images' => ['scalpingbot1.png'],
        'desc' => 'Bot Telegram sinyal trading kripto. Bot memindai Binance USDⓈ-M Futures dengan strategi EMA, Stochastic RSI, Supertrend, VWAP, dan ATR, lalu mengirim sinyal BUY/SELL lengkap dengan entry, stop loss, dan take profit. Pengguna berlangganan lewat QRIS.',
        'desc_en' => 'A Telegram bot for crypto trading signals. It scans Binance USDⓈ-M Futures with an EMA, Stochastic RSI, Supertrend, VWAP, and ATR strategy, then sends BUY/SELL signals with entry, stop loss, and take profit. Users subscribe via QRIS.',
        'tech' => 'Python + Telegram Bot',
        'url' => 'https://t.me/scalping_mantap_bot',
        'type' => 'web',
    ],

    'foftravellers-next-nest' => [
        'title' => 'Freedoms of Travellers',
        'slug' => 'foftravellers-next-nest',
        'image' => 'fof1.png',
        'images' => ['fof1.png', 'fof2.png', 'fof3.png'],
        'desc' => 'Website operator tur privat berlisensi di Jawa Timur: Bromo sunrise, Kawah Ijen blue fire, Tumpak Sewu, Madakaripura, dan Pantai Papuma, dengan penjemputan dari Surabaya atau Bali. Menampilkan destinasi, daftar harga, panduan wisata, dan pemesanan, dalam beberapa bahasa.',
        'desc_en' => 'A website for a licensed private tour operator in East Java: Mount Bromo sunrise, Ijen blue fire, Tumpak Sewu, Madakaripura and Papuma Beach, with pickup from Surabaya or Bali. It features destinations, a price list, travel guides and booking, in several languages.',
        'tech' => 'Next.js + NestJS',
        'url' => 'https://foftravellers.com',
        'type' => 'web',
    ],

    'lensawarga-next-ai' => [
        'title' => 'Lensa Warga',
        'slug' => 'lensawarga-next-ai',
        'image' => 'lensawarga1.png',
        'images' => ['lensawarga1.png', 'lensawarga2.png', 'lensawarga3.png'],
        'desc' => 'Platform pengetahuan keuangan publik Indonesia berbasis AI. Warga bertanya dalam bahasa sehari-hari tentang APBD, program, dan kebijakan, lalu AI menjawab dari 436 ribu lebih dokumen resmi 552 pemerintah daerah, 14 kementerian/lembaga, dan JDIH, lengkap dengan sumber yang bisa ditelusuri. Sudah menerima lebih dari 32 ribu pertanyaan, tersedia dalam bahasa Indonesia dan Inggris.',
        'desc_en' => 'An AI-powered public finance knowledge platform for Indonesia. Citizens ask in everyday language about regional budgets, programs and policies, and the AI answers from more than 436,000 official documents from 552 local governments, 14 ministries and agencies, and JDIH legal databases, with traceable sources. It has received over 32,000 questions and is available in Indonesian and English.',
        'tech' => 'Next.js + AI (RAG)',
        'url' => 'https://lensawarga.org',
        'type' => 'web',
    ],

    // ===== Aplikasi mobile (Play Store / App Store) =====

    'e-kemendag-flutter' => [
        'title' => 'E-Kemendag',
        'slug' => 'e-kemendag-flutter',
        'image' => 'ekemendag1.png',
        'images' => ['ekemendag1.png', 'ekemendag2.png', 'ekemendag3.png'],
        'desc' => 'Super app Kementerian Perdagangan — Integrated Internal Services dalam satu pintu untuk pegawai Kemendag: presensi face recognition, tata naskah dinas elektronik, jadwal terintegrasi (TNDE, E-SPPD, HRIS), informasi kepegawaian, dan banyak lagi. Diakses via Single Sign On (SSO) Intra Kemendag.',
        'desc_en' => 'The Ministry of Trade super app — Integrated Internal Services in one place for Kemendag staff: face recognition attendance, electronic official correspondence, integrated scheduling (TNDE, E-SPPD, HRIS), staffing information, and much more. Accessed via Intra Kemendag Single Sign On (SSO).',
        'tech' => 'Flutter',
        'url' => 'https://apps.apple.com/id/app/e-kemendag-mobile/id1531618043',
        'type' => 'mobile',
    ],

    'momsjourney-flutter' => [
        'title' => "Mom's Journey",
        'slug' => 'momsjourney-flutter',
        'image' => 'momsjourney1.png',
        'images' => ['momsjourney1.png', 'momsjourney2.png', 'momsjourney3.png'],
        'desc' => 'Aplikasi resmi RS Brawijaya Saharjo untuk menemani perjalanan seorang ibu — dari kehamilan dan persalinan hingga pertumbuhan dan perkembangan si kecil. Semua layanan kesehatan ibu dan anak dalam satu aplikasi.',
        'desc_en' => 'The official Brawijaya Saharjo Hospital app to accompany a mother\'s journey — from pregnancy and childbirth to the growth and development of the little one. All maternal and child health services in one app.',
        'tech' => 'Flutter',
        'url' => 'https://play.google.com/store/apps/details?id=com.technocare.momsjourney',
        'type' => 'mobile',
    ],

    'dialisacare-flutter' => [
        'title' => 'DialisaCare Health',
        'slug' => 'dialisacare-flutter',
        'image' => 'dialisacare1.png',
        'images' => ['dialisacare1.png', 'dialisacare2.png', 'dialisacare3.png'],
        'desc' => 'Aplikasi terintegrasi untuk dokter dan pasien hemodialisis: pemantauan terapi, pengelolaan rekam medis digital, pemesanan layanan HD, serta akses informasi dan bantuan kesehatan — meningkatkan kualitas layanan hemodialisis.',
        'desc_en' => 'An integrated application for hemodialysis doctors and patients: therapy monitoring, digital medical record management, HD service ordering, and access to health information and assistance — improving the quality of hemodialysis services.',
        'tech' => 'TypeScript + Flutter',
        'url' => 'https://play.google.com/store/apps/details?id=com.technocare.dialisacarehealth',
        'type' => 'mobile',
    ],

    'zhafirah-marketing-flutter' => [
        'title' => 'Zhafirah Marketing',
        'slug' => 'zhafirah-marketing-flutter',
        'image' => 'zhafirahmkt1.png',
        'images' => ['zhafirahmkt1.png', 'zhafirahmkt2.png', 'zhafirahmkt3.png'],
        'desc' => 'Aplikasi yang memudahkan tim Pemasaran/Manajemen mengelola jemaah haji & umrah, sekaligus memudahkan jemaah mendaftar dan mendapatkan informasi tentang haji dan umrah.',
        'desc_en' => 'An application that makes it easy for the Marketing/Management team to manage Hajj & Umrah pilgrims, while also making it easy for pilgrims to register and obtain information about Hajj and Umrah.',
        'tech' => 'Flutter + PHP 5.4',
        'url' => 'https://play.google.com/store/apps/details?id=com.zhafirah.mobile.zhafirah_marketing',
        'type' => 'mobile',
    ],

    'wezata-flutter-go' => [
        'title' => 'Wezata',
        'slug' => 'wezata-flutter-go',
        'image' => 'wezata1.png',
        'images' => ['wezata1.png', 'wezata2.png', 'wezata3.png'],
        'desc' => 'Aplikasi liburan & wisata — temukan dan pesan tiket destinasi wisata dengan mudah.',
        'desc_en' => 'A holiday and tourism app — discover and book tickets to tourist destinations with ease.',
        'tech' => 'Flutter + Go',
        'url' => 'https://apps.apple.com/id/app/wezata/id6751820233',
        'type' => 'mobile',
    ],

    'jatrav-flutter' => [
        'title' => 'Jatrav',
        'slug' => 'jatrav-flutter',
        'image' => 'jatrav1.png',
        'images' => ['jatrav1.png', 'jatrav2.png', 'jatrav3.png'],
        'desc' => 'Aplikasi jasa agen pembelian tiket wisata. Memudahkan agen melayani pembelian tiket destinasi wisata.',
        'desc_en' => 'A tour ticket purchasing agent service application. It makes it easy for agents to handle the purchase of tickets to tourist destinations.',
        'tech' => 'Flutter + CodeIgniter 3',
        'url' => 'https://apps.apple.com/id/app/jatrav/id6755045123',
        'type' => 'mobile',
    ],

    'liburania-redeem-flutter' => [
        'title' => 'Liburania Redeem',
        'slug' => 'liburania-redeem-flutter',
        'image' => 'liburaniaredeem1.png',
        'images' => ['liburaniaredeem1.png', 'liburaniaredeem2.png', 'liburaniaredeem3.png'],
        'desc' => 'Aplikasi untuk redeem tiket web yang bekerja sama dengan Liburania.',
        'desc_en' => 'An application to redeem web tickets in partnership with Liburania.',
        'tech' => 'Flutter + CodeIgniter 3',
        'url' => 'https://apps.apple.com/id/app/liburania-redeem/id6754875936',
        'type' => 'mobile',
    ],

    'redeem-wezata-flutter' => [
        'title' => 'Redeem Wezata',
        'slug' => 'redeem-wezata-flutter',
        'image' => 'redeemwezata1.png',
        'images' => ['redeemwezata1.png', 'redeemwezata2.png', 'redeemwezata3.png'],
        'desc' => 'Aplikasi untuk redeem tiket pada aplikasi Wezata.',
        'desc_en' => 'An application to redeem tickets within the Wezata app.',
        'tech' => 'Flutter + Go',
        'url' => 'https://apps.apple.com/id/app/redeem-wezata/id6754868320',
        'type' => 'mobile',
    ],

    'redeem-jatrav-flutter' => [
        'title' => 'Redeem Jatrav',
        'slug' => 'redeem-jatrav-flutter',
        'image' => 'redeemjatrav1.png',
        'images' => ['redeemjatrav1.png', 'redeemjatrav2.png'],
        'desc' => 'Aplikasi untuk redeem tiket agen pada aplikasi Jatrav.',
        'desc_en' => 'An application to redeem agent tickets within the Jatrav app.',
        'tech' => 'Flutter + CodeIgniter 3',
        'url' => 'https://apps.apple.com/id/app/redeem-jatrav/id6754868322',
        'type' => 'mobile',
    ],

    /*
     * ===== DIPARKIR — belum ada screenshot (.png). Restore saat sudah difoto. =====
     * Tinggal pindahkan kembali ke array di atas + pastikan file gambarnya ada.
     * Cek 2026-09-28: mirotaklik.id tidak resolve (DNS), listing Play Store PIP
     * Kemenkeu 404, zigra.co.id "Domain Expired". Listing Play com.liburania.wezata
     * dan com.mobilereseller.liburania adalah Wezata dan Jatrav versi Android,
     * sudah tercakup entri 'wezata-flutter-go' dan 'jatrav-flutter'.
     *
     * 'mirotaklik-erp' => [
     *     'title' => 'Mirotaklik', 'slug' => 'mirotaklik-erp',
     *     'image' => 'mirotaklik1.png', 'images' => ['mirotaklik1.png', 'mirotaklik2.png', 'mirotaklik3.png'],
     *     'desc' => 'Web apps dan aplikasi mobile untuk kebutuhan ERP rumah sakit. Sistem terintegrasi mulai dari layanan web hingga aplikasi pendamping.',
     *     'tech' => 'Next.js + Laravel + Flutter', 'url' => 'https://mirotaklik.id', 'type' => 'web',
     * ],
     * 'pip-kemenkeu-flutter' => [
     *     'title' => 'PIP Kemenkeu', 'slug' => 'pip-kemenkeu-flutter',
     *     'image' => 'pipkemenkeu1.png', 'images' => ['pipkemenkeu1.png', 'pipkemenkeu2.png', 'pipkemenkeu3.png'],
     *     'desc' => 'Aplikasi laporan perjalanan dinas di Kementerian Keuangan untuk mendukung digitalisasi proses pelaporan.',
     *     'tech' => 'Flutter + CodeIgniter', 'url' => 'https://play.google.com/store/apps/details?id=id.go.kemenkeu.pip.keu', 'type' => 'mobile',
     * ],
     * 'zigra-wordpress' => [
     *     'title' => 'Zigra', 'slug' => 'zigra-wordpress',
     *     'image' => 'zigra1.png', 'images' => ['zigra1.png', 'zigra2.png', 'zigra3.png'],
     *     'desc' => 'Website penjualan tiket wisata berbasis custom WordPress.',
     *     'tech' => 'WordPress', 'url' => 'https://zigra.co.id', 'type' => 'web',
     * ],
     */

];
