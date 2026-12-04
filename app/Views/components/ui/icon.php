<?php
/**
 * UI icon component.
 *
 * Usage:
 *   <?= ui('icon', ['name' => 'dashboard', 'class' => 'size-5']) ?>
 *
 * Icons are outline (Heroicons-style) paths so they inherit currentColor and
 * work in both light and dark themes. Unknown names fall back to a circle.
 */
$name   = $name ?? 'circle';
$class  = $class ?? 'size-5';
$stroke = $stroke ?? 1.8;

$icons = require __DIR__ . '/icon-paths.php';
?>
<svg class="<?= esc($class) ?>" fill="none" stroke="currentColor" stroke-width="<?= esc((string) $stroke) ?>" viewBox="0 0 24 24" aria-hidden="true">
    <?php foreach (($icons[$name] ?? $icons['circle']) as $path): ?>
        <path stroke-linecap="round" stroke-linejoin="round" d="<?= esc($path) ?>"/>
    <?php endforeach; ?>
</svg>
