<?php

if (!function_exists('getTheme')) {

    function getTheme($conn, $user_id)
    {
        if (!$conn || !$user_id) {
            return 'dark';
        }

        $stmt = $conn->prepare("
            SELECT setting_value 
            FROM user_settings 
            WHERE user_id = ? 
            AND setting_group = 'appearance'
            AND setting_key = 'theme'
            LIMIT 1
        ");

        if (!$stmt) {
            return 'dark';
        }

        $stmt->bind_param("i", $user_id);
        $stmt->execute();

        $row = $stmt->get_result()->fetch_assoc();

        return $row['setting_value'] ?? 'dark';
    }
}

if (!function_exists('bodyTheme')) {

    function bodyTheme($theme)
    {
        return ($theme === 'light')
            ? 'light-theme'
            : 'dark-theme';
    }
}