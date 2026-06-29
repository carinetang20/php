<?php

declare(strict_types=1);

require_once __DIR__ . '/chatbot_knowledge.php';
require_once __DIR__ . '/ai_client.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/service_helpers.php';
require_once __DIR__ . '/dashboard_helpers.php';

if (!defined('CHATBOT_MAX_HISTORY')) {
    define('CHATBOT_MAX_HISTORY', 20);
}

if (!defined('CHATBOT_RATE_LIMIT')) {
    define('CHATBOT_RATE_LIMIT', 60);
}

if (!defined('CHATBOT_MAX_MESSAGE_LENGTH')) {
    define('CHATBOT_MAX_MESSAGE_LENGTH', 2000);
}

function getChatbotHistory(): array
{
    if (!isset($_SESSION['chatbot_history']) || !is_array($_SESSION['chatbot_history'])) {
        $_SESSION['chatbot_history'] = [];
    }

    return $_SESSION['chatbot_history'];
}

function appendChatbotHistory(string $role, string $content): void
{
    $history   = getChatbotHistory();
    $history[] = ['role' => $role, 'content' => $content];

    if (count($history) > CHATBOT_MAX_HISTORY) {
        $history = array_slice($history, -CHATBOT_MAX_HISTORY);
    }

    $_SESSION['chatbot_history'] = $history;
}

function clearChatbotHistory(): void
{
    $_SESSION['chatbot_history'] = [];
}

/**
 * @return list<array{role: string, content: string}>
 */
function sanitizeChatbotHistory(array $entries): array
{
    $sanitized = [];

    foreach ($entries as $entry) {
        if (!is_array($entry)) {
            continue;
        }

        $role = $entry['role'] ?? '';
        if (!in_array($role, ['user', 'assistant'], true)) {
            continue;
        }

        $content = trim((string) ($entry['content'] ?? ''));
        if ($content === '') {
            continue;
        }

        $sanitized[] = [
            'role'    => $role,
            'content' => mb_substr($content, 0, CHATBOT_MAX_MESSAGE_LENGTH),
        ];
    }

    if (count($sanitized) > CHATBOT_MAX_HISTORY) {
        $sanitized = array_slice($sanitized, -CHATBOT_MAX_HISTORY);
    }

    return $sanitized;
}

function setChatbotHistory(array $entries): void
{
    $_SESSION['chatbot_history'] = sanitizeChatbotHistory($entries);
}

function checkChatbotRateLimit(): bool
{
    $windowStart = (int) ($_SESSION['chatbot_window_start'] ?? 0);
    $count       = (int) ($_SESSION['chatbot_message_count'] ?? 0);
    $now         = time();

    if ($windowStart === 0 || ($now - $windowStart) > 3600) {
        $_SESSION['chatbot_window_start']  = $now;
        $_SESSION['chatbot_message_count'] = 0;

        return true;
    }

    if ($count >= CHATBOT_RATE_LIMIT) {
        return false;
    }

    $_SESSION['chatbot_message_count'] = $count + 1;

    return true;
}

