<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="robots" content="noindex"><meta name="theme-color" content="#0B3D91">
<title>{{ __('hz.luring_judul') }} | HamzTech</title>
<style>
@font-face{font-family:"Albert Sans";src:url(/fonts/albert-sans.woff2) format("woff2");font-weight:400 800;font-display:swap}
*{box-sizing:border-box;margin:0}body{min-height:100svh;padding:8px;background:#E7EDF6;font:400 18px/1.5 "Albert Sans",system-ui,sans-serif;color:#fff;display:grid}
main{background:#0B3D91;border-radius:6px;padding:clamp(20px,4vw,48px);display:flex;flex-direction:column;justify-content:flex-end;gap:20px;align-items:flex-start}
img{margin-bottom:auto;background:#fff;border-radius:6px;padding:8px}h1{font-size:clamp(36px,8vw,96px);line-height:1;letter-spacing:-.035em;font-weight:650;max-width:14ch}p{max-width:40ch}
button{font:600 17px/1 "Albert Sans",system-ui,sans-serif;min-height:52px;padding:0 24px;border:0;border-radius:6px;background:#FF6A00;color:#071A3D;cursor:pointer}button:focus-visible{outline:3px solid #fff;outline-offset:3px}
</style>
</head>
<body><main>
<img src="/images/pwa/ikon-192.png" alt="HamzTech" width="72" height="72">
<h1>{{ __('hz.luring_judul') }}</h1><p>{{ __('hz.luring_teks') }}</p>
<button type="button" onclick="location.reload()">{{ __('hz.luring_ulang') }}</button>
</main></body></html>
