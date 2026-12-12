<!DOCTYPE html>
@php
    $bhs = app()->getLocale();
    $manifes = @json_decode(@file_get_contents(public_path('assets/.vite/manifest.json')), true) ?: [];
    $css = $manifes['resources/css/app.css']['file'] ?? 'assets/app.css';
    $js = $manifes['resources/js/app.js']['file'] ?? 'assets/app.js';
    $judul = trim($__env->yieldContent('judul')) ?: __('hz.meta_judul');
    $deskripsi = trim($__env->yieldContent('deskripsi')) ?: __('hz.meta_desk');
    $wa = 'https://wa.me/6289626312680';
    $waEstimasi = $wa.'?text='.rawurlencode(__('site.home_hero_cta_wa_text'));
    $nav = ['/portofolio' => __('site.nav_portfolio'), '/services' => __('site.nav_services'), '/#harga' => __('hz.nav_harga'), '/about' => __('site.nav_about'), '/contact' => __('site.nav_contact')];
    $kini = '/'.ltrim(request()->path(), '/');
@endphp
<html lang="{{ $bhs }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>{{ $judul }}</title>
    <meta name="description" content="{{ $deskripsi }}">
    <meta name="theme-color" content="#E7EDF6">
    <link rel="canonical" href="{{ url()->current() }}">
    @foreach (array_keys(config('site_locales')) as $kode)
    <link rel="alternate" hreflang="{{ $kode }}" href="{{ url()->current() }}?lang={{ $kode }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="HamzTech">
    <meta property="og:title" content="{{ $judul }}">
    <meta property="og:description" content="{{ $deskripsi }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ trim($__env->yieldContent('gambar')) ?: asset('images/og.jpg') }}">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('images/favicon.png') }}?v={{ @filemtime(public_path('images/favicon.png')) }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v={{ @filemtime(public_path('favicon.ico')) }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/pwa/apple-touch-icon.png') }}">
    <link rel="preload" as="font" type="font/woff2" href="/fonts/albert-sans.woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('assets/'.$css) }}">
    <script>
        document.documentElement.classList.add('js');
        // Ditangkap sedini mungkin; dipakai kartu pasang di app.js.
        window.addEventListener('beforeinstallprompt', function (e) { e.preventDefault(); window.__pasang = e; window.dispatchEvent(new Event('pasang-siap')); });
    </script>
    <script type="module" src="{{ asset('assets/'.$js) }}"></script>
    @stack('kepala')
</head>
<body>
    <a class="lompat" href="#isi">{{ __('hz.lompat') }}</a>

    <header class="kepala papan">
        <a href="/" class="kepala__merek" aria-label="HamzTech, {{ __('site.nav_home') }}">
            <img src="{{ asset('images/logo-mark.png') }}" alt="" width="36" height="36"><span>HamzTech</span>
        </a>
        <nav class="kepala__nav" aria-label="{{ __('hz.menu') }}">
            @foreach ($nav as $url => $teks)
            <a href="{{ $url }}" @if ($kini === $url) aria-current="page" @endif>{{ $teks }}</a>
            @endforeach
        </nav>
        <details class="kepala__bahasa" data-tutup-luar>
            <summary aria-label="{{ __('hz.bahasa') }}: {{ config('site_locales')[$bhs] }}">{{ strtoupper($bhs) }}</summary>
            <div>
                @foreach (config('site_locales') as $kode => $label)
                <a href="/lang/{{ $kode }}" lang="{{ $kode }}" hreflang="{{ $kode }}" rel="nofollow" @if ($bhs === $kode) aria-current="true" @endif>{{ $label }}</a>
                @endforeach
            </div>
        </details>
        <a href="{{ $waEstimasi }}" target="_blank" rel="noopener" class="kepala__aksi">{{ __('hz.estimasi') }}</a>
        <button type="button" class="kepala__menu" aria-expanded="false" aria-controls="menu" data-menu>{{ __('hz.menu') }}</button>
    </header>
    <div class="menu papan" id="menu" hidden>
        <nav aria-label="{{ __('hz.menu') }}">
            <a href="/">{{ __('site.nav_home') }}</a>
            @foreach ($nav as $url => $teks)
            <a href="{{ $url }}" @if ($kini === $url) aria-current="page" @endif>{{ $teks }}</a>
            @endforeach
        </nav>
        <div class="menu__bahasa">
            @foreach (config('site_locales') as $kode => $label)
            <a href="/lang/{{ $kode }}" lang="{{ $kode }}" rel="nofollow" @if ($bhs === $kode) aria-current="true" @endif>{{ $label }}</a>
            @endforeach
        </div>
    </div>

    <main id="isi">
        @yield('content')
    </main>

    <footer class="kaki papan">
        <div class="kaki__merek">
            <img src="{{ asset('images/logo-besar.webp') }}" alt="" width="597" height="720" loading="lazy">
            <p class="kaki__nama">HamzTech</p>
            <p>{{ __('hz.kaki_teks') }}</p>
        </div>
        <div class="kaki__kantor">
            <h2>{{ __('site.contact_offices_heading') }}</h2>
            @foreach (config('company.offices') as $o)
            <a href="{{ $o['maps'] }}" target="_blank" rel="noopener"><strong>{{ str_replace('HamzTech ', '', $o['name']) }}</strong> {{ $o['address'] }}</a>
            @endforeach
        </div>
        <div class="kaki__tautan">
            <div>
                <h2>{{ __('hz.kaki_halaman') }}</h2>
                @foreach ($nav as $url => $teks)<a href="{{ $url }}">{{ $teks }}</a>@endforeach
            </div>
            <div>
                <h2>{{ __('hz.kaki_kota') }}</h2>
                @foreach (['solo' => 'Solo', 'klaten' => 'Klaten', 'cikarang' => 'Cikarang', 'jakarta' => 'Jakarta'] as $k => $n)<a href="/jasa-it-{{ $k }}">{{ $n }}</a>@endforeach
            </div>
            <div>
                <h2>{{ __('hz.kaki_akun') }}</h2>
                @foreach (['github' => 'GitHub', 'gitlab' => 'GitLab', 'linkedin' => 'LinkedIn', 'upwork' => 'Upwork', 'fastwork' => 'Fastwork'] as $k => $n)
                @if (config('profile.'.$k))<a href="{{ config('profile.'.$k) }}" target="_blank" rel="noopener">{{ $n }}</a>@endif
                @endforeach
            </div>
        </div>
        <p class="kaki__hak">{{ __('hz.kaki_hak', ['tahun' => date('Y')]) }}</p>
    </footer>

    @include('bagian.mengambang')
</body>
</html>
