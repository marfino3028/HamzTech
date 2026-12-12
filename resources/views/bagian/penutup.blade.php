{{-- Ajakan penutup, dipakai hampir semua halaman --}}
<section class="penutup papan" data-masuk>
    <div class="penutup__isi">
        <h2>{{ __('hz.tutup_judul') }}</h2>
        <p>{{ __('hz.tutup_teks') }}</p>
        <div class="baris">
            <a class="tombol" href="https://wa.me/6289626312680?text={{ rawurlencode(__('site.home_hero_cta_wa_text')) }}" target="_blank" rel="noopener">{{ __('hz.hero_aksi') }}</a>
            <a class="tautan" href="mailto:{{ config('profile.email') }}">{{ config('profile.email') }}</a>
        </div>
    </div>
    <p class="penutup__siap">{{ __('site.cta_availability') }}</p>
</section>
