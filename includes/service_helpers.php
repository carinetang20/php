<?php

declare(strict_types=1);

/** Approved participant count (sum of pax), not row count. */
function serviceApprovedPax(mysqli $conn, int $serviceId): int
{
    $stmt = $conn->prepare("
        SELECT COALESCE(SUM(pax), 0) AS total
        FROM requests
        WHERE service_id = ? AND status = 'approved'
    ");
    $stmt->bind_param('i', $serviceId);
    $stmt->execute();

    return (int) ($stmt->get_result()->fetch_assoc()['total'] ?? 0);
}

/** Pending participant count for a service. */
function servicePendingPax(mysqli $conn, int $serviceId): int
{
    $stmt = $conn->prepare("
        SELECT COALESCE(SUM(pax), 0) AS total
        FROM requests
        WHERE service_id = ? AND status = 'pending'
    ");
    $stmt->bind_param('i', $serviceId);
    $stmt->execute();

    return (int) ($stmt->get_result()->fetch_assoc()['total'] ?? 0);
}

/**
 * @param array<string, mixed> $service
 * @return array{approved_pax: int, pending_pax: int, remaining_slots: int, is_full: bool}
 */
function serviceSlotInfo(mysqli $conn, array $service): array
{
    $serviceId = (int) ($service['id'] ?? 0);
    $slots     = (int) ($service['slots_available'] ?? 0);
    $approved  = serviceApprovedPax($conn, $serviceId);
    $pending   = servicePendingPax($conn, $serviceId);
    $remaining = max(0, $slots - $approved);

    return [
        'approved_pax'    => $approved,
        'pending_pax'     => $pending,
        'remaining_slots' => $remaining,
        'is_full'         => $remaining <= 0,
    ];
}

/** Archive service row then delete from active services. */
function archiveAndDeleteService(mysqli $conn, int $serviceId): bool
{
    $stmt = $conn->prepare('SELECT id, title, category, slots_available FROM services WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $serviceId);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    if (!$row) {
        return false;
    }

    $archive = $conn->prepare('
        INSERT INTO deleted_services (service_name, category, price)
        VALUES (?, ?, ?)
    ');
    // `price` column stores slots_available for archived community services.
    $slots = (float) ($row['slots_available'] ?? 0);
    $archive->bind_param('ssd', $row['title'], $row['category'], $slots);
    $archive->execute();

    $delete = $conn->prepare('DELETE FROM services WHERE id = ?');
    $delete->bind_param('i', $serviceId);

    return $delete->execute();
}
