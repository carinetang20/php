<?php

declare(strict_types=1);

if (!isset($pagination, $paginationUrlBuilder) || !is_array($pagination)) {
    return;
}

if (($pagination['total_pages'] ?? 1) <= 1) {
    return;
}

$pageNumbers = paginationPageNumbers((int) $pagination['page'], (int) $pagination['total_pages']);
$prevUrl     = $paginationUrlBuilder((int) $pagination['prev_page']);
$nextUrl     = $paginationUrlBuilder((int) $pagination['next_page']);
?>

<nav class="cc-pagination" aria-label="Pagination">
    <p class="cc-pagination-summary">
        Showing
        <strong><?= (int) $pagination['start_item'] ?>–<?= (int) $pagination['end_item'] ?></strong>
        of
        <strong><?= (int) $pagination['total_items'] ?></strong>
    </p>

    <div class="cc-pagination-controls">
        <?php if ($pagination['has_prev']): ?>
            <a href="<?= htmlspecialchars($prevUrl) ?>" class="cc-page-btn" aria-label="Previous page">
                <i class="bi bi-chevron-left"></i>
                <span>Prev</span>
            </a>
        <?php else: ?>
            <span class="cc-page-btn is-disabled" aria-hidden="true">
                <i class="bi bi-chevron-left"></i>
                <span>Prev</span>
            </span>
        <?php endif; ?>

        <div class="cc-page-numbers">
            <?php foreach ($pageNumbers as $pageNumber): ?>
                <?php if ($pageNumber === '...'): ?>
                    <span class="cc-page-ellipsis">…</span>
                <?php else: ?>
                    <?php
                    $pageInt = (int) $pageNumber;
                    $isActive = $pageInt === (int) $pagination['page'];
                    ?>
                    <?php if ($isActive): ?>
                        <span class="cc-page-number is-active" aria-current="page"><?= $pageInt ?></span>
                    <?php else: ?>
                        <a href="<?= htmlspecialchars($paginationUrlBuilder($pageInt)) ?>"
                           class="cc-page-number"
                           aria-label="Page <?= $pageInt ?>">
                            <?= $pageInt ?>
                        </a>
                    <?php endif; ?>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>

        <?php if ($pagination['has_next']): ?>
            <a href="<?= htmlspecialchars($nextUrl) ?>" class="cc-page-btn" aria-label="Next page">
                <span>Next</span>
                <i class="bi bi-chevron-right"></i>
            </a>
        <?php else: ?>
            <span class="cc-page-btn is-disabled" aria-hidden="true">
                <span>Next</span>
                <i class="bi bi-chevron-right"></i>
            </span>
        <?php endif; ?>
    </div>
</nav>

<style>
.cc-pagination {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 14px;
    margin: 1.75rem 0 0.5rem;
    padding-top: 0.25rem;
}

.cc-pagination-summary {
    margin: 0;
    font-size: 0.88rem;
}

.dark-theme .cc-pagination-summary { color: #94a3b8; }
.light-theme .cc-pagination-summary { color: #64748b; }

.cc-pagination-summary strong { color: #22c55e; }

.cc-pagination-controls {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    justify-content: center;
}

.cc-page-numbers {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
    justify-content: center;
}

.cc-page-btn,
.cc-page-number {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    min-height: 40px;
    padding: 0 14px;
    border-radius: 12px;
    font-size: 0.86rem;
    font-weight: 600;
    text-decoration: none;
    transition: 0.2s ease;
}

.dark-theme .cc-page-btn,
.dark-theme .cc-page-number {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.1);
    color: #e2e8f0;
}

.light-theme .cc-page-btn,
.light-theme .cc-page-number {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    color: #334155;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
}

.cc-page-number {
    min-width: 40px;
    padding: 0 10px;
}

.cc-page-btn:hover,
.cc-page-number:hover {
    border-color: rgba(34, 197, 94, 0.35);
    color: #22c55e;
}

.cc-page-number.is-active,
.cc-page-btn.is-active {
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    border-color: transparent;
    color: #ffffff;
    box-shadow: 0 8px 20px rgba(34, 197, 94, 0.25);
}

.cc-page-btn.is-disabled,
.cc-page-number.is-disabled {
    opacity: 0.45;
    pointer-events: none;
}

.cc-page-ellipsis {
    min-width: 24px;
    text-align: center;
    font-size: 0.9rem;
    opacity: 0.65;
}

@media (max-width: 576px) {
    .cc-page-btn span {
        display: none;
    }

    .cc-page-btn {
        min-width: 40px;
        padding: 0 10px;
    }
}
</style>
