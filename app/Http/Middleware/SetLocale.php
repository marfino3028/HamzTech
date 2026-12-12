<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Urutan: pilihan pengunjung (session, atau ?lang= pada tautan), lalu bahasa
     * perambannya, lalu Inggris sebagai bawaan (permintaan pemilik).
     */
    public function handle(Request $request, Closure $next): Response
    {
        $ada = array_keys(config('site_locales'));
        if (in_array($request->query('lang'), $ada, true)) {
            session(['locale' => $request->query('lang')]);
        }
        $locale = session('locale');
        if (! in_array($locale, $ada, true)) {
            $locale = $this->dariPeramban($request, $ada) ?? 'en';
        }
        App::setLocale($locale);

        $response = $next($request);
        $response->headers->set('Vary', 'Accept-Language, Cookie', false);

        return $response;
    }

    private function dariPeramban(Request $request, array $ada): ?string
    {
        foreach ($request->getLanguages() as $bahasa) {
            $kode = strtolower(substr($bahasa, 0, 2));
            // "in" adalah kode lama bahasa Indonesia di sebagian perangkat Android.
            $kode = $kode === 'in' ? 'id' : $kode;
            if (in_array($kode, $ada, true)) {
                return $kode;
            }
        }

        return null;
    }
}
