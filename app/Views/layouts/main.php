<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($title ?? 'Sistem Bengkel') ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { theme: { extend: { fontFamily: { sans: ['Inter','ui-sans-serif','system-ui','sans-serif'] } } } }
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <style>
    [x-cloak]{display:none!important}
    .tabular-nums{font-variant-numeric:tabular-nums}
  </style>
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased" hx-headers='{"X-CSRF-TOKEN":"<?= csrf_hash() ?>"}'>
<a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[60] focus:px-4 focus:py-2 focus:rounded-md focus:bg-slate-900 focus:text-white focus:text-sm focus:font-medium">Lewati ke konten</a>
<?php
  $user = function_exists('auth') ? auth()->user() : null;
  $isOwner = $user && $user->inGroup('owner');
  $roleLabel = $isOwner ? 'Pemilik' : 'Kasir';
  $userName = $user ? ($user->username ?? $user->email ?? 'User') : 'Guest';
  $initial = strtoupper(mb_substr($userName, 0, 1));
  $currentPath = '/' . ltrim(uri_string(), '/');
  $nav = [
    ['href'=>'/dashboard','label'=>'Dashboard','icon'=>'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
    ['href'=>'/work-orders','label'=>'Work Order','icon'=>'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01'],
    ['href'=>'/invoices','label'=>'Kasir / Invoice','icon'=>'M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z'],
    ['href'=>'/customers','label'=>'Pelanggan & Kendaraan','icon'=>'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z'],
    ['href'=>'/inventory','label'=>'Inventory Sparepart','icon'=>'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
    ['href'=>'/services','label'=>'Katalog Jasa','icon'=>'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z'],
  ];
  $nav2 = [];
  if ($isOwner) {
    $nav2[] = ['href'=>'/suppliers','label'=>'Supplier','icon'=>'M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4'];
    $nav2[] = ['href'=>'/reports','label'=>'Laporan','icon'=>'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'];
    $nav2[] = ['href'=>'/users','label'=>'Manajemen User','icon'=>'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z'];
    $nav2[] = ['href'=>'/activity-logs','label'=>'Activity Log','icon'=>'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'];
  }
  $isActive = fn($href) => $currentPath === $href || str_starts_with($currentPath, $href . '/');
?>
<div x-data="{ sidebarOpen: false }" class="min-h-screen">
  <!-- Mobile overlay -->
  <div x-cloak x-show="sidebarOpen" @click="sidebarOpen=false" class="fixed inset-0 bg-slate-900/40 z-30 md:hidden"></div>

  <!-- Sidebar -->
  <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-40 w-64 bg-slate-900 text-slate-100 flex flex-col transition-transform duration-200 md:translate-x-0">
    <div class="h-16 px-5 flex items-center gap-3 border-b border-slate-800">
      <div class="w-9 h-9 rounded-lg bg-blue-600 text-white font-extrabold grid place-items-center text-sm">SB</div>
      <div>
        <div class="font-bold leading-tight text-white">Sistem Bengkel</div>
        <div class="text-[11px] text-slate-400">POS & Service Workshop</div>
      </div>
    </div>
    <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1 text-sm">
      <?php foreach ($nav as $item): $active = $isActive($item['href']); ?>
        <a href="<?= esc($item['href']) ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition <?= $active ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' ?>">
          <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="<?= $item['icon'] ?>"/></svg>
          <span><?= esc($item['label']) ?></span>
        </a>
      <?php endforeach; ?>
      <?php if (!empty($nav2)): ?>
        <div class="pt-4 pb-1 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Pengelolaan</div>
        <?php foreach ($nav2 as $item): $active = $isActive($item['href']); ?>
          <a href="<?= esc($item['href']) ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition <?= $active ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' ?>">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="<?= $item['icon'] ?>"/></svg>
            <span><?= esc($item['label']) ?></span>
          </a>
        <?php endforeach; ?>
      <?php endif; ?>
    </nav>
    <div class="p-4 border-t border-slate-800">
      <div class="flex items-center gap-3">
        <div class="w-9 h-9 rounded-full bg-slate-700 text-white font-semibold grid place-items-center text-sm"><?= esc($initial) ?></div>
        <div class="min-w-0 flex-1">
          <div class="text-sm font-medium text-white truncate"><?= esc($userName) ?></div>
          <div class="text-xs text-slate-400"><?= esc($roleLabel) ?></div>
        </div>
        <a href="/logout" class="text-slate-400 hover:text-white" title="Logout">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
        </a>
      </div>
    </div>
  </aside>

  <!-- Main -->
  <div class="md:pl-64 min-h-screen flex flex-col">
    <header class="sticky top-0 z-20 h-16 bg-white/90 backdrop-blur border-b border-slate-200 px-4 sm:px-6 flex items-center gap-4">
      <button @click="sidebarOpen=true" :aria-expanded="sidebarOpen" aria-label="Buka menu navigasi" class="md:hidden p-2 -ml-2 rounded-lg text-slate-600 hover:bg-slate-100">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
      </button>
      <div class="min-w-0">
        <h1 class="text-lg font-semibold text-slate-900 truncate"><?= esc($title ?? 'Sistem Bengkel') ?></h1>
      </div>
      <div class="flex-1 max-w-xl hidden sm:block">
        <form action="/work-orders" method="get" class="relative">
          <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
          <input name="q" type="search" aria-label="Cari work order, plat nomor, atau nama pelanggan" placeholder="Cari plat nomor atau nama pelanggan..." class="w-full pl-9 pr-3 py-2 rounded-lg border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-500">
        </form>
      </div>
      <div class="ml-auto flex items-center gap-2">
        <a href="/work-orders/new" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition shadow-sm">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
          <span class="hidden sm:inline">Work Order Baru</span>
          <span class="sm:hidden">WO Baru</span>
        </a>
      </div>
    </header>

    <main id="main-content" class="flex-1 p-4 sm:p-6">
      <?php if (session('message')): ?>
        <div class="mb-4 flex items-start gap-3 p-4 rounded-xl bg-emerald-50 text-emerald-800 border border-emerald-200 text-sm">
          <svg class="w-5 h-5 shrink-0 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
          <div><?= esc(session('message')) ?></div>
        </div>
      <?php endif; ?>
      <?php if (session('error')): ?>
        <div class="mb-4 flex items-start gap-3 p-4 rounded-xl bg-rose-50 text-rose-800 border border-rose-200 text-sm">
          <svg class="w-5 h-5 shrink-0 text-rose-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
          <div><?= esc(session('error')) ?></div>
        </div>
      <?php endif; ?>
      <?php if (session('errors')): ?>
        <div class="mb-4 p-4 rounded-xl bg-rose-50 text-rose-800 border border-rose-200 text-sm">
          <div class="font-semibold mb-1">Periksa input berikut:</div>
          <ul class="list-disc pl-5 space-y-0.5">
            <?php foreach ((array) session('errors') as $err): ?><li><?= esc($err) ?></li><?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>
      <?= $this->renderSection('content') ?>
    </main>
  </div>
</div>
</body>
</html>
