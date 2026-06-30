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
    $stmt = $conn->prepare('
        SELECT id, title, description, event_date, location, participants,
               start_time, end_time, slots_available, category, image
        FROM services
        WHERE id = ?
        LIMIT 1
    ');
    $stmt->bind_param('i', $serviceId);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    if (!$row) {
        return false;
    }

    $slots = (int) ($row['slots_available'] ?? 0);
    $price = (float) $slots;

    $archive = $conn->prepare('
        INSERT INTO deleted_services (
            original_service_id, service_name, description, event_date, location,
            participants, start_time, end_time, category, price, slots_available, image
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ');
    $archive->bind_param(
        'issssisssdis',
        $row['id'],
        $row['title'],
        $row['description'],
        $row['event_date'],
        $row['location'],
        $row['participants'],
        $row['start_time'],
        $row['end_time'],
        $row['category'],
        $price,
        $slots,
        $row['image']
    );
    $archive->execute();
    if ($archive->affected_rows <= 0) {
        return false;
    }

    $delete = $conn->prepare('DELETE FROM services WHERE id = ?');
    $delete->bind_param('i', $serviceId);

    return $delete->execute();
}

/**
 * @return array{ok: bool, message: string, service_id?: int}
 */
function restoreDeletedService(mysqli $conn, int $deletedId): array
{
    $stmt = $conn->prepare('SELECT * FROM deleted_services WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $deletedId);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    if (!$row) {
        return ['ok' => false, 'message' => 'Deleted service record not found.'];
    }

    $title = trim((string) ($row['service_name'] ?? ''));
    if ($title === '') {
        $title = 'Restored service';
    }

    $description = trim((string) ($row['description'] ?? ''));
    if ($description === '') {
        $description = 'Restored community service programme.';
    }

    $location = trim((string) ($row['location'] ?? ''));
    if ($location === '') {
        $location = 'To be confirmed';
    }

    $eventDate = trim((string) ($row['event_date'] ?? ''));
    if ($eventDate === '' || $eventDate === '0000-00-00') {
        $eventDate = date('Y-m-d', strtotime('+30 days'));
    }

    $startTime = trim((string) ($row['start_time'] ?? ''));
    if ($startTime === '' || $startTime === '00:00:00') {
        $startTime = '09:00:00';
    }

    $endTime = trim((string) ($row['end_time'] ?? ''));
    if ($endTime === '' || $endTime === '00:00:00') {
        $endTime = '17:00:00';
    }

    $category = trim((string) ($row['category'] ?? ''));
    if ($category === '') {
        $category = 'General';
    }

    $slots = (int) ($row['slots_available'] ?? 0);
    if ($slots <= 0) {
        $slots = max(1, (int) ($row['price'] ?? 10));
    }

    $participants = (int) ($row['participants'] ?? 0);
    $image = trim((string) ($row['image'] ?? ''));
    if ($image === '') {
        $image = 'uploads/default.jpg';
    }

    $originalId = (int) ($row['original_service_id'] ?? 0);
    $serviceId  = 0;

    if ($originalId > 0) {
        $check = $conn->prepare('SELECT id FROM services WHERE id = ? LIMIT 1');
        $check->bind_param('i', $originalId);
        $check->execute();

        if (!$check->get_result()->fetch_assoc()) {
            $insert = $conn->prepare('
                INSERT INTO services (
                    id, title, description, event_date, location, participants,
                    start_time, end_time, slots_available, category, image
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ');
            $insert->bind_param(
                'issssississ',
                $originalId,
                $title,
                $description,
                $eventDate,
                $location,
                $participants,
                $startTime,
                $endTime,
                $slots,
                $category,
                $image
            );

            if ($insert->execute()) {
                $serviceId = $originalId;
            }
        }
    }

    if ($serviceId === 0) {
        $insert = $conn->prepare('
            INSERT INTO services (
                title, description, event_date, location, participants,
                start_time, end_time, slots_available, category, image
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ');
        $insert->bind_param(
            'ssssississ',
            $title,
            $description,
            $eventDate,
            $location,
            $participants,
            $startTime,
            $endTime,
            $slots,
            $category,
            $image
        );

        if (!$insert->execute()) {
            return ['ok' => false, 'message' => 'Could not restore service. Please try again.'];
        }

        $serviceId = (int) $conn->insert_id;
    }

    $relink = $conn->prepare('
        UPDATE requests
        SET service_id = ?
        WHERE service_id IS NULL
        AND service_title = ?
    ');
    $relink->bind_param('is', $serviceId, $title);
    $relink->execute();

    $remove = $conn->prepare('DELETE FROM deleted_services WHERE id = ?');
    $remove->bind_param('i', $deletedId);
    if (!$remove->execute()) {
        return ['ok' => false, 'message' => 'Service was restored but the archive entry could not be removed.'];
    }

    return [
        'ok'         => true,
        'message'    => '"' . $title . '" has been restored to active services.',
        'service_id' => $serviceId,
    ];
}

/**
 * @return array{ok: bool, path: string, error: string}
 */
function uploadServiceImage(array $file): array
{
    $defaultFail = ['ok' => false, 'path' => '', 'error' => ''];

    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return ['ok' => true, 'path' => '', 'error' => ''];
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return array_merge($defaultFail, ['error' => 'Image upload failed. Please try again.']);
    }

    if (!is_uploaded_file($file['tmp_name'] ?? '')) {
        return array_merge($defaultFail, ['error' => 'Invalid image upload.']);
    }

    $fileSize = (int) ($file['size'] ?? 0);
    if ($fileSize <= 0) {
        return array_merge($defaultFail, ['error' => 'The selected image is empty.']);
    }

    if ($fileSize > 5_000_000) {
        return array_merge($defaultFail, ['error' => 'Image too large. Maximum size is 5MB.']);
    }

    $fileExt  = strtolower(pathinfo((string) ($file['name'] ?? ''), PATHINFO_EXTENSION));
    $allowed  = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    if (!in_array($fileExt, $allowed, true)) {
        return array_merge($defaultFail, ['error' => 'Only JPG, JPEG, PNG, GIF, and WEBP images are allowed.']);
    }

    $mimeType = mime_content_type($file['tmp_name']);
    $src      = match ($mimeType) {
        'image/jpeg' => @imagecreatefromjpeg($file['tmp_name']),
        'image/png'  => @imagecreatefrompng($file['tmp_name']),
        'image/gif'  => @imagecreatefromgif($file['tmp_name']),
        'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($file['tmp_name']) : false,
        default      => false,
    };

    if ($src === false) {
        return array_merge($defaultFail, ['error' => 'Could not process this image. Please use JPG, PNG, GIF, or WEBP.']);
    }

    $origW     = imagesx($src);
    $origH     = imagesy($src);
    $maxSize   = 1200;
    $newW      = $origW;
    $newH      = $origH;

    if ($origW > $maxSize || $origH > $maxSize) {
        if ($origW >= $origH) {
            $newW = $maxSize;
            $newH = (int) max(1, $origH * $maxSize / $origW);
        } else {
            $newH = $maxSize;
            $newW = (int) max(1, $origW * $maxSize / $origH);
        }
    }

    $resized = imagecreatetruecolor($newW, $newH);
    $white   = imagecolorallocate($resized, 255, 255, 255);
    imagefill($resized, 0, 0, $white);
    imagecopyresampled($resized, $src, 0, 0, 0, 0, $newW, $newH, $origW, $origH);
    imagedestroy($src);

    $uploadDir = dirname(__DIR__) . '/uploads';
    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
        imagedestroy($resized);

        return array_merge($defaultFail, ['error' => 'Upload folder is not writable.']);
    }

    $filename = 'service_' . bin2hex(random_bytes(8)) . '.jpg';
    $fullPath = $uploadDir . '/' . $filename;

    if (!imagejpeg($resized, $fullPath, 85)) {
        imagedestroy($resized);

        return array_merge($defaultFail, ['error' => 'Could not save the uploaded image.']);
    }

    imagedestroy($resized);

    return ['ok' => true, 'path' => 'uploads/' . $filename, 'error' => ''];
}

function deleteServiceImageFile(?string $relativePath): void
{
    if ($relativePath === null || $relativePath === '' || $relativePath === 'uploads/default.jpg') {
        return;
    }

    $basename = basename($relativePath);
    $fullPath = dirname(__DIR__) . '/uploads/' . $basename;

    if (is_file($fullPath)) {
        unlink($fullPath);
    }
}
