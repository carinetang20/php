<?php

declare(strict_types=1);

/**
 * Read the current page from the query string.
 */
function paginationCurrentPage(): int
{
    return max(1, (int) ($_GET['page'] ?? 1));
}

/**
 * Build pagination metadata after the total item count is known.
 *
 * @return array{
 *     page: int,
 *     per_page: int,
 *     total_items: int,
 *     total_pages: int,
 *     offset: int,
 *     has_prev: bool,
 *     has_next: bool,
 *     prev_page: int,
 *     next_page: int,
 *     start_item: int,
 *     end_item: int
 * }
 */
function buildPaginationMeta(int $totalItems, int $page, int $perPage): array
{
    $perPage    = max(1, $perPage);
    $totalPages = max(1, (int) ceil($totalItems / $perPage));
    $page       = min(max(1, $page), $totalPages);
    $offset     = ($page - 1) * $perPage;

    return [
        'page'        => $page,
        'per_page'    => $perPage,
        'total_items' => $totalItems,
        'total_pages' => $totalPages,
        'offset'      => $offset,
        'has_prev'    => $page > 1,
        'has_next'    => $page < $totalPages,
        'prev_page'   => max(1, $page - 1),
        'next_page'   => min($totalPages, $page + 1),
        'start_item'  => $totalItems > 0 ? $offset + 1 : 0,
        'end_item'    => min($offset + $perPage, $totalItems),
    ];
}

/**
 * Build a page URL while preserving active filters.
 *
 * @param array<string, scalar|null> $queryParams
 */
function paginationUrl(string $script, array $queryParams, int $page): string
{
    $params = $queryParams;

    if ($page > 1) {
        $params['page'] = $page;
    } else {
        unset($params['page']);
    }

    $params = array_filter(
        $params,
        static fn ($value): bool => $value !== null && $value !== ''
    );

    return $params === [] ? $script : $script . '?' . http_build_query($params);
}

/**
 * Page numbers to display, with ellipsis markers where needed.
 *
 * @return list<int|string>
 */
function paginationPageNumbers(int $currentPage, int $totalPages): array
{
    if ($totalPages <= 1) {
        return [];
    }

    if ($totalPages <= 7) {
        return range(1, $totalPages);
    }

    $pages = [1];
    $start = max(2, $currentPage - 1);
    $end   = min($totalPages - 1, $currentPage + 1);

    if ($start > 2) {
        $pages[] = '...';
    }

    for ($page = $start; $page <= $end; $page++) {
        $pages[] = $page;
    }

    if ($end < $totalPages - 1) {
        $pages[] = '...';
    }

    $pages[] = $totalPages;

    return $pages;
}
