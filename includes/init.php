<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once __DIR__ . "/../db.php";
include_once __DIR__ . "/theme.php";

$user_id = $_SESSION['user_id'] ?? 0;

$theme = 'dark';

if ($user_id) {
    $theme = getTheme($conn, $user_id);
}

/* helper */
if (!function_exists('bodyTheme')) {
    function bodyTheme($theme)
    {
        return ($theme === 'light') ? 'light-theme' : 'dark-theme';
    }
}