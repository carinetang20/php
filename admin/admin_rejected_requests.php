<?php
session_start();
include '../db.php';
include '../includes/auth.php';
requireAdmin();

header('Location: manage_requests.php?status=rejected');
exit();
