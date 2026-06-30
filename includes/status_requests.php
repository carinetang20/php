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
            r.service_id,
            r.status,
            r.created_at,
            r.approved_at,
            r.rejected_at,
            r.firstName,
            r.lastName,
            r.email,
            r.phone,
            r.pax,
            r.gender,
            r.age,
            r.address,
            r.emergency_contact,
            r.occupation,
            s.title,
            s.description,
            s.location,
            s.event_date,
            s.start_time,
            s.end_time,
            s.category,
            s.image,
            s.slots_available,
            s.participants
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
        $requests[] = mapUserRequestRow($row);
    }

    return $requests;
}

/** Map a joined request/service row into a normalized card payload. */
function mapUserRequestRow(array $row, ?string $statusOverride = null): array
{
    $status = $statusOverride ?? strtolower(trim($row['status'] ?? 'pending'));
    if (!in_array($status, ['pending', 'approved', 'rejected'], true)) {
        $status = 'pending';
    }

    return [
        'id'                => (int) ($row['id'] ?? 0),
        'service_id'        => (int) ($row['service_id'] ?? 0),
        'title'             => (string) ($row['title'] ?? ''),
        'description'       => trim((string) ($row['description'] ?? '')),
        'status'            => $status,
        'created_at'        => (string) ($row['created_at'] ?? ''),
        'approved_at'       => $row['approved_at'] ?? null,
        'rejected_at'       => $row['rejected_at'] ?? null,
        'firstName'         => (string) ($row['firstName'] ?? ''),
        'lastName'          => (string) ($row['lastName'] ?? ''),
        'email'             => (string) ($row['email'] ?? ''),
        'phone'             => (string) ($row['phone'] ?? ''),
        'pax'               => (int) ($row['pax'] ?? 1),
        'gender'            => (string) ($row['gender'] ?? ''),
        'age'               => (int) ($row['age'] ?? 0),
        'address'           => (string) ($row['address'] ?? ''),
        'emergency_contact' => (string) ($row['emergency_contact'] ?? ''),
        'occupation'        => (string) ($row['occupation'] ?? ''),
        'location'          => (string) ($row['location'] ?? ''),
        'event_date'        => (string) ($row['event_date'] ?? ''),
        'start_time'        => (string) ($row['start_time'] ?? ''),
        'end_time'          => (string) ($row['end_time'] ?? ''),
        'category'          => (string) ($row['category'] ?? ''),
        'slots_available'   => (int) ($row['slots_available'] ?? 0),
        'participants'      => (int) ($row['participants'] ?? 0),
        'image'             => normalizeServiceImagePath(trim((string) ($row['image'] ?? ''))),
    ];
}

/** Status labels, icons, and user-facing messages for request cards. */
function userRequestStatusMeta(string $status): array
{
    $meta = [
        'pending' => [
            'label'   => 'Pending',
            'icon'    => 'bi-hourglass-split',
            'message' => 'Your application is being reviewed by the admin team. We will notify you once there is an update.',
        ],
        'approved' => [
            'label'   => 'Approved',
            'icon'    => 'bi-check-circle-fill',
            'message' => 'You are confirmed for this programme. Please arrive on time and bring any required items.',
        ],
        'rejected' => [
            'label'   => 'Rejected',
            'icon'    => 'bi-x-circle-fill',
            'message' => 'This application was not approved. You can browse other community programmes and apply again.',
        ],
    ];

    return $meta[$status] ?? $meta['pending'];
}

