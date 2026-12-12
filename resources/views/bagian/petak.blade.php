{{-- Petak proyek. $p proyek, $k lebar petak (dari 12 kolom), $segera --}}
<a href="/portofolio/{{ $p['slug'] }}" class="petak" style="--k:{{ $k }}" data-k="{{ $k }}" data-petak data-bidang="{{ $p['bidang'] }}" data-jenis="{{ $p['type'] }}"
   data-cari="{{ mb_strtolower($p['title'].' '.implode(' ', $p['teknologi']).' '.$p['teks'].' '.$p['alamat']) }}">
    @include('bagian.layar', ['ukur' => '(max-width: 760px) 112px, '.($k >= 7 ? '58vw' : ($k >= 5 ? '41vw' : '33vw'))])
    <span class="petak__ket"><strong>{{ $p['title'] }}</strong><span>{{ implode(', ', $p['teknologi']) }}</span></span>
</a>
