<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$supportedLanguages = ['en', 'hi'];

if (isset($_GET['lang']) && in_array($_GET['lang'], $supportedLanguages, true)) {
    $_SESSION['site_language'] = $_GET['lang'];
}

$currentLanguage = $_SESSION['site_language'] ?? 'en';

$translations = require __DIR__ . '/../languages/' . $currentLanguage . '.php';

function t(string $key): string {
    global $translations;
    return htmlspecialchars($translations[$key] ?? $key, ENT_QUOTES, 'UTF-8');
}
function csrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verifyCsrfToken(?string $token): bool {
    return is_string($token)
        && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}