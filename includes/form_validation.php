<?php

declare(strict_types=1);

/**
 * @return array{value: string, error: string}
 */
function fv_field(string $value, string $error = ''): array
{
    return ['value' => $value, 'error' => $error];
}

function fv_trim(string $value): string
{
    return trim($value);
}

function fv_personName(string $value, int $min = 2, int $max = 50): array
{
    $value = fv_trim($value);

    if ($value === '') {
        return fv_field($value, 'This field is required.');
    }

    if (!preg_match("/^[A-Za-z][A-Za-z\s'.-]{" . ($min - 1) . ',' . ($max - 1) . "}$/", $value)) {
        return fv_field($value, "Enter a valid name ({$min}-{$max} letters).");
    }

    return fv_field($value);
}

function fv_text(string $value, int $min = 2, int $max = 255, bool $required = true): array
{
    $value = fv_trim($value);

    if ($value === '') {
        return fv_field($value, $required ? 'This field is required.' : '');
    }

    if (mb_strlen($value) < $min || mb_strlen($value) > $max) {
        return fv_field($value, "Enter between {$min} and {$max} characters.");
    }

    if (!preg_match('/^[\p{L}\p{N}\s.,!?\'"()\-\/&#@:+]+$/u', $value)) {
        return fv_field($value, 'Contains invalid characters.');
    }

    return fv_field($value);
}

function fv_textarea(string $value, int $min = 10, int $max = 5000): array
{
    $value = fv_trim($value);

    if ($value === '') {
        return fv_field($value, 'This field is required.');
    }

    if (mb_strlen($value) < $min || mb_strlen($value) > $max) {
        return fv_field($value, "Enter between {$min} and {$max} characters.");
    }

    return fv_field($value);
}

function fv_email(string $value): array
{
    $value = fv_trim($value);

    if ($value === '') {
        return fv_field($value, 'Email is required.');
    }

    if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
        return fv_field($value, 'Enter a valid email address.');
    }

    return fv_field($value);
}

function fv_phone(string $value, bool $required = true): array
{
    $value = fv_trim($value);

    if ($value === '') {
        return fv_field($value, $required ? 'Phone number is required.' : '');
    }

    $digits = preg_replace('/\D+/', '', $value);

    if ($digits === null || strlen($digits) < 8 || strlen($digits) > 15) {
        return fv_field($value, 'Enter a valid phone number (8-15 digits).');
    }

    if (!preg_match('/^\+?[0-9\s\-()]{8,20}$/', $value)) {
        return fv_field($value, 'Phone number may only contain digits, spaces, +, -, and ().');
    }

    return fv_field($value);
}

function fv_int(string $value, int $min, int $max, ?string $errorMessage = null): array
{
    $value = fv_trim($value);

    if ($value === '' || !preg_match('/^-?\d+$/', $value)) {
        return fv_field($value, $errorMessage ?? 'Enter a valid number.');
    }

    $number = (int) $value;

    if ($number < $min || $number > $max) {
        return fv_field((string) $number, $errorMessage ?? "Enter a number between {$min} and {$max}.");
    }

    return fv_field((string) $number);
}

function fv_float(string $value, float $min, float $max): array
{
    $value = fv_trim($value);

    if ($value === '' || !is_numeric($value)) {
        return fv_field($value, 'Enter a valid number.');
    }

    $number = (float) $value;

    if ($number < $min || $number > $max) {
        return fv_field((string) $number, 'Enter a valid amount.');
    }

    return fv_field((string) $number);
}

function fv_date(string $value): array
{
    $value = fv_trim($value);

    if ($value === '') {
        return fv_field($value, 'Date is required.');
    }

    $date = DateTime::createFromFormat('Y-m-d', $value);

    if (!$date || $date->format('Y-m-d') !== $value) {
        return fv_field($value, 'Enter a valid date.');
    }

    return fv_field($value);
}

function fv_dateMinAge(string $value, int $minAge): array
{
    $date = fv_date($value);

    if ($date['error'] !== '') {
        return $date;
    }

    $birthDate = new DateTime($date['value']);
    $today = new DateTime('today');
    $age = (int) $birthDate->diff($today)->y;

    if ($age < $minAge) {
        return fv_field($date['value'], "You must be at least {$minAge} years old.");
    }

    return $date;
}

function fv_time(string $value): array
{
    $value = fv_trim($value);

    if ($value === '') {
        return fv_field($value, 'Time is required.');
    }

    if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $value)) {
        return fv_field($value, 'Enter a valid time.');
    }

    return fv_field($value);
}

function fv_gender(string $value): array
{
    $value = fv_trim($value);

    if (!in_array($value, ['Male', 'Female'], true)) {
        return fv_field($value, 'Please select a valid gender.');
    }

    return fv_field($value);
}

function fv_password(string $value, int $min = 6): array
{
    $value = (string) $value;

    if ($value === '') {
        return fv_field('', 'Password is required.');
    }

    if (strlen($value) < $min) {
        return fv_field('', 'Password must be at least ' . $min . ' characters.');
    }

    return fv_field($value);
}

function fv_passwordConfirm(string $password, string $confirm): array
{
    if ($confirm === '') {
        return fv_field('', 'Please confirm your password.');
    }

    if ($password !== $confirm) {
        return fv_field($confirm, 'Passwords do not match.');
    }

    return fv_field($confirm);
}

function fv_inList(string $value, array $allowed, string $label = 'selection'): array
{
    $value = fv_trim($value);

    if ($value === '' || !in_array($value, $allowed, true)) {
        return fv_field($value, "Please select a valid {$label}.");
    }

    return fv_field($value);
}

/**
 * @param array<string, string> $errors
 */
function fv_firstError(array $errors): string
{
    foreach ($errors as $error) {
        if ($error !== '') {
            return $error;
        }
    }

    return 'Please correct the highlighted fields.';
}

/**
 * @param array<int, array{value: string, error: string}> $results
 * @return array{ok: bool, errors: array<string, string>, values: array<string, string>}
 */
function fv_collect(array $results): array
{
    $errors = [];
    $values = [];

    foreach ($results as $key => $result) {
        $values[$key] = $result['value'];
        if ($result['error'] !== '') {
            $errors[$key] = $result['error'];
        }
    }

    return [
        'ok' => $errors === [],
        'errors' => $errors,
        'values' => $values,
    ];
}

/**
 * @param array<string, mixed> $post
 * @param array<int, string> $categoryValues
 * @return array{ok: bool, errors: array<string, string>, values: array<string, string>}
 */
function fv_serviceForm(array $post, array $categoryValues): array
{
    $validated = fv_collect([
        'title' => fv_text($post['title'] ?? '', 3, 120),
        'description' => fv_textarea($post['description'] ?? '', 10, 5000),
        'location' => fv_text($post['location'] ?? '', 3, 150),
        'date' => fv_date($post['date'] ?? ''),
        'start_time' => fv_time($post['start_time'] ?? ''),
        'end_time' => fv_time($post['end_time'] ?? ''),
        'slots_available' => fv_int((string) ($post['slots_available'] ?? ''), 1, 9999),
        'category' => fv_inList($post['category'] ?? '', $categoryValues, 'category'),
    ]);

    if (
        $validated['ok']
        && $validated['values']['end_time'] <= $validated['values']['start_time']
    ) {
        $validated['ok'] = false;
        $validated['errors']['end_time'] = 'End time must be after the start time.';
    }

    return $validated;
}
