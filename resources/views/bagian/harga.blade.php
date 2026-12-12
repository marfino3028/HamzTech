{{-- Tiga paket sebagai satu tabel besar. Desktop: judul baris di kolom pertama; HP: tiap paket satu blok. --}}
@php
    $ya = __('hz.ya'); $tidak = __('hz.tidak');
    $baris = ['cocok', 'desain', 'seo', 'fitur', 'bahasa', 'uiux', 'bonus'];
    $paket = [
        ['basic', 'Rp 499.999', [__('hz.harga_cocok_1'), __('hz.harga_desain_1'), __('hz.harga_seo_1'), $tidak, $tidak, $tidak, $tidak]],
        ['premium', 'Rp 1.499.999', [__('hz.harga_cocok_2'), __('hz.harga_desain_2'), __('hz.harga_seo_1'), $ya, $ya, $ya, $tidak]],
        ['luxury', 'Rp 3.999.999', [__('hz.harga_cocok_3'), __('hz.harga_desain_3'), __('hz.harga_seo_3'), $ya, __('hz.diminta'), $ya, __('hz.harga_bonus_3')]],
    ];
@endphp
<section class="harga papan" id="harga" data-masuk>
    <div class="harga__kepala">
        <h2>{{ __('hz.harga_judul') }}</h2>
        <p>{{ __('hz.harga_teks') }}</p>
    </div>
    <div class="harga__label" aria-hidden="true">
        @foreach ($baris as $b)<span>{{ __('hz.harga_'.$b) }}</span>@endforeach
    </div>
    @foreach ($paket as [$id, $rp, $nilai])
    @php $nama = __("site.home_price_{$id}_title"); @endphp
    <article class="harga__paket harga__paket--{{ $id }}">
        <h3>{{ $nama }} <span>{{ $rp }}</span></h3>
        <dl>
            @foreach ($baris as $i => $b)
            <div @class(['kosong' => $nilai[$i] === $tidak])><dt>{{ __('hz.harga_'.$b) }}</dt><dd>{{ $nilai[$i] }}</dd></div>
            @endforeach
        </dl>
        <a class="tombol {{ $id === 'premium' ? '' : 'tombol--biru' }}" href="https://wa.me/6289626312680?text={{ rawurlencode(__('hz.harga_wa', ['paket' => $nama, 'harga' => $rp])) }}" target="_blank" rel="noopener">{{ __('hz.harga_ambil', ['paket' => $nama]) }}</a>
    </article>
    @endforeach
    <p class="harga__khusus">{{ __('hz.harga_khusus') }} <a class="tautan" href="https://wa.me/6289626312680" target="_blank" rel="noopener">{{ __('hz.harga_khusus_a') }}</a></p>
</section>
