<?php

declare(strict_types=1);

require_once __DIR__ . '/dashboard_helpers.php';

/**
 * User request notifications and upcoming-service reminders.
 */

function ensureRequestNotificationSchema(mysqli $conn): void
{
    $conn->query("
        CREATE TABLE IF NOT EXISTS user_notifications (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            request_id INT DEFAULT NULL,
            service_id INT DEFAULT NULL,
            feedback_id INT DEFAULT NULL,
            type ENUM(
                'request_submitted',
                'request_approved',
                'request_rejected',
                'service_reminder',
                'feedback_reply'
            ) NOT NULL,
            title VARCHAR(255) NOT NULL,
            message TEXT NOT NULL,
            is_read TINYINT(1) NOT NULL DEFAULT 0,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_user_notifications_user (user_id),
            INDEX idx_user_notifications_read (user_id, is_read),
            INDEX idx_user_notifications_type (user_id, type),
            INDEX idx_user_notifications_feedback (feedback_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
    ");

    $feedbackCol = $conn->query("SHOW COLUMNS FROM user_notifications LIKE 'feedback_id'");
    if ($feedbackCol && $feedbackCol->num_rows === 0) {
        @$conn->query('ALTER TABLE user_notifications ADD COLUMN feedback_id INT DEFAULT NULL AFTER service_id');
        @$conn->query('ALTER TABLE user_notifications ADD KEY idx_user_notifications_feedback (feedback_id)');
    }

    @$conn->query("
        ALTER TABLE user_notifications
        MODIFY type ENUM(
            'request_submitted',
            'request_approved',
            'request_rejected',
            'service_reminder',
            'feedback_reply'
        ) NOT NULL
    ");

    $conn->query("
        CREATE TABLE IF NOT EXISTS service_reminder_log (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            request_id INT NOT NULL,
            days_before INT NOT NULL,
            reminded_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY uk_service_reminder (user_id, request_id, days_before)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
    ");
}

function userNotificationSetting(mysqli $conn, int $userId, string $key, string $default = '1'): string
{
    $group = 'notifications';
    $stmt  = $conn->prepare('
        SELECT setting_value
        FROM user_settings
        WHERE user_id = ? AND setting_group = ? AND setting_key = ?
        LIMIT 1
    ');
    $stmt->bind_param('iss', $userId, $group, $key);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    $value = trim((string) ($row['setting_value'] ?? ''));

    return $value !== '' ? $value : $default;
}

function userNotificationEnabled(mysqli $conn, int $userId, string $key): bool
{
    return userNotificationSetting($conn, $userId, $key, '1') === '1';
}

function createUserNotification(
    mysqli $conn,
    int $userId,
    string $type,
    string $title,
    string $message,
    ?int $requestId = null,
    ?int $serviceId = null,
    ?int $feedbackId = null
): void {
    ensureRequestNotificationSchema($conn);

    $allowed = [
        'request_submitted',
        'request_approved',
        'request_rejected',
        'service_reminder',
        'feedback_reply',
    ];
    if (!in_array($type, $allowed, true)) {
        return;
    }

    $stmt = $conn->prepare('
        INSERT INTO user_notifications (
            user_id, request_id, service_id, feedback_id, type, title, message, is_read
        ) VALUES (?, ?, ?, ?, ?, ?, ?, 0)
    ');

    $requestIdVal  = $requestId;
    $serviceIdVal  = $serviceId;
    $feedbackIdVal = $feedbackId;

    $stmt->bind_param(
        'iiiisss',
        $userId,
        $requestIdVal,
        $serviceIdVal,
        $feedbackIdVal,
        $type,
        $title,
        $message
    );

    $stmt->execute();
}

function notificationMessagePreview(string $text, int $max = 120): string
{
    $text = trim($text);
    if ($text === '') {
        return '';
    }

    if (function_exists('mb_strlen') && mb_strlen($text) > $max) {
        return mb_substr($text, 0, $max - 3) . '...';
    }

    if (strlen($text) > $max) {
        return substr($text, 0, $max - 3) . '...';
    }

    return $text;
}

function notifyFeedbackReply(
    mysqli $conn,
    int $userId,
    int $feedbackId,
    string $feedbackType,
    string $adminReply
): void {
    if ($userId <= 0 || $feedbackId <= 0) {
        return;
    }

    $typeLabel = trim($feedbackType) !== '' ? $feedbackType : 'feedback';
    $preview   = notificationMessagePreview($adminReply, 100);
    $message   = 'Admin has replied to your ' . $typeLabel . ' feedback.';
    if ($preview !== '') {
        $message .= ' "' . $preview . '"';
    }

    createUserNotification(
        $conn,
        $userId,
        'feedback_reply',
        'Admin has replied to your feedback',
        $message,
        null,
        null,
        $feedbackId
    );
}

function notifyRequestSubmitted(
    mysqli $conn,
    int $userId,
    int $requestId,
    int $serviceId,
    string $serviceTitle
): void {
    if (!userNotificationEnabled($conn, $userId, 'request_updates')) {
        return;
    }

    createUserNotification(
        $conn,
        $userId,
        'request_submitted',
        'Application Submitted',
        'Your application for "' . $serviceTitle . '" has been submitted and is pending admin review.',
        $requestId,
        $serviceId
    );
}

function notifyRequestStatusChange(
    mysqli $conn,
    int $userId,
    int $requestId,
    int $serviceId,
    string $serviceTitle,
    string $status
): void {
    $status = strtolower(trim($status));

    if ($status === 'approved') {
        if (userNotificationEnabled($conn, $userId, 'request_updates')) {
            createUserNotification(
                $conn,
                $userId,
                'request_approved',
                'Application Approved',
                'Great news! Your application for "' . $serviceTitle . '" has been approved. See you at the event.',
                $requestId,
                $serviceId
            );
        }

        sendServiceReminderCatchUp($conn, $userId, $requestId, $serviceId);

        return;
    }

    if ($status === 'rejected' && userNotificationEnabled($conn, $userId, 'request_updates')) {
        createUserNotification(
            $conn,
            $userId,
            'request_rejected',
            'Application Not Approved',
            'Your application for "' . $serviceTitle . '" was not approved this time. You can apply for other programmes.',
            $requestId,
            $serviceId
        );
    }
}

/**
 * @return list<int>
 */
function serviceReminderThresholds(mysqli $conn, int $userId): array
{
    $reminderDays = (int) userNotificationSetting($conn, $userId, 'reminder_days', '3');
    if (!in_array($reminderDays, [1, 3, 7], true)) {
        $reminderDays = 3;
    }

    $thresholds = array_values(array_unique([$reminderDays, 1, 0]));
    sort($thresholds);

    return $thresholds;
}

/**
 * @return array{title: string, message: string}|null
 */
function buildServiceReminderContent(
    string $serviceTitle,
    string $eventDate,
    string $location,
    string $startTime,
    int $daysBefore
): ?array {
    if ($daysBefore < 0) {
        return null;
    }

    $eventLabel = date('j M Y', strtotime($eventDate));
    $timeLabel  = formatServiceTime($startTime);

    if ($daysBefore === 0) {
        $title   = 'Service Today';
        $message = '"' . $serviceTitle . '" is happening today (' . $eventLabel . ')';
    } elseif ($daysBefore === 1) {
        $title   = 'Service Tomorrow';
        $message = '"' . $serviceTitle . '" is tomorrow (' . $eventLabel . ')';
    } else {
        $title   = 'Upcoming Service Reminder';
        $message = '"' . $serviceTitle . '" is in ' . $daysBefore . ' days on ' . $eventLabel;
    }

    if ($timeLabel !== '') {
        $message .= ' at ' . $timeLabel;
    }

    $message .= '.';

    if ($location !== '') {
        $message .= ' Location: ' . $location . '.';
    }

    return ['title' => $title, 'message' => $message];
}

function formatServiceTime(string $startTime): string
{
    $startTime = trim($startTime);
    if ($startTime === '' || $startTime === '00:00:00') {
        return '';
    }

    $timestamp = strtotime($startTime);

    return $timestamp !== false ? date('g:i A', $timestamp) : '';
}

function serviceReminderAlreadySent(mysqli $conn, int $userId, int $requestId, int $daysBefore): bool
{
    $logCheck = $conn->prepare('
        SELECT id FROM service_reminder_log
        WHERE user_id = ? AND request_id = ? AND days_before = ?
        LIMIT 1
    ');
    $logCheck->bind_param('iii', $userId, $requestId, $daysBefore);
    $logCheck->execute();

    return (bool) $logCheck->get_result()->fetch_assoc();
}

function recordServiceReminderSent(mysqli $conn, int $userId, int $requestId, int $daysBefore): void
{
    $insertLog = $conn->prepare('
        INSERT INTO service_reminder_log (user_id, request_id, days_before)
        VALUES (?, ?, ?)
    ');
    $insertLog->bind_param('iii', $userId, $requestId, $daysBefore);
    $insertLog->execute();
}

function sendServiceReminder(
    mysqli $conn,
    int $userId,
    int $requestId,
    int $serviceId,
    string $serviceTitle,
    string $eventDate,
    string $location,
    string $startTime,
    int $daysBefore
): bool {
    if (serviceReminderAlreadySent($conn, $userId, $requestId, $daysBefore)) {
        return false;
    }

    $content = buildServiceReminderContent($serviceTitle, $eventDate, $location, $startTime, $daysBefore);
    if ($content === null) {
        return false;
    }

    createUserNotification(
        $conn,
        $userId,
        'service_reminder',
        $content['title'],
        $content['message'],
        $requestId,
        $serviceId
    );

    recordServiceReminderSent($conn, $userId, $requestId, $daysBefore);

    return true;
}

function sendServiceReminderCatchUp(mysqli $conn, int $userId, int $requestId, int $serviceId): void
{
    ensureRequestNotificationSchema($conn);

    if (!userNotificationEnabled($conn, $userId, 'service_reminders')) {
        return;
    }

    $stmt = $conn->prepare('
        SELECT s.title, s.event_date, s.location, s.start_time
        FROM requests r
        INNER JOIN services s ON s.id = r.service_id
        WHERE r.id = ? AND r.user_id = ? AND r.status = ?
        LIMIT 1
    ');
    $approved = 'approved';
    $stmt->bind_param('iis', $requestId, $userId, $approved);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    if (!$row) {
        return;
    }

    $eventDate = (string) ($row['event_date'] ?? '');
    if ($eventDate === '' || $eventDate === '0000-00-00') {
        return;
    }

    $daysLeft = daysUntil($eventDate);
    if ($daysLeft < 0) {
        return;
    }

    $thresholds   = serviceReminderThresholds($conn, $userId);
    $primaryDays  = $thresholds[0] ?? 3;

    if ($daysLeft > $primaryDays) {
        return;
    }

    sendServiceReminder(
        $conn,
        $userId,
        $requestId,
        $serviceId,
        (string) $row['title'],
        $eventDate,
        trim((string) ($row['location'] ?? '')),
        (string) ($row['start_time'] ?? ''),
        $daysLeft
    );
}

function processServiceReminders(mysqli $conn, int $userId): void
{
    ensureRequestNotificationSchema($conn);

    if (!userNotificationEnabled($conn, $userId, 'service_reminders')) {
        return;
    }

    $thresholds = serviceReminderThresholds($conn, $userId);

    $stmt = $conn->prepare("
        SELECT
            r.id AS request_id,
            r.user_id,
            s.id AS service_id,
            s.title,
            s.event_date,
            s.location,
            s.start_time
        FROM requests r
        INNER JOIN services s ON s.id = r.service_id
        WHERE r.user_id = ?
          AND r.status = 'approved'
          AND s.event_date IS NOT NULL
          AND s.event_date <> '0000-00-00'
          AND s.event_date >= CURDATE()
    ");
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $requestId = (int) $row['request_id'];
        $serviceId = (int) $row['service_id'];
        $daysLeft  = daysUntil((string) $row['event_date']);

        foreach ($thresholds as $threshold) {
            if ($daysLeft !== $threshold) {
                continue;
            }

            sendServiceReminder(
                $conn,
                $userId,
                $requestId,
                $serviceId,
                (string) $row['title'],
                (string) $row['event_date'],
                trim((string) ($row['location'] ?? '')),
                (string) ($row['start_time'] ?? ''),
                $threshold
            );
        }
    }
}

/**
 * @return list<array<string, mixed>>
 */
function fetchUserNotifications(mysqli $conn, int $userId, ?string $filter = null, int $limit = 50): array
{
    ensureRequestNotificationSchema($conn);

    $sql = "
        SELECT
            n.id,
            n.type,
            n.title,
            n.message,
            n.is_read,
            n.created_at,
            n.request_id,
            n.service_id,
            n.feedback_id,
            r.status AS request_status,
            s.title AS service_title,
            s.event_date,
            s.location,
            f.type AS feedback_type,
            f.admin_reply AS feedback_admin_reply
        FROM user_notifications n
        LEFT JOIN requests r ON r.id = n.request_id
        LEFT JOIN services s ON s.id = n.service_id
        LEFT JOIN feedback f ON f.id = n.feedback_id
        WHERE n.user_id = ?
    ";

    $params = [$userId];
    $types  = 'i';

    if ($filter !== null && $filter !== '' && $filter !== 'all') {
        if ($filter === 'reminders') {
            $sql .= " AND n.type = 'service_reminder'";
        } elseif (in_array($filter, ['pending', 'approved', 'rejected'], true)) {
            $sql .= " AND n.type IN ('request_submitted', 'request_approved', 'request_rejected') AND r.status = ?";
            $params[] = $filter;
            $types .= 's';
        } elseif ($filter === 'updates') {
            $sql .= " AND n.type IN ('request_submitted', 'request_approved', 'request_rejected', 'feedback_reply')";
        } elseif ($filter === 'feedback') {
            $sql .= " AND n.type = 'feedback_reply'";
        }
    }

    $sql .= ' ORDER BY n.created_at DESC LIMIT ?';
    $params[] = $limit;
    $types .= 'i';

    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();

    $notifications = [];
    while ($row = $result->fetch_assoc()) {
        $notifications[] = $row;
    }

    return $notifications;
}

function countUserNotifications(mysqli $conn, int $userId, bool $unreadOnly = false): int
{
    ensureRequestNotificationSchema($conn);

    $sql = 'SELECT COUNT(*) FROM user_notifications WHERE user_id = ?';
    if ($unreadOnly) {
        $sql .= ' AND is_read = 0';
    }

    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $userId);
    $stmt->execute();

    return (int) ($stmt->get_result()->fetch_row()[0] ?? 0);
}

/**
 * @return array{all: int, unread: int, pending: int, approved: int, rejected: int, reminders: int}
 */
function userNotificationCounts(mysqli $conn, int $userId): array
{
    ensureRequestNotificationSchema($conn);

    $counts = [
        'all'      => 0,
        'unread'   => countUserNotifications($conn, $userId, true),
        'pending'  => 0,
        'approved' => 0,
        'rejected' => 0,
        'reminders'=> 0,
        'updates'  => 0,
    ];

    $stmt = $conn->prepare('
        SELECT n.type, r.status, COUNT(*) AS total
        FROM user_notifications n
        LEFT JOIN requests r ON r.id = n.request_id
        WHERE n.user_id = ?
        GROUP BY n.type, r.status
    ');
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $total = (int) ($row['total'] ?? 0);
        $counts['all'] += $total;

        if (($row['type'] ?? '') === 'service_reminder') {
            $counts['reminders'] += $total;
            continue;
        }

        if (($row['type'] ?? '') === 'feedback_reply') {
            $counts['updates'] += $total;
            continue;
        }

        $counts['updates'] += $total;
        $status = strtolower(trim((string) ($row['status'] ?? '')));
        if (isset($counts[$status])) {
            $counts[$status] += $total;
        }
    }

    return $counts;
}

function markNotificationRead(mysqli $conn, int $userId, int $notificationId): void
{
    ensureRequestNotificationSchema($conn);

    $stmt = $conn->prepare('UPDATE user_notifications SET is_read = 1 WHERE id = ? AND user_id = ?');
    $stmt->bind_param('ii', $notificationId, $userId);
    $stmt->execute();
}

function markAllNotificationsRead(mysqli $conn, int $userId): void
{
    ensureRequestNotificationSchema($conn);

    $stmt = $conn->prepare('UPDATE user_notifications SET is_read = 1 WHERE user_id = ? AND is_read = 0');
    $stmt->bind_param('i', $userId);
    $stmt->execute();
}

function notificationDisplayMeta(string $type, string $requestStatus = ''): array
{
    $map = [
        'request_submitted' => [
            'status' => 'pending',
            'icon'   => 'bi-hourglass-split',
            'badge'  => 'Submitted',
        ],
        'request_approved' => [
            'status' => 'approved',
            'icon'   => 'bi-check-circle-fill',
            'badge'  => 'Approved',
        ],
        'request_rejected' => [
            'status' => 'rejected',
            'icon'   => 'bi-x-circle-fill',
            'badge'  => 'Rejected',
        ],
        'service_reminder' => [
            'status' => 'reminder',
            'icon'   => 'bi-alarm-fill',
            'badge'  => 'Reminder',
        ],
        'feedback_reply' => [
            'status' => 'feedback',
            'icon'   => 'bi-chat-left-text-fill',
            'badge'  => 'Feedback Reply',
        ],
    ];

    if (isset($map[$type])) {
        return $map[$type];
    }

    $status = strtolower(trim($requestStatus));

    return $map['request_' . $status] ?? $map['request_submitted'];
}

function notificationLinkForType(string $type, string $requestStatus = '', ?int $feedbackId = null): string
{
    if ($type === 'feedback_reply') {
        return $feedbackId
            ? 'user_feedback.php?feedback_id=' . $feedbackId
            : 'user_feedback.php';
    }

    if ($type === 'service_reminder') {
        return 'approved.php';
    }

    return match (strtolower(trim($requestStatus))) {
        'approved' => 'approved.php',
        'rejected' => 'rejected.php',
        default    => 'pending.php',
    };
}

function bootstrapUserRequestNotifications(mysqli $conn, int $userId): void
{
    static $processedThisRequest = [];

    if (isset($processedThisRequest[$userId])) {
        return;
    }
    $processedThisRequest[$userId] = true;

    $sessionKey = 'service_reminders_checked_at';
    $lastCheck  = (int) ($_SESSION[$sessionKey] ?? 0);
    if (time() - $lastCheck < 1800) {
        return;
    }
    $_SESSION[$sessionKey] = time();

    processServiceReminders($conn, $userId);
}
