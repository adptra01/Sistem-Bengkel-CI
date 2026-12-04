<?php
/**
 * KPI card used by the dashboard.
 *
 * Usage:
 *   <?= ui('kpi-card', [
 *       'id' => 'kpi-sales',
 *       'label' => 'Pendapatan Hari Ini',
 *       'value' => 'Rp 0',
 *       'hint' => 'Invoice terbayar',
 *       'icon' => 'wallet',
 *       'tone' => 'success',
 *   ]) ?>
 *
 * Tones: primary | success | warning | danger
 */
$id    = $id ?? null;
$label = $label ?? '';
$value = $value ?? '0';
$hint  = $hint ?? null;
$icon  = $icon ?? 'info';
$tone  = $tone ?? 'primary';

$tones = [
    'primary' => 'bg-primary/10 text-primary',
    'success' => 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400',
    'warning' => 'bg-amber-500/10 text-amber-600 dark:text-amber-400',
    'danger'  => 'bg-rose-500/10 text-rose-600 dark:text-rose-400',
];
?>
<div<?= $id ? ' id="' . esc($id) . '"' : '' ?> class="card p-5">
    <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
            <p class="text-sm font-medium text-muted-foreground"><?= esc($label) ?></p>
            <p class="mt-2 truncate text-2xl font-bold tracking-tight text-foreground tabular-nums"><?= esc($value) ?></p>
        </div>
        <div class="grid size-10 shrink-0 place-items-center rounded-lg <?= esc($tones[$tone] ?? $tones['primary']) ?>">
            <?= ui('icon', ['name' => $icon, 'class' => 'size-5']) ?>
        </div>
    </div>
    <?php if ($hint): ?>
        <p class="mt-2 text-xs text-muted-foreground"><?= esc($hint) ?></p>
    <?php endif; ?>
</div>
