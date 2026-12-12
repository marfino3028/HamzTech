@extends('layouts.app')

@section('judul', __('hz.404_judul').' | HamzTech')

@section('content')
<section class="pesan papan">
    <div>
        <h1>{{ __('hz.404_judul') }}</h1>
        <p>{{ __('hz.404_teks') }}</p>
        <div class="baris"><a class="tombol" href="/">{{ __('hz.404_beranda') }}</a><a class="tautan" href="/portofolio">{{ __('hz.d_semua') }}</a></div>
    </div>
</section>
@endsection
