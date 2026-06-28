<?php
session_start();
include '../db.php';
include '../includes/auth.php';
requireAdmin();

require_once '../includes/service_helpers.php';

if (isset($_GET['delete'])) {
    $delete_id = (int) $_GET['delete'];

    if ($delete_id > 0) {
        archiveAndDeleteService($conn, $delete_id);
    }

    header('Location: manage_services.php?success=deleted');
    exit();
}

header('Location: manage_services.php');
exit();
