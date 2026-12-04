<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
  $fmt = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
  $statusMap = [
      'draft'       => ['label' => 'Draft', 'variant' => 'secondary'],
      'pending'     => ['label' => 'Dikerjakan', 'variant' => 'warning'],
      'in_progress' => ['label' => 'Dikerjakan', 'variant' => 'info'],
      'completed'   => ['label' => 'Selesai', 'variant' => 'success'],
      'invoiced'    => ['label' => 'Invoiced', 'variant' => 'info'],
      'cancelled'   => ['label' => 'Batal', 'variant' => 'danger'],
  ];
  $totalRev = (float) $serviceRev + (float) $partRev;
  $svcPct = $totalRev > 0 ? round(($serviceRev / $totalRev) * 100) : 0;
  $partPct = $totalRev > 0 ? 100 - $svcPct : 0;
  $todayLabel = date('d M Y', strtotime($today));
  $weekLabel = date('d M', strtotime($weekStart)) . ' – ' . date('d M Y', strtotime($today));
?>
<div x-data="dashboard()" class="space-y-6">

  <!-- Page header -->
  <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
    <div>
      <div class="flex items-center gap-2">
        <span class="badge badge-info">
          <span class="size-1.5 rounded-full bg-current"></span>
          Live dashboard
        </span>
        <span class="text-xs text-muted-foreground"><?= esc($todayLabel) ?></span>
      </div>
      <h2 class="mt-2 text-2xl font-bold tracking-tight text-foreground">Ringkasan Operasional</h2>
      <p class="mt-1 text-sm text-muted-foreground">Pantau pendapatan, work order aktif, dan stok kritis bengkel.</p>
    </div>
    <div class="flex flex-wrap items-center gap-2">
      <span class="hidden items-center gap-1.5 text-xs text-muted-foreground sm:flex" aria-live="polite">
        <span class="size-1.5 rounded-full" :class="refreshError ? 'bg-rose-500' : (refreshing ? 'bg-amber-500' : 'bg-emerald-500')"></span>
        <span x-text="refreshError ? 'Gagal memperbarui' : (refreshing ? 'Memperbarui...' : 'Diperbarui ' + lastUpdated)"></span>
      </span>
      <button type="button" @click="refresh()" :disabled="refreshing"
              class="btn btn-outline btn-sm" aria-label="Perbarui data dashboard">
        <span :class="refreshing ? 'animate-spin' : ''"><?= ui('icon', ['name' => 'refresh', 'class' => 'size-4']) ?></span>
        <span x-text="refreshing ? 'Memuat...' : 'Perbarui'"></span>
      </button>
      <?= ui('button', [
          'href' => '/work-orders/new',
          'label' => 'Work Order Baru',
          'icon' => 'plus',
          'size' => 'sm',
      ]) ?>
    </div>
  </div>

  <!-- Refresh error -->
  <div x-cloak x-show="refreshError" x-transition
       class="flex items-start gap-3 rounded-lg border border-rose-500/25 bg-rose-500/10 px-4 py-3 text-sm text-rose-800 dark:text-rose-300" role="alert">
    <?= ui('icon', ['name' => 'alert', 'class' => 'size-5 shrink-0 text-rose-500']) ?>
    <div class="flex-1">
      <p class="font-medium">Data dashboard gagal diperbarui.</p>
      <p class="mt-0.5 text-xs opacity-80">Periksa koneksi Anda, lalu coba lagi. Data yang tampil mungkin sudah tidak terbaru.</p>
    </div>
    <button type="button" @click="refresh()" class="btn btn-sm btn-outline">Coba lagi</button>
  </div>

  <!-- KPI cards (partial refresh target) -->
  <div id="dashboard-kpis" class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <?= ui('kpi-card', [
        'id' => 'kpi-sales',
        'label' => 'Pendapatan Hari Ini',
        'value' => $fmt($salesToday),
        'hint' => 'Invoice terbayar · ' . $todayLabel,
        'icon' => 'wallet',
        'tone' => 'success',
    ]) ?>
    <?= ui('kpi-card', [
        'id' => 'kpi-active',
        'label' => 'Servis Aktif',
        'value' => (string) (int) $activeWOCount,
        'hint' => 'WO draft / pending / dikerjakan',
        'icon' => 'work-order',
        'tone' => 'primary',
    ]) ?>
    <?= ui('kpi-card', [
        'id' => 'kpi-unpaid',
        'label' => 'Invoice Belum Lunas',
        'value' => $fmt($unpaid),
        'hint' => 'Total tagihan unpaid + partial',
        'icon' => 'invoice',
        'tone' => 'warning',
    ]) ?>
    <?= ui('kpi-card', [
        'id' => 'kpi-lowstock',
        'label' => 'Stok Menipis',
        'value' => (string) (int) $lowStockCount,
        'hint' => 'Part di bawah atau sama dengan minimum',
        'icon' => 'box',
        'tone' => 'danger',
    ]) ?>
  </div>

  <!-- Quick actions -->
  <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
    <?php
      $quickActions = [
          ['href' => '/work-orders/new', 'label' => 'Work Order Baru', 'desc' => 'Servis reguler', 'icon' => 'plus'],
          ['href' => '/work-orders/new?quick=1', 'label' => 'Cek Cepat', 'desc' => 'Walk-in langsung invoice', 'icon' => 'sparkles'],
          ['href' => '/inventory/in', 'label' => 'Stok Masuk', 'desc' => 'Catat sparepart', 'icon' => 'box'],
          ['href' => '/invoices/new', 'label' => 'Buat Invoice', 'desc' => 'Dari WO selesai', 'icon' => 'invoice'],
      ];
    ?>
    <?php foreach ($quickActions as $action): ?>
      <a href="<?= esc($action['href']) ?>"
         class="group flex items-center gap-3 rounded-lg border border-border bg-card p-3.5 shadow-sm transition-colors hover:bg-accent">
        <span class="grid size-9 shrink-0 place-items-center rounded-md bg-primary/10 text-primary">
          <?= ui('icon', ['name' => $action['icon'], 'class' => 'size-4']) ?>
        </span>
        <span class="min-w-0">
          <span class="block truncate text-sm font-medium text-foreground"><?= esc($action['label']) ?></span>
          <span class="block truncate text-xs text-muted-foreground"><?= esc($action['desc']) ?></span>
        </span>
        <span class="ml-auto text-muted-foreground transition-transform group-hover:translate-x-0.5">
          <?= ui('icon', ['name' => 'chevron-right', 'class' => 'size-4']) ?>
        </span>
      </a>
    <?php endforeach; ?>
  </div>

  <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
    <!-- Active work orders -->
    <section class="card overflow-hidden xl:col-span-2" aria-labelledby="active-wo-title">
      <div class="card-header flex-row items-center justify-between gap-3">
        <div class="min-w-0">
          <h2 id="active-wo-title" class="card-title">Work Order Aktif</h2>
          <p class="card-description">Draft, pending, dan sedang dikerjakan</p>
        </div>
        <a href="/work-orders" class="btn btn-ghost btn-sm shrink-0">
          Lihat semua
          <?= ui('icon', ['name' => 'arrow-right', 'class' => 'size-4']) ?>
        </a>
      </div>

      <?php if (! empty($activeWOs)): ?>
        <div class="flex flex-col gap-2 border-b border-border px-5 py-3 sm:flex-row sm:items-center sm:justify-between">
          <div class="relative w-full sm:max-w-xs">
            <?= ui('icon', ['name' => 'search', 'class' => 'pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-muted-foreground']) ?>
            <input type="search" x-model="query" placeholder="Filter plat, pelanggan, atau no. WO..."
                   class="input h-9 pl-9" aria-label="Filter work order aktif">
          </div>
          <p class="text-xs text-muted-foreground" aria-live="polite">
            <span x-text="visibleRows()"></span> dari <?= count($activeWOs) ?> WO
          </p>
        </div>
      <?php endif; ?>

      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead class="bg-muted/50 text-muted-foreground">
            <tr>
              <th scope="col" class="px-5 py-3 text-left font-medium">No. WO</th>
              <th scope="col" class="px-4 py-3 text-left font-medium">Kendaraan</th>
              <th scope="col" class="px-4 py-3 text-left font-medium">Pelanggan</th>
              <th scope="col" class="px-4 py-3 text-left font-medium">Status</th>
              <th scope="col" class="px-5 py-3 text-right font-medium">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-border">
            <?php foreach ($activeWOs as $wo): ?>
              <?php
                $st = $statusMap[$wo->status] ?? ['label' => $wo->status, 'variant' => 'secondary'];
                $search = strtolower(trim(($wo->wo_number ?? '') . ' ' . ($wo->customer_display_name ?? '') . ' ' . ($wo->vehicle_display_plate ?? '')));
              ?>
              <tr data-wo-row data-search="<?= esc($search) ?>"
                  x-show="rowMatches($el)" class="transition-colors hover:bg-muted/50">
                <td class="whitespace-nowrap px-5 py-3 font-medium text-foreground tabular-nums"><?= esc($wo->wo_number) ?></td>
                <td class="whitespace-nowrap px-4 py-3">
                  <div class="font-medium text-foreground"><?= esc($wo->vehicle_display_plate ?: 'Tanpa kendaraan') ?></div>
                </td>
                <td class="px-4 py-3 text-muted-foreground"><?= esc($wo->customer_display_name ?: 'Pelanggan Umum') ?></td>
                <td class="px-4 py-3">
                  <?= ui('badge', ['label' => $st['label'], 'variant' => $st['variant'], 'dot' => true]) ?>
                </td>
                <td class="px-5 py-3 text-right">
                  <a href="/work-orders/<?= esc($wo->id) ?>" class="font-medium text-primary hover:underline">Detail</a>
                </td>
              </tr>
            <?php endforeach; ?>
            <tr x-cloak x-show="query.trim() !== '' && visibleRows() === 0">
              <td colspan="5" class="px-5 py-10 text-center text-sm text-muted-foreground">
                Tidak ada WO yang cocok dengan “<span class="font-medium text-foreground" x-text="query"></span>”.
              </td>
            </tr>
          </tbody>
        </table>
        <?php if (empty($activeWOs)): ?>
          <?= ui('empty-state', [
              'icon' => 'work-order',
              'title' => 'Tidak ada work order aktif',
              'description' => 'Work order baru akan muncul di sini setelah dibuat.',
              'actionHref' => '/work-orders/new',
              'actionLabel' => 'Buat Work Order',
          ]) ?>
        <?php endif; ?>
      </div>
    </section>

    <!-- Right column -->
    <div class="space-y-6">
      <section class="card overflow-hidden" aria-labelledby="low-stock-title">
        <div class="card-header flex-row items-center justify-between gap-3">
          <div>
            <h2 id="low-stock-title" class="card-title">Stok Kritis</h2>
            <p class="card-description">Perlu segera diisi ulang</p>
          </div>
          <a href="/inventory" class="btn btn-ghost btn-sm">Inventory</a>
        </div>
        <div class="divide-y divide-border">
          <?php foreach ($lowStock as $p): ?>
            <div class="flex items-center justify-between gap-3 px-5 py-3">
              <div class="min-w-0">
                <p class="truncate text-sm font-medium text-foreground"><?= esc($p->name) ?></p>
                <p class="text-xs text-muted-foreground">
                  Min. <?= esc((string) $p->min_stock) ?> · Sisa
                  <span class="font-semibold text-rose-600 tabular-nums dark:text-rose-400"><?= esc((string) $p->stock_qty) ?></span>
                </p>
              </div>
              <a href="/inventory/in?part_id=<?= esc((string) $p->id) ?>" class="btn btn-outline btn-sm shrink-0">Restock</a>
            </div>
          <?php endforeach; ?>
          <?php if (empty($lowStock)): ?>
            <div class="px-5 py-8 text-center">
              <div class="mx-auto mb-2 grid size-9 place-items-center rounded-full bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">
                <?= ui('icon', ['name' => 'check', 'class' => 'size-4']) ?>
              </div>
              <p class="text-sm text-muted-foreground">Semua stok aman.</p>
            </div>
          <?php endif; ?>
        </div>
      </section>

      <section class="card p-5" aria-labelledby="revenue-title">
        <div class="flex items-start justify-between gap-3">
          <div>
            <h2 id="revenue-title" class="card-title">Pendapatan Minggu Ini</h2>
            <p class="card-description"><?= esc($weekLabel) ?></p>
          </div>
          <span class="badge badge-success"><?= $fmt($totalRev) ?></span>
        </div>
        <div class="mt-4 space-y-4">
          <div>
            <div class="mb-1.5 flex justify-between text-sm">
              <span class="text-muted-foreground">Jasa Servis</span>
              <span class="font-semibold text-foreground tabular-nums"><?= $fmt($serviceRev) ?></span>
            </div>
            <div class="h-2.5 overflow-hidden rounded-full bg-muted">
              <div class="h-full rounded-full bg-primary" style="width: <?= (int) $svcPct ?>%"></div>
            </div>
          </div>
          <div>
            <div class="mb-1.5 flex justify-between text-sm">
              <span class="text-muted-foreground">Sparepart</span>
              <span class="font-semibold text-foreground tabular-nums"><?= $fmt($partRev) ?></span>
            </div>
            <div class="h-2.5 overflow-hidden rounded-full bg-muted">
              <div class="h-full rounded-full bg-emerald-500" style="width: <?= (int) $partPct ?>%"></div>
            </div>
          </div>
          <div class="flex justify-between border-t border-border pt-3 text-sm">
            <span class="font-medium text-muted-foreground">Total</span>
            <span class="font-bold text-foreground tabular-nums"><?= $fmt($totalRev) ?></span>
          </div>
        </div>
      </section>
    </div>
  </div>
