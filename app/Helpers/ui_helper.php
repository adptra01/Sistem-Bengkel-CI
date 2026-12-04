<?php

/**
 * Small view-component helper.
 *
 * CodeIgniter's `$this->include()` keeps its second argument for renderer
 * options, so per-include data is not available. This helper renders a
 * component with isolated data (saveData = false) and returns the HTML string.
 *
 * Usage inside a view:
 *   <?= ui('icon', ['name' => 'plus', 'class' => 'size-4']) ?>
 *   <?= ui('button', ['href' => '/work-orders/new', 'label' => 'Baru']) ?>
 */
if (! function_exists('ui')) {
    /**
     * @param array<string, mixed> $data
     */
    function ui(string $component, array $data = []): string
    {
        return view('components/ui/' . $component, $data, ['saveData' => false]);
    }
}
