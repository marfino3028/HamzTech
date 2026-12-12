@extends('layouts.app')

@section('content')
@php
    use App\Support\Portofolio;
    $bhs = app()->getLocale();
    $wa = 'https://wa.me/6289626312680';
    $n = $proyek->count();

    // Layar pembuka; slug yang sudah dihapus diganti proyek pertama yang belum dipakai.
    $pembuka = collect(config('bidang.pembuka'))
        ->filter(fn ($b) => $proyek->has($b[0]))
        ->map(fn ($b) => tap($proyek[$b[0]], fn (&$p) => $p['sampul'] = $p['images'][$b[1]] ?? $p['sampul']))->values();
    foreach ($proyek->whereNotIn('slug', $pembuka->pluck('slug')) as $p) {
        if ($pembuka->count() >= 3) break;
        $pembuka->push($p);
    }

    // Data pemilih bidang: tiga proyek per bidang untuk tiga petak pembuka.
    $perBidang = collect(config('bidang.urutan'))->mapWithKeys(fn ($b) => [$b => $proyek->where('bidang', $b)])->filter->isNotEmpty();
    $data = $perBidang->map(fn ($daftar) => [
        'hasil' => __('hz.pilih_hasil', ['n' => $daftar->count()]),
        'proyek' => $daftar->sortBy(fn ($p) => $p['type'] === 'mobile' ? 1 : 0)->take(3)->values()->map(fn ($p) => ['slug' => $p['slug'], 'judul' => $p['pendek'], 'ket' => $p['alamat'] ?? implode(', ', $p['teknologi']), 'html' => view('bagian.layar', ['p' => $p, 'segera' => true])->render()]),
    ]);
@endphp

{{-- ===== Pembuka: judul, layar asli, dan pemilih bidang ===== --}}
<section class="pembuka papan">
    <div class="pembuka__judul">
        <h1>{{ __('hz.hero_judul') }}</h1>
        <p>{{ __('hz.hero_teks') }}</p>
        <div class="baris">
            <a class="tombol" href="{{ $wa }}?text={{ rawurlencode(__('site.home_hero_cta_wa_text')) }}" target="_blank" rel="noopener">{{ __('hz.hero_aksi') }}</a>
            <a class="tautan" href="/portofolio">{{ __('hz.hero_lihat', ['n' => $n]) }}</a>
        </div>
    </div>
    @foreach ($pembuka as $i => $p)
    <a href="/portofolio/{{ $p['slug'] }}" class="petak pembuka__layar pembuka__layar--{{ $i + 1 }}" data-slot="{{ $i }}">
        @include('bagian.layar', ['p' => $p, 'segera' => $i === 0 ? true : null, 'ukur' => $i ? '(max-width: 760px) 50vw, 33vw' : '(max-width: 760px) 100vw, 42vw'])
        <span class="petak__ket"><strong>{{ $p['pendek'] }}</strong><span>{{ $p['alamat'] ?? implode(', ', $p['teknologi']) }}</span></span>
    </a>
    @endforeach
    <div class="pembuka__pilih" data-pilih>
        <h2>{{ __('hz.pilih_judul') }}</h2>
        <div class="pembuka__bidang">
            @foreach ($perBidang as $b => $daftar)
            <a href="/portofolio?bidang={{ $b }}" data-b="{{ $b }}"><span>{{ __('hz.bidang_'.$b) }}</span> <span>{{ $daftar->count() }}</span></a>
            @endforeach
        </div>
        <p class="pembuka__hasil" aria-live="polite" data-hasil hidden><span></span> <a class="tautan" href="/portofolio">{{ __('hz.pilih_buka') }}</a></p>
    </div>
    <script type="application/json" data-pilihan>@json($data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)</script>
</section>

