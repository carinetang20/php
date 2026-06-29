<?php

declare(strict_types=1);

/**
 * Load key=value pairs from a .env file into getenv / $_ENV / $_SERVER.
 */
function loadProjectEnv(?string $envPath = null): void
{
    static $loaded = false;

    if ($loaded) {
        return;
    }

    $loaded = true;

    if ($envPath === null) {
        $envPath = dirname(__DIR__) . '/.env';
    }

    if (!is_file($envPath) || !is_readable($envPath)) {
        return;
    }

    $lines = file($envPath, FILE_IGNORE_NEW_LINES);

    if ($lines === false) {
        return;
    }

    foreach ($lines as $line) {
        $line = trim($line);

        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }

        if (!str_contains($line, '=')) {
            continue;
        }

        [$name, $value] = explode('=', $line, 2);
        $name  = trim($name);
        $value = trim($value);

        if ($name === '') {
            continue;
        }

        if (
            (str_starts_with($value, '"') && str_ends_with($value, '"'))
            || (str_starts_with($value, "'") && str_ends_with($value, "'"))
        ) {
            $value = substr($value, 1, -1);
        }

        if (getenv($name) === false) {
            putenv($name . '=' . $value);
        }

        $_ENV[$name]    = $value;
        $_SERVER[$name] = $value;
    }
}
