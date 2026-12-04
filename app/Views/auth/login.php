<!doctype html>
<html lang="id" class="h-full">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Masuk · Sistem Bengkel</title>
  <meta name="description" content="Masuk ke Sistem Bengkel untuk mengelola work order, stok, invoice, dan pembayaran.">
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
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/css/app.css">
</head>
<body class="min-h-full bg-background text-foreground antialiased">
  <main class="grid min-h-screen lg:grid-cols-2">
    <!-- Brand / visual panel -->
    <section class="relative hidden overflow-hidden bg-slate-950 lg:flex lg:flex-col lg:justify-between">
      <img src="https://images.unsplash.com/photo-1487754180451-c456f719a1fc?auto=format&fit=crop&w=1400&q=80"
           alt="Area kerja bengkel dengan peralatan servis"
           class="absolute inset-0 h-full w-full object-cover opacity-45" loading="eager">
      <div class="absolute inset-0 bg-gradient-to-br from-slate-950 via-slate-950/70 to-primary/40"></div>

      <div class="relative z-10 p-10">
        <a href="/" class="inline-flex items-center gap-3 text-white">
          <span class="grid size-10 place-items-center rounded-xl bg-primary text-sm font-black text-primary-foreground shadow-lg">SB</span>
          <span class="text-lg font-bold tracking-tight">Sistem Bengkel</span>
        </a>
      </div>

      <div class="relative z-10 max-w-lg p-10">
        <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1.5 text-xs font-medium text-white/90 backdrop-blur">
          <span class="size-1.5 rounded-full bg-emerald-400"></span>
          Operasional bengkel dalam satu alur
        </span>
        <h1 class="mt-6 text-4xl font-black leading-tight tracking-tight text-white">
          Dari work order sampai pembayaran, semuanya tercatat.
        </h1>
        <p class="mt-4 text-base leading-relaxed text-slate-300">
          Kelola pelanggan, sparepart, invoice, dan laporan tanpa pencatatan manual yang tercecer.
        </p>
        <div class="mt-8 grid grid-cols-3 gap-4 border-t border-white/10 pt-6 text-sm">
          <div>
            <div class="font-bold text-white">WO</div>
            <div class="mt-1 text-xs text-slate-400">Estimasi &amp; pengerjaan</div>
          </div>
          <div>
            <div class="font-bold text-white">Stok</div>
            <div class="mt-1 text-xs text-slate-400">Ledger masuk &amp; keluar</div>
          </div>
          <div>
            <div class="font-bold text-white">Invoice</div>
            <div class="mt-1 text-xs text-slate-400">Bayar &amp; cetak PDF</div>
          </div>
        </div>
      </div>

      <div class="relative z-10 p-10 text-xs text-slate-400">
        © <?= date('Y') ?> Sistem Bengkel · CodeIgniter 4
      </div>
    </section>

    <!-- Login panel -->
    <section class="relative flex items-center justify-center px-5 py-10 sm:px-8">
      <div class="absolute right-4 top-4 flex items-center gap-2">
        <button type="button" onclick="toggleTheme()"
                class="rounded-md border border-border bg-card p-2 text-muted-foreground transition-colors hover:bg-accent hover:text-foreground"
                aria-label="Ganti tema">
          <span class="dark:hidden"><?= ui('icon', ['name' => 'moon', 'class' => 'size-5']) ?></span>
          <span class="hidden dark:block"><?= ui('icon', ['name' => 'sun', 'class' => 'size-5']) ?></span>
        </button>
      </div>

      <div class="w-full max-w-md">
        <a href="/" class="mb-8 inline-flex items-center gap-3 lg:hidden">
          <span class="grid size-10 place-items-center rounded-xl bg-primary text-sm font-black text-primary-foreground">SB</span>
          <span class="text-lg font-bold tracking-tight">Sistem Bengkel</span>
        </a>

        <div class="mb-8">
          <p class="text-sm font-medium text-primary">Selamat datang kembali</p>
          <h2 class="mt-1 text-3xl font-bold tracking-tight text-foreground">Masuk ke akun Anda</h2>
          <p class="mt-2 text-sm text-muted-foreground">Gunakan email dan password yang diberikan Owner.</p>
        </div>

        <?php if (session('error') !== null): ?>
          <div class="mb-5 flex items-start gap-3 rounded-lg border border-rose-500/25 bg-rose-500/10 px-4 py-3 text-sm text-rose-800 dark:text-rose-300" role="alert">
            <?= ui('icon', ['name' => 'alert', 'class' => 'size-5 shrink-0 text-rose-500']) ?>
            <div><?= esc(session('error')) ?></div>
          </div>
        <?php elseif (session('errors') !== null): ?>
          <div class="mb-5 rounded-lg border border-rose-500/25 bg-rose-500/10 px-4 py-3 text-sm text-rose-800 dark:text-rose-300" role="alert">
            <div class="mb-1 font-semibold">Periksa input berikut:</div>
            <ul class="list-disc space-y-0.5 pl-5">
              <?php foreach ((array) session('errors') as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <?php if (session('message') !== null): ?>
          <div class="mb-5 rounded-lg border border-emerald-500/25 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-800 dark:text-emerald-300" role="status">
            <?= esc(session('message')) ?>
          </div>
        <?php endif; ?>

        <form action="<?= url_to('login') ?>" method="post" class="space-y-5">
          <?= csrf_field() ?>

          <div>
            <label for="email" class="label">Email</label>
            <div class="relative">
              <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-muted-foreground">
                <?= ui('icon', ['name' => 'mail', 'class' => 'size-4']) ?>
              </span>
              <input id="email" name="email" type="email" inputmode="email" autocomplete="email" required
                     value="<?= esc(old('email') ?? '') ?>" placeholder="nama@bengkel.com"
                     class="input pl-10">
            </div>
          </div>

          <div>
            <div class="flex items-center justify-between">
              <label for="password" class="label">Password</label>
            </div>
            <div class="relative">
              <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-muted-foreground">
                <?= ui('icon', ['name' => 'lock', 'class' => 'size-4']) ?>
              </span>
              <input id="password" name="password" type="password" autocomplete="current-password" required
                     placeholder="Masukkan password" class="input pl-10 pr-10">
              <button type="button" onclick="togglePassword()"
                      class="absolute right-2 top-1/2 -translate-y-1/2 rounded-md p-1.5 text-muted-foreground transition-colors hover:bg-accent hover:text-foreground"
                      aria-label="Tampilkan atau sembunyikan password" aria-controls="password">
                <svg id="eye-open" class="size-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                <svg id="eye-closed" class="hidden size-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
              </button>
            </div>
          </div>

          <?php if (setting('Auth.sessionConfig')['allowRemembering'] ?? false): ?>
            <label class="flex items-center gap-2 text-sm text-muted-foreground">
              <input type="checkbox" name="remember" value="1" <?= old('remember') ? 'checked' : '' ?>
                     class="size-4 rounded border-input text-primary focus:ring-ring">
              Ingat saya di perangkat ini
            </label>
          <?php endif; ?>

          <button type="submit" class="btn btn-primary h-11 w-full text-sm font-semibold">
            Masuk
            <?= ui('icon', ['name' => 'arrow-right', 'class' => 'size-4']) ?>
          </button>
        </form>

        <div class="mt-8 rounded-lg border border-border bg-muted/40 p-4 text-xs leading-relaxed text-muted-foreground">
          <p class="font-medium text-foreground">Akun demo</p>
          <p class="mt-1">Owner: <span class="font-mono text-foreground">owner@testing.com</span> / <span class="font-mono text-foreground">password</span></p>
          <p>Kasir: <span class="font-mono text-foreground">cashier@testing.com</span> / <span class="font-mono text-foreground">password</span></p>
        </div>

        <p class="mt-8 text-center text-xs text-muted-foreground">
          <a href="/" class="font-medium text-foreground hover:text-primary">Kembali ke beranda</a>
        </p>
      </div>
    </section>
  </main>

  <script>
    function toggleTheme() {
      var root = document.documentElement;
      var dark = root.classList.toggle('dark');
      try { localStorage.setItem('bengkel-theme', dark ? 'dark' : 'light'); } catch (e) {}
    }

    function togglePassword() {
      var input = document.getElementById('password');
      var open = document.getElementById('eye-open');
      var closed = document.getElementById('eye-closed');
      if (! input) return;
      var show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      if (open) open.classList.toggle('hidden', show);
      if (closed) closed.classList.toggle('hidden', ! show);
    }
  </script>
</body>
</html>
