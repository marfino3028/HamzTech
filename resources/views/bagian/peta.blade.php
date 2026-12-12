{{-- Daftar kantor + satu peta yang berganti. $kantor daftar kantor --}}
<div class="peta papan" data-peta>
    <div class="peta__daftar">
        @foreach ($kantor as $o)
        <div class="peta__satu {{ $loop->first ? 'terpilih' : '' }}">
            <h3>{{ $o['name'] }}</h3>
            <p>{{ $o['address'] }}</p>
            <div class="baris">
                @if (count($kantor) > 1)<button type="button" class="tautan" data-src="https://maps.google.com/maps?q={{ $o['lat'] }},{{ $o['lng'] }}&z=15&output=embed" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ __('hz.peta_muat', ['nama' => str_replace('HamzTech ', '', $o['name'])]) }}</button>@endif
                <a class="tautan" href="{{ $o['maps'] }}" target="_blank" rel="noopener">{{ __('site.contact_offices_open_maps') }}</a>
            </div>
        </div>
        @endforeach
    </div>
    <iframe src="https://maps.google.com/maps?q={{ $kantor[0]['lat'] }},{{ $kantor[0]['lng'] }}&z=15&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="{{ $kantor[0]['name'] }}"></iframe>
</div>
