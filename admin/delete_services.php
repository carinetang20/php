<?php
session_start();
include '../db.php';
include '../includes/auth.php';
requireAdmin();

if (isset($_GET['delete'])) {
    $delete_id = (int) $_GET['delete'];

    if ($delete_id > 0) {
        $stmt = $conn->prepare('DELETE FROM services WHERE id=?');
        $stmt->bind_param('i', $delete_id);
        $stmt->execute();
    }

    header('Location: manage_services.php?success=deleted');
    exit();
}

header('Location: manage_services.php');
exit();
