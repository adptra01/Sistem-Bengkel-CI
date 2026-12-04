<!doctype html>
<html lang="id" class="h-full">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?= esc(csrf_hash()) ?>">
  <title><?= esc($title ?? 'Sistem Bengkel') ?> · Sistem Bengkel</title>

  <?php
    /*
     * Apply the stored/system theme before first paint to avoid a flash of the
     * wrong theme. The toggle in appShell() keeps localStorage in sync.
     */
  ?>
  <script>
    (function () {
      try {
        var stored = localStorage.getItem('bengkel-theme');
        var dark = stored ? stored === 'dark' : window.matchMedia('(prefers-color-scheme: dark)').matches;
        if (dark) document.documentElement.classList.add('dark');
        document.documentElement.classList.add('theme-ready');
      } catch (e) { /* private mode: keep light theme */ }
    })();
  </script>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/css/app.css">
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="min-h-full bg-background font-sans text-foreground antialiased"
      x-data="appShell()"
      @keydown.window="handleShortcut($event)">
<a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:left-3 focus:top-3 focus:z-[70] focus:rounded-md focus:bg-primary focus:px-4 focus:py-2 focus:text-sm focus:font-medium focus:text-primary-foreground">Lewati ke konten</a>
<?= ui('icon-sprite') ?>

<?php
  $user = function_exists('auth') ? auth()->user() : null;
  $isOwner = $user && $user->inGroup('owner');
  $roleLabel = $isOwner ? 'Pemilik' : 'Kasir';
  $userName = $user ? ($user->username ?? $user->email ?? 'User') : 'Guest';
  $userEmail = $user->email ?? '';
  $currentPath = '/' . ltrim(uri_string(), '/');
  $isActive = fn ($href) => $currentPath === $href || str_starts_with($currentPath, $href . '/');

  $nav = [
      ['href' => '/dashboard', 'label' => 'Dashboard', 'icon' => 'dashboard', 'keywords' => 'home ringkasan statistik'],
      ['href' => '/work-orders', 'label' => 'Work Order', 'icon' => 'work-order', 'keywords' => 'wo servis order'],
      ['href' => '/invoices', 'label' => 'Kasir / Invoice', 'icon' => 'invoice', 'keywords' => 'tagihan pembayaran kasir'],
      ['href' => '/customers', 'label' => 'Pelanggan & Kendaraan', 'icon' => 'customers', 'keywords' => 'customer kendaraan plat'],
      ['href' => '/inventory', 'label' => 'Inventory Sparepart', 'icon' => 'inventory', 'keywords' => 'stok part gudang'],
      ['href' => '/services', 'label' => 'Katalog Jasa', 'icon' => 'services', 'keywords' => 'jasa servis harga'],
  ];
  $nav2 = [];
  if ($isOwner) {
      $nav2 = [
          ['href' => '/suppliers', 'label' => 'Supplier', 'icon' => 'suppliers', 'keywords' => 'vendor pemasok'],
          ['href' => '/reports', 'label' => 'Laporan', 'icon' => 'reports', 'keywords' => 'report penjualan omzet'],
          ['href' => '/users', 'label' => 'Manajemen User', 'icon' => 'users', 'keywords' => 'akun pengguna role'],
          ['href' => '/activity-logs', 'label' => 'Activity Log', 'icon' => 'activity', 'keywords' => 'audit riwayat aktivitas'],
      ];
  }

  $commands = [];
  foreach (array_merge($nav, $nav2) as $item) {
      $commands[] = ['label' => $item['label'], 'href' => $item['href'], 'icon' => $item['icon'], 'group' => 'Navigasi', 'keywords' => $item['keywords']];
  }
  if ($currentPath !== '/work-orders/new') {
      $commands[] = ['label' => 'Work Order Baru', 'href' => '/work-orders/new', 'icon' => 'plus', 'group' => 'Aksi Cepat', 'keywords' => 'buat baru wo'];
  }
  $commands[] = ['label' => 'Cek Cepat (walk-in)', 'href' => '/work-orders/new?quick=1', 'icon' => 'sparkles', 'group' => 'Aksi Cepat', 'keywords' => 'cepat walk in langsung invoice'];
  $commands[] = ['label' => 'Stok Masuk', 'href' => '/inventory/in', 'icon' => 'box', 'group' => 'Aksi Cepat', 'keywords' => 'restock barang masuk'];
  $commands[] = ['label' => 'Buat Invoice', 'href' => '/invoices/new', 'icon' => 'invoice', 'group' => 'Aksi Cepat', 'keywords' => 'invoice baru tagihan'];
  if ($isOwner) {
      $commands[] = ['label' => 'Lihat Laporan', 'href' => '/reports', 'icon' => 'reports', 'group' => 'Aksi Cepat', 'keywords' => 'omzet pendapatan'];
  }

  $jsonFlags = JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT;