{{-- ===== Siapa, dan dua jalan masuk ===== --}}
<section class="siapa papan" data-masuk>
    <img src="{{ asset('images/founder.jpg') }}?v={{ filemtime(public_path('images/founder.jpg')) }}" alt="Marfino Hamzah" width="900" height="1125" loading="lazy">
    <p class="siapa__teks">{{ __('hz.siapa_teks') }}</p>
    <div class="siapa__jalan siapa__jalan--sh">
        <h2>{{ __('hz.dua_sh_j') }}</h2>
        <p>{{ __('hz.dua_sh_t') }}</p>
        <a class="tautan" href="#harga">{{ __('hz.dua_sh_a') }}</a>
    </div>
    <div class="siapa__jalan siapa__jalan--me">
        <h2>{{ __('hz.dua_me_j') }}</h2>
        <p>{{ __('hz.dua_me_t') }}</p>
        <div class="baris">
            @if (config('profile.cv'))<a class="tautan" href="{{ asset(config('profile.cv')) }}" download>{{ __('hz.cv_full') }}</a>@endif
            @if (config('profile.cv_backend'))<a class="tautan" href="{{ asset(config('profile.cv_backend')) }}" download>{{ __('hz.cv_backend') }}</a>@endif
        </div>
    </div>
</section>

@include('bagian.harga')

{{-- ===== Yang kami buat ===== --}}
@php
    $butir = fn ($k) => collect(range(1, 4))->map(fn ($i) => __("site.home_card_{$k}_item{$i}"))->all();
    $layanan = [
        'profil' => [__('site.home_card_profile_title'), $butir('profile')],
        'booking' => [__('site.home_card_booking_title'), $butir('booking')],
        'toko' => [__('site.home_card_store_title'), $butir('store')],
        'ponsel' => [__('hz.layanan_ponsel'), [__('hz.layanan_ponsel_t')]],
        'sistem' => [__('hz.layanan_sistem'), [__('hz.layanan_sistem_t')]],
    ];
@endphp
<section class="layanan papan" data-masuk>
    <div class="layanan__kepala">
        <h2>{{ __('hz.layanan_judul') }}</h2>
        @if ($c = $proyek['rossieannacraft-nuxt-laravel'] ?? null)
        <a href="/portofolio/{{ $c['slug'] }}" class="petak">@include('bagian.layar', ['p' => $c])<span class="petak__ket"><strong>{{ $c['pendek'] }}</strong><span>{{ $c['alamat'] }}</span></span></a>
        @endif
        <div>
            <p>{{ __('hz.layanan_teks') }}</p>
            <a class="tautan" href="/services">{{ __('hz.layanan_semua') }}</a>
        </div>
    </div>
    <div class="layanan__baris">
        @foreach ($layanan as $k => [$judul, $isi])
        @php $contoh = collect(config('bidang.contoh')[$k])->map(fn ($s) => $proyek[$s] ?? null)->filter(); @endphp
        <div class="layanan__satu">
            <h3>{{ $judul }}</h3>
            <ul>@foreach ($isi as $t)<li>{{ $t }}</li>@endforeach</ul>
            @if ($contoh->isNotEmpty())
            <p>{{ __('hz.layanan_contoh') }}: @foreach ($contoh as $c)<a href="/portofolio/{{ $c['slug'] }}">{{ $c['pendek'] }}</a>@if (! $loop->last), @endif @endforeach</p>
            @endif
        </div>
        @endforeach
    </div>
</section>

