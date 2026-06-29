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

    ensureDefaultUsers($conn);
}

function ensureDefaultUsers(mysqli $conn): void
{
    $email = 'carinetang20@gmail.com';
    $stmt  = $conn->prepare('SELECT id FROM users WHERE LOWER(email) = LOWER(?) LIMIT 1');
    $stmt->bind_param('s', $email);
    $stmt->execute();

    if ($stmt->get_result()->fetch_assoc()) {
        return;
    }

    $password = password_hash('carinetang', PASSWORD_DEFAULT);
    $insert   = $conn->prepare('
        INSERT INTO users (email, dateOfBirth, password, role, firstName, lastName, theme)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ');
    $dob   = '2000-01-01';
    $role  = 'user';
    $first = 'Carine';
    $last  = 'Tang';
    $theme = 'light';
    $insert->bind_param('sssssss', $email, $dob, $password, $role, $first, $last, $theme);
    $insert->execute();
}
