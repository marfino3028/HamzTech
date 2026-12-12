@extends('layouts.app')

@section('judul', __('site.nav_services').' | HamzTech')
@section('deskripsi', __('hz.jasa_teks'))

@section('content')
@php
    $wa = fn ($j) => 'https://wa.me/6289626312680?text='.rawurlencode(__('site.services_wa_text', ['service' => $j]));
    $layar = collect(['konvertin-nuxt-nest', 'e-kemendag-flutter', 'hamzland-nuxt-nest'])->map(fn ($s) => $proyek[$s] ?? null)->filter();
@endphp
<section class="jasa-kepala papan">
    <div class="jasa-kepala__judul">
        <h1>{{ __('hz.jasa_judul') }}</h1>
        <p>{{ __('hz.jasa_teks') }}</p>
        <div class="baris"><a class="tombol" href="https://wa.me/6289626312680?text={{ rawurlencode(__('site.home_hero_cta_wa_text')) }}" target="_blank" rel="noopener">{{ __('hz.hero_aksi') }}</a><a class="tautan" href="#harga">{{ __('hz.dua_sh_a') }}</a></div>
    </div>
    @foreach ($layar as $p)
    <a href="/portofolio/{{ $p['slug'] }}" class="petak">
        @include('bagian.layar', ['segera' => $loop->first ? true : null, 'maks' => 2])
        <span class="petak__ket"><strong>{{ $p['title'] }}</strong><span>{{ implode(', ', $p['teknologi']) }}</span></span>
    </a>
    @endforeach
</section>

<section class="jasa papan" data-masuk>
    @foreach (['software' => [1, 2, 3, 4], 'komputer' => [5, 6, 7, 8]] as $grup => $nomor)
    <div class="jasa__grup jasa__grup--{{ $grup }}">
        <h2>{{ __('hz.jasa_'.$grup) }}</h2>
        @foreach ($nomor as $i)
        <div class="jasa__satu">
            <h3>{{ __("hz.jasa_{$i}_j") }}</h3>
            <p>{{ __("hz.jasa_{$i}_t") }}</p>
            <a class="tautan" href="{{ $wa(__("hz.jasa_{$i}_j")) }}" target="_blank" rel="noopener" aria-label="{{ __('hz.jasa_tanya') }}: {{ __("hz.jasa_{$i}_j") }}">{{ __('hz.jasa_tanya') }}</a>
        </div>
        @endforeach
    </div>
    @endforeach
</section>

@include('bagian.harga')
@include('bagian.penutup')
@endsection
