<?php

use CodeIgniter\Pager\PagerRenderer;

/**
 * Modern, theme-aware pagination.
 *
 * Rendered by Config\Pager::$templates['default_full'], so every
 * `$pager->links()` call uses the same compact layout.
 *
 * @var PagerRenderer $pager
 */
$pager->setSurroundCount(2);

$start = $pager->getPerPageStart();
$end   = $pager->getPerPageEnd();
$total = $pager->getTotal();
$pages = $pager->getPageCount();
?>
<?php if ($total !== null && $total > 0): ?>
    <div class="flex flex-col gap-3 border-t border-border px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-xs text-muted-foreground">
            Menampilkan
            <span class="font-medium text-foreground tabular-nums"><?= esc((string) $start) ?>–<?= esc((string) $end) ?></span>
            dari
            <span class="font-medium text-foreground tabular-nums"><?= esc((string) $total) ?></span>
            data
        </p>

        <?php if ($pages > 1): ?>
            <nav aria-label="Navigasi halaman" class="flex items-center gap-1">
                <?php if ($pager->hasPrevious()): ?>
                    <a href="<?= esc($pager->getPrevious(), 'attr') ?>"
                       class="inline-flex h-8 min-w-8 items-center justify-center rounded-md border border-border bg-card px-2 text-xs font-medium text-foreground transition-colors hover:bg-accent"
                       aria-label="Halaman sebelumnya">
                        <svg class="size-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    </a>
                <?php else: ?>
                    <span class="inline-flex h-8 min-w-8 items-center justify-center rounded-md border border-border bg-card px-2 text-xs font-medium text-muted-foreground opacity-40" aria-hidden="true">
                        <svg class="size-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    </span>
                <?php endif; ?>

                <?php foreach ($pager->links() as $link): ?>
                    <?php if ($link['active']): ?>
                        <span aria-current="page"
                              class="inline-flex h-8 min-w-8 items-center justify-center rounded-md border border-primary bg-primary px-2 text-xs font-semibold text-primary-foreground tabular-nums shadow-sm">
                            <?= esc((string) $link['title']) ?>
                        </span>
                    <?php else: ?>
                        <a href="<?= esc($link['uri'], 'attr') ?>"
                           class="inline-flex h-8 min-w-8 items-center justify-center rounded-md border border-border bg-card px-2 text-xs font-medium text-foreground transition-colors hover:bg-accent tabular-nums">
                            <?= esc((string) $link['title']) ?>
                        </a>
                    <?php endif; ?>
                <?php endforeach; ?>

                <?php if ($pager->hasNext()): ?>
                    <a href="<?= esc($pager->getNext(), 'attr') ?>"
                       class="inline-flex h-8 min-w-8 items-center justify-center rounded-md border border-border bg-card px-2 text-xs font-medium text-foreground transition-colors hover:bg-accent"
                       aria-label="Halaman berikutnya">
                        <svg class="size-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </a>
                <?php else: ?>
                    <span class="inline-flex h-8 min-w-8 items-center justify-center rounded-md border border-border bg-card px-2 text-xs font-medium text-muted-foreground opacity-40" aria-hidden="true">
                        <svg class="size-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </span>
                <?php endif; ?>
            </nav>
        <?php endif; ?>
    </div>
<?php endif; ?>
