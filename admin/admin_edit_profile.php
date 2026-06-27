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

$stmt = $conn->prepare('SELECT firstName, lastName, email, phone, gender, address FROM users WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc() ?: [];

if (isset($_POST['submit'])) {
    $firstName = trim($_POST['firstName'] ?? '');
    $lastName  = trim($_POST['lastName'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $phone     = trim($_POST['phone'] ?? '');
    $gender    = $_POST['gender'] ?? '';
    $address   = trim($_POST['address'] ?? '');

    if ($firstName === '' || $lastName === '' || $email === '') {
        $errorMessage = 'First name, last name, and email are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMessage = 'Please enter a valid email address.';
    } elseif (!in_array($gender, ['Male', 'Female'], true)) {
        $errorMessage = 'Please select a valid gender.';
    } else {
        $update = $conn->prepare('
            UPDATE users
            SET firstName = ?, lastName = ?, email = ?, phone = ?, gender = ?, address = ?
            WHERE id = ?
        ');
        $update->bind_param('ssssssi', $firstName, $lastName, $email, $phone, $gender, $address, $user_id);

        if ($update->execute()) {
            $_SESSION['name']  = trim($firstName . ' ' . $lastName);
            $_SESSION['email'] = $email;
            $_SESSION['success'] = 'Profile updated successfully!';
            header('Location: admin_profile.php');
            exit();
        }

        $errorMessage = 'Could not update profile. Please try again.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Profile | Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Plus Jakarta Sans', sans-serif;
}

.form-card {
    border-radius: 20px;
    padding: 1.5rem;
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
    background: rgba(239, 68, 68, 0.1);
    border: 1px solid rgba(239, 68, 68, 0.22);
    color: #dc2626;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}

.form-group {
    margin-bottom: 1rem;
}

.form-group label {
    display: block;
    font-size: 0.82rem;
    font-weight: 600;
    margin-bottom: 6px;
}

.dark-theme .form-group label { color: #cbd5e1; }
.light-theme .form-group label { color: #475569; }

.form-group label .req { color: #ef4444; }

.form-control-custom {
    width: 100%;
    border-radius: 12px;
    padding: 12px 14px;
    font-size: 0.9rem;
    font-family: inherit;
    border: 1px solid rgba(34, 197, 94, 0.22);
    outline: none;
    transition: 0.2s ease;
}

.dark-theme .form-control-custom {
    background: rgba(255, 255, 255, 0.04);
    color: #f1f5f9;
    border-color: rgba(255, 255, 255, 0.1);
}

.light-theme .form-control-custom {
    background: #f8fafc;
    color: #0f172a;
}

.form-control-custom:focus {
    border-color: #22c55e;
    box-shadow: 0 0 0 4px rgba(34, 197, 94, 0.12);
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
    margin-top: 0.25rem;
}

.btn-save:hover { filter: brightness(1.05); }

.form-footer {
    margin-top: 1rem;
    text-align: center;
    font-size: 0.85rem;
}

.form-footer a {
    color: #22c55e;
    text-decoration: none;
    font-weight: 600;
}

.form-footer a:hover { text-decoration: underline; }

@media (max-width: 576px) {
    .form-row { grid-template-columns: 1fr; }
}
</style>
</head>

<body class="<?= htmlspecialchars(bodyTheme($theme)) ?> no-sidebar">

<a href="admin_profile.php" class="back-btn ms-4 mt-4">
    <i class="bi bi-arrow-left"></i>
</a>

<div class="page-wrap narrow">

        <div class="page-head">
            <h1>Edit Profile</h1>
            <p>Update your admin account details below.</p>
        </div>

        <div class="form-card">

            <?php if ($errorMessage !== ''): ?>
                <div class="alert-error"><?= htmlspecialchars($errorMessage) ?></div>
            <?php endif; ?>

            <form method="POST">

                <div class="form-row">
                    <div class="form-group">
                        <label for="firstName">First Name <span class="req">*</span></label>
                        <input type="text"
                               id="firstName"
                               name="firstName"
                               class="form-control-custom"
                               value="<?= htmlspecialchars($user['firstName'] ?? '') ?>"
                               required>
                    </div>
                    <div class="form-group">
                        <label for="lastName">Last Name <span class="req">*</span></label>
                        <input type="text"
                               id="lastName"
                               name="lastName"
                               class="form-control-custom"
                               value="<?= htmlspecialchars($user['lastName'] ?? '') ?>"
                               required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="email">Email <span class="req">*</span></label>
                    <input type="email"
                           id="email"
                           name="email"
                           class="form-control-custom"
                           value="<?= htmlspecialchars($user['email'] ?? '') ?>"
                           required>
                </div>

                <div class="form-group">
                    <label for="phone">Phone</label>
                    <input type="text"
                           id="phone"
                           name="phone"
                           class="form-control-custom"
                           value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label for="gender">Gender</label>
                    <select id="gender" name="gender" class="form-control-custom">
                        <option value="Male" <?= ($user['gender'] ?? '') === 'Male' ? 'selected' : '' ?>>Male</option>
                        <option value="Female" <?= ($user['gender'] ?? '') === 'Female' ? 'selected' : '' ?>>Female</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="address">Address</label>
                    <input type="text"
                           id="address"
                           name="address"
                           class="form-control-custom"
                           value="<?= htmlspecialchars($user['address'] ?? '') ?>">
                </div>

                <button type="submit" name="submit" class="btn-save">
                    <i class="bi bi-check-lg"></i> Save Changes
                </button>

            </form>

            <p class="form-footer">
                Want to change your photo?
                <a href="admin_update_profile.php">Update profile photo</a>
            </p>

        </div>

    </div>

</body>
</html>
