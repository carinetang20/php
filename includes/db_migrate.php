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
}
