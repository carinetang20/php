<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/chatbot_service.php';

if (empty($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'reply' => 'Please log in to use the assistant.']);
    exit();
}

$userId = (int) $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    echo json_encode(array_merge(
        ['ok' => true, 'history' => getChatbotHistory()],
        getChatbotBootData($conn, $userId)
    ));
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'reply' => 'Method not allowed.']);
    exit();
}

$action  = trim($_POST['action'] ?? 'message');
$message = trim($_POST['message'] ?? '');

if ($action === 'clear') {
    clearChatbotHistory();
    $boot = getChatbotBootData($conn, $userId);
    echo json_encode(array_merge(
        ['ok' => true, 'cleared' => true, 'reply' => $boot['greeting']],
        $boot
    ));
    exit();
}

if ($action === 'sync') {
    $rawHistory = $_POST['history'] ?? '[]';
    $decoded    = is_string($rawHistory) ? json_decode($rawHistory, true) : $rawHistory;

    if (!is_array($decoded)) {
        echo json_encode(['ok' => false, 'reply' => 'Invalid history payload.']);
        exit();
    }

    setChatbotHistory($decoded);

    echo json_encode([
        'ok'      => true,
        'history' => getChatbotHistory(),
    ]);
    exit();
}

$result = processChatbotMessage($conn, $userId, $message);
echo json_encode($result);
