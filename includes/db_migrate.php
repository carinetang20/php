<?php

declare(strict_types=1);

/**
 * Idempotent schema fixes applied once per request on DB connect.
 */
function runDbMigrations(mysqli $conn): void
{
    static $ran = false;
    if ($ran) {
        return;
    }
    $ran = true;

    $conn->query('
        DELETE t1 FROM user_settings t1
        INNER JOIN user_settings t2
            ON t1.user_id = t2.user_id
            AND t1.setting_group = t2.setting_group
            AND t1.setting_key = t2.setting_key
            AND t1.id > t2.id
    ');

    @$conn->query('
        ALTER TABLE user_settings
        ADD UNIQUE KEY uk_user_setting (user_id, setting_group, setting_key)
    ');

    $avatarPk = $conn->query("SHOW KEYS FROM user_avatars WHERE Key_name = 'PRIMARY'");
    if ($avatarPk && $avatarPk->num_rows === 0) {
        @$conn->query('ALTER TABLE user_avatars ADD PRIMARY KEY (user_id)');
    }

    ensureAdminAccount($conn);
    require_once __DIR__ . '/registration_verification.php';
    ensureRegistrationVerificationSchema($conn);
    require_once __DIR__ . '/request_notifications.php';
    ensureRequestNotificationSchema($conn);
    require_once __DIR__ . '/change_password_verification.php';
    ensureChangePasswordVerificationSchema($conn);
    ensureDeletedServicesRestoreSchema($conn);
}

/** Add columns needed to fully restore archived services. */
function ensureDeletedServicesRestoreSchema(mysqli $conn): void
{
    $tableCheck = $conn->query("SHOW TABLES LIKE 'deleted_services'");
    if (!$tableCheck || $tableCheck->num_rows === 0) {
        return;
    }

    $columns = [
        'original_service_id' => 'INT(11) DEFAULT NULL AFTER `id`',
        'description'         => 'TEXT DEFAULT NULL AFTER `service_name`',
        'event_date'            => 'DATE DEFAULT NULL AFTER `description`',
        'location'              => 'VARCHAR(100) DEFAULT NULL AFTER `event_date`',
        'participants'          => 'INT(11) DEFAULT 0 AFTER `location`',
        'start_time'            => 'TIME DEFAULT NULL AFTER `participants`',
        'end_time'              => 'TIME DEFAULT NULL AFTER `start_time`',
        'slots_available'       => 'INT(11) DEFAULT NULL AFTER `price`',
        'image'                 => 'VARCHAR(255) DEFAULT NULL AFTER `slots_available`',
    ];

    foreach ($columns as $name => $definition) {
        $check = $conn->query("SHOW COLUMNS FROM deleted_services LIKE '" . $conn->real_escape_string($name) . "'");
        if ($check && $check->num_rows === 0) {
            @$conn->query("ALTER TABLE deleted_services ADD COLUMN `$name` $definition");
        }
    }
}

/** Ensure a single admin account uses carinetang20@gmail.com for login and notifications. */
function ensureAdminAccount(mysqli $conn): void
{
    $adminEmail            = 'carinetang20@gmail.com';
    $defaultAdminPasswordHash = '$2y$10$T9SKe0/sGVoc70o/QpexHOi4sg4QtmEIk9Zu8x2J09YYFr4YKpaj2'; // admin123
    $legacyLoginEmails = [
        'admin@gmail.com',
        'admin@example.com',
    ];

    $settingsStmt = $conn->prepare('
        INSERT INTO system_settings (setting_group, setting_key, setting_value)
        VALUES ("general", "admin_email", ?)
        ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)
    ');
    $settingsStmt->bind_param('s', $adminEmail);
    $settingsStmt->execute();

    $adminCheck = $conn->prepare('SELECT id FROM users WHERE role = "admin" LIMIT 1');
    $adminCheck->execute();
    $adminRow = $adminCheck->get_result()->fetch_assoc();

    if (!$adminRow) {
        $insert = $conn->prepare('
            INSERT INTO users (
                email, email_verified, dateOfBirth, password, role,
                firstName, lastName, theme
            ) VALUES (?, 1, ?, ?, "admin", ?, ?, ?)
        ');
        $dob   = '1990-01-01';
        $first = 'Carine';
        $last  = 'Tang';
        $theme = 'dark';
        $insert->bind_param('ssssss', $adminEmail, $dob, $defaultAdminPasswordHash, $first, $last, $theme);
        $insert->execute();

        removeLegacyUserAccounts($conn);

        return;
    }

    foreach ($legacyLoginEmails as $legacyEmail) {
        $update = $conn->prepare('
            UPDATE users
            SET email = ?, password = ?, email_verified = 1,
                firstName = "Carine", lastName = "Tang"
            WHERE role = "admin"
            AND LOWER(email) = LOWER(?)
        ');
        $update->bind_param('sss', $adminEmail, $defaultAdminPasswordHash, $legacyEmail);
        $update->execute();
    }

    $normalizeAdmin = $conn->prepare('
        UPDATE users
        SET email = ?, email_verified = 1,
            firstName = "Carine", lastName = "Tang"
        WHERE role = "admin"
        AND LOWER(email) <> LOWER(?)
    ');
    $normalizeAdmin->bind_param('ss', $adminEmail, $adminEmail);
    $normalizeAdmin->execute();

    removeLegacyUserAccounts($conn);
}

/** Remove leftover legacy user rows (never the admin account). */
function removeLegacyUserAccounts(mysqli $conn): void
{
    $deleteById = $conn->prepare('DELETE FROM users WHERE id = 20 AND role = "user"');
    $deleteById->execute();

    $deleteAlias = $conn->prepare('
        DELETE FROM users
        WHERE role = "user"
        AND LOWER(email) = LOWER(?)
    ');
    $aliasEmail = 'carinetang20+user@gmail.com';
    $deleteAlias->bind_param('s', $aliasEmail);
    $deleteAlias->execute();
}
