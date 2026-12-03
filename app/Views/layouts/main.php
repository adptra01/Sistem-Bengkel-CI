<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($title ?? 'Sistem Bengkel') ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <style>[x-cloak]{display:none!important}</style>
</head>
<body class="bg-slate-100 text-slate-900">
<?php $user = function_exists('auth') ? auth()->user() : null; $isOwner = $user && $user->inGroup('owner'); ?>
<div class="min-h-screen flex">
  <aside class="w-64 bg-slate-900 text-slate-100 p-4 space-y-2 hidden md:block">
    <div class="text-lg font-bold mb-4">Sistem Bengkel</div>
    <a href="/dashboard" class="block px-3 py-2 rounded hover:bg-slate-700">Dashboard</a>
    <div class="text-xs uppercase text-slate-400 mt-4">Master</div>
    <a href="/customers" class="block px-3 py-2 rounded hover:bg-slate-700">Pelanggan</a>
    <a href="/vehicles" class="block px-3 py-2 rounded hover:bg-slate-700">Kendaraan</a>
    <a href="/parts" class="block px-3 py-2 rounded hover:bg-slate-700">Sparepart</a>
    <a href="/services" class="block px-3 py-2 rounded hover:bg-slate-700">Jasa</a>
    <a href="/suppliers" class="block px-3 py-2 rounded hover:bg-slate-700">Supplier</a>
    <div class="text-xs uppercase text-slate-400 mt-4">Operasional</div>
    <a href="/work-orders" class="block px-3 py-2 rounded hover:bg-slate-700">Work Order</a>
    <a href="/inventory" class="block px-3 py-2 rounded hover:bg-slate-700">Inventori</a>
    <a href="/invoices" class="block px-3 py-2 rounded hover:bg-slate-700">Invoice</a>
    <a href="/payments" class="block px-3 py-2 rounded hover:bg-slate-700">Pembayaran</a>
    <?php if ($isOwner): ?>
    <div class="text-xs uppercase text-slate-400 mt-4">Owner</div>
    <a href="/reports" class="block px-3 py-2 rounded hover:bg-slate-700">Laporan</a>
    <a href="/users" class="block px-3 py-2 rounded hover:bg-slate-700">User</a>
    <a href="/activity-logs" class="block px-3 py-2 rounded hover:bg-slate-700">Activity Log</a>
    <?php endif; ?>
  </aside>
  <main class="flex-1">
    <header class="bg-white border-b px-4 py-3 flex justify-between items-center">
      <div class="font-semibold"><?= esc($title ?? 'Sistem Bengkel') ?></div>
      <div class="flex items-center gap-3 text-sm">
        <?php if ($user): ?>
          <span><?= esc($user->username ?? $user->getEmail()) ?> (<?= esc(implode(',', $user->getGroups())) ?>)</span>
          <a href="/logout" class="text-red-600">Logout</a>
        <?php endif; ?>
      </div>
    </header>
    <div class="p-4 md:p-6">
      <?php if (session('message')): ?><div class="mb-4 p-3 rounded bg-green-100 text-green-800"><?= esc(session('message')) ?></div><?php endif; ?>
      <?php if (session('error')): ?><div class="mb-4 p-3 rounded bg-red-100 text-red-800"><?= esc(session('error')) ?></div><?php endif; ?>
      <?php if (session('errors')): ?><div class="mb-4 p-3 rounded bg-red-100 text-red-800"><ul class="list-disc pl-5"><?php foreach ((array)session('errors') as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
      <?= $this->renderSection('content') ?>
    </div>
  </main>
</div>
</body>
</html>
