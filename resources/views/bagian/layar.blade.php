{{-- Layar proyek memenuhi petak. $p proyek, $ukur nilai sizes, $segera (opsional) tanpa lazy, $maks layar ponsel --}}
@php $daftar = \App\Support\Portofolio::layar($p, $maks ?? 3); @endphp
<span class="layar {{ \App\Support\Portofolio::tegak($daftar[0]) ? 'layar--ponsel' : '' }}" data-warna="{{ $p['bidang'] }}">
    @foreach ($daftar as $g)
    @php [$l, $t] = \App\Support\Portofolio::ukuran($g); @endphp
    <img src="{{ \App\Support\Portofolio::gambar($g, 960) }}" @if ($s = \App\Support\Portofolio::srcset($g)) srcset="{{ $s }}" sizes="{{ $t > $l ? '(max-width: 760px) 30vw, 240px' : ($ukur ?? '(max-width: 760px) 100vw, 40vw') }}" @endif
         width="{{ $l }}" height="{{ $t }}" alt="{{ $loop->first ? __('hz.d_layar', ['judul' => $p['title']]) : '' }}" @empty($segera) loading="lazy" @else fetchpriority="high" @endempty decoding="async">
    @endforeach
</span>
