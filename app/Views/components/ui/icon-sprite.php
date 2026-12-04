<?php
/**
 * Hidden SVG sprite for icons rendered dynamically by Alpine (e.g. command
 * palette results). Static icons should use the inline `icon` component.
 */
$icons = require __DIR__ . '/icon-paths.php';
?>
<svg xmlns="http://www.w3.org/2000/svg" class="absolute h-0 w-0 overflow-hidden" aria-hidden="true" focusable="false">
    <?php foreach ($icons as $name => $paths): ?>
        <symbol id="ui-icon-<?= esc($name) ?>" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <?php foreach ($paths as $d): ?>
                <path stroke-linecap="round" stroke-linejoin="round" d="<?= esc($d) ?>"/>
            <?php endforeach; ?>
        </symbol>
    <?php endforeach; ?>
</svg>
