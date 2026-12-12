const $ = (s, a = document) => a.querySelector(s);
const $$ = (s, a = document) => [...a.querySelectorAll(s)];
const simpan = {
  baca: (k) => { try { return localStorage.getItem(k); } catch { return null; } },
  tulis: (k, v) => { try { localStorage.setItem(k, v); } catch { /* mode privat */ } },
};

/* ---------- Menu HP dan pemilih bahasa ---------- */
const tombolMenu = $('[data-menu]');
const menu = $('#menu');
function aturMenu(buka) {
  menu.hidden = !buka;
  tombolMenu.setAttribute('aria-expanded', buka);
  document.body.style.overflow = buka ? 'hidden' : '';
}
tombolMenu?.addEventListener('click', () => aturMenu(menu.hidden));
menu?.addEventListener('click', (e) => { if (e.target.closest('a')) aturMenu(false); });
matchMedia('(min-width: 1101px)').addEventListener('change', (e) => { if (e.matches && menu) aturMenu(false); });
document.addEventListener('keydown', (e) => {
  if (e.key !== 'Escape') return;
  if (menu && !menu.hidden) { aturMenu(false); tombolMenu.focus(); }
  $$('details[data-tutup-luar][open]').forEach((d) => { d.open = false; $('summary', d).focus(); });
});
document.addEventListener('click', (e) => {
  $$('details[data-tutup-luar][open]').forEach((d) => { if (!d.contains(e.target)) d.open = false; });
});

/* ---------- Bagian masuk saat digulir ---------- */
if (!matchMedia('(prefers-reduced-motion: reduce)').matches && 'IntersectionObserver' in window) {
  const amati = new IntersectionObserver((baris) => baris.forEach((b) => {
    if (!b.isIntersecting) return;
    amati.unobserve(b.target);
    b.target.classList.remove('tunggu');
    b.target.addEventListener('transitionend', () => b.target.classList.remove('masuk'), { once: true });
  }), { rootMargin: '0px 0px -6% 0px' });
  $$('[data-masuk]').forEach((bagian) => {
    const anak = bagian.matches('.kasus, .kantor') ? $$(':scope > .papan > *', bagian)
      : bagian.matches('.alur') ? [$('h2', bagian), ...$$('li', bagian)]
        : bagian.matches('.dapat') ? [$('h2', bagian), ...$$('dl > div', bagian)]
          : [...bagian.children];
    anak.forEach((el, i) => {
      if (el.getBoundingClientRect().top < innerHeight) return;
      el.style.setProperty('--tunda', Math.min(i % 7, 6));
      el.classList.add('masuk', 'tunggu');
      amati.observe(el);
    });
  });
  // Jaga-jaga: isi tidak boleh tertinggal tersembunyi.
  addEventListener('beforeprint', () => $$('.tunggu').forEach((el) => el.classList.remove('tunggu')));
}

/* ---------- Beranda: pilih bidang, tiga layar pembuka berganti ---------- */
const pilih = $('[data-pilih]');
if (pilih) {
  const data = JSON.parse($('[data-pilihan]').textContent);
  const slot = $$('[data-slot]');
  const awal = slot.map((s) => ({ href: s.getAttribute('href'), html: s.innerHTML }));
  const hasil = $('[data-hasil]', pilih);
  const tombol = $$('[data-b]', pilih);
  const ganti = (s, href, html) => {
    s.href = href;
    s.innerHTML = html;
  };
  tombol.forEach((t) => {
    t.setAttribute('role', 'button');
    t.setAttribute('aria-pressed', 'false');
    t.addEventListener('keydown', (e) => { if (e.key === ' ') { e.preventDefault(); t.click(); } });
    t.addEventListener('click', (e) => {
      if (e.metaKey || e.ctrlKey || e.shiftKey) return;
      e.preventDefault();
      const lepas = t.getAttribute('aria-pressed') === 'true';
      tombol.forEach((x) => x.setAttribute('aria-pressed', String(!lepas && x === t)));
      hasil.hidden = lepas;
      if (lepas) { slot.forEach((s, i) => ganti(s, awal[i].href, awal[i].html)); return; }
      const d = data[t.dataset.b];
      $('span', hasil).textContent = d.hasil;
      $('a', hasil).href = `/portofolio?bidang=${t.dataset.b}`;
      slot.forEach((s, i) => {
        const p = d.proyek[i];
        if (!p) return;
        const ket = document.createElement('span');
        ket.className = 'petak__ket';
        ket.append(Object.assign(document.createElement('strong'), { textContent: p.judul }), Object.assign(document.createElement('span'), { textContent: p.ket }));
        ganti(s, `/portofolio/${p.slug}`, p.html);
        s.append(ket);
      });
      if (innerWidth <= 760) $('.pembuka__layar--1').scrollIntoView({ block: 'start' });
    });
  });
}

