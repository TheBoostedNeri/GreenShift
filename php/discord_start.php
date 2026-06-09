<?php
declare(strict_types=1);

session_start();
require_once __DIR__ . '/../config.php';

function redirectToLogin(string $message): void
{
    header('Location: ../index.php?page=login&discord_error=' . rawurlencode($message));
    exit;
}

$role = trim((string)($_GET['role'] ?? ''));
$allowedRoles = ['admin', 'instructor', 'student'];

if (!in_array($role, $allowedRoles, true)) {
    redirectToLogin('Invalid role selected.');
}

$clientId = trim((string)(getenv('DISCORD_CLIENT_ID') ?: (defined('DISCORD_CLIENT_ID') ? DISCORD_CLIENT_ID : '')));
$clientSecret = trim((string)(getenv('DISCORD_CLIENT_SECRET') ?: (defined('DISCORD_CLIENT_SECRET') ? DISCORD_CLIENT_SECRET : '')));
$redirectUri = trim((string)(getenv('DISCORD_REDIRECT_URI') ?: (defined('DISCORD_REDIRECT_URI') ? DISCORD_REDIRECT_URI : '')));

if ($clientId === '' || $clientSecret === '' || $redirectUri === '') {
    redirectToLogin('Discord Sign-In is not configured on server.');
}

try {
    $state = bin2hex(random_bytes(24));
} catch (Throwable $e) {
    redirectToLogin('Unable to initialize Discord login.');
}

$_SESSION['discord_oauth_state'] = $state;
$_SESSION['discord_oauth_role'] = $role;
$_SESSION['discord_oauth_started_at'] = time();

$query = http_build_query([
    'response_type' => 'code',
    'client_id' => $clientId,
    'scope' => 'identify email',
    'redirect_uri' => $redirectUri,
    'state' => $state,
    'prompt' => 'consent',
], '', '&', PHP_QUERY_RFC3986);

header('Location: https://discord.com/oauth2/authorize?' . $query);
exit;
