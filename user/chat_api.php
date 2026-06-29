<?php

declare(strict_types=1);

session_start();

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
    echo json_encode([
        'ok'       => true,
        'greeting' => getChatbotGreeting($conn, $userId),
        'prompts'  => getChatbotQuickPrompts(),
        'provider' => getAiProviderLabel(),
    ]);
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
    echo json_encode([
        'ok'      => true,
        'reply'   => getChatbotGreeting($conn, $userId),
        'prompts' => getChatbotQuickPrompts(),
        'cleared' => true,
    ]);
    exit();
}

$result = processChatbotMessage($conn, $userId, $message);
echo json_encode($result);
