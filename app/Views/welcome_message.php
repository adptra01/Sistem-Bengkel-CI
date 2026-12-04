<!doctype html>
<html lang="id" class="h-full scroll-smooth">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sistem Bengkel — Operasional bengkel dalam satu alur</title>
  <meta name="description" content="Catat work order, stok sparepart, invoice, dan pembayaran bengkel dalam satu sistem yang rapi.">
  <meta name="theme-color" content="#2563eb">
  <script>
    (function () {
      try {
        var stored = localStorage.getItem('bengkel-theme');
        var dark = stored ? stored === 'dark' : window.matchMedia('(prefers-color-scheme: dark)').matches;
        if (dark) document.documentElement.classList.add('dark');
      } catch (e) { /* private mode */ }
    })();
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/css/app.css">
  <style>
    .landing-reveal { opacity: 0; transform: translateY(18px); animation: landing-in .8s cubic-bezier(.22,1,.36,1) forwards; }
    @keyframes landing-in { to { opacity: 1; transform: none; } }
    .landing-photo { transition: transform .7s cubic-bezier(.22,1,.36,1); }
    .landing-photo:hover { transform: scale(1.025); }
    @media (prefers-reduced-motion: reduce) {
      html { scroll-behavior: auto; }
      .landing-reveal { opacity: 1; transform: none; animation: none; }
      .landing-photo { transition: none; }
    }
  </style>