?>

<!-- Top loading bar: progressive enhancement, never blocks normal navigation. -->
<div x-cloak x-show="navigating" class="fixed inset-x-0 top-0 z-[80] h-0.5 overflow-hidden bg-primary/20">
  <div class="h-full w-1/3 animate-[loading_1s_ease-in-out_infinite] rounded-full bg-primary"></div>
</div>

<div class="min-h-screen">
  <!-- Mobile drawer backdrop -->
  <div x-cloak x-show="mobileOpen" x-transition.opacity @click="mobileOpen = false"
       class="fixed inset-0 z-40 bg-slate-950/50 backdrop-blur-[2px] lg:hidden"></div>

  <!-- Sidebar -->
  <aside :class="[
            mobileOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0',
            collapsed ? 'lg:w-[4.75rem]' : 'lg:w-64'
         ]"
         class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col border-r border-sidebar-border bg-sidebar text-sidebar-foreground transition-[width,transform] duration-200 ease-out lg:translate-x-0">
    <div class="flex h-16 shrink-0 items-center gap-3 border-b border-sidebar-border px-4">
      <a href="/dashboard" class="flex min-w-0 items-center gap-3" aria-label="Sistem Bengkel — Dashboard">
        <span class="grid size-9 shrink-0 place-items-center rounded-lg bg-primary text-sm font-extrabold text-primary-foreground shadow-sm">SB</span>
        <span class="min-w-0" :class="collapsed ? 'lg:hidden' : ''">
          <span class="block truncate text-sm font-bold leading-tight">Sistem Bengkel</span>
          <span class="block truncate text-[11px] text-muted-foreground">POS &amp; Service Workshop</span>
        </span>
      </a>
      <button type="button" @click="mobileOpen = false" class="ml-auto rounded-md p-1.5 text-muted-foreground hover:bg-sidebar-accent lg:hidden" aria-label="Tutup menu">
        <?= ui('icon', ['name' => 'x', 'class' => 'size-5']) ?>
      </button>
    </div>

    <nav class="no-scrollbar flex-1 overflow-y-auto px-3 py-4" aria-label="Navigasi utama">
      <div class="space-y-1">
        <?php foreach ($nav as $item): $active = $isActive($item['href']); ?>
          <a href="<?= esc($item['href']) ?>"
             title="<?= esc($item['label']) ?>"
             :class="collapsed ? 'lg:justify-center lg:px-0' : ''"
             class="sidebar-link <?= $active ? 'sidebar-link-active' : '' ?>">
            <?= ui('icon', ['name' => $item['icon'], 'class' => 'size-5 shrink-0']) ?>
            <span class="truncate" :class="collapsed ? 'lg:hidden' : ''"><?= esc($item['label']) ?></span>
            <?php if ($active): ?>
              <span class="ml-auto size-1.5 rounded-full bg-current" :class="collapsed ? 'lg:hidden' : ''"></span>
            <?php endif; ?>
          </a>
        <?php endforeach; ?>
      </div>

      <?php if (! empty($nav2)): ?>
        <div class="sidebar-label" :class="collapsed ? 'lg:hidden' : ''">Pengelolaan</div>
        <div class="space-y-1" :class="collapsed ? 'lg:mt-1' : ''">
          <?php foreach ($nav2 as $item): $active = $isActive($item['href']); ?>
            <a href="<?= esc($item['href']) ?>"
               title="<?= esc($item['label']) ?>"
               :class="collapsed ? 'lg:justify-center lg:px-0' : ''"
               class="sidebar-link <?= $active ? 'sidebar-link-active' : '' ?>">
              <?= ui('icon', ['name' => $item['icon'], 'class' => 'size-5 shrink-0']) ?>
              <span class="truncate" :class="collapsed ? 'lg:hidden' : ''"><?= esc($item['label']) ?></span>
              <?php if ($active): ?>
                <span class="ml-auto size-1.5 rounded-full bg-current" :class="collapsed ? 'lg:hidden' : ''"></span>
              <?php endif; ?>
            </a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </nav>

    <div class="shrink-0 border-t border-sidebar-border p-3">
      <div class="flex items-center gap-3 rounded-md px-1 py-1">
        <?= ui('avatar', ['name' => $userName, 'size' => 'md']) ?>
        <div class="min-w-0 flex-1" :class="collapsed ? 'lg:hidden' : ''">
          <p class="truncate text-sm font-medium"><?= esc($userName) ?></p>
          <p class="truncate text-xs text-muted-foreground"><?= esc($roleLabel) ?></p>
        </div>
        <a href="/logout" title="Keluar" aria-label="Keluar"
           class="rounded-md p-2 text-muted-foreground transition-colors hover:bg-sidebar-accent hover:text-foreground"
           :class="collapsed ? 'lg:hidden' : ''">
          <?= ui('icon', ['name' => 'logout', 'class' => 'size-4']) ?>
        </a>
      </div>
      <button type="button" @click="toggleCollapsed()"
              class="mt-2 hidden w-full items-center justify-center gap-2 rounded-md px-2 py-2 text-xs font-medium text-muted-foreground transition-colors hover:bg-sidebar-accent hover:text-foreground lg:flex"
              :aria-label="collapsed ? 'Perluas sidebar' : 'Ciutkan sidebar'">
        <?= ui('icon', ['name' => 'panel-left-close', 'class' => 'size-4']) ?>
        <span :class="collapsed ? 'lg:hidden' : ''">Ciutkan sidebar</span>
      </button>
    </div>
  </aside>

  <!-- Main column -->
  <div :class="collapsed ? 'lg:pl-[4.75rem]' : 'lg:pl-64'" class="flex min-h-screen flex-col transition-[padding] duration-200 ease-out">
    <header class="sticky top-0 z-30 flex h-16 shrink-0 items-center gap-2 border-b border-border bg-background/80 px-3 backdrop-blur-md sm:gap-3 sm:px-6">
      <button type="button" @click="mobileOpen = true" class="rounded-md p-2 text-muted-foreground hover:bg-accent hover:text-foreground lg:hidden" aria-label="Buka menu navigasi">
        <?= ui('icon', ['name' => 'menu', 'class' => 'size-5']) ?>
      </button>

      <div class="hidden min-w-0 md:block">
        <p class="text-[11px] font-medium uppercase tracking-wider text-muted-foreground">Workspace</p>
        <h1 class="truncate text-sm font-semibold text-foreground"><?= esc($title ?? 'Sistem Bengkel') ?></h1>
      </div>

      <div class="min-w-0 md:hidden">
        <h1 class="truncate text-sm font-semibold"><?= esc($title ?? 'Sistem Bengkel') ?></h1>
      </div>

      <div class="ml-auto flex items-center gap-1.5 sm:gap-2">
        <!-- Quick search / command palette trigger -->
        <button type="button" @click="openPalette()"
                class="hidden h-9 w-56 items-center gap-2 rounded-md border border-input bg-card px-3 text-left text-sm text-muted-foreground shadow-sm transition-colors hover:bg-accent hover:text-foreground xl:flex"
                aria-label="Buka pencarian cepat">
          <?= ui('icon', ['name' => 'search', 'class' => 'size-4']) ?>
          <span class="flex-1 truncate">Cari apa saja...</span>
          <span class="kbd">⌘K</span>
        </button>
        <button type="button" @click="openPalette()" class="rounded-md p-2 text-muted-foreground hover:bg-accent hover:text-foreground xl:hidden" aria-label="Buka pencarian cepat">
          <?= ui('icon', ['name' => 'search', 'class' => 'size-5']) ?>
        </button>

        <!-- Theme toggle -->
        <button type="button" @click="toggleTheme()"
                class="rounded-md p-2 text-muted-foreground transition-colors hover:bg-accent hover:text-foreground"
                :aria-label="theme === 'dark' ? 'Aktifkan tema terang' : 'Aktifkan tema gelap'"
                :title="theme === 'dark' ? 'Tema terang' : 'Tema gelap'">
          <span x-show="theme === 'light'"><?= ui('icon', ['name' => 'moon', 'class' => 'size-5']) ?></span>
          <span x-show="theme === 'dark'" x-cloak><?= ui('icon', ['name' => 'sun', 'class' => 'size-5']) ?></span>
        </button>

        <div class="mx-0.5 hidden h-6 w-px bg-border sm:block"></div>

        <?php if ($currentPath === '/work-orders/new'): ?>
          <a href="/work-orders" class="btn btn-outline btn-sm sm:h-10 sm:px-4">
            <?= ui('icon', ['name' => 'arrow-left', 'class' => 'size-4']) ?>
            <span class="hidden sm:inline">Daftar Work Order</span>
            <span class="sm:hidden">Daftar WO</span>
          </a>
        <?php else: ?>
          <a href="/work-orders/new" class="btn btn-primary btn-sm sm:h-10 sm:px-4">
            <?= ui('icon', ['name' => 'plus', 'class' => 'size-4']) ?>
            <span class="hidden sm:inline">Work Order Baru</span>
            <span class="sm:hidden">WO Baru</span>
          </a>
        <?php endif; ?>

        <!-- User menu -->
        <div class="relative" @click.outside="userMenuOpen = false">
          <button type="button" @click="userMenuOpen = !userMenuOpen"
                  class="flex items-center gap-2 rounded-full p-1 transition-colors hover:bg-accent"
                  :aria-expanded="userMenuOpen" aria-haspopup="menu" aria-label="Menu pengguna">
            <?= ui('avatar', ['name' => $userName, 'size' => 'md']) ?>
            <?= ui('icon', ['name' => 'chevron-down', 'class' => 'hidden size-4 text-muted-foreground sm:block']) ?>
          </button>
          <div x-cloak x-show="userMenuOpen" x-transition
               class="absolute right-0 top-12 z-50 w-60 overflow-hidden rounded-lg border border-border bg-popover text-popover-foreground shadow-lg">
            <div class="border-b border-border px-4 py-3">
              <p class="truncate text-sm font-semibold"><?= esc($userName) ?></p>
              <p class="truncate text-xs text-muted-foreground"><?= esc($userEmail) ?></p>
              <span class="badge badge-info mt-2"><?= esc($roleLabel) ?></span>
            </div>
            <div class="p-1.5">
              <?php if ($isOwner): ?>
                <a href="/users" class="flex items-center gap-2 rounded-md px-2.5 py-2 text-sm hover:bg-accent">
                  <?= ui('icon', ['name' => 'users', 'class' => 'size-4 text-muted-foreground']) ?>
                  Manajemen User
                </a>
              <?php endif; ?>
              <a href="/logout" class="flex items-center gap-2 rounded-md px-2.5 py-2 text-sm text-rose-600 hover:bg-rose-500/10 dark:text-rose-400">
                <?= ui('icon', ['name' => 'logout', 'class' => 'size-4']) ?>
                Keluar
              </a>
            </div>
          </div>
        </div>
      </div>
    </header>

    <main id="main-content" class="mx-auto w-full max-w-[1600px] flex-1 p-4 sm:p-6 lg:p-8">
      <?php if (session('message')): ?>
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 7000)" x-show="show" x-transition
             class="mb-5 flex items-start gap-3 rounded-lg border border-emerald-500/25 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-800 dark:text-emerald-300" role="status">
          <?= ui('icon', ['name' => 'check-circle', 'class' => 'size-5 shrink-0 text-emerald-500']) ?>
          <div class="flex-1"><?= esc(session('message')) ?></div>
          <button type="button" @click="show = false" class="rounded p-0.5 text-emerald-700/70 hover:text-emerald-800 dark:text-emerald-300/70 dark:hover:text-emerald-200" aria-label="Tutup notifikasi">
            <?= ui('icon', ['name' => 'x', 'class' => 'size-4']) ?>
          </button>
        </div>
      <?php endif; ?>

      <?php if (session('error')): ?>
        <div class="mb-5 flex items-start gap-3 rounded-lg border border-rose-500/25 bg-rose-500/10 px-4 py-3 text-sm text-rose-800 dark:text-rose-300" role="alert">
          <?= ui('icon', ['name' => 'alert', 'class' => 'size-5 shrink-0 text-rose-500']) ?>
          <div class="flex-1"><?= esc(session('error')) ?></div>
        </div>
      <?php endif; ?>

      <?php if (session('errors')): ?>
        <div class="mb-5 rounded-lg border border-rose-500/25 bg-rose-500/10 px-4 py-3 text-sm text-rose-800 dark:text-rose-300" role="alert">
          <div class="mb-1 font-semibold">Periksa input berikut:</div>
          <ul class="list-disc space-y-0.5 pl-5">
            <?php foreach ((array) session('errors') as $err): ?><li><?= esc($err) ?></li><?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <?= $this->renderSection('content') ?>
    </main>
  </div>
