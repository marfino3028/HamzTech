<?php

namespace App\Console\Commands;

use App\Support\Portofolio;
use Illuminate\Console\Command;

/**
 * Membuat turunan webp kecil dari public/images/portfolio ke public/images/porto.
 * PNG aslinya 1-5 MB; tanpa ini beranda memuat puluhan MB. Bilah alamat peramban
 * pada tangkapan layar lama ikut dipotong. Jalankan setelah menambah gambar, lalu
 * commit hasilnya (deploy tidak menjalankan perintah ini).
 */
class PortoGambar extends Command
{
    protected $signature = 'porto:gambar {--semua : Buat ulang semuanya}';

    protected $description = 'Buat gambar webp kecil untuk portofolio';

    public function handle(): int
    {
        ini_set('memory_limit', '512M');
        $asal = public_path('images/portfolio');
        $tujuan = public_path('images/porto');
        @mkdir($tujuan, 0755, true);
        $daftar = $this->option('semua') ? [] : (json_decode(@file_get_contents("$tujuan/daftar.json") ?: '[]', true) ?: []);
        $pakai = [];

        foreach (config('portfolios') as $p) {
            foreach (array_unique([$p['image'], ...($p['images'] ?? [])]) as $berkas) {
                $pakai[$berkas] = true;
                $sumber = "$asal/$berkas";
                if (! is_file($sumber)) {
                    $this->warn("Tidak ada: $berkas");

                    continue;
                }
                $sidik = substr(md5_file($sumber), 0, 8);
                if (($daftar[$berkas][2] ?? null) === $sidik) {
                    continue;
                }
                $g = @imagecreatefromstring(file_get_contents($sumber));
                if (! $g) {
                    $this->warn("Tidak terbaca: $berkas");

                    continue;
                }
                imagepalettetotruecolor($g);
                $atas = $this->bilahPeramban($g);
                $l = imagesx($g) - ($atas ? 16 : 0);
                $t = imagesy($g) - $atas;
                foreach (Portofolio::LEBAR as $lebar) {
                    $w = min($lebar, $l);
                    $h = (int) round($w * $t / $l);
                    $k = imagecreatetruecolor($w, $h);
                    imagefill($k, 0, 0, imagecolorallocate($k, 255, 255, 255));
                    imagecopyresampled($k, $g, 0, 0, 0, $atas, $w, $h, $l, $t);
                    imagewebp($k, "$tujuan/".pathinfo($berkas, PATHINFO_FILENAME)."-$lebar.webp", $lebar > 1000 ? 78 : 80);
                }
                $daftar[$berkas] = [$l, $t, $sidik];
                $this->line("$berkas {$l}x{$t}".($atas ? " (bilah peramban {$atas}px dipotong)" : ''));
            }
        }

        // Buang turunan dari gambar yang sudah tidak dipakai.
        $daftar = array_intersect_key($daftar, $pakai);
        $sah = [];
        foreach (array_keys($daftar) as $berkas) {
            foreach (Portofolio::LEBAR as $lebar) {
                $sah[pathinfo($berkas, PATHINFO_FILENAME)."-$lebar.webp"] = true;
            }
        }
        foreach (glob("$tujuan/*.webp") as $f) {
            if (! isset($sah[basename($f)])) {
                unlink($f);
            }
        }
        ksort($daftar);
        file_put_contents("$tujuan/daftar.json", json_encode($daftar, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        $this->info(count($daftar).' gambar siap di public/images/porto');

        return self::SUCCESS;
    }

    /** Tinggi bilah alamat peramban gelap di tepi atas tangkapan layar, 0 bila tidak ada. */
    private function bilahPeramban(\GdImage $g): int
    {
        $l = imagesx($g);
        if ($l < 2000) {
            return 0;
        }
        // Dibaca di ruas antara alamat dan ikon, yang warnanya polos.
        $gelap = function (int $y) use ($g, $l): bool {
            $n = 0;
            for ($i = 1; $i <= 40; $i++) {
                $c = imagecolorat($g, (int) ($l * (0.46 + 0.18 * $i / 40)), $y);
                [$r, $h, $b] = [$c >> 16 & 255, $c >> 8 & 255, $c & 255];
                $n += max($r, $h, $b) - min($r, $h, $b) <= 10 && $r >= 34 && $r <= 64 ? 1 : 0;
            }

            return $n >= 37;
        };
        $akhir = -1;
        $baris = 0;
        for ($y = 0; $y < 130; $y++) {
            if ($gelap($y)) {
                $akhir = $y;
                $baris++;
            }
        }
        // Gelap sampai baris 130 berarti itu desain aplikasinya sendiri, bukan bilah peramban.
        if ($akhir > 0 && $akhir < 125 && $baris >= $akhir * 0.5) {
            return $akhir + 3;
        }

        return 0;
    }
}
