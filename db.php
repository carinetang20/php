<?php

require_once __DIR__ . '/includes/config.php';

try {
    $conn = new mysqli('localhost', 'root', '', 'communityconnect');
    if ($conn instanceof mysqli) {
        require_once __DIR__ . '/includes/db_migrate.php';
        runDbMigrations($conn);
    }
} catch (mysqli_sql_exception) {
    echo 'Could not connect !';
}

?>