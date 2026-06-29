<?php

declare(strict_types=1);

if (defined('CHATBOT_WIDGET_LOADED')) {
    return;
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['user_id']) || ($_SESSION['role'] ?? '') === 'admin') {
    return;
}

define('CHATBOT_WIDGET_LOADED', true);

$scriptDir = dirname($_SERVER['SCRIPT_NAME'] ?? '');
$apiUrl    = str_ends_with($scriptDir, '/user') ? 'chat_api.php' : 'user/chat_api.php';

$assetPrefix = str_ends_with($scriptDir, '/user') ? '../includes/' : '../includes/';
if (!str_contains($scriptDir, '/user') && !str_contains($scriptDir, '/admin') && !str_contains($scriptDir, '/auth')) {
    $assetPrefix = 'includes/';
    $apiUrl      = 'user/chat_api.php';
}
?>

<link rel="stylesheet" href="<?= htmlspecialchars($assetPrefix) ?>chatbot.css">

<div id="cc-chatbot-root" data-api-url="<?= htmlspecialchars($apiUrl) ?>">
    <div id="cc-chat-panel" class="cc-chat-panel" role="dialog" aria-label="Community Connect Assistant">
        <div class="cc-chat-header">
            <div class="cc-chat-header-info">
                <div class="cc-chat-avatar" aria-hidden="true">
                    <i class="bi bi-stars"></i>
                </div>
                <div>
                    <p class="cc-chat-title">Community Connect AI</p>
                    <p class="cc-chat-subtitle" id="cc-chat-subtitle">Powered by AI · Ask anything</p>
                </div>
            </div>
            <div class="cc-chat-header-actions">
                <button type="button" id="cc-chat-clear" class="cc-chat-icon-btn" title="Clear chat" aria-label="Clear chat">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </button>
                <button type="button" id="cc-chat-close" class="cc-chat-icon-btn" title="Close" aria-label="Close chat">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
        </div>

        <div class="cc-chat-body">
            <div id="cc-chat-messages" class="cc-chat-messages" aria-live="polite"></div>
            <button type="button" id="cc-chat-scroll-btn" class="cc-chat-scroll-btn" aria-label="Scroll to latest messages">
                <i class="bi bi-chevron-down"></i>
            </button>
        </div>

        <div id="cc-chat-prompts" class="cc-chat-prompts"></div>

        <div class="cc-chat-input-wrap">
            <form id="cc-chat-form" class="cc-chat-form">
                <textarea id="cc-chat-input"
                          class="cc-chat-input"
                          rows="1"
                          placeholder="Ask about services, your requests..."
                          maxlength="2000"
                          aria-label="Chat message"></textarea>
                <button type="submit" id="cc-chat-send" class="cc-chat-send" aria-label="Send message">
                    <i class="bi bi-send-fill"></i>
                </button>
            </form>
        </div>
    </div>

    <button type="button" id="cc-chat-launcher" class="cc-chat-launcher" aria-label="Open Community Connect assistant">
        <i class="bi bi-chat-dots-fill"></i>
    </button>
</div>

<script src="<?= htmlspecialchars($assetPrefix) ?>chatbot.js"></script>