</head>
<body class="min-h-full bg-background text-foreground antialiased">
  <?php $loggedIn = function_exists('auth') && auth()->loggedIn(); ?>

  <header class="sticky top-0 z-40 border-b border-border bg-background/80 backdrop-blur-xl">
    <div class="mx-auto flex h-16 w-full max-w-6xl items-center justify-between px-5 sm:px-8">
      <a href="/" class="flex items-center gap-3">
        <span class="grid size-9 place-items-center rounded-lg bg-primary text-xs font-black text-primary-foreground shadow-sm">SB</span>
        <span class="text-base font-bold tracking-tight">Sistem Bengkel</span>
      </a>

      <nav class="hidden items-center gap-7 text-sm font-medium text-muted-foreground md:flex">
        <a href="#fitur" class="transition-colors hover:text-foreground">Fitur</a>
        <a href="#alur" class="transition-colors hover:text-foreground">Alur kerja</a>
        <a href="#akses" class="transition-colors hover:text-foreground">Akses</a>
      </nav>

      <div class="flex items-center gap-2">
        <button type="button" onclick="toggleTheme()"
                class="rounded-md border border-border bg-card p-2 text-muted-foreground transition-colors hover:bg-accent hover:text-foreground"
                aria-label="Ganti tema">
          <span class="dark:hidden"><?= ui('icon', ['name' => 'moon', 'class' => 'size-4']) ?></span>
          <span class="hidden dark:block"><?= ui('icon', ['name' => 'sun', 'class' => 'size-4']) ?></span>
        </button>
        <?php if ($loggedIn): ?>
          <a href="/dashboard" class="btn btn-primary btn-sm">Buka Dashboard</a>
        <?php else: ?>
          <a href="/login" class="btn btn-primary btn-sm">Masuk</a>
        <?php endif; ?>
      </div>
    </div>
  </header>

  <main>
    <!-- Hero -->
    <section class="relative overflow-hidden border-b border-border">
      <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_top_left,_color-mix(in_oklab,var(--primary)_12%,transparent),_transparent_55%)]"></div>
      <div class="relative mx-auto grid w-full max-w-6xl gap-12 px-5 py-16 sm:px-8 lg:grid-cols-[1.05fr_0.95fr] lg:items-center lg:py-24">
        <div>
          <span class="landing-reveal inline-flex items-center gap-2 rounded-full border border-border bg-card px-3 py-1.5 text-xs font-medium text-muted-foreground shadow-sm">
            <span class="size-1.5 rounded-full bg-primary"></span>
            Untuk bengkel kecil dan menengah
          </span>
          <h1 class="landing-reveal mt-6 max-w-2xl text-4xl font-black leading-[1.05] tracking-tight sm:text-5xl lg:text-6xl" style="animation-delay:.06s">
            Operasional bengkel, rapi dari WO sampai lunas.
          </h1>
          <p class="landing-reveal mt-6 max-w-xl text-base leading-relaxed text-muted-foreground sm:text-lg" style="animation-delay:.12s">
            Sistem Bengkel menyatukan work order, stok sparepart, invoice, dan pembayaran dalam satu alur kerja yang mudah dipakai kasir dan owner.
          </p>
          <div class="landing-reveal mt-8 flex flex-wrap items-center gap-3" style="animation-delay:.18s">
            <?php if ($loggedIn): ?>
              <a href="/dashboard" class="btn btn-primary h-11 px-5">Buka Dashboard <?= ui('icon', ['name' => 'arrow-right']) ?></a>
            <?php else: ?>
              <a href="/login" class="btn btn-primary h-11 px-5">Masuk ke Sistem <?= ui('icon', ['name' => 'arrow-right']) ?></a>
            <?php endif; ?>
            <a href="#fitur" class="btn btn-outline h-11 px-5">Lihat Fitur</a>
          </div>

          <dl class="landing-reveal mt-10 grid max-w-lg grid-cols-3 gap-4 border-t border-border pt-6" style="animation-delay:.24s">
            <div>
              <dt class="text-xs font-medium text-muted-foreground">Alur kerja</dt>
              <dd class="mt-1 text-lg font-bold">1 sistem</dd>
            </div>
            <div>
              <dt class="text-xs font-medium text-muted-foreground">Stok</dt>
              <dd class="mt-1 text-lg font-bold">Terverifikasi</dd>
            </div>
            <div>
              <dt class="text-xs font-medium text-muted-foreground">Invoice</dt>
              <dd class="mt-1 text-lg font-bold">Siap cetak</dd>
            </div>
          </dl>
        </div>

        <div class="landing-reveal relative" style="animation-delay:.14s">
          <div class="overflow-hidden rounded-2xl border border-border bg-card shadow-2xl">
            <img src="https://images.unsplash.com/photo-1619642751034-765dfdf7c58e?auto=format&fit=crop&w=1200&q=80"
                 alt="Mekanik bekerja di bengkel mobil"
                 class="landing-photo aspect-[4/3] w-full object-cover" width="1200" height="900" fetchpriority="high">
          </div>

          <div class="absolute -bottom-5 -left-4 hidden w-64 rounded-xl border border-border bg-card p-4 shadow-xl sm:block">
            <div class="flex items-center gap-2 text-xs font-medium text-muted-foreground">
              <span class="grid size-7 place-items-center rounded-md bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">
                <?= ui('icon', ['name' => 'check', 'class' => 'size-4']) ?>
              </span>
              WO selesai
            </div>
            <p class="mt-3 text-sm font-semibold text-foreground">Invoice otomatis dibuat</p>
            <p class="mt-1 text-xs leading-relaxed text-muted-foreground">Stok sparepart langsung tercatat keluar.</p>
          </div>

          <div class="absolute -right-3 -top-4 hidden rounded-xl border border-border bg-card px-4 py-3 shadow-xl sm:block">
            <p class="text-[10px] font-semibold uppercase tracking-wider text-muted-foreground">Hari ini</p>
            <p class="mt-1 text-lg font-bold tabular-nums">Rp 2.170.000</p>
            <p class="text-xs text-emerald-600 dark:text-emerald-400">+12% dari kemarin</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Features -->
    <section id="fitur" class="border-b border-border py-16 sm:py-24">
      <div class="mx-auto w-full max-w-6xl px-5 sm:px-8">
        <div class="max-w-2xl">
          <p class="text-sm font-semibold text-primary">Fitur utama</p>
          <h2 class="mt-2 text-3xl font-bold tracking-tight sm:text-4xl">Semua yang dibutuhkan bengkel, tanpa aplikasi tambahan.</h2>
          <p class="mt-3 text-base leading-relaxed text-muted-foreground">Dirancang untuk alur kerja nyata: cepat dicatat, mudah dicari, dan aman untuk histori.</p>
        </div>

        <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
          <?php
            $features = [
                ['icon' => 'work-order', 'title' => 'Work Order', 'desc' => 'Buat estimasi jasa dan sparepart, lalu pantau status pengerjaan sampai selesai.'],
                ['icon' => 'inventory', 'title' => 'Stok Sparepart', 'desc' => 'Ledger stok masuk, keluar, dan penyesuaian. Stok tidak pernah minus.'],
                ['icon' => 'invoice', 'title' => 'Invoice Otomatis', 'desc' => 'Invoice dibuat saat WO diselesaikan, lengkap dengan snapshot harga.'],
                ['icon' => 'customers', 'title' => 'Pelanggan & Kendaraan', 'desc' => 'Riwayat servis per pelanggan dan plat nomor, termasuk pelanggan walk-in.'],
                ['icon' => 'reports', 'title' => 'Laporan Owner', 'desc' => 'Pantau omzet, piutang, stok kritis, dan aktivitas pengguna dalam satu tempat.'],
                ['icon' => 'shield', 'title' => 'Akses Berbasis Role', 'desc' => 'Owner mengelola user dan laporan. Kasir fokus pada operasional harian.'],
            ];
          ?>
          <?php foreach ($features as $feature): ?>
            <article class="rounded-xl border border-border bg-card p-5 shadow-sm transition-colors hover:bg-accent/40">
              <div class="grid size-10 place-items-center rounded-lg bg-primary/10 text-primary">
                <?= ui('icon', ['name' => $feature['icon'], 'class' => 'size-5']) ?>
              </div>
              <h3 class="mt-4 text-base font-semibold"><?= esc($feature['title']) ?></h3>
              <p class="mt-2 text-sm leading-relaxed text-muted-foreground"><?= esc($feature['desc']) ?></p>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- Workflow -->
    <section id="alur" class="border-b border-border py-16 sm:py-24">
      <div class="mx-auto grid w-full max-w-6xl gap-12 px-5 sm:px-8 lg:grid-cols-2 lg:items-center">
        <div class="order-2 overflow-hidden rounded-2xl border border-border bg-card shadow-xl lg:order-1">
          <img src="https://images.unsplash.com/photo-1487754180451-c456f719a1fc?auto=format&fit=crop&w=1200&q=80"
               alt="Area kerja bengkel dengan peralatan servis"
               class="landing-photo aspect-[4/3] w-full object-cover" width="1200" height="900" loading="lazy">
        </div>
        <div class="order-1 lg:order-2">
          <p class="text-sm font-semibold text-primary">Alur kerja</p>
          <h2 class="mt-2 text-3xl font-bold tracking-tight sm:text-4xl">Dari kendaraan datang sampai pembayaran lunas.</h2>
          <div class="mt-8 space-y-5">
            <?php
              $steps = [
                  ['01', 'Terima kendaraan', 'Cari pelanggan dan kendaraan, atau langsung catat nama dan plat untuk walk-in.'],
                  ['02', 'Buat work order', 'Tambahkan jasa dan sparepart. Draft tidak mengurangi stok.'],
                  ['03', 'Selesaikan WO', 'Satu klik menyelesaikan pekerjaan dan membuat invoice secara otomatis.'],
                  ['04', 'Terima pembayaran', 'Catat pembayaran cash atau debit. Status invoice diperbarui otomatis.'],
              ];
            ?>
            <?php foreach ($steps as $step): ?>
              <div class="flex gap-4">
                <span class="grid size-10 shrink-0 place-items-center rounded-lg border border-border bg-card text-xs font-bold text-primary shadow-sm"><?= esc($step[0]) ?></span>
                <div>
                  <h3 class="text-sm font-semibold"><?= esc($step[1]) ?></h3>
                  <p class="mt-1 text-sm leading-relaxed text-muted-foreground"><?= esc($step[2]) ?></p>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </section>

    <!-- Access / roles -->
    <section id="akses" class="py-16 sm:py-24">
      <div class="mx-auto w-full max-w-6xl px-5 sm:px-8">
        <div class="max-w-2xl">
          <p class="text-sm font-semibold text-primary">Akses sistem</p>
          <h2 class="mt-2 text-3xl font-bold tracking-tight sm:text-4xl">Satu sistem, dua peran yang jelas.</h2>
          <p class="mt-3 text-base leading-relaxed text-muted-foreground">Owner melihat gambaran besar. Kasir bekerja cepat di front line. Mekanik tidak perlu login.</p>
        </div>

        <div class="mt-10 grid gap-4 lg:grid-cols-3">
          <article class="rounded-xl border border-border bg-card p-6 shadow-sm">
            <div class="flex items-center justify-between">
              <div class="grid size-10 place-items-center rounded-lg bg-primary/10 text-primary">
                <?= ui('icon', ['name' => 'shield', 'class' => 'size-5']) ?>
              </div>
              <span class="badge badge-info">Owner</span>
            </div>
            <h3 class="mt-4 text-base font-semibold">Kendali penuh</h3>
            <ul class="mt-3 space-y-2 text-sm text-muted-foreground">
              <li class="flex gap-2"><?= ui('icon', ['name' => 'check', 'class' => 'mt-0.5 size-4 shrink-0 text-emerald-600 dark:text-emerald-400']) ?> CRUD master &amp; manajemen user</li>
              <li class="flex gap-2"><?= ui('icon', ['name' => 'check', 'class' => 'mt-0.5 size-4 shrink-0 text-emerald-600 dark:text-emerald-400']) ?> Penyesuaian stok</li>
              <li class="flex gap-2"><?= ui('icon', ['name' => 'check', 'class' => 'mt-0.5 size-4 shrink-0 text-emerald-600 dark:text-emerald-400']) ?> Laporan &amp; activity log</li>
            </ul>
          </article>

          <article class="rounded-xl border border-border bg-card p-6 shadow-sm">
            <div class="flex items-center justify-between">
              <div class="grid size-10 place-items-center rounded-lg bg-primary/10 text-primary">
                <?= ui('icon', ['name' => 'user', 'class' => 'size-5']) ?>
              </div>
              <span class="badge badge-secondary">Kasir</span>
            </div>
            <h3 class="mt-4 text-base font-semibold">Fokus operasional</h3>
            <ul class="mt-3 space-y-2 text-sm text-muted-foreground">
              <li class="flex gap-2"><?= ui('icon', ['name' => 'check', 'class' => 'mt-0.5 size-4 shrink-0 text-emerald-600 dark:text-emerald-400']) ?> Work order &amp; cek cepat</li>
              <li class="flex gap-2"><?= ui('icon', ['name' => 'check', 'class' => 'mt-0.5 size-4 shrink-0 text-emerald-600 dark:text-emerald-400']) ?> Stok masuk &amp; keluar</li>
              <li class="flex gap-2"><?= ui('icon', ['name' => 'check', 'class' => 'mt-0.5 size-4 shrink-0 text-emerald-600 dark:text-emerald-400']) ?> Invoice &amp; pembayaran</li>
            </ul>
          </article>

          <article class="rounded-xl border border-primary/25 bg-primary/5 p-6">
            <p class="text-xs font-semibold uppercase tracking-wider text-primary">Akun demo</p>
            <div class="mt-4 space-y-3 text-sm">
              <div class="flex items-center justify-between gap-3 border-b border-border pb-3">
                <span class="text-muted-foreground">Owner</span>
                <span class="font-mono text-xs text-foreground">owner@testing.com</span>
              </div>
              <div class="flex items-center justify-between gap-3 border-b border-border pb-3">
                <span class="text-muted-foreground">Kasir</span>
                <span class="font-mono text-xs text-foreground">cashier@testing.com</span>
              </div>
              <div class="flex items-center justify-between gap-3">
                <span class="text-muted-foreground">Password</span>
                <span class="font-mono text-xs text-foreground">password</span>
              </div>
            </div>
            <a href="/login" class="btn btn-primary mt-5 w-full">Masuk dengan akun demo</a>
          </article>
        </div>
      </div>
    </section>

    <!-- CTA -->
    <section class="border-t border-border">
      <div class="mx-auto flex w-full max-w-6xl flex-col items-start justify-between gap-6 px-5 py-14 sm:px-8 md:flex-row md:items-center">
        <div>
          <h2 class="text-2xl font-bold tracking-tight">Siap merapikan operasional bengkel?</h2>
          <p class="mt-2 text-sm text-muted-foreground">Mulai dari work order pertama, tanpa instalasi tambahan.</p>
        </div>
        <div class="flex flex-wrap gap-2">
          <?php if ($loggedIn): ?>
            <a href="/dashboard" class="btn btn-primary">Buka Dashboard <?= ui('icon', ['name' => 'arrow-right']) ?></a>
          <?php else: ?>
            <a href="/login" class="btn btn-primary">Masuk ke Sistem <?= ui('icon', ['name' => 'arrow-right']) ?></a>
          <?php endif; ?>
          <a href="#fitur" class="btn btn-outline">Pelajari Fitur</a>
        </div>
      </div>
    </section>
  </main>

  <footer class="border-t border-border bg-muted/30">
    <div class="mx-auto flex w-full max-w-6xl flex-col gap-3 px-5 py-8 text-xs text-muted-foreground sm:flex-row sm:items-center sm:justify-between sm:px-8">
      <p>© <?= date('Y') ?> Sistem Bengkel. Dibangun dengan CodeIgniter 4.</p>
      <p>Foto: Unsplash (stand-in).</p>
    </div>
  </footer>

  <script>
    function toggleTheme() {
      var root = document.documentElement;
      var dark = root.classList.toggle('dark');
      try { localStorage.setItem('bengkel-theme', dark ? 'dark' : 'light'); } catch (e) {}
    }
  </script>
</body>
</html>
