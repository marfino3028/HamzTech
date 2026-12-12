@extends('layouts.app')

@section('judul', __('site.nav_portfolio').' | HamzTech')
@section('deskripsi', __('hz.porto_teks'))

@section('content')
@php
    $n = $proyek->count();
    $petak = \App\Support\Portofolio::petak($n);
    $ada = $proyek->countBy('bidang');
@endphp
<div data-porto>
<section class="porto-kepala papan">
    <div class="porto-kepala__judul">
        <h1>{{ __('hz.porto_judul', ['n' => $n]) }}</h1>
        <p>{{ __('hz.porto_teks') }}</p>
    </div>
    <form class="saring" role="search" data-saring onsubmit="return false">
        <label for="cari">{{ __('hz.porto_cari') }}</label>
        <input type="search" id="cari" name="cari" autocomplete="off" enterkeyhint="search">
        <fieldset>
            <legend class="sr">{{ __('hz.d_bidang') }}</legend>
            <label><input type="radio" name="bidang" value="" checked><span>{{ __('hz.semua') }} <b>{{ $n }}</b></span></label>
            @foreach (config('bidang.urutan') as $b)
            @if ($ada[$b] ?? 0)
            <label><input type="radio" name="bidang" value="{{ $b }}"><span>{{ __('hz.bidang_'.$b) }} <b>{{ $ada[$b] }}</b></span></label>
            @endif
            @endforeach
        </fieldset>
        <fieldset class="saring__jenis">
            <legend class="sr">{{ __('hz.porto_jenis') }}</legend>
            @foreach (['' => __('hz.semua'), 'web' => __('hz.porto_web'), 'mobile' => __('hz.porto_mobile')] as $v => $l)
            <label><input type="radio" name="jenis" value="{{ $v }}" @checked($v === '')><span>{{ $l }}</span></label>
            @endforeach
        </fieldset>
        <p class="saring__hasil" aria-live="polite" data-hasil data-teks="{{ __('hz.porto_ketemu', ['n' => '{n}']) }}">{{ __('hz.porto_ketemu', ['n' => $n]) }}</p>
    </form>
</section>

<section class="porto papan" data-masuk aria-label="{{ __('site.nav_portfolio') }}">
    @foreach ($proyek->values() as $i => $p)
        @include('bagian.petak', ['k' => $petak[$i], 'segera' => $i < 2 ? true : null])
    @endforeach
    <div class="porto__kosong" data-kosong hidden>
        <p>{{ __('hz.porto_kosong') }}</p>
        <div class="baris">
            <a class="tombol" href="/contact">{{ __('site.nav_contact') }}</a>
            <button type="button" class="tautan" data-reset>{{ __('hz.porto_reset') }}</button>
        </div>
    </div>
</section>
<p class="porto__lagi papan" data-lagi hidden><button type="button" class="tombol tombol--biru" data-teks="{{ __('hz.porto_lagi', ['n' => '{n}']) }}"></button></p>
</div>

@include('bagian.afiliasi')
@include('bagian.penutup')
@endsection
