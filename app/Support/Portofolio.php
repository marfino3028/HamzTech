<?php

namespace App\Support;

use Illuminate\Support\Collection;

/** Data portofolio siap tampil: config/portfolios.php + bidang + gambar kecil. */
class Portofolio
{
    /** Lebar turunan webp yang dibuat `php artisan porto:gambar`. */
    public const LEBAR = [480, 960, 1600];

    private static ?array $daftar = null;

    public static function semua(): Collection
    {
        return collect(config('portfolios'))->map(fn (array $p) => self::siapkan($p));
    }

    public static function satu(string $slug): ?array
    {
        $p = config('portfolios')[$slug] ?? null;

        return $p ? self::siapkan($p) : null;
    }

    private static function siapkan(array $p): array
    {
        $p['type'] = $p['type'] ?? 'web';
        $p['images'] = $p['images'] ?? [$p['image']];
        $sampul = config('bidang.sampul')[$p['slug']] ?? null;
        $p['sampul'] = in_array($sampul, $p['images'], true) ? $sampul : $p['image'];
        $p['bidang'] = self::bidang($p);
        $p['teknologi'] = array_values(array_filter(array_map('trim', explode('+', $p['tech'] ?? ''))));
        $p['teks'] = app()->getLocale() === 'id' ? $p['desc'] : ($p['desc_en'] ?? $p['desc']);
        // "HamzUmrah — Portal Jamaah" cukup "HamzUmrah" di petak sempit.
        $p['pendek'] = trim(preg_split('/\s+[—–|]\s+/u', $p['title'])[0]);
        $p['alamat'] = self::alamat($p['url'] ?? null);

        return $p;
    }

    public static function bidang(array $p): string
    {
        if (in_array($p['bidang'] ?? null, config('bidang.urutan'), true)) {
            return $p['bidang'];
        }
        foreach (config('bidang.slug') as $potongan => $bidang) {
            if (str_contains($p['slug'], $potongan)) {
                return $bidang;
            }
        }
        foreach (config('bidang.kata') as $bidang => $pola) {
            if (preg_match($pola, $p['title'].' '.$p['desc'])) {
                return $bidang;
            }
        }

        return 'platform';
    }

    /** Alamat singkat untuk keterangan gambar: invesnow.id, App Store, Google Play. */
    private static function alamat(?string $url): ?string
    {
        if (! $url) {
            return null;
        }
        $host = preg_replace('/^www\./', '', parse_url($url, PHP_URL_HOST) ?? '');

        return match ($host) {
            'apps.apple.com' => 'App Store',
            'play.google.com' => 'Google Play',
            't.me' => 'Telegram',
            default => $host,
        };
    }

    private static function daftar(): array
    {
        return self::$daftar ??= (json_decode(@file_get_contents(public_path('images/porto/daftar.json')) ?: '[]', true) ?: []);
    }

    /** [lebar, tinggi] gambar; membaca berkas asli bila turunannya belum dibuat. */
    public static function ukuran(string $berkas): array
    {
        if ($u = self::daftar()[$berkas] ?? null) {
            return [$u[0], $u[1]];
        }
        $i = @getimagesize(public_path('images/portfolio/'.$berkas));

        return $i ? [$i[0], $i[1]] : [2880, 1720];
    }

    /** Gambar yang dipakai petak: satu layar lebar, atau sampai tiga layar ponsel berjajar. */
    public static function layar(array $p, int $maks = 3): array
    {
        if (! self::tegak($p['sampul'])) {
            return [$p['sampul']];
        }

        return array_slice(array_values(array_unique([$p['sampul'], ...$p['images']])), 0, $maks);
    }

    public static function tegak(string $berkas): bool
    {
        [$l, $t] = self::ukuran($berkas);

        return $t > $l;
    }

    /** Alamat gambar pada lebar tertentu; kembali ke PNG asli bila webp belum ada. */
    public static function gambar(string $berkas, int $lebar = 960): string
    {
        $u = self::daftar()[$berkas] ?? null;
        if (! $u) {
            return asset('images/portfolio/'.rawurlencode($berkas));
        }
        $nama = pathinfo($berkas, PATHINFO_FILENAME);

        return asset('images/porto/'.rawurlencode($nama)."-{$lebar}.webp").'?v='.$u[2];
    }

    public static function srcset(string $berkas): string
    {
        if (! isset(self::daftar()[$berkas])) {
            return '';
        }

        return implode(', ', array_map(fn ($l) => self::gambar($berkas, $l)." {$l}w", self::LEBAR));
    }

    /**
     * Lebar petak (dari 12 kolom) supaya papan selalu penuh berapa pun jumlah proyek.
     * Padanannya di resources/js/app.js (susun).
     */
    public static function petak(int $n): array
    {
        $hasil = [];
        while ($n > 4) {
            array_push($hasil, 7, 5, 4, 4, 4);
            $n -= 5;
        }

        return array_merge($hasil, [[], [12], [7, 5], [4, 4, 4], [7, 5, 5, 7]][max(0, $n)]);
    }
}