{{-- ===== Studi kasus: satu terbuka, sisanya terlipat ===== --}}
@php $kasus = collect(config('profile.featured'))->filter(fn ($k, $s) => $proyek->has($s)); @endphp
<section class="kasus" id="studi-kasus" data-masuk>
    <div class="kasus__kepala papan">
        <h2>{{ __('hz.kasus_judul') }}</h2>
        <p>{{ __('hz.kasus_teks') }}</p>
    </div>
    <div class="kasus__dek papan" data-dek style="--n:{{ $kasus->count() }}">
        @foreach ($kasus as $slug => $k)
        @php $p = $proyek[$slug]; $t = fn ($x) => $k[$x][$bhs] ?? $k[$x]['en']; @endphp
        <article class="kasus__satu {{ $loop->first ? 'terbuka' : '' }}">
            <h3><button type="button" aria-expanded="{{ $loop->first ? 'true' : 'false' }}" aria-controls="kasus-{{ $loop->index }}">{{ $p['title'] }}</button></h3>
            <div class="kasus__isi" id="kasus-{{ $loop->index }}">
                <a href="/portofolio/{{ $slug }}" class="kasus__layar" tabindex="-1" aria-hidden="true">@include('bagian.layar', ['ukur' => '(max-width: 760px) 100vw, 55vw'])</a>
                <div class="kasus__teks">
                    <p class="kasus__nama"><strong>{{ $p['title'] }}</strong> {{ $t('area') }}</p>
                    <dl>
                        <div><dt>{{ __('site.home_cases_problem') }}</dt><dd>{{ $t('problem') }}</dd></div>
                        <div><dt>{{ __('site.home_cases_result') }}</dt><dd>{{ $t('result') }}</dd></div>
                        <div><dt>{{ __('site.home_cases_role') }}</dt><dd>{{ $t('role') }}, {{ implode(', ', $p['teknologi']) }}</dd></div>
                    </dl>
                    <a class="tautan" href="/portofolio/{{ $slug }}">{{ __('hz.kasus_buka') }}</a>
                </div>
            </div>
        </article>
        @endforeach
    </div>
</section>

{{-- ===== Marfino dan teknologinya ===== --}}
<section class="orang papan" id="founder" data-masuk>
    <div class="orang__cerita">
        <h2>{{ __('hz.orang_judul') }}</h2>
        <p>{{ __('site.home_about_p1') }}</p>
        <p>{{ __('site.home_about_p2') }}</p>
        <p><strong>{{ __('site.home_about_availability') }}</strong></p>
        <div class="baris">
            <a class="tautan" href="/contact">{{ __('hz.orang_hubungi') }}</a>
            <a class="tautan" href="mailto:{{ config('profile.email') }}">{{ config('profile.email') }}</a>
            @foreach (['linkedin' => 'LinkedIn', 'upwork' => 'Upwork', 'github' => 'GitHub'] as $k => $nama)
            @if (config('profile.'.$k))<a class="tautan" href="{{ config('profile.'.$k) }}" target="_blank" rel="noopener">{{ $nama }}</a>@endif
            @endforeach
        </div>
    </div>
    <div class="orang__ahli" id="keahlian">
        <h2>{{ __('hz.ahli_judul') }}</h2>
        <dl>
            @foreach (config('profile.expertise') as $g)
            <div><dt>{{ __('site.home_expertise_'.$g['key']) }}</dt><dd>{{ implode(', ', $g['items']) }}</dd></div>
            @endforeach
        </dl>
    </div>
</section>

{{-- ===== Klien dan partner ===== --}}
@php
    // Judul menutup sisa kolom supaya papan selalu penuh: 6 kolom di desktop, 3 di HP.
    $logo = count(config('company.clients')) + count(config('company.partners'));
    $sisa = 6 - $logo % 6;
@endphp
<section class="percaya papan" data-masuk>
    <h2 style="--l:{{ $sisa === 6 ? 3 : max(2, $sisa) }};--b:{{ $sisa === 6 ? 2 : 1 }};--h:{{ 3 - $logo % 3 }}">{{ __('hz.percaya_judul') }}</h2>
    @foreach (['clients' => null, 'partners' => __('site.home_partners_label')] as $grup => $label)
        @foreach (config('company.'.$grup) as $c)
        <a href="{{ $c['url'] }}" target="_blank" rel="noopener" title="{{ $c['name'] }}">
            @if ($c['logo'])<img src="{{ asset('images/clients/'.$c['logo']) }}" alt="{{ $c['name'] }}" loading="lazy">@else<span>{{ $c['name'] }}</span>@endif
            @if ($label)<small>{{ $label }}</small>@endif
        </a>
        @endforeach
    @endforeach
