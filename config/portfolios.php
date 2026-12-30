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
        'desc' => 'Website produk Technocare, SIM klinik dan rumah sakit yang terintegrasi SATUSEHAT. Menampilkan modul-modulnya: appointment dokter, worklist poliklinik umum dan spesialis, rekam medis digital, resep elektronik yang langsung terhubung ke farmasi, warehouse (master obat/alkes, distribusi, perencanaan obat), dan finance (jurnal transaksi, AP dokter, AR, laporan keuangan). Dilengkapi halaman profil, fitur dan modul, layanan, harga, berita regulasi dan tips klinik, newsletter, serta formulir jadwal demo dan konsultasi.',
        'desc_en' => 'The product website for Technocare, a clinic and hospital management system integrated with SATUSEHAT. It presents the modules: doctor appointments, general and specialist outpatient worklists, digital medical records, e-prescriptions sent straight to the pharmacy, warehouse (drug and medical supply master data, distribution, drug planning), and finance (transaction journals, doctor payables, receivables, financial reports). It also has profile, features and modules, services, pricing, regulation and clinic-tips news, a newsletter, and demo and consultation booking forms.',
        'tech' => 'Nuxt.js + NestJS',
        'url' => 'https://technocare.id',
        'type' => 'web',
    ],

    'knowledge-technocare-nuxt-nest' => [
        'title' => 'Knowledge Base Technocare (KMS)',
        'slug' => 'knowledge-technocare-nuxt-nest',
        'image' => 'knowledgetechnocare1.png',
        'images' => ['knowledgetechnocare1.png', 'knowledgetechnocare2.png', 'knowledgetechnocare3.png'],
        'desc' => 'Knowledge management system dan pusat bantuan untuk pengguna SIM Technocare. Panduan disusun per modul dan bisa dicari: worklist perawat dan dokter, farmasi dan resep elektronik, laboratorium, radiologi, fisioterapi, pendaftaran pasien, poliklinik, kasir, IGD, warehouse, finance, mapping SATU SEHAT (KFA, LOINC, IHS), BPJS (iCare, PCare, VClaim), hemodialisa dan PHR, serta kamar bedah. Ada halaman FAQ, UAT, dan kontak; artikel lengkap dibuka setelah pengguna masuk dengan akunnya.',
        'desc_en' => 'A knowledge management system and help centre for Technocare users. Guides are organised by module and searchable: nurse and doctor worklists, pharmacy and e-prescriptions, laboratory, radiology, physiotherapy, patient registration, outpatient clinics, cashier, emergency, warehouse, finance, SATU SEHAT mapping (KFA, LOINC, IHS), BPJS (iCare, PCare, VClaim), hemodialysis and PHR, and operating theatre. It has FAQ, UAT and contact pages; full articles open once a user signs in with their account.',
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

    'lotus-sekuritas-nuxt-laravel' => [
        'title' => 'Lotus Sekuritas (Demo)',
        'slug' => 'lotus-sekuritas-nuxt-laravel',
        'image' => 'lotus1.png',
        'images' => ['lotus1.png', 'lotus2.png', 'lotus3.png'],
        'desc' => 'Demo rancangan situs dan buka rekening saham untuk PT Lotus Andalan Sekuritas: pencarian kode saham, riset dan laporan emiten, lalu pembukaan rekening lima langkah dari ponsel dengan eKYC (e-KTP dan swafoto) berbasis AI. CMS terpisah untuk memeriksa pengajuan. Situs ini demo, bukan situs resmi perusahaan.',
        'desc_en' => 'A demo website and stock account opening flow designed for PT Lotus Andalan Sekuritas: stock code search, research and company reports, and a five-step account application from a phone with AI-based eKYC (e-KTP and selfie). A separate CMS handles application review. This is a demo, not the company\'s official site.',
        'tech' => 'Nuxt.js + Laravel + Python AI',
        'url' => 'https://lotusdemo.hamztech.my.id',
        'type' => 'web',
    ],

    'hamztech-reksadana-nuxt-laravel' => [
        'title' => 'HamzTech Reksa Dana (Demo)',
        'slug' => 'hamztech-reksadana-nuxt-laravel',
        'image' => 'hamztechmi1.png',
        'images' => ['hamztechmi1.png', 'hamztechmi2.png', 'hamztechmi3.png'],
        'desc' => 'Platform reksa dana siap ganti merek untuk manajer investasi: ketik nama perusahaan dan pilih warna, tampilan aplikasinya langsung berubah. Berisi buka rekening dengan eKYC, beli dan jual produk, perbandingan, simulasi hasil investasi, dan CMS untuk NAB, transaksi, serta laporan. Nama, produk, dan angkanya fiktif.',
        'desc_en' => 'A rebrandable mutual fund platform for investment managers: type a company name, pick a colour, and the app preview changes at once. It covers account opening with eKYC, buying and selling products, comparison, an investment simulator, and a CMS for NAV updates, transactions, and reports. The name, products, and figures are fictional.',
        'tech' => 'Nuxt.js + Laravel + Python AI',
        'url' => 'https://midemo.hamztech.my.id',
        'type' => 'web',
    ],

    'amarta-transport-next-nest' => [
        'title' => 'Amarta Transport',
        'slug' => 'amarta-transport-next-nest',
        'image' => 'amarta1.png',
        'images' => ['amarta1.png', 'amarta2.png', 'amarta3.png'],
        'desc' => 'Website sewa mobil Solo Raya dengan harga per hari di setiap mobil, lepas kunci atau dengan sopir. Penyewa mengisi jumlah orang dan tanggal, melihat mobil yang masih kosong, lalu mengirim booking dan menerima kode untuk memantau statusnya. Panel admin mengelola armada, jadwal, pembayaran, dan laporan bagi hasil.',
        'desc_en' => 'A car rental website for Solo Raya with a daily price on every car, self-drive or with a driver. Renters enter the group size and dates, see which cars are free, then send a booking and get a code to track it. An admin panel manages the fleet, schedule, payments, and profit-sharing reports.',
        'tech' => 'Next.js + NestJS',
        'url' => 'https://amarta.hamztech.my.id',
        'type' => 'web',
    ],

    'padupadan-nuxt-nest' => [
        'title' => 'Padupadan',
        'slug' => 'padupadan-nuxt-nest',
        'image' => 'padupadan1.png',
        'images' => ['padupadan1.png', 'padupadan2.png', 'padupadan3.png'],
        'desc' => 'Situs gaya dan jastip. Pengunjung menyusun hijab, makeup, baju, tas, dan sepatu di ruang ganti bergambar, lalu menitipkan barang yang belum dimiliki. Admin membuka event jastip dari ponsel, pembeli mencentang barang, melihat total, dan membayar lewat QRIS atau transfer. Status belanja dan pengiriman terlihat di tautan pesanan.',
        'desc_en' => 'A style and personal-shopping site. Visitors combine hijabs, makeup, clothes, bags, and shoes in an illustrated fitting room, then order what they do not own yet. Admins open a shopping event from a phone; buyers tick items, see the total, and pay by QRIS or bank transfer. Shopping and delivery status shows on the order link.',
        'tech' => 'Nuxt.js + NestJS',
        'url' => 'https://padupadan.hamztech.my.id',
        'type' => 'web',
    ],

    'farabakehouse-nuxt-nest' => [
        'title' => 'Fara\'s Bake House',
        'slug' => 'farabakehouse-nuxt-nest',
        'image' => 'fara1.png',
        'images' => ['fara1.png', 'fara2.png', 'fara3.png'],
        'desc' => 'Toko roti rumahan di Sukoharjo: pembeli mengisi kotak berisi sembilan roti dengan topping pilihan, mengirim pesanan lewat WhatsApp, lalu membayar dengan QRIS atau transfer. Ada resep, galeri hasil karya, dan ulasan pembeli. Admin mengelola menu, pesanan, resep, dan rekap dari ponsel.',
        'desc_en' => 'A home bakery in Sukoharjo: customers fill a box of nine buns with the toppings they like, send the order through WhatsApp, and pay by QRIS or bank transfer. The site has recipes, a gallery, and customer reviews. Admins manage the menu, orders, recipes, and sales recaps from a phone.',
        'tech' => 'Nuxt.js + NestJS',
        'url' => 'https://farabakehouse.hamztech.my.id',
        'type' => 'web',
    ],

    'kasora-nuxt-nest' => [
        'title' => 'Kasora',
        'slug' => 'kasora-nuxt-nest',
        'image' => 'kasora1.png',
        'images' => ['kasora1.png', 'kasora2.png', 'kasora3.png', 'kasora4.png'],
        'desc' => 'Aplikasi kasir untuk warung, toko kelontong, dan grosir: harga grosir bertingkat, banyak satuan (pcs, renteng, dus), QRIS dengan nominal otomatis, laci uang, stok dengan HPP rata-rata, dan struk. Tetap bisa jualan tanpa sinyal, lalu nota terkirim satu kali saat online. Dilengkapi dasbor pemilik untuk banyak cabang dan panel platform langganan.',
        'desc_en' => 'A point-of-sale app for small grocers and wholesalers: tiered wholesale prices, multiple units per product, QRIS with the amount filled in, cash drawer, stock with weighted average cost, and receipts. It keeps selling without a connection and sends each receipt exactly once when back online, with an owner dashboard for multiple branches and a subscription platform panel.',
        'tech' => 'Nuxt.js + NestJS',
        'url' => 'https://kasora.hamztech.my.id',
        'type' => 'web',
    ],

    'papincam-nuxt-nest' => [
        'title' => 'Papin Cam',
        'slug' => 'papincam-nuxt-nest',
        'image' => 'papincam1.png',
        'images' => ['papincam1.png', 'papincam2.png', 'papincam3.png'],
        'desc' => 'Portofolio foto yang bisa dicari lewat kata maupun warna: warna utama tiap foto dihitung saat diunggah dan menjadi dinding tempat foto itu dipajang. CMS dengan dua peran, unggah banyak foto sekaligus, kata kunci, dan judul portofolio baru untuk video atau desain.',
        'desc_en' => 'A photo portfolio you can search by words or by colour: the main colours of each photo are computed on upload and become the wall it hangs on. The CMS has two roles, bulk upload, keywords, and new portfolio titles for video or design.',
        'tech' => 'Nuxt.js + NestJS',
        'url' => 'https://papincam.hamztech.my.id',
        'type' => 'web',
    ],

    'materai-sirait-nuxt-nest' => [
        'title' => 'Materai oleh Sirait & Co',
        'slug' => 'materai-sirait-nuxt-nest',
        'image' => 'materai1.png',
        'images' => ['materai1.png', 'materai2.png', 'materai3.png'],
        'desc' => 'Layanan e-Meterai dan tanda tangan elektronik di PDF untuk kantor hukum Sirait & Co: unggah dokumen, atur letak meterai dan tanda tangan, undang sampai sepuluh penanda tangan berurutan, bayar dengan QRIS, dan unduh PDF akhirnya. Proses dokumen lewat VIDA, penyelenggara sertifikasi elektronik.',
        'desc_en' => 'An e-Meterai (electronic stamp duty) and e-signature service for the Sirait & Co law office: upload a PDF, place the stamp and signatures, invite up to ten signers in order, pay with QRIS, and download the final PDF. Documents are processed through VIDA, a certified electronic certificate provider.',
        'tech' => 'Nuxt.js + NestJS',
        'url' => 'https://materai.sirait.co',
        'type' => 'web',
    ],

    'saksama-svelte-go' => [
        'title' => 'Saksama',
        'slug' => 'saksama-svelte-go',
        'image' => 'saksama1.png',
        'images' => ['saksama1.png', 'saksama2.png'],
        'desc' => 'Alat bantu analisis saham IDX dan S&P 500: lampu sinyal harian dengan alasannya, penyaring saham termasuk status syariah, laporan keuangan per emiten, catatan posisi dengan batas rugi dan target, serta akademi gratis berisi pelajaran dan kuis.',
        'desc_en' => 'A stock analysis tool for the IDX and the S&P 500: daily signal lights with their reasons, a screener including sharia status, per-company financials, position notes with stop and target levels, and a free academy with lessons and quizzes.',
        'tech' => 'SvelteKit + Go + Python',
        'url' => 'https://saksama.hamztech.my.id',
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

    'sihadir-next-nest' => [
        'title' => 'SiHadir — Presensi QR Kampus',
        'slug' => 'sihadir-next-nest',
        'image' => 'sihadir1.png',
        'images' => ['sihadir1.png', 'sihadir2.png', 'sihadir3.png', 'sihadir4.png', 'sihadir5.png', 'sihadir6.png'],
        'desc' => 'Sistem presensi mahasiswa dan dosen anti titip absen. Dosen membuka sesi dan menampilkan QR yang berganti tiap 15 detik, mahasiswa scan dari HP dengan GPS aktif di dalam radius kelas dan wajib selfie. Satu akun hanya untuk satu HP, percobaan curang tercatat, status terlambat dan alpa terisi otomatis, rekap per kelas bisa diunduh CSV, serta panel admin untuk pengguna, kelas, dan kehadiran dosen.',
        'desc_en' => 'A student and lecturer attendance system that stops proxy check-ins. The lecturer opens a session and shows a QR code that changes every 15 seconds; students scan it on their phones with GPS on, inside the classroom radius, and take a selfie. Each account is bound to one phone, cheating attempts are logged, late and absent statuses fill in automatically, class reports export to CSV, and an admin panel manages users, classes, and lecturer attendance.',
        'tech' => 'Next.js + NestJS',
        'url' => 'https://presensi.hamztech.my.id',
        'type' => 'web',
    ],

    // ===== Aplikasi mobile (Play Store / App Store) =====

    'aroma-palace' => [
        'title' => 'Aroma Palace',
        'slug' => 'aroma-palace',
        'image' => 'aromapalace1.jpg',
        'images' => ['aromapalace1.jpg', 'aromapalace2.jpg', 'aromapalace3.jpg'],
        'desc' => 'Aplikasi belanja parfum Dubai dan Timur Tengah: katalog dengan pilihan ukuran botol, voucher, poin Royale, pembayaran dengan status pesanan, serta pengiriman atau ambil di butik. Tersedia di App Store dan Google Play.',
        'desc_en' => 'A shopping app for Dubai and Middle Eastern perfumes: a catalogue with bottle-size options, vouchers, Royale points, payments with order status, and home delivery or boutique pickup. Available on the App Store and Google Play.',
        'tech' => 'Laravel + React',
        'url' => 'https://apps.apple.com/id/app/aroma-palace/id6825154655',
        'type' => 'mobile',
    ],

    'liburania-experiences' => [
        'title' => 'Liburania Experiences',
        'slug' => 'liburania-experiences',
        'image' => 'liburaniaexp1.jpg',
        'images' => ['liburaniaexp1.jpg', 'liburaniaexp2.jpg', 'liburaniaexp3.jpg'],
        'desc' => 'Generasi baru aplikasi Wezata: pesan tiket wisata, ambil antrean wahana dan tukar tiket wahana lewat QR, jelajahi peta tempat wisata, serta kumpulkan Poin dan Gems dari Treasure Hunt.',
        'desc_en' => 'The new generation of the Wezata app: book attraction tickets, join ride queues and redeem ride tickets by QR, explore attraction maps, and collect Points and Gems from Treasure Hunt.',
        'tech' => 'Flutter + Go',
        'url' => 'https://apps.apple.com/id/app/liburania-experiences/id6751820233',
        'type' => 'mobile',
    ],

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
        'desc' => 'Aplikasi Technocare untuk RS Brawijaya Saharjo yang menemani perjalanan seorang ibu, dari kehamilan dan persalinan hingga tumbuh kembang si kecil. Layanan kesehatan ibu dan anak dikumpulkan dalam satu aplikasi.',
        'desc_en' => 'A Technocare app for Brawijaya Saharjo Hospital that accompanies a mother\'s journey, from pregnancy and childbirth to the little one\'s growth and development. Maternal and child health services are gathered in one app.',
        'tech' => 'Flutter',
        'url' => '',
        'type' => 'mobile',
    ],

    'dialisacare-flutter' => [
        'title' => 'DialisaCare Health',
        'slug' => 'dialisacare-flutter',
        'image' => 'dialisacare1.png',
        'images' => ['dialisacare1.png', 'dialisacare2.png', 'dialisacare3.png'],
        'desc' => 'Aplikasi Technocare untuk dokter dan pasien hemodialisa (PT Abada Inti Medika). Dokter masuk dengan aman, memantau daftar pasien HD secara real-time, melihat perkembangan terapi, dan membuka catatan kesehatan digital pasien. Pasien bisa Travel HD (cuci darah di klinik afiliasi lain, BPJS atau mandiri), booking unit HD terjadwal tanpa antre, mengisi PHR (personal health record), live chat dan FAQ lewat Talk To Lisa, melihat lokasi klinik afiliasi, membaca berita hemodialisa, dan membeli alat kesehatan serta obat tanpa resep.',
        'desc_en' => 'A Technocare app for hemodialysis doctors and patients (PT Abada Inti Medika). Doctors sign in securely, monitor their HD patient list in real time, follow therapy progress, and open patients\' digital health records. Patients can use Travel HD (dialysis at another affiliated clinic, via BPJS or self-paid), book scheduled HD units without queueing, keep a PHR (personal health record), get live chat and FAQ help through Talk To Lisa, find affiliated clinics, read hemodialysis news, and buy medical supplies and over-the-counter medicine.',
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
     * dan com.mobilereseller.liburania adalah Liburania Experiences (dulu Wezata) dan
     * Jatrav versi Android, sudah tercakup entri 'liburania-experiences' dan 'jatrav-flutter'.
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
