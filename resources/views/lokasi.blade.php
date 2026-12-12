{{-- Halaman jasa per kota. $kota (solo|klaten|cikarang|jakarta), $kantor indeks config company.offices terdekat --}}
@extends('layouts.app')

@section('judul', __("site.lokasi_{$kota}_heading").' | HamzTech')
@section('deskripsi', __("site.lokasi_{$kota}_intro"))

@section('content')
@php $semua = \App\Support\Portofolio::semua(); $contoh = $semua->whereIn('bidang', ['usaha', 'perjalanan'])->where('type', 'web')->slice($kantor * 2, 2)->values(); @endphp
<section class="kota papan">
    <div class="kota__judul">
        <h1>{{ __("site.lokasi_{$kota}_heading") }}</h1>
        <p>{{ __("site.lokasi_{$kota}_intro") }}</p>
        <div class="baris">
            <a class="tombol" href="https://wa.me/6289626312680?text={{ rawurlencode(__('site.lokasi_wa_text', ['city' => ucfirst($kota)])) }}" target="_blank" rel="noopener">{{ __('site.lokasi_contact_now') }}</a>
            <a class="tautan" href="/services">{{ __('hz.layanan_semua') }}</a>
        </div>
    </div>
    <ul class="kota__janji">@foreach (range(1, 3) as $i)<li>{{ __('site.lokasi_item'.$i) }}</li>@endforeach</ul>
    @foreach ($contoh as $p)
    <a href="/portofolio/{{ $p['slug'] }}" class="petak">
        @include('bagian.layar', ['segera' => $loop->first ? true : null])
        <span class="petak__ket"><strong>{{ $p['title'] }}</strong><span>{{ $p['alamat'] ?? implode(', ', $p['teknologi']) }}</span></span>
    </a>
    @endforeach
</section>
<section class="kantor" data-masuk>
    <div class="kepala-bagian papan"><h2>{{ __('hz.kota_terdekat') }}</h2><p>{{ __('site.contact_offices_intro') }}</p></div>
    @include('bagian.peta', ['kantor' => [config('company.offices')[$kantor]]])
</section>
@include('bagian.penutup')
@endsection
