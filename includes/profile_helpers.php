<?php

declare(strict_types=1);

/**
 * Build a display name from session and database values.
 */
function resolveProfileName(array $session, array $user, string $fallback = 'User'): string
{
    $name = trim($session['name'] ?? (($user['firstName'] ?? '') . ' ' . ($user['lastName'] ?? '')));

    return $name !== '' ? $name : $fallback;
}

/**
 * Build initials from a display name.
 */
function profileInitials(string $name, string $fallback = 'U'): string
{
    $parts = preg_split('/\s+/', trim($name));

    return strtoupper(substr($parts[0] ?? $fallback, 0, 1) . substr($parts[1] ?? '', 0, 1));
}

/**
 * Resolve avatar source for a user (user_avatars table, then legacy profile_picture).
 *
 * @return array{src: string, has_avatar: bool}
 */
function resolveUserAvatar(mysqli $conn, int $userId, array $user = [], string $uploadPrefix = '../uploads/'): array
{
    $avatarStmt = $conn->prepare('SELECT avatar FROM user_avatars WHERE user_id = ? LIMIT 1');
    $avatarStmt->bind_param('i', $userId);
    $avatarStmt->execute();
    $avatarRow = $avatarStmt->get_result()->fetch_assoc();
    $avatarSrc = trim((string) ($avatarRow['avatar'] ?? ''));

    if ($avatarSrc === '') {
        $oldPic = $user['profile_picture'] ?? '';
        if (is_string($oldPic) && str_starts_with($oldPic, 'data:')) {
            $avatarSrc = $oldPic;
        } elseif ($oldPic !== '') {
            $avatarSrc = $uploadPrefix . ltrim((string) $oldPic, '/');
        }
    }

    return [
        'src'         => $avatarSrc,
        'has_avatar'  => $avatarSrc !== '',
    ];
}

/**
 * Resize and compress an uploaded profile picture to a JPEG data URI.
 *
 * @return array{ok: bool, data_uri: string, error: string}
 */
function processProfilePictureUpload(
    string $tmpPath,
    int $maxDimension = 200,
    int $jpegQuality = 75,
    int $maxDataUriLength = 0
): array {
    if (!is_uploaded_file($tmpPath)) {
        return ['ok' => false, 'data_uri' => '', 'error' => 'Invalid upload. Please try again.'];
    }

    $mimeType = mime_content_type($tmpPath);
    $src      = false;

    if ($mimeType === 'image/jpeg') {
        $src = @imagecreatefromjpeg($tmpPath);
    } elseif ($mimeType === 'image/png') {
        $src = @imagecreatefrompng($tmpPath);
    } elseif ($mimeType === 'image/gif') {
        $src = @imagecreatefromgif($tmpPath);
    }

    if ($src === false) {
        return ['ok' => false, 'data_uri' => '', 'error' => 'Could not process this image. Please use JPG, PNG, or GIF.'];
    }

    $origW = imagesx($src);
    $origH = imagesy($src);

    if ($origW > $origH) {
        $newW = $maxDimension;
        $newH = (int) max(1, $origH * $maxDimension / $origW);
    } else {
        $newH = $maxDimension;
        $newW = (int) max(1, $origW * $maxDimension / $origH);
    }

    $resized = imagecreatetruecolor($newW, $newH);
    $white   = imagecolorallocate($resized, 255, 255, 255);
    imagefill($resized, 0, 0, $white);
    imagecopyresampled($resized, $src, 0, 0, 0, 0, $newW, $newH, $origW, $origH);

    ob_start();
    imagejpeg($resized, null, $jpegQuality);
    $imageData = ob_get_clean();

    imagedestroy($src);
    imagedestroy($resized);

    if (!is_string($imageData) || $imageData === '') {
        return ['ok' => false, 'data_uri' => '', 'error' => 'Could not compress image. Please try another file.'];
    }

    $dataUri = 'data:image/jpeg;base64,' . base64_encode($imageData);

    if ($maxDataUriLength > 0 && strlen($dataUri) > $maxDataUriLength) {
        return ['ok' => false, 'data_uri' => '', 'error' => 'Image too large after compression. Please use a smaller image.'];
    }

    return ['ok' => true, 'data_uri' => $dataUri, 'error' => ''];
}