</div>

<!-- Command palette -->
<div x-cloak x-show="paletteOpen" x-transition.opacity class="fixed inset-0 z-[90] flex items-start justify-center p-4 pt-[12vh] sm:pt-[16vh]">
  <div class="absolute inset-0 bg-slate-950/50 backdrop-blur-sm" @click="closePalette()" aria-hidden="true"></div>
  <div x-show="paletteOpen" x-transition
       class="relative w-full max-w-xl overflow-hidden rounded-xl border border-border bg-popover text-popover-foreground shadow-2xl"
       role="dialog" aria-modal="true" aria-label="Pencarian cepat">
    <div class="flex items-center gap-3 border-b border-border px-4">
      <?= ui('icon', ['name' => 'search', 'class' => 'size-5 shrink-0 text-muted-foreground']) ?>
      <input x-ref="paletteInput" type="text" x-model="paletteQuery" @input="paletteIndex = ($event.target.value.trim() === '') ? 0 : -1"
             @keydown.arrow-down.prevent="movePalette(1)"
             @keydown.arrow-up.prevent="movePalette(-1)"
             @keydown.enter.prevent="runPaletteSelection()"
             placeholder="Cari menu, work order, pelanggan, atau aksi..."
             class="h-14 w-full border-0 bg-transparent text-sm outline-none placeholder:text-muted-foreground focus:ring-0"
             aria-label="Kata kunci pencarian">
      <button type="button" @click="closePalette()" class="kbd" aria-label="Tutup pencarian">Esc</button>
    </div>

    <div class="max-h-[22rem] overflow-y-auto p-2">
      <template x-if="paletteQuery.trim() !== ''">
        <button type="button" @click="go('/work-orders?q=' + encodeURIComponent(paletteQuery.trim()))"
                @mouseenter="paletteIndex = -1"
                :class="paletteIndex === -1 ? 'bg-accent text-accent-foreground' : ''"
                class="flex w-full items-center gap-3 rounded-md px-3 py-2.5 text-left text-sm">
          <span class="grid size-8 shrink-0 place-items-center rounded-md bg-primary/10 text-primary">
            <?= ui('icon', ['name' => 'search', 'class' => 'size-4']) ?>
          </span>
          <span class="min-w-0 flex-1">
            <span class="block truncate font-medium">Cari “<span x-text="paletteQuery.trim()"></span>” di Work Order</span>
            <span class="block text-xs text-muted-foreground">Nomor WO, nama pelanggan, atau plat</span>
          </span>
          <span class="kbd">↵</span>
        </button>
      </template>

      <template x-for="(cmd, index) in filteredCommands()" :key="cmd.href + cmd.label">
        <button type="button" @click="go(cmd.href)" @mouseenter="paletteIndex = index"
                :class="paletteIndex === index ? 'bg-accent text-accent-foreground' : ''"
                class="flex w-full items-center gap-3 rounded-md px-3 py-2.5 text-left text-sm">
          <span class="grid size-8 shrink-0 place-items-center rounded-md bg-muted text-muted-foreground">
            <svg class="size-4" aria-hidden="true"><use :href="'#ui-icon-' + cmd.icon"></use></svg>
          </span>
          <span class="min-w-0 flex-1">
            <span class="block truncate font-medium" x-text="cmd.label"></span>
            <span class="block text-xs text-muted-foreground" x-text="cmd.group"></span>
          </span>
          <span class="kbd" x-show="paletteIndex === index">↵</span>
        </button>
      </template>

      <div x-show="filteredCommands().length === 0 && paletteQuery.trim() === ''" class="px-4 py-10 text-center">
        <p class="text-sm font-medium">Tidak ada hasil</p>
        <p class="mt-1 text-xs text-muted-foreground">Coba kata kunci lain, misalnya “invoice” atau “stok”.</p>
      </div>
    </div>

    <div class="flex items-center justify-between border-t border-border px-4 py-2.5 text-[11px] text-muted-foreground">
      <span class="flex items-center gap-2"><span class="kbd">↑</span><span class="kbd">↓</span> navigasi</span>
      <span class="flex items-center gap-2"><span class="kbd">↵</span> buka</span>
      <span class="flex items-center gap-2"><span class="kbd">Esc</span> tutup</span>
    </div>
  </div>
