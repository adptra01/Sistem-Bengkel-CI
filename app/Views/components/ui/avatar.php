<?php
/**
 * UI avatar component. Renders a remote image when $src is provided, otherwise
 * deterministic initials on a tinted background.
 */
$name  = $name ?? 'User';
$src   = $src ?? null;
$size  = $size ?? 'md';
$class = $class ?? '';

$sizes = [
    'sm' => 'size-8 text-xs',
    'md' => 'size-9 text-sm',
    'lg' => 'size-12 text-base',
];
$words    = preg_split('/\s+/', trim((string) $name)) ?: [];
$initials = '';
foreach (array_slice($words, 0, 2) as $word) {
    $initials .= mb_strtoupper(mb_substr($word, 0, 1));
}
$initials = $initials !== '' ? $initials : 'U';
?>
<?php if ($src): ?>
    <img src="<?= esc($src) ?>" alt="<?= esc($name) ?>" class="rounded-full object-cover <?= esc($sizes[$size] ?? $sizes['md']) ?> <?= esc($class) ?>">
<?php else: ?>
    <span class="inline-grid place-items-center rounded-full bg-primary/10 font-semibold text-primary ring-1 ring-inset ring-primary/15 <?= esc($sizes[$size] ?? $sizes['md']) ?> <?= esc($class) ?>" aria-hidden="true"><?= esc($initials) ?></span>
<?php endif; ?>
