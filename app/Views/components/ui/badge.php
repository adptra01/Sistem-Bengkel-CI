<?php
/**
 * UI badge component.
 *
 * Usage:
 *   <?= ui('badge', ['label' => 'Selesai', 'variant' => 'success']) ?>
 *
 * Variants: secondary | outline | success | warning | danger | info
 */
$label   = $label ?? '';
$variant = $variant ?? 'secondary';
$dot     = $dot ?? false;

$variants = [
    'secondary' => 'badge-secondary',
    'outline'   => 'badge-outline',
    'success'   => 'badge-success',
    'warning'   => 'badge-warning',
    'danger'    => 'badge-danger',
    'info'      => 'badge-info',
];
?>
<span class="badge <?= esc($variants[$variant] ?? $variants['secondary']) ?>">
    <?php if ($dot): ?><span class="size-1.5 rounded-full bg-current"></span><?php endif; ?>
    <?= esc($label) ?>
</span>
