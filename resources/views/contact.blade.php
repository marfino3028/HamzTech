@extends('layouts.app')

@section('judul', __('site.nav_contact').' | HamzTech')
@section('deskripsi', __('hz.kontak_teks'))

@section('content')
@php
    $keahlian = ['Laravel', 'Flutter', 'Vue / Nuxt', 'Next.js', 'Svelte', 'Golang', 'CodeIgniter', 'Phalcon', 'Quasar', 'Tailwind', 'Docker', 'Kubernetes', 'AWS', 'GCP', 'Figma', 'WordPress', 'Jira', 'Trello'];
@endphp
<section class="kontak papan">
    <div class="kontak__judul">
        <h1>{{ __('hz.kontak_judul') }}</h1>
        <p>{{ __('hz.kontak_teks') }}</p>
    </div>
    <form class="kontak__form" id="whatsappForm" action="https://wa.me/6289626312680" method="get" target="_blank" novalidate data-templat="{{ __('hz.kontak_pesan') }}">
        <h2>{{ __('site.contact_wa_heading') }}</h2>
        <div>
            <label for="name">{{ __('site.contact_label_name') }}</label>
            <input type="text" id="name" name="name" autocomplete="name" required aria-describedby="name-galat">
            <p class="galat" id="name-galat" hidden>{{ __('hz.kontak_isi') }}</p>
        </div>
        <div>
            <label for="message">{{ __('site.contact_label_message') }}</label>
            <textarea id="message" name="text" rows="5" required placeholder="{{ __('site.contact_placeholder_message') }}" aria-describedby="message-galat"></textarea>
            <p class="galat" id="message-galat" hidden>{{ __('hz.kontak_isi') }}</p>
        </div>
        <button type="submit" class="tombol">{{ __('site.contact_submit') }}</button>
        <p role="status" data-terkirim hidden>{{ __('hz.kontak_terbuka') }} <a class="tautan" href="https://wa.me/6289626312680" target="_blank" rel="noopener">{{ __('hz.kontak_tekan') }}</a></p>
    </form>
    <div class="kontak__langsung">
        <h2>{{ __('hz.kontak_langsung') }}</h2>
        <dl>
            <div><dt>WhatsApp</dt><dd><a href="https://wa.me/6289626312680" target="_blank" rel="noopener">0896-2631-2680</a></dd></div>
            <div><dt>Email</dt><dd><a href="mailto:{{ config('profile.email') }}">{{ config('profile.email') }}</a></dd></div>
            <div><dt>{{ __('hz.kaki_akun') }}</dt><dd>
                @foreach (['linkedin' => 'LinkedIn', 'upwork' => 'Upwork', 'fastwork' => 'Fastwork', 'github' => 'GitHub', 'gitlab' => 'GitLab'] as $k => $n)<a href="{{ config('profile.'.$k) }}" target="_blank" rel="noopener">{{ $n }}</a>@if (! $loop->last), @endif @endforeach
            </dd></div>
            <div><dt>CV (PDF)</dt><dd><a href="{{ asset(config('profile.cv')) }}" download>{{ __('hz.cv_full') }}</a>, <a href="{{ asset(config('profile.cv_backend')) }}" download>{{ __('hz.cv_backend') }}</a></dd></div>
        </dl>
    </div>
</section>

<section class="kantor" data-masuk>
    <div class="kepala-bagian papan">
        <h2>{{ __('hz.kontak_kantor') }}</h2>
        <p>{{ __('site.contact_offices_intro') }}</p>
    </div>
    @include('bagian.peta', ['kantor' => config('company.offices')])
</section>

<section class="profil papan" data-masuk>
    <img src="{{ asset('images/founder.jpg') }}?v={{ filemtime(public_path('images/founder.jpg')) }}" alt="Marfino Hamzah" width="900" height="1125" loading="lazy">
    <div class="profil__cerita">
        <h2>{{ __('hz.kontak_profil') }}</h2>
        <p>{{ __('site.contact_about_intro') }}</p>
        <p>{{ __('site.contact_about_open') }}</p>
        <h3>{{ __('site.contact_skills_heading') }}</h3>
        <p>{{ implode(', ', $keahlian) }}</p>
    </div>
    <div class="profil__riwayat">
        <h3>{{ __('site.contact_exp_heading') }}</h3>
        <ul>@foreach (range(1, 3) as $i)<li>{!! __('site.contact_exp_item'.$i) !!}</li>@endforeach</ul>
        <h3>{{ __('site.contact_edu_heading') }}</h3>
        <ul>@foreach ([1, 2] as $i)<li><strong>{{ __("site.contact_edu_school{$i}_name") }}</strong>, {{ __("site.contact_edu_school{$i}_meta") }}. {{ __("site.contact_edu_school{$i}_desc") }}</li>@endforeach</ul>
    </div>
</section>
@endsection
