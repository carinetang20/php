<?php

declare(strict_types=1);

function adminServiceCategories(): array
{
    return [
        ['value' => 'Cleaning',  'icon' => 'bi-brush'],
        ['value' => 'Education', 'icon' => 'bi-book'],
        ['value' => 'Health',    'icon' => 'bi-heart-pulse'],
        ['value' => 'Workshop',  'icon' => 'bi-tools'],
        ['value' => 'Donation',  'icon' => 'bi-gift'],
    ];
}

function adminServiceCategoryValues(): array
{
    return array_column(adminServiceCategories(), 'value');
}
