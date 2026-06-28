<?php

if (!defined('BASE_URL')) {
    define('BASE_URL', 'http://localhost/phpassignment');
}

// On localhost, show reset link when PHP mail() is unavailable (XAMPP).
if (!defined('PASSWORD_RESET_DEV_FALLBACK')) {
    define('PASSWORD_RESET_DEV_FALLBACK', true);
}
