@extends('layouts.app')

@section('judul', __('site.about_heading').' | HamzTech')
@section('deskripsi', __('site.about_p2'))

@section('content')
@php
    $layar = $proyek->whereIn('slug', ['sengguh-phalcon', 'lensawarga-next-ai'])->values();
    $grup = [[1, [2, 3, 4, 5]], [6, [7, 8]], [9, [10, 11]], [12, [13, 14]], [15, [16]]];
@endphp
<section class="tentang papan">
    <div class="tentang__judul">
        <h1>{{ __('hz.tentang_judul') }}</h1>
        <p>{!! __('site.about_p1') !!}</p>
    </div>
    <img src="{{ asset('images/founder.jpg') }}?v={{ filemtime(public_path('images/founder.jpg')) }}" alt="Marfino Hamzah" width="900" height="1125" fetchpriority="high">
    <p class="tentang__teks">{{ __('hz.siapa_teks') }}</p>
    @foreach ($layar as $p)
    <a href="/portofolio/{{ $p['slug'] }}" class="petak">
        @include('bagian.layar')
        <span class="petak__ket"><strong>{{ $p['title'] }}</strong><span>{{ $p['alamat'] ?? implode(', ', $p['teknologi']) }}</span></span>
    </a>
    @endforeach
</section>

<section class="dapat papan" data-masuk>
    <h2>{{ __('hz.tentang_layanan') }}</h2>
    <dl>
        @foreach ($grup as [$kepala, $isi])
        <div><dt>{{ __('site.about_services_item'.$kepala) }}</dt><dd>{{ collect($isi)->map(fn ($i) => __('site.about_services_item'.$i))->implode(', ') }}.</dd></div>
        @endforeach
    </dl>
</section>

<section class="kenapa papan" data-masuk>
    <div><h2>{{ __('hz.tentang_kenapa') }}</h2><p>{{ __('site.about_p2') }}</p></div>
    <ul>@foreach (range(1, 5) as $i)<li>{{ __('site.about_why_item'.$i) }}</li>@endforeach</ul>
</section>

<section class="kantor" data-masuk>
    <div class="kepala-bagian papan">
        <h2>{{ __('site.about_area_heading') }}</h2>
        <p>{{ __('site.about_area_text') }} @foreach (['solo' => 'Solo', 'klaten' => 'Klaten', 'cikarang' => 'Cikarang', 'jakarta' => 'Jakarta'] as $k => $n)<a class="tautan" href="/jasa-it-{{ $k }}">{{ $n }}</a>@if (! $loop->last), @endif @endforeach</p>
    </div>
    @include('bagian.peta', ['kantor' => config('company.offices')])
</section>

@include('bagian.penutup')
@endsection