</section>

{{-- ===== Indeks semua proyek per bidang ===== --}}
<section class="indeks papan" id="portofolio" data-masuk data-indeks>
    <div class="indeks__kepala">
        <h2>{{ __('hz.indeks_judul') }}</h2>
        <p>{{ __('hz.indeks_teks') }}</p>
        <a class="tombol" href="/portofolio">{{ __('hz.indeks_saring') }}</a>
    </div>
    <div class="indeks__daftar">
        @foreach ($perBidang as $b => $daftar)
        <div>
            <h3>{{ __('hz.bidang_'.$b) }}</h3>
            <ul>
                @foreach ($daftar as $p)
                <li><a href="/portofolio/{{ $p['slug'] }}" data-layar="{{ Portofolio::gambar($p['sampul'], 480) }}" data-teks="{{ \Illuminate\Support\Str::limit($p['teks'], 190) }}" @if (Portofolio::tegak($p['sampul'])) data-tegak @endif>{{ str_replace(' — ', ': ', $p['title']) }}</a></li>
                @endforeach
            </ul>
        </div>
        @endforeach
    </div>
    @php $p = $perBidang->first()->first(); @endphp
    <div class="indeks__layar" aria-hidden="true"><div>
        <img src="{{ Portofolio::gambar($p['sampul'], 480) }}" alt="" width="480" height="287" loading="lazy">
        <p><strong>{{ $p['title'] }}</strong><span>{{ \Illuminate\Support\Str::limit($p['teks'], 190) }}</span></p>
    </div></div>
</section>

{{-- ===== Yang didapat ===== --}}
<section class="dapat papan" data-masuk>
    <h2>{{ __('hz.dapat_judul') }}</h2>
    <dl>
        @foreach (['warranty', 'price', 'allinone', 'custom', 'workflow', 'bonus'] as $w)
        <div><dt>{{ __("site.home_why_{$w}_title") }}</dt><dd>{{ __("site.home_why_{$w}_desc") }}</dd></div>
        @endforeach
    </dl>
</section>

{{-- ===== Cara kerja: tangga enam petak ===== --}}
<section class="alur papan" data-masuk>
    <h2>{{ __('hz.alur_judul') }}</h2>
    <ol>
        @foreach (range(1, 6) as $i)
        <li style="--i:{{ $i }}"><strong>{{ __("hz.alur_{$i}_j") }}</strong><span>{{ __("hz.alur_{$i}_t") }}</span></li>
        @endforeach
    </ol>
</section>

@include('bagian.afiliasi')
@include('bagian.penutup')
@endsection

@push('kepala')
@php
    $ld = [
        '@context' => 'https://schema.org',
        '@type' => 'ProfessionalService',
        'name' => 'HamzTech',
        'url' => url('/'),
        'logo' => asset('images/logo.png'),
        'image' => asset('images/og.jpg'),
        'description' => __('hz.meta_desk'),
        'telephone' => '+62 896-2631-2680',
        'email' => config('profile.email'),
        'priceRange' => 'Rp 499.999 - Rp 3.999.999',
        'founder' => ['@type' => 'Person', 'name' => 'Marfino Hamzah', 'jobTitle' => 'Software Engineer'],
        'address' => ['@type' => 'PostalAddress', 'streetAddress' => 'Jl. Arjuna II, Serengan', 'addressLocality' => 'Surakarta', 'addressRegion' => 'Jawa Tengah', 'postalCode' => '57155', 'addressCountry' => 'ID'],
        'sameAs' => array_values(array_filter([config('profile.github'), config('profile.linkedin'), config('profile.upwork')])),
    ];
@endphp
<script type="application/ld+json">{!! json_encode($ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush
