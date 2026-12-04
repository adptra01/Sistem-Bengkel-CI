<?php
/**
 * UI empty state component.
 *
 * Usage:
 *   <?= ui('empty-state', [
 *       'icon' => 'work-order',
 *       'title' => 'Belum ada work order',
 *       'description' => 'Work order baru akan muncul di sini.',
 *       'actionHref' => '/work-orders/new',
 *       'actionLabel' => 'Buat Work Order',
 *   ]) ?>
 */
$icon        = $icon ?? 'info';
$title       = $title ?? 'Belum ada data';
$description = $description ?? null;
$actionHref  = $actionHref ?? null;
$actionLabel = $actionLabel ?? null;
?>
<div class="flex flex-col items-center justify-center px-6 py-12 text-center">
    <div class="mb-4 grid size-11 place-items-center rounded-full bg-muted text-muted-foreground">
        <?= ui('icon', ['name' => $icon, 'class' => 'size-5']) ?>
    </div>
    <p class="text-sm font-medium text-foreground"><?= esc($title) ?></p>
    <?php if ($description): ?>
        <p class="mt-1 max-w-sm text-sm text-muted-foreground"><?= esc($description) ?></p>
    <?php endif; ?>
    <?php if ($actionHref && $actionLabel): ?>
        <div class="mt-4">
            <?= ui('button', [
                'href' => $actionHref,
                'label' => $actionLabel,
                'variant' => 'outline',
                'size' => 'sm',
                'icon' => 'plus',
            ]) ?>
        </div>
    <?php endif; ?>
</div>
