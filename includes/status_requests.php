<?php

/**
 * Shared data helpers for user status request pages.
 */

/** Normalize a service image path for user-facing pages. */
function normalizeServiceImagePath(string $image, string $prefix = '../'): string
{
    $img = trim($image);

    if ($img === '') {
        return $prefix . 'uploads/default.jpg';
    }

    if (str_starts_with($img, 'uploads/') || str_starts_with($img, 'uploads\\')) {
        return $prefix . $img;
    }

    return $prefix . 'uploads/' . basename($img);
}

function statusRequestCounts(mysqli $conn, int $userId): array
{
    $counts = ['pending' => 0, 'approved' => 0, 'rejected' => 0];

    $stmt = $conn->prepare("
        SELECT status, COUNT(*) AS total
        FROM requests
        WHERE user_id = ?
        GROUP BY status
    ");
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $status = strtolower(trim($row['status'] ?? ''));
        if (isset($counts[$status])) {
            $counts[$status] = (int) $row['total'];
        }
    }

    return $counts;
}

function fetchStatusRequests(mysqli $conn, int $userId, string $status): array
{
    $allowed = ['pending', 'approved', 'rejected'];
    if (!in_array($status, $allowed, true)) {
        return [];
    }

    $stmt = $conn->prepare("
        SELECT
            r.id,
            r.status,
            r.created_at,
            r.approved_at,
            r.rejected_at,
            s.title,
            s.location,
            s.event_date,
            s.start_time,
            s.end_time,
            s.category,
            s.image
        FROM requests r
        JOIN services s ON s.id = r.service_id
        WHERE r.user_id = ?
        AND r.status = ?
        ORDER BY r.created_at DESC
    ");
    $stmt->bind_param('is', $userId, $status);
    $stmt->execute();
    $result = $stmt->get_result();

    $requests = [];

    while ($row = $result->fetch_assoc()) {
        $img = trim($row['image'] ?? '');

        $requests[] = [
            'id'          => (int) $row['id'],
            'title'       => $row['title'],
            'status'      => strtolower(trim($row['status'])),
            'created_at'  => $row['created_at'],
            'approved_at' => $row['approved_at'],
            'rejected_at' => $row['rejected_at'],
            'location'    => $row['location'],
            'event_date'  => $row['event_date'],
            'start_time'  => $row['start_time'],
            'end_time'    => $row['end_time'],
            'category'    => $row['category'],
            'image'       => normalizeServiceImagePath($img),
        ];
    }

    return $requests;
}

/**
 * Fetch all requests for a user (any status), with counts.
 *
 * @return array{requests: list<array<string, mixed>>, counts: array<string, int>}
 */
function fetchAllUserRequests(mysqli $conn, int $userId): array
{
    $stmt = $conn->prepare("
        SELECT
            r.id,
            r.status,
            r.created_at,
            s.title,
            s.location,
            s.event_date,
            s.start_time,
            s.end_time,
            s.category,
            s.image
        FROM requests r
        JOIN services s ON s.id = r.service_id
        WHERE r.user_id = ?
        ORDER BY r.created_at DESC
    ");
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $result = $stmt->get_result();

    $requests = [];
    $counts   = ['all' => 0, 'pending' => 0, 'approved' => 0, 'rejected' => 0];

    while ($row = $result->fetch_assoc()) {
        $status = strtolower(trim($row['status'] ?? 'pending'));
        if (!isset($counts[$status])) {
            $status = 'pending';
        }

        $counts['all']++;
        $counts[$status]++;

        $requests[] = [
            'id'         => (int) $row['id'],
            'title'      => $row['title'],
            'status'     => $status,
            'created_at' => $row['created_at'],
            'location'   => $row['location'],
            'event_date' => $row['event_date'],
            'start_time' => $row['start_time'],
            'end_time'   => $row['end_time'],
            'category'   => $row['category'],
            'image'      => normalizeServiceImagePath(trim($row['image'] ?? '')),
        ];
    }

    return ['requests' => $requests, 'counts' => $counts];
}

function statusPageConfig(string $status): array
{
    $configs = [
        'approved' => [
            'title'       => 'Approved Requests',
            'badge'       => 'Confirmed',
            'badge_icon'  => 'bi-check-circle-fill',
            'description' => 'Programmes you are confirmed to join. Check event details below.',
            'message'     => 'You are confirmed for this programme. See you there!',
            'empty_title' => 'No approved requests yet',
            'empty_text'  => 'Once the admin approves your application, it will appear here with full event details.',
            'empty_cta'   => 'Browse Services',
            'empty_link'  => 'services.php',
            'status_icon' => 'bi-check-circle-fill',
        ],
        'pending' => [
            'title'       => 'Pending Requests',
            'badge'       => 'Under Review',
            'badge_icon'  => 'bi-hourglass-split',
            'description' => 'Applications waiting for admin review. We will notify you when there is an update.',
            'message'     => 'Your application is being reviewed by the admin team.',
            'empty_title' => 'No pending requests',
            'empty_text'  => 'You have no applications awaiting approval right now.',
            'empty_cta'   => 'Apply for a Service',
            'empty_link'  => 'services.php',
            'status_icon' => 'bi-hourglass-split',
        ],
        'rejected' => [
            'title'       => 'Rejected Requests',
            'badge'       => 'Not Approved',
            'badge_icon'  => 'bi-x-circle-fill',
            'description' => 'Applications that were not approved. You can apply for other community programmes.',
            'message'     => 'This application was not approved. Feel free to explore other programmes.',
            'empty_title' => 'No rejected requests',
            'empty_text'  => 'Good news — none of your applications have been rejected.',
            'empty_cta'   => 'View All Requests',
            'empty_link'  => 'user_requests.php',
            'status_icon' => 'bi-x-circle-fill',
        ],
    ];

    return $configs[$status] ?? $configs['pending'];
}

function renderStatusNav(string $active, array $counts): void
{
    $links = [
        'pending'  => ['label' => 'Pending',  'href' => 'pending.php'],
        'approved' => ['label' => 'Approved', 'href' => 'approved.php'],
        'rejected' => ['label' => 'Rejected', 'href' => 'rejected.php'],
    ];

    echo '<nav class="status-nav" aria-label="Request status">';

    foreach ($links as $key => $link) {
        $isActive = $key === $active ? ' active' : '';
        echo '<a href="' . htmlspecialchars($link['href']) . '" class="status-nav-link' . $isActive . '">';
        echo htmlspecialchars($link['label']);
        echo '<span class="status-nav-count">' . (int) ($counts[$key] ?? 0) . '</span>';
        echo '</a>';
    }

    echo '<a href="user_requests.php" class="status-nav-link">All Requests</a>';
    echo '</nav>';
}

function renderStatusRequestCards(array $requests, array $config, string $status): void
{
    $statusLabel = ucfirst($status);

    foreach ($requests as $req) {
        echo '<article class="request-card">';
        echo '<img src="' . htmlspecialchars($req['image']) . '" alt="" class="request-thumb">';
        echo '<div class="request-body">';
        echo '<div class="request-top">';
        echo '<div class="request-title">' . htmlspecialchars($req['title']) . '</div>';
        echo '<span class="status-badge ' . htmlspecialchars($status) . '">';
        echo '<i class="bi ' . htmlspecialchars($config['status_icon']) . '"></i> ';
        echo htmlspecialchars($statusLabel);
        echo '</span></div>';

        if (!empty($req['category'])) {
            echo '<span class="category-badge">' . htmlspecialchars($req['category']) . '</span>';
        }

        echo '<p class="status-message">' . htmlspecialchars($config['message']) . '</p>';

        echo '<div class="request-meta">';
        if (!empty($req['location'])) {
            echo '<span><i class="bi bi-geo-alt"></i>' . htmlspecialchars($req['location']) . '</span>';
        }
        if (!empty($req['event_date']) && $req['event_date'] !== '0000-00-00') {
            echo '<span><i class="bi bi-calendar-event"></i>' . date('j M Y', strtotime($req['event_date'])) . '</span>';
        }
        if (!empty($req['start_time']) && !empty($req['end_time'])) {
            echo '<span><i class="bi bi-clock"></i>';
            echo date('g:i A', strtotime($req['start_time'])) . ' – ';
            echo date('g:i A', strtotime($req['end_time']));
            echo '</span>';
        }
        echo '</div>';

        echo '<div class="request-applied">';
        echo 'Applied ' . date('j M Y, g:i A', strtotime($req['created_at']));
        echo ' · Request #' . (int) $req['id'];
        echo '</div>';

        echo '</div></article>';
    }
}
