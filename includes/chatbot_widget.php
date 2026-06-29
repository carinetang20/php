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

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/chatbot_service.php';

$basePath    = rtrim((string) (parse_url(BASE_URL, PHP_URL_PATH) ?: '/phpassignment'), '/');
$apiUrl      = $basePath . '/user/chat_api.php';
$assetPrefix = $basePath . '/includes/';
$chatUserId  = (int) ($_SESSION['user_id'] ?? 0);
$bootHistory = getChatbotHistory();
$bootPrompts = getChatbotQuickPrompts();
$bootGreeting = '';

if (isset($conn) && $conn instanceof mysqli && $chatUserId > 0) {
    $bootGreeting = getChatbotGreeting($conn, $chatUserId);
}

$chatBoot = [
    'apiUrl'   => $apiUrl,
    'userId'   => $chatUserId,
    'history'  => $bootHistory,
    'greeting' => $bootGreeting,
    'prompts'  => $bootPrompts,
    'provider' => getAiProviderLabel(),
];

$chatJsVersion = (string) (@filemtime(__DIR__ . '/chatbot.js') ?: time());
$chatCssVersion = (string) (@filemtime(__DIR__ . '/chatbot.css') ?: time());
?>

<link rel="stylesheet" href="<?= htmlspecialchars($assetPrefix) ?>chatbot.css?v=<?= htmlspecialchars($chatCssVersion) ?>">

<div id="cc-chatbot-root"
     data-api-url="<?= htmlspecialchars($apiUrl) ?>"
     data-user-id="<?= $chatUserId ?>">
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

<script>
window.CC_CHAT_BOOT = <?= json_encode($chatBoot, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
</script>
<script src="<?= htmlspecialchars($assetPrefix) ?>chatbot.js?v=<?= htmlspecialchars($chatJsVersion) ?>"></script>
