<?php

declare(strict_types=1);

/**
 * Admin schedule calendar — fetch and format service events.
 */

function adminCalendarCategoryColor(string $category): string
{
    $colors = [
        'Cleaning'   => '#22c55e',
        'Education'  => '#3b82f6',
        'Health'     => '#ef4444',
        'Workshop'   => '#f59e0b',
        'Donation'   => '#8b5cf6',
        'Environment'=> '#14b8a6',
        'Food Aid'   => '#f97316',
    ];

    return $colors[$category] ?? '#64748b';
}

function adminCalendarFetchServices(mysqli $conn, int $year, int $month): array
{
    $start = sprintf('%04d-%02d-01', $year, $month);
    $end   = date('Y-m-t', strtotime($start));

    $stmt = $conn->prepare("
        SELECT
            s.id,
            s.title,
            s.description,
            s.event_date,
            s.location,
            s.start_time,
            s.end_time,
            s.slots_available,
            s.category,
            COALESCE(ap.approved_count, 0) AS approved_count,
            COALESCE(pe.pending_count, 0) AS pending_count
        FROM services s
        LEFT JOIN (
            SELECT service_id, COALESCE(SUM(pax), 0) AS approved_count
            FROM requests
            WHERE status = 'approved'
            GROUP BY service_id
        ) ap ON ap.service_id = s.id
        LEFT JOIN (
            SELECT service_id, COUNT(*) AS pending_count
            FROM requests
            WHERE status = 'pending'
            GROUP BY service_id
        ) pe ON pe.service_id = s.id
        WHERE s.event_date IS NOT NULL
          AND s.event_date <> '0000-00-00'
          AND s.event_date BETWEEN ? AND ?
        ORDER BY s.event_date ASC, s.start_time ASC
    ");
    $stmt->bind_param('ss', $start, $end);
    $stmt->execute();

    $services = [];
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $remaining = max(0, (int) $row['slots_available'] - (int) $row['approved_count']);
        $services[] = [
            'id'              => (int) $row['id'],
            'title'           => $row['title'] ?? '',
            'description'     => $row['description'] ?? '',
            'event_date'      => $row['event_date'],
            'location'        => $row['location'] ?? '',
            'start_time'      => substr((string) $row['start_time'], 0, 5),
            'end_time'        => substr((string) $row['end_time'], 0, 5),
            'slots_available' => (int) $row['slots_available'],
            'approved_count'  => (int) $row['approved_count'],
            'pending_count'   => (int) $row['pending_count'],
            'remaining_slots' => $remaining,
            'is_full'         => $remaining <= 0,
            'category'        => $row['category'] ?? 'General',
            'color'           => adminCalendarCategoryColor($row['category'] ?? ''),
        ];
    }

    return $services;
}

function adminCalendarGroupByDate(array $services): array
{
    $grouped = [];

    foreach ($services as $service) {
        $date = $service['event_date'];
        $grouped[$date][] = $service;
    }

    return $grouped;
}

function adminCalendarMonthUrl(string $basePage, int $year, int $month, array $extraQuery = []): string
{
    $query = array_merge([
        'year'  => $year,
        'month' => $month,
    ], $extraQuery);

    return $basePage . '?' . http_build_query($query);
}

function adminCalendarShiftMonth(int $year, int $month, int $delta): array
{
    $timestamp = mktime(0, 0, 0, $month + $delta, 1, $year);

    return [
        'year'  => (int) date('Y', $timestamp),
        'month' => (int) date('n', $timestamp),
    ];
}

/**
 * Build calendar view-model for admin_calendar_widget.php.
 *
 * @return array<string, mixed>
 */
function adminCalendarBuildContext(mysqli $conn, ?int $year = null, ?int $month = null): array
{
    $year  = $year ?? (int) date('Y');
    $month = $month ?? (int) date('n');

    if ($month < 1 || $month > 12) {
        $month = (int) date('n');
    }
    if ($year < 2000 || $year > 2100) {
        $year = (int) date('Y');
    }

    $services     = adminCalendarFetchServices($conn, $year, $month);
    $eventsByDate = adminCalendarGroupByDate($services);
    $monthLabel   = date('F Y', mktime(0, 0, 0, $month, 1, $year));
    $prev         = adminCalendarShiftMonth($year, $month, -1);
    $next         = adminCalendarShiftMonth($year, $month, 1);
    $todayYmd     = date('Y-m-d');
    $firstDay     = (int) date('w', mktime(0, 0, 0, $month, 1, $year));
    $daysInMonth  = (int) date('t', mktime(0, 0, 0, $month, 1, $year));

    $monthStats = [
        'total'    => count($services),
        'upcoming' => 0,
        'full'     => 0,
    ];

    foreach ($services as $service) {
        if ($service['event_date'] >= $todayYmd) {
            $monthStats['upcoming']++;
        }
        if ($service['is_full']) {
            $monthStats['full']++;
        }
    }

    $defaultSelected = $todayYmd;
    if (!isset($eventsByDate[$defaultSelected]) || substr($defaultSelected, 0, 7) !== sprintf('%04d-%02d', $year, $month)) {
        $defaultSelected = !empty($services) ? $services[0]['event_date'] : sprintf('%04d-%02d-01', $year, $month);
    }

    return [
        'year'            => $year,
        'month'           => $month,
        'services'        => $services,
        'eventsByDate'    => $eventsByDate,
        'monthLabel'      => $monthLabel,
        'prev'            => $prev,
        'next'            => $next,
        'todayYmd'        => $todayYmd,
        'leadingEmpty'    => $firstDay,
        'daysInMonth'     => $daysInMonth,
        'defaultSelected' => $defaultSelected,
        'monthStats'      => $monthStats,
        'eventsJson'      => json_encode($eventsByDate, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP),
    ];
}