</div>

<script>
  function dashboard() {
    return {
      query: '',
      refreshing: false,
      refreshError: false,
      lastUpdated: '<?= esc(date('H:i')) ?>',
      timer: null,

      init() {
        this.timer = setInterval(() => {
          if (! document.hidden) this.refresh();
        }, 60000);
      },

      destroy() {
        if (this.timer) clearInterval(this.timer);
      },

      rowMatches(element) {
        const query = this.query.trim().toLowerCase();
        if (query === '') return true;
        return (element.dataset.search || '').includes(query);
      },

      visibleRows() {
        return [...this.$root.querySelectorAll('[data-wo-row]')].filter((row) => this.rowMatches(row)).length;
      },

      async refresh() {
        if (this.refreshing) return;
        this.refreshing = true;
        this.refreshError = false;

        try {
          const response = await fetch('/dashboard', {
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' },
            credentials: 'same-origin',
            cache: 'no-store',
          });
          if (! response.ok) throw new Error('HTTP ' + response.status);

          const html = await response.text();
          const doc = new DOMParser().parseFromString(html, 'text/html');
          const fresh = doc.querySelector('#dashboard-kpis');
          if (! fresh) throw new Error('KPI tidak ditemukan pada respons');

          const target = this.$root.querySelector('#dashboard-kpis');
          if (target) target.innerHTML = fresh.innerHTML;

          this.lastUpdated = new Intl.DateTimeFormat('id-ID', { hour: '2-digit', minute: '2-digit' }).format(new Date());
        } catch (error) {
          this.refreshError = true;
          console.error('Dashboard refresh failed:', error);
        } finally {
          this.refreshing = false;
        }
      },
    };
  }
</script>
<?= $this->endSection() ?>