/* ---------- Studi kasus ---------- */
$$('[data-dek]').forEach((dek) => {
  dek.addEventListener('click', (e) => {
    const t = e.target.closest('h3 button');
    if (!t) return;
    const ini = t.closest('.kasus__satu');
    const hp = innerWidth <= 760;
    const tutup = hp && ini.classList.contains('terbuka');
    $$('.kasus__satu', dek).forEach((k) => {
      const buka = k === ini && !tutup;
      k.classList.toggle('terbuka', buka);
      $('h3 button', k).setAttribute('aria-expanded', buka);
    });
    if (!hp) $('.kasus__teks .tautan', ini).focus({ preventScroll: true });
    else if (!tutup && ini.getBoundingClientRect().top < 64) ini.scrollIntoView({ block: 'start' });
  });
});

/* ---------- Indeks proyek: layar kecil mengikuti nama ---------- */
const indeks = $('[data-indeks]');
if (indeks) {
  const gambar = $('.indeks__layar img', indeks);
  const nama = $('.indeks__layar strong', indeks);
  const teks = $('.indeks__layar span', indeks);
  const tampil = (e) => {
    const a = e.target.closest('a[data-layar]');
    if (!a) return;
    gambar.src = a.dataset.layar;
    gambar.classList.toggle('tegak', 'tegak' in a.dataset);
    nama.textContent = a.textContent;
    teks.textContent = a.dataset.teks;
  };
  indeks.addEventListener('mouseover', tampil);
  indeks.addEventListener('focusin', tampil);
}

/* ---------- Halaman portofolio: saring, cari, dan susun petak ---------- */
const porto = $('[data-porto]');
if (porto) {
  const form = $('[data-saring]', porto);
  const petak = $$('[data-petak]', porto);
  const hasil = $('[data-hasil]', porto);
  const lagi = $('[data-lagi]', porto);
  const kosong = $('[data-kosong]', porto);
  const hp = matchMedia('(max-width: 760px)');
  const AWAL_HP = 16;
  let semuaHp = false;

  // Padanan Portofolio::petak() di PHP.
  const susun = (n) => {
    const o = [];
    while (n > 4) { o.push(7, 5, 4, 4, 4); n -= 5; }
    return o.concat([[], [12], [7, 5], [4, 4, 4], [7, 5, 5, 7]][n]);
  };

  const terap = (tulis = true, gerak = true) => {
    const q = form.cari.value.trim().toLowerCase();
    const kata = q.split(/\s+/).filter(Boolean);
    const bidang = form.bidang.value;
    const jenis = form.jenis.value;
    const lolos = petak.filter((p) => (!bidang || p.dataset.bidang === bidang) && (!jenis || p.dataset.jenis === jenis) && kata.every((k) => p.dataset.cari.includes(k)));
    const lebar = susun(lolos.length);
    const batas = hp.matches && !semuaHp ? AWAL_HP : Infinity;
    petak.forEach((p) => {
      const i = lolos.indexOf(p);
      const tampak = i > -1 && i < batas;
      if (gerak && tampak && p.hidden) { p.classList.remove('muncul'); void p.offsetWidth; p.classList.add('muncul'); }
      p.hidden = !tampak;
      if (i > -1) { p.style.setProperty('--k', lebar[i]); p.dataset.k = lebar[i]; }
    });
    const sisa = lolos.length - batas;
    lagi.hidden = sisa <= 0;
    if (sisa > 0) { const t = $('button', lagi); t.textContent = t.dataset.teks.replace('{n}', sisa); }
    kosong.hidden = lolos.length > 0;
    hasil.textContent = hasil.dataset.teks.replace('{n}', lolos.length);
    if (tulis) {
      const u = new URLSearchParams();
      if (bidang) u.set('bidang', bidang);
      if (jenis) u.set('jenis', jenis);
      if (q) u.set('cari', q);
      history.replaceState(null, '', location.pathname + (u.size ? `?${u}` : ''));
    }
  };

  const u = new URLSearchParams(location.search);
  if ($(`input[name=bidang][value="${CSS.escape(u.get('bidang') || '')}"]`, form)) form.bidang.value = u.get('bidang') || '';
  if (['web', 'mobile'].includes(u.get('jenis'))) form.jenis.value = u.get('jenis');
  form.cari.value = u.get('cari') || '';
  form.addEventListener('input', () => { semuaHp = false; terap(); });
  $('button', lagi).addEventListener('click', () => {
    semuaHp = true; terap(false);
    petak.filter((p) => !p.hidden)[AWAL_HP]?.focus({ preventScroll: true });
  });
  $('[data-reset]', porto).addEventListener('click', () => { form.reset(); terap(); form.cari.focus(); });
  hp.addEventListener('change', () => terap(false, false));
  terap(false, false);
}

