<?php

namespace App\Http\Controllers;

use App\Support\Portofolio;

/** Data proyek ada di config/portfolios.php; tidak ada penyuntingan lewat web. */
class PortofolioController extends Controller
{
    public function index()
    {
        return view('portofolio.index', ['proyek' => Portofolio::semua()]);
    }

    public function show(string $slug)
    {
        $item = Portofolio::satu($slug);
        abort_unless($item, 404);

        $semua = Portofolio::semua();
        $urut = $semua->keys();
        $i = $urut->search($slug);
        $berikut = $semua[$urut[($i + 1) % $urut->count()]];
        $serupa = $semua->where('bidang', $item['bidang'])->except([$slug, $berikut['slug']])->take(3);

        return view('portofolio.show', compact('item', 'serupa', 'berikut'));
    }
}
