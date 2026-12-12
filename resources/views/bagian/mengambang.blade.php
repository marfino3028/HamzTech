{{-- Kanan bawah: WhatsApp dan Promo & Afiliasi. Kiri bawah (HP: di bawah tombol): kartu pasang PWA. --}}
<div class="apung" data-apung>
    <a href="https://wa.me/6289626312680" target="_blank" rel="noopener" class="apung__wa" aria-label="WhatsApp HamzTech">
        <svg viewBox="0 0 32 32" width="26" height="26" fill="currentColor" aria-hidden="true"><path d="M16.04 3C8.9 3 3.1 8.8 3.1 15.94c0 2.28.6 4.5 1.73 6.46L3 29l6.77-1.78a12.9 12.9 0 0 0 6.27 1.6h.01c7.13 0 12.93-5.8 12.93-12.93C28.98 8.8 23.18 3 16.04 3Zm0 23.63h-.01a10.7 10.7 0 0 1-5.46-1.5l-.39-.23-4.02 1.05 1.07-3.92-.25-.4a10.7 10.7 0 0 1-1.64-5.7c0-5.92 4.82-10.73 10.74-10.73 5.92 0 10.73 4.81 10.73 10.73 0 5.92-4.82 10.7-10.77 10.7Zm5.89-8.03c-.32-.16-1.91-.94-2.2-1.05-.3-.11-.51-.16-.73.16-.21.32-.84 1.05-1.03 1.27-.19.21-.38.24-.7.08-.32-.16-1.36-.5-2.59-1.6-.96-.85-1.6-1.9-1.79-2.22-.19-.32-.02-.5.14-.66.15-.14.32-.38.48-.56.16-.19.21-.32.32-.54.1-.21.05-.4-.03-.56-.08-.16-.73-1.75-.99-2.4-.26-.63-.53-.54-.73-.55h-.62c-.21 0-.56.08-.86.4-.3.32-1.13 1.1-1.13 2.69 0 1.58 1.16 3.12 1.32 3.33.16.21 2.28 3.48 5.52 4.88.77.33 1.37.53 1.84.68.77.25 1.48.21 2.03.13.62-.09 1.91-.78 2.18-1.53.27-.75.27-1.4.19-1.53-.08-.13-.29-.21-.61-.37Z"/></svg>
    </a>
    <a href="https://affiliate.hamztech.my.id" class="apung__promo">{{ __('site.nav_affiliate') }}</a>
</div>

<div class="kartu-apung kartu-promo" data-promo role="dialog" aria-labelledby="promo-judul" hidden>
    <h2 id="promo-judul">{{ __('site.promo_popup_heading') }}</h2>
    <p>{{ __('site.promo_popup_body') }}</p>
    <div class="kartu-apung__aksi">
        <a class="tombol" href="https://affiliate.hamztech.my.id">{{ __('site.promo_popup_cta') }}</a>
        <button type="button" class="tautan" data-tutup>{{ __('hz.tutup') }}</button>
    </div>
</div>

<div class="kartu-apung kartu-pasang" data-pasang role="dialog" aria-labelledby="pasang-judul" hidden>
    <img src="/images/pwa/ikon-192.png" alt="" width="56" height="56" loading="lazy">
    <div>
        <h2 id="pasang-judul">{{ __('hz.pasang_judul') }}</h2>
        <p data-teks>{{ __('hz.pasang_teks') }}</p>
        <p data-ios hidden>{{ __('hz.pasang_ios') }}</p>
    </div>
    <div class="kartu-apung__aksi">
        <button type="button" class="tombol" data-aksi data-cara="{{ __('hz.pasang_cara') }}">{{ __('hz.pasang_aksi') }}</button>
        <button type="button" class="tautan" data-tutup>{{ __('hz.pasang_nanti') }}</button>
    </div>
</div>
