<?php

// SECURITY 1: Secure session configuration
session_name('movievault');

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/~2568997/movievault/',
    'secure' => true,
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();

// SECURITY: HTTP security headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Cache-Control: no-store');

// Hide sensitive PHP errors from visitors
ini_set('display_errors', '0');
ini_set('log_errors', '1');

// Database connection
require_once __DIR__ . '/db.php';

// Load Twig
require_once __DIR__ . '/../../vendor/autoload.php';

$loader = new \Twig\Loader\FilesystemLoader(
    __DIR__ . '/../templates'
);

// SECURITY 2: Output escaping and XSS protection
$twig = new \Twig\Environment($loader, [
    'autoescape' => 'html',
    'cache' => false
]);

// SECURITY 3: Input filtering
function input(array $source, string $key): string
{
    $value = $source[$key] ?? '';

    return is_string($value) ? trim($value) : '';
}

// Load existing security functions
require_once __DIR__ . '/security.php';

// Check authentication status
$loggedIn = !empty($_SESSION['user_id']);

// Share authentication status with all Twig templates
$twig->addGlobal('logged_in', $loggedIn);

$twig->addGlobal(
    'user_name',
    $_SESSION['user_name'] ?? ''
);

// Identify the current page
$currentPage = basename($_SERVER['SCRIPT_NAME'] ?? '');

// Pages accessible without authentication
$publicPages = [
    'login.php',
    'register.php'
];

// SECURITY 4: Centralised session protection
if (!in_array($currentPage, $publicPages, true)) {

    if (!$loggedIn) {

        // Protect AJAX requests
        if ($currentPage === 'ajax_search.php') {
            http_response_code(401);
            exit('Authentication required');
        }

        // Redirect unauthenticated users
        header('Location: login.php');
        exit;
    }
}