/* ---------- Rincian proyek: layar penuh ---------- */
const galeri = $('[data-galeri]');
const lampu = $('[data-lampu]');
if (galeri && lampu?.showModal) {
  const daftar = $$('a', galeri);
  let kini = 0;
  const pasang = (i) => {
    kini = (i + daftar.length) % daftar.length;
    Object.assign($('img', lampu), { src: daftar[kini].href, alt: $('img', daftar[kini]).alt });
  };
  daftar.forEach((a, i) => a.addEventListener('click', (e) => {
    if (e.metaKey || e.ctrlKey || e.shiftKey) return;
    e.preventDefault(); pasang(i); lampu.showModal();
  }));
  $$('[data-mundur], [data-maju]', lampu).forEach((t) => { t.hidden = daftar.length < 2; });
  lampu.addEventListener('click', (e) => {
    if (e.target.closest('[data-mundur]')) pasang(kini - 1);
    else if (e.target.closest('[data-maju]')) pasang(kini + 1);
    else if (e.target === lampu || e.target.closest('[data-tutup]')) lampu.close();
  });
  lampu.addEventListener('keydown', (e) => {
    if (e.key === 'ArrowLeft') pasang(kini - 1);
    if (e.key === 'ArrowRight') pasang(kini + 1);
  });
  lampu.addEventListener('close', () => daftar[kini].focus());
}

/* ---------- Kontak: formulir membuka WhatsApp ---------- */
const form = $('#whatsappForm');
form?.addEventListener('submit', (e) => {
  e.preventDefault();
  const isian = [form.elements.name, form.elements.message];
  let galat = null;
  isian.forEach((k) => {
    const kosong = !k.value.trim();
    $(`#${k.id}-galat`).hidden = !kosong;
    k.setAttribute('aria-invalid', kosong);
    if (kosong) galat ??= k;
  });
  if (galat) { galat.focus(); return; }
  const teks = form.dataset.templat.replace(':nama', () => isian[0].value.trim()).replace(':pesan', () => isian[1].value.trim());
  const url = `https://wa.me/6289626312680?text=${encodeURIComponent(teks)}`;
  const kabar = $('[data-terkirim]', form);
  $('a', kabar).href = url;
  kabar.hidden = false;
  window.open(url, '_blank', 'noopener');
});
form?.addEventListener('input', (e) => {
  if (!e.target.value.trim()) return;
  e.target.setAttribute('aria-invalid', 'false');
  const g = $(`#${e.target.id}-galat`);
  if (g) g.hidden = true;
});

