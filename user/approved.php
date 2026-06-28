<?php
session_start();
include '../db.php';
include '../includes/auth.php';
requireLogin();

include '../includes/theme.php';
include '../includes/header.php';
include '../includes/status_requests.php';

$user_id = $_SESSION['user_id'];
$theme   = getTheme($conn, $user_id);
$status  = 'approved';

$config   = statusPageConfig($status);
$counts   = statusRequestCounts($conn, $user_id);
$requests = fetchStatusRequests($conn, $user_id, $status);

include 'status_requests_view.php';
