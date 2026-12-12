<?php

use App\Http\Controllers\PortofolioController;
use App\Support\Portofolio;
use Illuminate\Support\Facades\Route;

// Ganti bahasa (id|en|ja|ko|zh, lihat config site_locales), simpan di session, balik ke halaman sebelumnya
Route::get('/lang/{locale}', function (string $locale) {
    if (array_key_exists($locale, config('site_locales'))) {
        session(['locale' => $locale]);
    }

    // Buang ?lang= dari halaman asal, kalau tidak pilihan barusan tertimpa lagi.
    return redirect()->to(preg_replace('/([?&])lang=[a-z]{2}(&|$)/', '$1', url()->previous('/')));
})->name('lang.switch');

// Data portofolio tunggal: config/portfolios.php
Route::get('/', fn () => view('home', ['proyek' => Portofolio::semua()]));
Route::get('/about', fn () => view('about', ['proyek' => Portofolio::semua()]));
Route::get('/services', fn () => view('services', ['proyek' => Portofolio::semua()]));
Route::view('/contact', 'contact');

Route::get('/portofolio', [PortofolioController::class, 'index'])->name('portofolio.index');
Route::get('/portofolio/{slug}', [PortofolioController::class, 'show'])->name('portofolio.show');

Route::view('/jasa-it-solo', 'lokasi', ['kota' => 'solo', 'kantor' => 0]);
Route::view('/jasa-it-klaten', 'lokasi', ['kota' => 'klaten', 'kantor' => 2]);
Route::view('/jasa-it-cikarang', 'lokasi', ['kota' => 'cikarang', 'kantor' => 1]);
Route::view('/jasa-it-jakarta', 'lokasi', ['kota' => 'jakarta', 'kantor' => 3]);
Route::view('/affiliate', 'affiliate');

// PWA: dikirim lewat aplikasi supaya bisa no-cache tanpa menyentuh nginx.
Route::get('/manifest.webmanifest', fn () => response()
    ->json([
        'id' => '/',
        'name' => 'HamzTech',
        'short_name' => 'HamzTech',
        'description' => __('hz.meta_desk'),
        'lang' => 'id',
        'start_url' => '/?sumber=pwa',
        'scope' => '/',
        'display' => 'standalone',
        'theme_color' => '#071A3D',
        'background_color' => '#071A3D',
        'icons' => [
            ['src' => '/images/pwa/ikon-192.png', 'sizes' => '192x192', 'type' => 'image/png', 'purpose' => 'any'],
            ['src' => '/images/pwa/ikon-512.png', 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'any'],
            ['src' => '/images/pwa/ikon-maskable-512.png', 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'maskable'],
        ],
    ], 200, ['Content-Type' => 'application/manifest+json', 'Cache-Control' => 'no-cache'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
Route::get('/sw.js', fn () => response()
    ->view('sw', [], 200)
    ->withHeaders(['Content-Type' => 'text/javascript; charset=utf-8', 'Cache-Control' => 'no-cache', 'Service-Worker-Allowed' => '/']));
Route::view('/offline.html', 'offline');

// 404 lewat middleware web supaya bahasanya ikut pilihan pengunjung.
Route::fallback(fn () => abort(404));
