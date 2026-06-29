<?php

declare(strict_types=1);

require_once __DIR__ . '/env.php';
loadProjectEnv();

if (!defined('AI_PROVIDER')) {
    define('AI_PROVIDER', (string) (getenv('AI_PROVIDER') ?: 'gemini'));
}

if (!defined('OPENAI_API_KEY')) {
    define('OPENAI_API_KEY', (string) (getenv('OPENAI_API_KEY') ?: ''));
}

if (!defined('OPENAI_MODEL')) {
    define('OPENAI_MODEL', (string) (getenv('OPENAI_MODEL') ?: 'gpt-4o-mini'));
}

if (!defined('GEMINI_API_KEY')) {
    define('GEMINI_API_KEY', (string) (getenv('GEMINI_API_KEY') ?: ''));
}

if (!defined('GEMINI_MODEL')) {
    define('GEMINI_MODEL', (string) (getenv('GEMINI_MODEL') ?: 'gemini-2.5-flash'));
}

$aiLocalConfig = __DIR__ . '/../ai.local.php';
if (is_file($aiLocalConfig) && GEMINI_API_KEY === '' && OPENAI_API_KEY === '') {
    require_once $aiLocalConfig;
}

/** @var string|null */
$GLOBALS['_ai_last_error'] = null;

function getAiLastError(): ?string
{
    return $GLOBALS['_ai_last_error'] ?? null;
}

function setAiLastError(?string $message): void
{
    $GLOBALS['_ai_last_error'] = $message;
}

function isAiConfigured(): bool
{
    return strtolower(AI_PROVIDER) === 'gemini'
        ? GEMINI_API_KEY !== ''
        : OPENAI_API_KEY !== '';
}

function getAiProviderLabel(): string
{
    return strtolower(AI_PROVIDER) === 'gemini' ? 'Gemini' : 'OpenAI';
}

/**
 * @param list<array{role: string, content: string}> $messages
 * @return array{ok: bool, content: string, provider?: string}
 */
function callAiChat(array $messages): array
{
    setAiLastError(null);

    if (!isAiConfigured()) {
        setAiLastError('API key missing in .env or ai.local.php');

        return ['ok' => false, 'content' => ''];
    }

    return strtolower(AI_PROVIDER) === 'gemini'
        ? callGeminiChat($messages)
        : callOpenAiChat($messages);
}

/**
 * @param list<array{role: string, content: string}> $messages
 * @return array{ok: bool, content: string, provider?: string}
 */
function callOpenAiChat(array $messages): array
{
    $payload = json_encode([
        'model'       => OPENAI_MODEL,
        'messages'    => $messages,
        'temperature' => 0.7,
        'max_tokens'  => 900,
    ]);

    if ($payload === false) {
        return ['ok' => false, 'content' => ''];
    }

    $response = aiHttpPost(
        'https://api.openai.com/v1/chat/completions',
        ['Content-Type: application/json', 'Authorization: Bearer ' . OPENAI_API_KEY],
        $payload
    );

    if (!$response['ok']) {
        setAiLastError($response['error'] ?? 'OpenAI request failed');

        return ['ok' => false, 'content' => ''];
    }

    $data = json_decode($response['body'], true);
    $text = trim((string) ($data['choices'][0]['message']['content'] ?? ''));

    return $text !== ''
        ? ['ok' => true, 'content' => $text, 'provider' => 'openai']
        : ['ok' => false, 'content' => ''];
}

/**
 * @param list<array{role: string, content: string}> $messages
 * @return array{ok: bool, content: string, provider?: string}
 */
function callGeminiChat(array $messages): array
{
    $systemText = '';
    $contents   = [];

    foreach ($messages as $message) {
        $role    = $message['role'] ?? 'user';
        $content = trim((string) ($message['content'] ?? ''));

        if ($content === '') {
            continue;
        }

        if ($role === 'system') {
            $systemText .= ($systemText !== '' ? "\n\n" : '') . $content;
            continue;
        }

        $contents[] = [
            'role'  => $role === 'assistant' ? 'model' : 'user',
            'parts' => [['text' => $content]],
        ];
    }

    if ($contents === []) {
        return ['ok' => false, 'content' => ''];
    }

    $payloadData = [
        'contents'         => $contents,
        'generationConfig' => ['temperature' => 0.7, 'maxOutputTokens' => 900],
    ];

    if ($systemText !== '') {
        $payloadData['systemInstruction'] = ['parts' => [['text' => $systemText]]];
    }

    $payload = json_encode($payloadData);

    if ($payload === false) {
        return ['ok' => false, 'content' => ''];
    }

    $url = 'https://generativelanguage.googleapis.com/v1beta/models/'
        . rawurlencode(GEMINI_MODEL)
        . ':generateContent?key=' . rawurlencode(GEMINI_API_KEY);

    $response = aiHttpPost($url, ['Content-Type: application/json'], $payload);

    if (!$response['ok']) {
        setAiLastError($response['error'] ?? 'Gemini request failed');

        return ['ok' => false, 'content' => ''];
    }

    $data = json_decode($response['body'], true);
    $text = trim((string) ($data['candidates'][0]['content']['parts'][0]['text'] ?? ''));

    if ($text === '' && isset($data['candidates'][0]['finishReason'])) {
        setAiLastError('Gemini returned an empty response (' . $data['candidates'][0]['finishReason'] . ').');
    }

    return $text !== ''
        ? ['ok' => true, 'content' => $text, 'provider' => 'gemini']
        : ['ok' => false, 'content' => ''];
}

/**
 * @return array{ok: bool, body: string, error?: string, http_code: int}
 */
function aiHttpPost(string $url, array $headers, string $payload): array
{
    $ch = curl_init($url);

    if ($ch === false) {
        return ['ok' => false, 'body' => '', 'error' => 'Network error.', 'http_code' => 0];
    }

    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER     => $headers,
        CURLOPT_POSTFIELDS     => $payload,
        CURLOPT_TIMEOUT        => 60,
    ]);

    $body     = curl_exec($ch);
    $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErr  = curl_error($ch);
    curl_close($ch);

    if ($body === false) {
        return ['ok' => false, 'body' => '', 'error' => $curlErr ?: 'Network error.', 'http_code' => $httpCode];
    }

    if ($httpCode < 200 || $httpCode >= 300) {
        $decoded = json_decode($body, true);
        $apiMsg  = $decoded['error']['message'] ?? trim($body);

        return ['ok' => false, 'body' => $body, 'error' => $apiMsg, 'http_code' => $httpCode];
    }

    return ['ok' => true, 'body' => $body, 'http_code' => $httpCode];
}