/** Render one expandable user request card with full detail sections. */
function renderUserRequestCard(array $req): void
{
    $status     = $req['status'] ?? 'pending';
    $meta       = userRequestStatusMeta($status);
    $fullName   = trim(($req['firstName'] ?? '') . ' ' . ($req['lastName'] ?? ''));
    $hasDate    = !empty($req['event_date']) && $req['event_date'] !== '0000-00-00';
    $hasTime    = !empty($req['start_time']) && !empty($req['end_time']);
    $cardId     = 'req-card-' . (int) $req['id'];

    echo '<article class="ur-card ur-card--' . htmlspecialchars($status) . '"';
    echo ' data-status="' . htmlspecialchars($status) . '" id="' . htmlspecialchars($cardId) . '">';

    echo '<div class="ur-card__main">';
    echo '<div class="ur-card__media">';
    echo '<img src="' . htmlspecialchars($req['image']) . '" alt="" class="ur-card__thumb">';
    echo '<span class="ur-card__media-badge ' . htmlspecialchars($status) . '">';
    echo '<i class="bi ' . htmlspecialchars($meta['icon']) . '"></i>';
    echo htmlspecialchars($meta['label']);
    echo '</span></div>';

    echo '<div class="ur-card__content">';
    echo '<div class="ur-card__header">';
    echo '<div class="ur-card__titles">';
    echo '<h3 class="ur-card__title">' . htmlspecialchars($req['title']) . '</h3>';
    if (!empty($req['category'])) {
        echo '<span class="ur-card__category">' . htmlspecialchars($req['category']) . '</span>';
    }
    echo '</div>';
    echo '<span class="ur-card__status ' . htmlspecialchars($status) . '">';
    echo '<i class="bi ' . htmlspecialchars($meta['icon']) . '"></i>';
    echo htmlspecialchars($meta['label']);
    echo '</span></div>';

    echo '<div class="ur-card__quick-meta">';
    if (!empty($req['location'])) {
        echo '<span><i class="bi bi-geo-alt"></i>' . htmlspecialchars($req['location']) . '</span>';
    }
    if ($hasDate) {
        echo '<span><i class="bi bi-calendar-event"></i>' . date('j M Y', strtotime($req['event_date'])) . '</span>';
    }
    if ($hasTime) {
        echo '<span><i class="bi bi-clock"></i>';
        echo date('g:i A', strtotime($req['start_time'])) . ' – ';
        echo date('g:i A', strtotime($req['end_time']));
        echo '</span>';
    }
    echo '<span><i class="bi bi-people"></i>' . (int) $req['pax'] . ' participant' . ((int) $req['pax'] !== 1 ? 's' : '') . '</span>';
    echo '</div>';

    echo '<div class="ur-card__footer-row">';
    echo '<span class="ur-card__applied">';
    echo '<i class="bi bi-send"></i> Applied ' . date('j M Y, g:i A', strtotime($req['created_at']));
    echo ' · Request #' . (int) $req['id'];
    echo '</span>';
    echo '<button type="button" class="ur-card__toggle" aria-expanded="false" aria-controls="' . htmlspecialchars($cardId) . '-details">';
    echo '<span class="ur-card__toggle-label">View details</span>';
    echo '<i class="bi bi-chevron-down ur-card__toggle-icon"></i>';
    echo '</button></div>';

    echo '</div></div>';

    echo '<div class="ur-card__details" id="' . htmlspecialchars($cardId) . '-details" hidden>';
    echo '<div class="ur-card__alert ur-card__alert--' . htmlspecialchars($status) . '">';
    echo '<i class="bi ' . htmlspecialchars($meta['icon']) . '"></i>';
    echo '<span>' . htmlspecialchars($meta['message']) . '</span>';
    echo '</div>';

    echo '<div class="ur-card__detail-grid">';

    echo '<section class="ur-detail-block">';
    echo '<h4 class="ur-detail-block__title"><i class="bi bi-calendar-week"></i> Event Details</h4>';
    echo '<dl class="ur-detail-list">';
    if (!empty($req['description'])) {
        echo '<div class="ur-detail-list__row ur-detail-list__row--full">';
        echo '<dt>Description</dt><dd>' . nl2br(htmlspecialchars($req['description'])) . '</dd></div>';
    }
    if (!empty($req['location'])) {
        echo '<div class="ur-detail-list__row"><dt>Location</dt><dd>' . htmlspecialchars($req['location']) . '</dd></div>';
    }
    if ($hasDate) {
        echo '<div class="ur-detail-list__row"><dt>Event date</dt><dd>' . date('l, j F Y', strtotime($req['event_date'])) . '</dd></div>';
    }
    if ($hasTime) {
        echo '<div class="ur-detail-list__row"><dt>Time</dt><dd>';
        echo date('g:i A', strtotime($req['start_time'])) . ' – ';
        echo date('g:i A', strtotime($req['end_time']));
        echo '</dd></div>';
    }
    if ((int) $req['slots_available'] > 0) {
        echo '<div class="ur-detail-list__row"><dt>Capacity</dt><dd>';
        echo (int) $req['participants'] . ' / ' . (int) $req['slots_available'] . ' slots filled';
        echo '</dd></div>';
    }
    echo '</dl></section>';

    echo '<section class="ur-detail-block">';
    echo '<h4 class="ur-detail-block__title"><i class="bi bi-person-badge"></i> Your Application</h4>';
    echo '<dl class="ur-detail-list">';
    if ($fullName !== '') {
        echo '<div class="ur-detail-list__row"><dt>Name</dt><dd>' . htmlspecialchars($fullName) . '</dd></div>';
    }
    echo '<div class="ur-detail-list__row"><dt>Participants</dt><dd>' . (int) $req['pax'] . '</dd></div>';
    if (!empty($req['gender'])) {
        echo '<div class="ur-detail-list__row"><dt>Gender</dt><dd>' . htmlspecialchars($req['gender']) . '</dd></div>';
    }
    if ((int) $req['age'] > 0) {
        echo '<div class="ur-detail-list__row"><dt>Age</dt><dd>' . (int) $req['age'] . '</dd></div>';
    }
    if (!empty($req['occupation'])) {
        echo '<div class="ur-detail-list__row"><dt>Occupation</dt><dd>' . htmlspecialchars($req['occupation']) . '</dd></div>';
    }
    echo '</dl></section>';

    echo '<section class="ur-detail-block">';
    echo '<h4 class="ur-detail-block__title"><i class="bi bi-telephone"></i> Contact Information</h4>';
    echo '<dl class="ur-detail-list">';
    if (!empty($req['email'])) {
        echo '<div class="ur-detail-list__row"><dt>Email</dt><dd>' . htmlspecialchars($req['email']) . '</dd></div>';
    }
    if (!empty($req['phone'])) {
        echo '<div class="ur-detail-list__row"><dt>Phone</dt><dd>' . htmlspecialchars($req['phone']) . '</dd></div>';
    }
    if (!empty($req['emergency_contact'])) {
        echo '<div class="ur-detail-list__row"><dt>Emergency contact</dt><dd>' . htmlspecialchars($req['emergency_contact']) . '</dd></div>';
    }
    if (!empty($req['address'])) {
        echo '<div class="ur-detail-list__row ur-detail-list__row--full"><dt>Address</dt><dd>' . htmlspecialchars($req['address']) . '</dd></div>';
    }
    echo '</dl></section>';

    echo '<section class="ur-detail-block">';
    echo '<h4 class="ur-detail-block__title"><i class="bi bi-clock-history"></i> Timeline</h4>';
    echo '<dl class="ur-detail-list">';
    echo '<div class="ur-detail-list__row"><dt>Submitted</dt><dd>' . date('j M Y, g:i A', strtotime($req['created_at'])) . '</dd></div>';
    if ($status === 'approved' && !empty($req['approved_at'])) {
        echo '<div class="ur-detail-list__row"><dt>Approved</dt><dd>' . date('j M Y, g:i A', strtotime($req['approved_at'])) . '</dd></div>';
    }
    if ($status === 'rejected' && !empty($req['rejected_at'])) {
        echo '<div class="ur-detail-list__row"><dt>Rejected</dt><dd>' . date('j M Y, g:i A', strtotime($req['rejected_at'])) . '</dd></div>';
    }
    echo '</dl></section>';

    echo '</div>';

    if ((int) ($req['service_id'] ?? 0) > 0) {
        echo '<div class="ur-card__actions">';
        echo '<a href="services.php" class="ur-card__link"><i class="bi bi-grid"></i> Browse services</a>';
        echo '</div>';
    }

    echo '</div></article>';
}

/** Render a list of expandable user request cards. */
function renderUserRequestCards(array $requests): void
{
    foreach ($requests as $req) {
        renderUserRequestCard($req);
    }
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
            r.service_id,
            r.status,
            r.created_at,
            r.approved_at,
            r.rejected_at,
            r.firstName,
            r.lastName,
            r.email,
            r.phone,
            r.pax,
            r.gender,
            r.age,
            r.address,
            r.emergency_contact,
            r.occupation,
            s.title,
            s.description,
            s.location,
            s.event_date,
            s.start_time,
            s.end_time,
            s.category,
            s.image,
            s.slots_available,
            s.participants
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

        $requests[] = mapUserRequestRow($row, $status);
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
    renderUserRequestCards($requests);
}
