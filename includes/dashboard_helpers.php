<?php

function timeGreeting(): string
{
    $hour = (int) date('G');

    if ($hour < 12) {
        return 'Good morning';
    }
    if ($hour < 17) {
        return 'Good afternoon';
    }

    return 'Good evening';
}

function timeAgo(string $datetime): string
{
    $timestamp = strtotime($datetime);
    if ($timestamp === false) {
        return '';
    }

    $diff = time() - $timestamp;

    if ($diff < 60) {
        return 'Just now';
    }
    if ($diff < 3600) {
        return (int) floor($diff / 60) . 'm ago';
    }
    if ($diff < 86400) {
        return (int) floor($diff / 3600) . 'h ago';
    }
    if ($diff < 604800) {
        return (int) floor($diff / 86400) . 'd ago';
    }

    return date('j M', $timestamp);
}

function userImpactScore(int $approved, int $pending): int
{
    return min(100, ($approved * 15) + ($pending * 5));
}

function userImpactLevel(int $score): string
{
    if ($score >= 75) {
        return 'Community Champion';
    }
    if ($score >= 40) {
        return 'Active Volunteer';
    }
    if ($score >= 15) {
        return 'Getting Started';
    }

    return 'New Member';
}

/**
 * @return array<int, array{icon: string, label: string, tip: string, earned: bool}>
 */
function userAchievementBadges(int $approved): array
{
    return [
        [
            'icon' => 'bi-compass',
            'label' => 'Explorer',
            'tip' => 'Browse community programmes',
            'earned' => true,
        ],
        [
            'icon' => 'bi-seedling',
            'label' => 'First Step',
            'tip' => 'Get your first approval',
            'earned' => $approved >= 1,
        ],
        [
            'icon' => 'bi-heart-fill',
            'label' => 'Active Volunteer',
            'tip' => '2+ approved programmes',
            'earned' => $approved >= 2,
        ],
        [
            'icon' => 'bi-award-fill',
            'label' => 'Champion',
            'tip' => '4+ approved programmes',
            'earned' => $approved >= 4,
        ],
    ];
}

function daysUntil(string $date): int
{
    $today = new DateTime('today');
    $target = new DateTime($date);

    return (int) $today->diff($target)->format('%r%a');
}

function serviceImageSrc(?string $image): string
{
    $path = ($image !== null && $image !== '') ? $image : 'uploads/default.jpg';

    return '../' . ltrim($path, '/');
}