function gatherChatbotLiveContext(mysqli $conn, int $userId): array
{
    $userStmt = $conn->prepare('SELECT firstName, lastName, email, occupation FROM users WHERE id = ? LIMIT 1');
    $userStmt->bind_param('i', $userId);
    $userStmt->execute();
    $user = $userStmt->get_result()->fetch_assoc() ?: [];

    $reqStmt = $conn->prepare("
        SELECT r.status, s.title, s.category, s.event_date, s.location
        FROM requests r
        LEFT JOIN services s ON s.id = r.service_id
        WHERE r.user_id = ?
        ORDER BY r.created_at DESC
        LIMIT 10
    ");
    $reqStmt->bind_param('i', $userId);
    $reqStmt->execute();
    $requests = $reqStmt->get_result()->fetch_all(MYSQLI_ASSOC);

    $pending = $approved = $rejected = 0;
    $statsStmt = $conn->prepare("
        SELECT status, COUNT(*) AS total
        FROM requests
        WHERE user_id = ?
        GROUP BY status
    ");
    $statsStmt->bind_param('i', $userId);
    $statsStmt->execute();
    $statsResult = $statsStmt->get_result();

    while ($row = $statsResult->fetch_assoc()) {
        match (strtolower((string) ($row['status'] ?? ''))) {
            'pending'  => $pending = (int) $row['total'],
            'approved' => $approved = (int) $row['total'],
            'rejected' => $rejected = (int) $row['total'],
            default    => null,
        };
    }

    $totalServices = 0;
    $servicesByCategory = [];
    $categoryResult = $conn->query('
        SELECT category, COUNT(*) AS total
        FROM services
        GROUP BY category
        ORDER BY category ASC
    ');

    if ($categoryResult) {
        while ($row = $categoryResult->fetch_assoc()) {
            $category = trim((string) ($row['category'] ?? 'Uncategorised'));
            $count    = (int) ($row['total'] ?? 0);
            $servicesByCategory[$category] = $count;
            $totalServices += $count;
        }
    }

    $servicesSample = [];
    $svcResult = $conn->query('
        SELECT title, category, description, event_date, location, slots_available
        FROM services
        ORDER BY event_date ASC
        LIMIT 15
    ');

    if ($svcResult) {
        while ($row = $svcResult->fetch_assoc()) {
            $slotInfo         = serviceSlotInfo($conn, $row);
            $servicesSample[] = [
                'title'           => $row['title'],
                'category'        => $row['category'],
                'date'            => $row['event_date'],
                'location'        => $row['location'],
                'remaining_slots' => $slotInfo['remaining_slots'],
                'description'     => mb_substr((string) ($row['description'] ?? ''), 0, 120),
            ];
        }
    }

    $announcements = [];
    $annResult = $conn->query('
        SELECT title, body, priority
        FROM announcements
        ORDER BY created_at DESC
        LIMIT 5
    ');

    if ($annResult) {
        while ($row = $annResult->fetch_assoc()) {
            $announcements[] = [
                'title'    => $row['title'],
                'body'     => mb_substr((string) ($row['body'] ?? ''), 0, 150),
                'priority' => $row['priority'],
            ];
        }
    }

    return [
        'user' => [
            'name'       => trim(($user['firstName'] ?? '') . ' ' . ($user['lastName'] ?? '')),
            'email'      => $user['email'] ?? '',
            'occupation' => $user['occupation'] ?? '',
        ],
        'platform_stats' => [
            'total_services'       => $totalServices,
            'services_by_category' => $servicesByCategory,
        ],
        'request_stats' => compact('pending', 'approved', 'rejected'),
        'impact'        => [
            'score' => userImpactScore($approved, $pending),
            'level' => userImpactLevel(userImpactScore($approved, $pending)),
        ],
        'requests'         => $requests,
        'services_sample'  => $servicesSample,
        'announcements' => $announcements,
        'pages'         => getChatbotPageLinks(),
    ];
}

function buildChatbotSystemPrompt(mysqli $conn, int $userId): string
{
    $overview = getChatbotPlatformOverview();
    $faqs     = implode("\n", array_map(
        static fn (array $faq): string => '- ' . $faq['q'] . ' → ' . $faq['a'],
        getChatbotFaqEntries()
    ));
    $liveJson = json_encode(
        gatherChatbotLiveContext($conn, $userId),
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
    );

    return <<<PROMPT
You are Community Connect AI — a helpful assistant for the Community Connect volunteering platform (Malaysia, UN SDG 11).

Rules:
- Answer naturally and conversationally using LIVE DATA below.
- For counts (services, requests, categories), always use platform_stats and request_stats — never count items in services_sample or requests arrays.
- services_sample is only a preview listing, not the full catalogue.
- Help with services, requests, profile, donations, support, and navigation.
- Suggest pages with: → Page Name (e.g. → Services, → My Requests).
- Stay on Community Connect topics. Never invent features or share other users' data.

{$overview}

FAQs:
{$faqs}

LIVE DATA:
{$liveJson}
PROMPT;
}

/**
 * @return list<array{role: string, content: string}>
 */
function buildChatbotApiMessages(mysqli $conn, int $userId): array
{
    $messages = [['role' => 'system', 'content' => buildChatbotSystemPrompt($conn, $userId)]];

    foreach (getChatbotHistory() as $entry) {
        $role = $entry['role'] ?? '';
        if (!in_array($role, ['user', 'assistant'], true)) {
            continue;
        }
        $messages[] = ['role' => $role, 'content' => (string) ($entry['content'] ?? '')];
    }

    return $messages;
}

/**
 * @return array{ok: bool, reply: string, provider?: string}
 */
function processChatbotMessage(mysqli $conn, int $userId, string $message): array
{
    $message = trim($message);

    if ($message === '') {
        return ['ok' => false, 'reply' => 'Please enter a message.'];
    }

    if (strlen($message) > CHATBOT_MAX_MESSAGE_LENGTH) {
        return [
            'ok'    => false,
            'reply' => 'Message is too long (max ' . CHATBOT_MAX_MESSAGE_LENGTH . ' characters).',
        ];
    }

    if (!checkChatbotRateLimit()) {
        return ['ok' => false, 'reply' => 'Too many messages. Please wait a moment and try again.'];
    }

    if (!isAiConfigured()) {
        return ['ok' => false, 'reply' => 'AI is not configured. Add your API key in .env or ai.local.php.'];
    }

    appendChatbotHistory('user', $message);

    $aiResult = callAiChat(buildChatbotApiMessages($conn, $userId));

    if (!$aiResult['ok']) {
        array_pop($_SESSION['chatbot_history']);

        $apiError = getAiLastError();
        $reply    = 'Could not get an AI response. Please try again.';
        if ($apiError !== null && $apiError !== '') {
            $reply .= ' ' . $apiError;
        }

        return [
            'ok'    => false,
            'reply' => $reply,
        ];
    }

    $reply = trim($aiResult['content']);
    appendChatbotHistory('assistant', $reply);

    return [
        'ok'       => true,
        'reply'    => $reply,
        'provider' => $aiResult['provider'] ?? getAiProviderLabel(),
    ];
}

function getChatbotGreeting(mysqli $conn, int $userId): string
{
    $stmt = $conn->prepare('SELECT firstName FROM users WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $firstName = trim((string) ($stmt->get_result()->fetch_assoc()['firstName'] ?? 'there'));

    if ($firstName === '') {
        $firstName = 'there';
    }

    return "Hi {$firstName}! I'm your Community Connect AI assistant. Ask me anything about services, your requests, donations, or the platform.";
}

/**
 * @return array{greeting: string, prompts: array<int, string>, provider: string, pageLinks: array<string, string>}
 */
function getChatbotBootData(mysqli $conn, int $userId): array
{
    return [
        'greeting'  => getChatbotGreeting($conn, $userId),
        'prompts'   => getChatbotQuickPrompts(),
        'provider'  => getAiProviderLabel(),
        'pageLinks' => getChatbotPageLinks(),
    ];
}