/* ---------- Peta kantor ---------- */
$$('[data-peta]').forEach((peta) => peta.addEventListener('click', (e) => {
  const t = e.target.closest('[data-src]');
  if (!t) return;
  const satu = t.closest('.peta__satu');
  Object.assign($('iframe', peta), { src: t.dataset.src, title: $('h3', satu).textContent });
  $$('.peta__satu', peta).forEach((x) => {
    x.classList.toggle('terpilih', x === satu);
    $('[data-src]', x)?.setAttribute('aria-pressed', x === satu);
  });
  if (innerWidth <= 760) $('iframe', peta).scrollIntoView({ block: 'center' });
}));

/* ---------- Kartu mengambang: pasang aplikasi, lalu promo. Tidak pernah dua sekaligus. ---------- */
const kartuPasang = $('[data-pasang]');
const kartuPromo = $('[data-promo]');
const HARI = 864e5;
const terpasang = matchMedia('(display-mode: standalone)').matches || navigator.standalone === true;

function tampilkan(kartu, saatTutup) {
  kartu.hidden = false;
  document.body.classList.add('ada-kartu');
  document.body.style.setProperty('--kartu', `${kartu.offsetHeight}px`);
  const tutup = () => {
    kartu.hidden = true;
    document.body.classList.remove('ada-kartu');
    removeEventListener('keydown', kunci);
    saatTutup?.();
  };
  const kunci = (e) => { if (e.key === 'Escape') tutup(); };
  addEventListener('keydown', kunci);
  $('[data-tutup]', kartu).onclick = tutup;
  return tutup;
}

if (kartuPasang && !terpasang) {
  const ios = /iphone|ipad|ipod/i.test(navigator.userAgent) || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
  const ditunda = () => Date.now() < Number(simpan.baca('pasang_tunda') || 0);
  let siap = false;
  let sudah = false;
  const coba = () => {
    if (sudah || !siap || ditunda() || simpan.baca('pasang_selesai') || !(window.__pasang || ios) || !kartuPromo.hidden) return;
    // Jangan menyela orang yang sedang mengisi formulir atau membuka layar penuh.
    if (document.activeElement?.matches('input, textarea') || $('dialog[open]') || (menu && !menu.hidden)) { setTimeout(coba, 4000); return; }
    sudah = true;
    const aksi = $('[data-aksi]', kartuPasang);
    const tunda = () => simpan.tulis('pasang_tunda', String(Date.now() + 14 * HARI));
    if (!window.__pasang) aksi.textContent = aksi.dataset.cara;
    const tutup = tampilkan(kartuPasang, tunda);
    aksi.onclick = async () => {
      if (!window.__pasang) {
        $('[data-teks]', kartuPasang).hidden = true;
        $('[data-ios]', kartuPasang).hidden = false;
        aksi.hidden = true;
        return;
      }
      const p = window.__pasang;
      window.__pasang = null;
      p.prompt();
      await p.userChoice?.catch(() => {});
      tutup();
    };
  };
  const mulai = () => { siap = true; coba(); };
  setTimeout(mulai, 8000);
  addEventListener('scroll', function gulir() { if (scrollY > 500) { removeEventListener('scroll', gulir); mulai(); } }, { passive: true });
  addEventListener('pasang-siap', coba);
  addEventListener('appinstalled', () => {
    simpan.tulis('pasang_selesai', 'ya');
    if (!kartuPasang.hidden) $('[data-tutup]', kartuPasang).click();
  });
}

// Promo muncul sekali per pengunjung, belakangan, dan tidak menimpa kartu pasang.
if (kartuPromo && !terpasang && !simpan.baca('promo_shown')) {
  const coba = () => {
    if (!kartuPasang.hidden || document.activeElement?.matches('input, textarea') || $('dialog[open]') || !menu.hidden) { setTimeout(coba, 15000); return; }
    simpan.tulis('promo_shown', 'yes');
    tampilkan(kartuPromo);
  };
  setTimeout(coba, 40000);
}

/* ---------- Service worker ---------- */
if ('serviceWorker' in navigator) {
  addEventListener('load', () => navigator.serviceWorker.register('/sw.js').catch(() => {}));
}
