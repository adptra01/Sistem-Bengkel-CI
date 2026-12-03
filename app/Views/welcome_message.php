<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sistem Bengkel - Software operasional bengkel</title>
  <meta name="description" content="Catat work order, stok sparepart, invoice, dan pembayaran bengkel dalam satu sistem.">
  <meta name="theme-color" content="#0f172a">
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    :root{--ease:cubic-bezier(.2,.8,.2,1);--ease-enter:cubic-bezier(.22,1,.36,1)}
    html{scroll-behavior:smooth}
    body{background:#0b1220;color:#e5eefb;font-family:ui-sans-serif,system-ui,-apple-system,Segoe UI,Roboto,Helvetica,Arial,sans-serif}
    .wrap{width:min(1120px,calc(100% - 48px));margin-inline:auto}
    .btn{display:inline-flex;align-items:center;justify-content:center;gap:.5rem;padding:.9rem 1.25rem;border-radius:12px;font-weight:700;transition:transform 150ms var(--ease),background-color 150ms var(--ease),color 150ms var(--ease),border-color 150ms var(--ease);transform:translateY(0)}
    .btn:hover{transform:translateY(-1px)} .btn:active{transform:translateY(1px) scale(.985)}
    .btn-primary{background:#f59e0b;color:#111827} .btn-primary:hover{background:#fbbf24}
    .btn-ghost{border:1px solid rgba(255,255,255,.16);color:#e5eefb} .btn-ghost:hover{background:rgba(255,255,255,.06)}
    .card{background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);border-radius:20px;transition:transform 180ms var(--ease),border-color 180ms var(--ease),box-shadow 180ms var(--ease)}
    .card-link:hover{transform:translateY(-2px);border-color:rgba(245,158,11,.35);box-shadow:0 20px 40px rgba(0,0,0,.18)}
    .photo{overflow:hidden;border-radius:24px;background:#111827}
    .photo img{width:100%;height:100%;object-fit:cover;transition:transform 600ms var(--ease)}
    .photo:hover img{transform:scale(1.03)}
    .enter [data-e]{opacity:0;transform:translateY(20px);transition:opacity 700ms var(--ease-enter),transform 700ms var(--ease-enter)}
    .enter.ready [data-e]{opacity:1;transform:none}
    .enter .photo[data-e]{transform:scale(1.05)} .enter.ready .photo[data-e]{transform:scale(1)}
    @media (prefers-reduced-motion:reduce){html{scroll-behavior:auto}.btn,.card,.photo img,.enter [data-e]{transition:none!important;transform:none!important;opacity:1!important}}
    @media (max-width:640px){.wrap{width:min(1120px,calc(100% - 32px))}}
  </style>
</head>
<body class="enter">
  <header class="fixed top-0 inset-x-0 z-30 bg-[#0b1220]/75 backdrop-blur border-b border-white/10">
    <div class="wrap h-20 flex items-center justify-between">
      <a href="/" class="flex items-center gap-3">
        <span class="w-10 h-10 rounded-xl bg-amber-400 text-slate-950 font-black grid place-items-center">SB</span>
        <span class="font-bold text-lg tracking-tight">Sistem Bengkel</span>
      </a>
      <nav class="hidden md:flex items-center gap-7 text-sm text-slate-300">
        <a href="#fitur" class="hover:text-white transition-colors">Fitur</a>
        <a href="#alur" class="hover:text-white transition-colors">Alur</a>
        <a href="#kontak" class="hover:text-white transition-colors">Akses</a>
      </nav>
      <?php if (function_exists('auth') && auth()->loggedIn()): ?>
        <a href="/dashboard" class="btn btn-primary text-sm !py-2.5">Buka Dashboard</a>
      <?php else: ?>
        <a href="/login" class="btn btn-primary text-sm !py-2.5">Masuk</a>
      <?php endif; ?>
    </div>
  </header>

  <main>
    <!-- Hero: one screen -->
    <section class="min-h-[100svh] pt-28 pb-12 flex items-center relative overflow-hidden">
      <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_rgba(245,158,11,.14),_transparent_45%),radial-gradient(ellipse_at_80%_20%,_rgba(56,189,248,.10),_transparent_30%)]"></div>
      <div class="wrap relative grid lg:grid-cols-2 gap-12 items-center">
        <div>
          <p data-e style="transition-delay:0ms" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/5 border border-white/10 text-amber-300 text-sm mb-6">
            <span class="w-2 h-2 rounded-full bg-amber-400"></span> Untuk bengkel kecil dan menengah
          </p>
          <h1 data-e style="transition-delay:80ms" class="text-4xl sm:text-5xl lg:text-6xl font-black leading-[1.05] tracking-tight">
            Catat servis, stok, dan pembayaran dalam satu sistem.
          </h1>
          <p data-e style="transition-delay:160ms" class="mt-6 text-lg text-slate-300 max-w-xl leading-relaxed">
            Sistem Bengkel membantu kasir dan pemilik mengelola work order, sparepart, invoice, dan laporan harian tanpa pencatatan manual yang tercecer.
          </p>
          <div data-e style="transition-delay:240ms" class="mt-8 flex flex-wrap gap-3">
            <?php if (function_exists('auth') && auth()->loggedIn()): ?>
              <a href="/dashboard" class="btn btn-primary">Buka Dashboard</a>
            <?php else: ?>
              <a href="/login" class="btn btn-primary">Masuk ke Sistem</a>
            <?php endif; ?>
            <a href="#fitur" class="btn btn-ghost">Lihat Fitur</a>
          </div>
          <div data-e style="transition-delay:320ms" class="mt-10 grid grid-cols-3 gap-4 max-w-lg text-sm">
            <div><div class="text-2xl font-bold text-white">WO</div><div class="text-slate-400 mt-1">Dari estimasi sampai selesai</div></div>
            <div><div class="text-2xl font-bold text-white">Stok</div><div class="text-slate-400 mt-1">Ledger masuk dan keluar</div></div>
            <div><div class="text-2xl font-bold text-white">Invoice</div><div class="text-slate-400 mt-1">Bayar tunai atau debit</div></div>
          </div>
        </div>
        <div data-e style="transition-delay:180ms" class="photo aspect-[4/3] lg:aspect-[5/4] shadow-2xl">
          <img src="https://images.unsplash.com/photo-1619642751034-765dfdf7c58e?auto=format&fit=crop&w=1200&q=80" alt="Mekanik bekerja di bengkel mobil" width="1200" height="960" fetchpriority="high">
        </div>
      </div>
    </section>

    <!-- Fitur: one screen -->
    <section id="fitur" class="min-h-[100svh] py-20 flex items-center border-t border-white/10">
      <div class="wrap">
        <div class="max-w-2xl mb-10">
          <p class="text-amber-300 font-semibold mb-3">Fitur utama</p>
          <h2 class="text-3xl md:text-5xl font-bold tracking-tight">Semua operasional bengkel, tercatat rapi.</h2>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
          <?php
          $features = [
            ['title'=>'Pelanggan & Kendaraan', 'desc'=>'Simpan data pelanggan, plat nomor, dan riwayat kunjungan servis.'],
            ['title'=>'Work Order', 'desc'=>'Buat estimasi jasa dan sparepart, lalu pantau status pengerjaan.'],
            ['title'=>'Inventori Stok', 'desc'=>'Catat stok masuk, keluar, dan penyesuaian. Stok tidak boleh minus.'],
            ['title'=>'Invoice', 'desc'=>'Buat invoice dari work order yang selesai dan cetak PDF.'],
            ['title'=>'Pembayaran', 'desc'=>'Catat pembayaran cash atau debit, termasuk pembayaran sebagian.'],
            ['title'=>'Laporan Owner', 'desc'=>'Pantau penjualan, piutang, stok minimum, dan aktivitas pengguna.'],
          ];
          foreach ($features as $f): ?>
          <article class="card card-link p-6">
            <div class="w-11 h-11 rounded-xl bg-amber-400/15 text-amber-300 grid place-items-center font-bold mb-4">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg>
            </div>
            <h3 class="text-lg font-semibold"><?= esc($f['title']) ?></h3>
            <p class="mt-2 text-slate-400 leading-relaxed text-sm"><?= esc($f['desc']) ?></p>
          </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- Alur: one screen -->
    <section id="alur" class="min-h-[100svh] py-20 flex items-center border-t border-white/10 bg-white/[0.02]">
      <div class="wrap grid lg:grid-cols-2 gap-12 items-center">
        <div class="photo aspect-[4/3] shadow-2xl">
          <img src="https://images.unsplash.com/photo-1487754180451-c456f719a1fc?auto=format&fit=crop&w=1200&q=80" alt="Area kerja bengkel dengan peralatan servis" width="1200" height="900" loading="lazy">
        </div>
        <div>
          <p class="text-amber-300 font-semibold mb-3">Alur kerja</p>
          <h2 class="text-3xl md:text-5xl font-bold tracking-tight">Dari kendaraan datang sampai pembayaran lunas.</h2>
          <div class="mt-8 space-y-5">
            <?php foreach ([
              ['01','Terima kendaraan','Kasir mencari atau membuat data pelanggan dan kendaraan.'],
              ['02','Buat work order','Jasa dan sparepart dicatat. Stok belum berkurang di tahap estimasi.'],
              ['03','Finalisasi invoice','Saat pekerjaan selesai, invoice dibuat dan stok terpakai dicatat.'],
              ['04','Terima pembayaran','Pembayaran cash/debit dicatat, status invoice diperbarui otomatis.'],
            ] as $step): ?>
            <div class="flex gap-4">
              <div class="w-12 h-12 shrink-0 rounded-xl bg-amber-400/15 text-amber-300 font-bold grid place-items-center"><?= esc($step[0]) ?></div>
              <div>
                <h3 class="font-semibold"><?= esc($step[1]) ?></h3>
                <p class="text-slate-400 text-sm mt-1 leading-relaxed"><?= esc($step[2]) ?></p>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </section>

    <!-- Akses: one screen -->
    <section id="kontak" class="min-h-[100svh] py-20 flex items-center border-t border-white/10">
      <div class="wrap grid lg:grid-cols-2 gap-8 items-center">
        <div>
          <p class="text-amber-300 font-semibold mb-3">Akses sistem</p>
          <h2 class="text-3xl md:text-5xl font-bold tracking-tight">Siap dipakai oleh owner dan kasir.</h2>
          <p class="mt-5 text-slate-300 leading-relaxed max-w-xl">Owner melihat laporan dan mengelola pengguna. Kasir menangani work order, stok operasional, invoice, dan pembayaran. Mekanik tidak perlu login.</p>
          <div class="mt-8 flex flex-wrap gap-3">
            <?php if (function_exists('auth') && auth()->loggedIn()): ?>
              <a href="/dashboard" class="btn btn-primary">Buka Dashboard</a>
            <?php else: ?>
              <a href="/login" class="btn btn-primary">Masuk ke Sistem</a>
            <?php endif; ?>
          </div>
        </div>
        <div class="card p-8">
          <h3 class="font-semibold text-lg mb-4">Akun demo</h3>
          <div class="space-y-3 text-sm">
            <div class="flex justify-between gap-4 py-3 border-b border-white/10"><span class="text-slate-400">Owner</span><span class="font-mono text-slate-200">owner@testing.com / password</span></div>
            <div class="flex justify-between gap-4 py-3 border-b border-white/10"><span class="text-slate-400">Admin</span><span class="font-mono text-slate-200">admin@testing.com / password</span></div>
            <div class="flex justify-between gap-4 py-3"><span class="text-slate-400">Kasir</span><span class="font-mono text-slate-200">cashier@testing.com / password</span></div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <footer class="border-t border-white/10 py-8">
    <div class="wrap flex flex-col md:flex-row gap-3 justify-between text-sm text-slate-400">
      <div>© <?= date('Y') ?> Sistem Bengkel. Dibangun dengan CodeIgniter 4.</div>
      <div>Foto: Unsplash (stand-in).</div>
    </div>
  </footer>

  <script>
    // Hero entrance (once on load)
    window.addEventListener('load', () => {
      requestAnimationFrame(() => document.body.classList.add('ready'));
    }, { once: true });
  </script>
</body>
</html>
