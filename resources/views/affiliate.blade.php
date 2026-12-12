@extends('layouts.app')

@section('judul', __('site.affiliate_heading').' | HamzTech')
@section('deskripsi', __('site.affiliate_intro'))

@section('content')
<section class="pesan papan">
    <div>
        <h1>{{ __('site.affiliate_heading') }}</h1>
        <p>{{ rtrim(__('site.affiliate_intro'), ':： ') }}</p>
        <div class="baris"><a class="tombol" href="https://affiliate.hamztech.my.id">{{ __('site.affiliate_cta') }}</a></div>
    </div>
</section>
@include('bagian.penutup')
@endsection