</div>

<style>
  @keyframes loading { 0% { transform: translateX(-100%); } 100% { transform: translateX(400%); } }
</style>

<script>
  function appShell() {
    return {
      theme: document.documentElement.classList.contains('dark') ? 'dark' : 'light',
      collapsed: false,
      mobileOpen: false,
      paletteOpen: false,
      paletteQuery: '',
      paletteIndex: 0,
      userMenuOpen: false,
      navigating: false,
      commands: <?= json_encode($commands, $jsonFlags) ?>,

      init() {
        try {
          this.collapsed = localStorage.getItem('bengkel-sidebar') === 'collapsed';
        } catch (e) { this.collapsed = false; }

        // Loading indicator for normal (non-SPA) navigations and form submits.
        document.addEventListener('click', (event) => {
          const link = event.target.closest('a');
          if (!link || !link.href || link.target === '_blank' || link.hasAttribute('download')) return;
          if (link.getAttribute('href')?.startsWith('#')) return;
          try {
            if (new URL(link.href).origin !== window.location.origin) return;
          } catch (e) { return; }
          this.navigating = true;
        });
        document.addEventListener('submit', () => { this.navigating = true; });
        window.addEventListener('pageshow', () => { this.navigating = false; });
      },

      handleShortcut(event) {
        const key = (event.key || '').toLowerCase();
        if ((event.metaKey || event.ctrlKey) && key === 'k') {
          event.preventDefault();
          this.paletteOpen ? this.closePalette() : this.openPalette();
          return;
        }
        if (event.key === 'Escape') {
          this.paletteOpen = false;
          this.mobileOpen = false;
          this.userMenuOpen = false;
        }
      },

      openPalette() {
        this.paletteOpen = true;
        this.paletteQuery = '';
        this.paletteIndex = 0;
        this.$nextTick(() => this.$refs.paletteInput?.focus());
      },

      closePalette() {
        this.paletteOpen = false;
      },

      filteredCommands() {
        const query = this.paletteQuery.trim().toLowerCase();
        if (query === '') return this.commands;
        return this.commands.filter((cmd) =>
          (cmd.label + ' ' + cmd.group + ' ' + (cmd.keywords || '')).toLowerCase().includes(query)
        );
      },

      movePalette(delta) {
        const total = this.filteredCommands().length;
        if (total === 0) return;

        // When a query is present, index -1 represents the "search WO" action.
        if (this.paletteQuery.trim() !== '' && this.paletteIndex === -1) {
          this.paletteIndex = delta > 0 ? 0 : total - 1;
          return;
        }

        this.paletteIndex = (this.paletteIndex + delta + total) % total;
      },

      runPaletteSelection() {
        if (this.paletteQuery.trim() !== '' && this.paletteIndex === -1) {
          this.go('/work-orders?q=' + encodeURIComponent(this.paletteQuery.trim()));
          return;
        }
        const cmd = this.filteredCommands()[this.paletteIndex];
        if (cmd) this.go(cmd.href);
      },

      go(href) {
        this.paletteOpen = false;
        this.navigating = true;
        window.location.href = href;
      },

      toggleTheme() {
        this.theme = this.theme === 'dark' ? 'light' : 'dark';
        document.documentElement.classList.toggle('dark', this.theme === 'dark');
        try { localStorage.setItem('bengkel-theme', this.theme); } catch (e) { /* ignore */ }
      },

      toggleCollapsed() {
        this.collapsed = !this.collapsed;
        try { localStorage.setItem('bengkel-sidebar', this.collapsed ? 'collapsed' : 'expanded'); } catch (e) { /* ignore */ }
      }
    };
  }
</script>
</body>
</html>
