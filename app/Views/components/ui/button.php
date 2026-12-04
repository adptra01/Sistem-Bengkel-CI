<?php
/**
 * UI button component (shadcn-inspired).
 *
 * Usage:
 *   <?= ui('button', [
 *       'href' => '/work-orders/new',
 *       'label' => 'Work Order Baru',
 *       'icon' => 'plus',
 *   ]) ?>
 *
 * Variants: primary | outline | ghost | danger
 * Sizes:    md | sm
 * Pass $iconOnly = true for an icon-only button (requires ariaLabel).
 */
$href      = $href ?? null;
$label     = $label ?? '';
$variant   = $variant ?? 'primary';
$size      = $size ?? 'md';
$icon      = $icon ?? null;
$iconAfter = $iconAfter ?? null;
$iconOnly  = $iconOnly ?? false;
$type      = $type ?? 'button';
$class     = $class ?? '';
$attrs     = $attrs ?? '';
$ariaLabel = $ariaLabel ?? ($iconOnly ? strip_tags($label) : null);

$variants = [
    'primary' => 'btn-primary',
    'outline' => 'btn-outline',
    'ghost'   => 'btn-ghost',
    'danger'  => 'btn-danger',
];
$classes = 'btn ' . ($variants[$variant] ?? $variants['primary']);
if ($size === 'sm') {
    $classes .= ' btn-sm';
}
if ($iconOnly) {
    $classes .= ' btn-icon';
}
if ($class !== '') {
    $classes .= ' ' . $class;
}
?>
<?php if ($href !== null): ?>
    <a href="<?= esc($href) ?>" class="<?= esc($classes) ?>"<?= $ariaLabel ? ' aria-label="' . esc($ariaLabel) . '"' : '' ?><?= $attrs ? ' ' . $attrs : '' ?>>
        <?php if ($icon): ?><?= ui('icon', ['name' => $icon, 'class' => 'size-4']) ?><?php endif; ?>
        <?php if (! $iconOnly): ?><span><?= esc($label) ?></span><?php endif; ?>
        <?php if ($iconAfter): ?><?= ui('icon', ['name' => $iconAfter, 'class' => 'size-4']) ?><?php endif; ?>
    </a>
<?php else: ?>
    <button type="<?= esc($type) ?>" class="<?= esc($classes) ?>"<?= $ariaLabel ? ' aria-label="' . esc($ariaLabel) . '"' : '' ?><?= $attrs ? ' ' . $attrs : '' ?>>
        <?php if ($icon): ?><?= ui('icon', ['name' => $icon, 'class' => 'size-4']) ?><?php endif; ?>
        <?php if (! $iconOnly): ?><span><?= esc($label) ?></span><?php endif; ?>
        <?php if ($iconAfter): ?><?= ui('icon', ['name' => $iconAfter, 'class' => 'size-4']) ?><?php endif; ?>
    </button>
<?php endif; ?>
