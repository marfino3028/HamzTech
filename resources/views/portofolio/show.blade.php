@extends('layouts.app')

@section('judul', $item['title'].' | HamzTech')
@section('deskripsi', \Illuminate\Support\Str::limit($item['teks'], 155))
@section('gambar', asset('images/portfolio/'.rawurlencode($item['sampul'])))

@section('content')
@php
    use App\Support\Portofolio;
    $ponsel = Portofolio::tegak($item['sampul']);
    $gambar = array_values(array_unique([$item['sampul'], ...$item['images']]));
    $toko = in_array($item['alamat'], ['App Store', 'Google Play', 'Telegram'], true);
    $waSerupa = 'https://wa.me/6289626312680?text='.rawurlencode(__('site.portfolio_wa_text', ['project' => $item['title']]));
@endphp
<article class="rinci papan {{ $ponsel ? 'rinci--ponsel' : '' }}">
    <div class="rinci__judul">
        <a class="tautan" href="/portofolio">{{ __('hz.d_semua') }}</a>
        <h1>{{ $item['title'] }}</h1>
        <p>{{ $item['teks'] }}</p>
        <div class="baris">
            @if (! empty($item['url']))
            <a class="tombol" href="{{ $item['url'] }}" target="_blank" rel="noopener">{{ $toko ? __('hz.d_buka_app', ['toko' => $item['alamat']]) : __('hz.d_buka') }}</a>
            @endif
            <a class="{{ empty($item['url']) ? 'tombol' : 'tautan' }}" href="{{ $waSerupa }}" target="_blank" rel="noopener">{{ __('hz.d_serupa') }}</a>
        </div>
    </div>
    <dl class="rinci__fakta">
        <div><dt>{{ __('hz.d_bidang') }}</dt><dd><a href="/portofolio?bidang={{ $item['bidang'] }}">{{ __('hz.bidang_'.$item['bidang']) }}</a></dd></div>
        <div><dt>{{ __('hz.d_teknologi') }}</dt><dd>{{ implode(', ', $item['teknologi']) }}</dd></div>
        @if ($item['alamat'])<div><dt>{{ __('hz.d_alamat') }}</dt><dd>{{ $item['alamat'] }}</dd></div>@endif
    </dl>
    <div class="rinci__layar" data-galeri data-n="{{ count($gambar) }}">
        <h2 class="sr">{{ __('hz.d_layar', ['judul' => $item['title']]) }}</h2>
        @foreach ($gambar as $g)
        @php [$l, $t] = Portofolio::ukuran($g); @endphp
        <a href="{{ Portofolio::gambar($g, 1600) }}" data-lebar="{{ $l }}" data-tinggi="{{ $t }}">
            <img src="{{ Portofolio::gambar($g, 960) }}" @if ($s = Portofolio::srcset($g)) srcset="{{ $s }}" sizes="{{ $ponsel ? '(max-width: 760px) 50vw, 300px' : ($loop->first ? '(max-width: 760px) 100vw, 62vw' : '(max-width: 760px) 100vw, 50vw') }}" @endif
                 width="{{ $l }}" height="{{ $t }}" alt="{{ __('hz.d_gambar', ['n' => $loop->iteration, 'judul' => $item['title']]) }}" @if ($loop->first) fetchpriority="high" @else loading="lazy" @endif>
        </a>
        @endforeach
    </div>
</article>

<section class="lain papan" data-masuk>
    <h2>{{ $serupa->isNotEmpty() ? __('hz.d_lain') : __('hz.d_berikut') }}</h2>
    @foreach ($serupa->values() as $p)
        @include('bagian.petak', ['k' => 4])
    @endforeach
    <a class="lain__berikut" href="/portofolio/{{ $berikut['slug'] }}"><span>{{ __('hz.d_berikut') }}</span><strong>{{ $berikut['pendek'] }}</strong></a>
</section>

<dialog class="lampu" data-lampu aria-label="{{ __('hz.d_layar', ['judul' => $item['title']]) }}">
    <img src="data:," alt="">
    <div class="lampu__aksi">
        <button type="button" data-mundur>{{ __('hz.sebelum') }}</button>
        <button type="button" data-maju>{{ __('hz.lanjut') }}</button>
        <button type="button" data-tutup>{{ __('hz.tutup') }}</button>
    </div>
</dialog>

@include('bagian.penutup')
@endsection
