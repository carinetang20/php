<?php
session_start();
include "../db.php";
include "../includes/auth.php";
requireAdmin();

include "../includes/theme.php";
include "../includes/header.php";

$user_id = $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);
$errorMessage = '';

$conn->set_charset('utf8mb4');
$conn->query('SET SESSION max_allowed_packet = 67108864');

$stmt = $conn->prepare('SELECT firstName, lastName, profile_picture FROM users WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc() ?: [];

$name = trim(($user['firstName'] ?? '') . ' ' . ($user['lastName'] ?? ''));
$nameParts = preg_split('/\s+/', $name);
$initials = strtoupper(substr($nameParts[0] ?? 'A', 0, 1) . substr($nameParts[1] ?? '', 0, 1));

$hasAvatar = false;
$avatarSrc = '';
$pic = $user['profile_picture'] ?? '';

if (is_string($pic) && strpos($pic, 'data:') === 0) {
    $avatarSrc = $pic;
    $hasAvatar = true;
} elseif (!empty($pic) && strpos($pic, '/') === false) {
    $avatarSrc = '../uploads/' . $pic;
    $hasAvatar = true;
}

if (isset($_POST['save'])) {
    if (!isset($_FILES['profile_picture'])) {
        $errorMessage = 'No file received. Please choose an image and try again.';
    } elseif ($_FILES['profile_picture']['error'] !== UPLOAD_ERR_OK) {
        $uploadErr = $_FILES['profile_picture']['error'];
        if ($uploadErr === UPLOAD_ERR_NO_FILE) {
            $errorMessage = 'Please choose an image.';
        } elseif ($uploadErr === UPLOAD_ERR_INI_SIZE || $uploadErr === UPLOAD_ERR_FORM_SIZE) {
            $errorMessage = 'File too large. Max 2MB.';
        } elseif ($uploadErr === UPLOAD_ERR_PARTIAL) {
            $errorMessage = 'Upload was interrupted. Please try again.';
        } else {
            $errorMessage = 'Upload error. Please try again.';
        }
    } else {
        $fileName = $_FILES['profile_picture']['name'];
        $tmpName  = $_FILES['profile_picture']['tmp_name'];
        $fileSize = $_FILES['profile_picture']['size'];
        $fileExt  = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowed  = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($fileExt, $allowed, true)) {
            $errorMessage = 'Only JPG, JPEG, PNG, and GIF allowed.';
        } elseif ($fileSize > 2000000) {
            $errorMessage = 'File too large. Max 2MB.';
        } elseif (!is_uploaded_file($tmpName)) {
            $errorMessage = 'Invalid upload. Please try again.';
        } else {
            $mimeType = mime_content_type($tmpName);
            $src = false;

            if ($mimeType === 'image/jpeg') {
                $src = @imagecreatefromjpeg($tmpName);
            } elseif ($mimeType === 'image/png') {
                $src = @imagecreatefrompng($tmpName);
            } elseif ($mimeType === 'image/gif') {
                $src = @imagecreatefromgif($tmpName);
            }

            if (!$src) {
                $errorMessage = 'Could not process this image. Please use JPG, PNG, or GIF.';
            } else {
                $origW   = imagesx($src);
                $origH   = imagesy($src);
                $maxSize = 200;

                if ($origW > $origH) {
                    $newW = $maxSize;
                    $newH = (int) max(1, $origH * $maxSize / $origW);
                } else {
                    $newH = $maxSize;
                    $newW = (int) max(1, $origW * $maxSize / $origH);
                }

                $resized = imagecreatetruecolor($newW, $newH);
                $white   = imagecolorallocate($resized, 255, 255, 255);
                imagefill($resized, 0, 0, $white);
                imagecopyresampled($resized, $src, 0, 0, 0, 0, $newW, $newH, $origW, $origH);

                ob_start();
                imagejpeg($resized, null, 75);
                $imageData = ob_get_clean();

                imagedestroy($src);
                imagedestroy($resized);

                $base64Image = 'data:image/jpeg;base64,' . base64_encode($imageData);

                $update = $conn->prepare('UPDATE users SET profile_picture = ? WHERE id = ?');
                $update->bind_param('si', $base64Image, $user_id);

                if ($update->execute()) {
                    $_SESSION['success'] = 'Profile picture updated successfully!';
                    header('Location: admin_profile.php');
                    exit();
                }

                $errorMessage = 'Could not save profile picture. Please try again.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Update Photo | Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Plus Jakarta Sans', sans-serif;
}

.form-card {
    border-radius: 20px;
    padding: 1.5rem;
    text-align: center;
}

.dark-theme .form-card {
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.light-theme .form-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.06);
}

.alert-error {
    padding: 0.85rem 1rem;
    border-radius: 12px;
    margin-bottom: 1rem;
    font-size: 0.88rem;
    text-align: left;
    background: rgba(239, 68, 68, 0.1);
    border: 1px solid rgba(239, 68, 68, 0.22);
    color: #dc2626;
}

.alert-notice {
    padding: 0.85rem 1rem;
    border-radius: 12px;
    margin-bottom: 1rem;
    font-size: 0.88rem;
    text-align: left;
    display: none;
}

.alert-notice.warning {
    background: rgba(245, 158, 11, 0.12);
    border: 1px solid rgba(245, 158, 11, 0.25);
    color: #d97706;
}

.alert-notice.ok {
    background: rgba(34, 197, 94, 0.12);
    border: 1px solid rgba(34, 197, 94, 0.25);
    color: #16a34a;
}

.avatar-preview {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    margin: 0 auto 1rem;
    border: 3px solid #22c55e;
    overflow: hidden;
}

.avatar-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.avatar-fallback {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white;
    font-size: 2rem;
    font-weight: 700;
}

.file-hint {
    font-size: 0.8rem;
    margin-bottom: 1rem;
}

.dark-theme .file-hint { color: #64748b; }
.light-theme .file-hint { color: #94a3b8; }

.file-input {
    width: 100%;
    border-radius: 12px;
    padding: 10px;
    font-size: 0.85rem;
    font-family: inherit;
    margin-bottom: 1rem;
    cursor: pointer;
}

.dark-theme .file-input {
    background: rgba(255, 255, 255, 0.04);
    border: 1px solid rgba(255, 255, 255, 0.1);
    color: #e2e8f0;
}

.light-theme .file-input {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    color: #334155;
}

.file-input::file-selector-button {
    background: #22c55e;
    color: white;
    border: none;
    padding: 8px 14px;
    border-radius: 8px;
    margin-right: 10px;
    font-family: inherit;
    font-weight: 600;
    cursor: pointer;
}

.btn-save {
    width: 100%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px;
    border: none;
    border-radius: 12px;
    font-size: 0.92rem;
    font-weight: 700;
    font-family: inherit;
    cursor: pointer;
    background: linear-gradient(135deg, #22c55e, #14b8a6);
    color: white;
    transition: 0.2s ease;
}

.btn-save:hover:not(:disabled) { filter: brightness(1.05); }

.btn-save:disabled {
    opacity: 0.45;
    cursor: not-allowed;
}

.form-footer {
    margin-top: 1rem;
    font-size: 0.85rem;
}

.form-footer a {
    color: #22c55e;
    text-decoration: none;
    font-weight: 600;
}

.form-footer a:hover { text-decoration: underline; }
</style>
</head>

<body class="<?= htmlspecialchars(bodyTheme($theme)) ?> no-sidebar">

<a href="admin_profile.php" class="back-btn ms-4 mt-4">
    <i class="bi bi-arrow-left"></i>
</a>

<div class="page-wrap narrow">

        <div class="page-head">
            <h1>Update Photo</h1>
            <p>Choose a new profile picture for your admin account.</p>
        </div>

        <div class="form-card">

            <?php if ($errorMessage !== ''): ?>
                <div class="alert-error">
                    <i class="bi bi-exclamation-circle me-1"></i>
                    <?= htmlspecialchars($errorMessage) ?>
                </div>
            <?php endif; ?>

            <div class="avatar-preview" id="avatarPreviewWrap">
                <?php if ($hasAvatar): ?>
                    <img src="<?= htmlspecialchars($avatarSrc) ?>" alt="Profile" id="avatarPreview">
                <?php else: ?>
                    <div class="avatar-fallback" id="avatarFallback"><?= htmlspecialchars($initials) ?></div>
                    <img src="" alt="Preview" id="avatarPreview" style="display:none;">
                <?php endif; ?>
            </div>

            <p class="file-hint">JPG, JPEG, PNG, or GIF — max 2MB</p>

            <div class="alert-notice" id="fileNotice"></div>

            <form method="POST" enctype="multipart/form-data" id="uploadForm">
                <input type="file"
                       name="profile_picture"
                       id="pictureInput"
                       class="file-input"
                       accept="image/jpeg,image/png,image/gif,.jpg,.jpeg,.png,.gif"
                       required>

                <button type="submit" name="save" class="btn-save" id="uploadBtn" disabled>
                    <i class="bi bi-upload"></i> Upload Picture
                </button>
            </form>

            <p class="form-footer">
                <a href="admin_edit_profile.php">Edit profile details</a>
            </p>

        </div>

    </div>

<script>
(function () {
    const MAX_SIZE = 2 * 1024 * 1024;
    const ALLOWED_EXT = ['jpg', 'jpeg', 'png', 'gif'];
    const ALLOWED_MIME = ['image/jpeg', 'image/png', 'image/gif'];

    const input = document.getElementById('pictureInput');
    const preview = document.getElementById('avatarPreview');
    const fallback = document.getElementById('avatarFallback');
    const notice = document.getElementById('fileNotice');
    const uploadBtn = document.getElementById('uploadBtn');
    const defaultSrc = preview.src;

    function showNotice(message, type) {
        notice.innerHTML = '<i class="bi bi-' + (type === 'ok' ? 'check-circle' : 'exclamation-triangle') + ' me-1"></i>' + message;
        notice.className = 'alert-notice ' + type;
        notice.style.display = 'block';
        uploadBtn.disabled = type !== 'ok';
    }

    function hideNotice() {
        notice.style.display = 'none';
        notice.textContent = '';
        uploadBtn.disabled = true;
    }

    function validateFile(file) {
        const ext = file.name.split('.').pop().toLowerCase();
        if (!ALLOWED_EXT.includes(ext)) {
            return 'Please choose JPG, JPEG, PNG, or GIF.';
        }
        if (file.type && !ALLOWED_MIME.includes(file.type)) {
            return 'Please choose JPG, JPEG, PNG, or GIF.';
        }
        if (file.size > MAX_SIZE) {
            return 'File too large (' + (file.size / (1024 * 1024)).toFixed(1) + 'MB). Max 2MB.';
        }
        if (file.size === 0) {
            return 'The selected file is empty.';
        }
        return '';
    }

    function setPreview(src) {
        preview.src = src;
        preview.style.display = 'block';
        if (fallback) {
            fallback.style.display = 'none';
        }
    }

    function resetPreview() {
        if (defaultSrc) {
            setPreview(defaultSrc);
        } else {
            preview.style.display = 'none';
            if (fallback) {
                fallback.style.display = 'flex';
            }
        }
    }

    input.addEventListener('change', function () {
        const file = this.files[0];

        if (!file) {
            resetPreview();
            hideNotice();
            return;
        }

        const errorMsg = validateFile(file);
        if (errorMsg) {
            resetPreview();
            showNotice(errorMsg, 'warning');
            this.value = '';
            return;
        }

        const reader = new FileReader();
        reader.onload = function (e) {
            setPreview(e.target.result);
            showNotice('Image looks good. Click Upload Picture to save.', 'ok');
        };
        reader.onerror = function () {
            resetPreview();
            showNotice('Could not read this file.', 'warning');
            input.value = '';
        };
        reader.readAsDataURL(file);
    });

    document.getElementById('uploadForm').addEventListener('submit', function (e) {
        const file = input.files[0];
        if (!file) {
            e.preventDefault();
            showNotice('Please choose an image first.', 'warning');
            return;
        }
        const errorMsg = validateFile(file);
        if (errorMsg) {
            e.preventDefault();
            showNotice(errorMsg, 'warning');
        }
    });
})();
</script>

</body>
</html>
