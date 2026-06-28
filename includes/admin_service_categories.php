<?php

declare(strict_types=1);

function adminServiceCategoryIcon(string $category): string
{
    $icons = [
        'Cleaning'       => 'bi-brush',
        'Education'      => 'bi-book',
        'Health'         => 'bi-heart-pulse',
        'Workshop'       => 'bi-tools',
        'Donation'       => 'bi-gift',
        'Environment'    => 'bi-tree',
        'Food Aid'       => 'bi-basket',
        'Social Welfare' => 'bi-people',
        'Animal Welfare' => 'bi-heart',
        'Arts & Culture' => 'bi-palette',
    ];

    return $icons[$category] ?? 'bi-tag';
}

function adminServiceCategories(?mysqli $conn = null): array
{
    $defaults = [
        'Cleaning', 'Education', 'Health', 'Workshop', 'Donation',
        'Environment', 'Food Aid', 'Social Welfare', 'Animal Welfare', 'Arts & Culture',
    ];

    $values = $defaults;

    if ($conn instanceof mysqli) {
        $result = $conn->query("
            SELECT DISTINCT category FROM services
            WHERE category IS NOT NULL AND category != ''
            ORDER BY category
        ");
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $values[] = $row['category'];
            }
        }
    }

    $values = array_values(array_unique($values));
    sort($values);

    return array_map(static function (string $value): array {
        return [
            'value' => $value,
            'icon'  => adminServiceCategoryIcon($value),
        ];
    }, $values);
}

function adminServiceCategoryValues(?mysqli $conn = null): array
{
    return array_column(adminServiceCategories($conn), 'value');
}
