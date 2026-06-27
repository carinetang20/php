<?php

require_once __DIR__ . '/includes/config.php';

try {
    $conn = new mysqli('localhost', 'root', '', 'communityconnect');
} catch (mysqli_sql_exception) {
    echo 'Could not connect !';
}

?>