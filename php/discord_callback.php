<?php
declare(strict_types=1);

session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../Private/ConnectionGreenshift.php';

function redirectToLogin(string $message): void
{
    header('Location: ../index.php?page=login&discord_error=' . rawurlencode($message));
    exit;
}

function roleIdFromKey(string $role): ?int
{
    $map = [
        'admin' => 1,
        'instructor' => 2,
        'student' => 3,
    ];

    return $map[$role] ?? null;
}

function dashboardByRoleId(int $roleId): string
{
    if ($roleId === 1) {
        return '../index.php?page=admin/instructorManage';
    }
    if ($roleId === 2) {
        return '../index.php?page=general/instructorDashboard';
    }
    if ($roleId === 3) {
        return '../index.php?page=clientDashboard';
    }

    return '../index.php?page=login';
}

function postForm(string $url, array $fields): ?array
{
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($fields, '', '&', PHP_QUERY_RFC3986));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/x-www-form-urlencoded']);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 12);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);

        $response = curl_exec($ch);
        $statusCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($response === false || $statusCode < 200 || $statusCode > 299) {
            return null;
        }

        $decoded = json_decode($response, true);
        return is_array($decoded) ? $decoded : null;
    }

    $context = stream_context_create([
        'http' => [
            'method' => 'POST',
            'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
            'content' => http_build_query($fields, '', '&', PHP_QUERY_RFC3986),
            'timeout' => 12,
        ],
    ]);

    $response = @file_get_contents($url, false, $context);
    if ($response === false) {
        return null;
    }

    $decoded = json_decode($response, true);
    return is_array($decoded) ? $decoded : null;
}

function getJsonWithBearer(string $url, string $token): ?array
{
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $token,
            'Accept: application/json',
        ]);

        $response = curl_exec($ch);
        $statusCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($response === false || $statusCode < 200 || $statusCode > 299) {
            return null;
        }

        $decoded = json_decode($response, true);
        return is_array($decoded) ? $decoded : null;
    }

    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'header' => "Authorization: Bearer {$token}\r\nAccept: application/json\r\n",
            'timeout' => 10,
        ],
    ]);

    $response = @file_get_contents($url, false, $context);
    if ($response === false) {
        return null;
    }

    $decoded = json_decode($response, true);
    return is_array($decoded) ? $decoded : null;
}

if (isset($_GET['error'])) {
    $description = trim((string)($_GET['error_description'] ?? 'Discord login was cancelled.'));
    redirectToLogin($description !== '' ? $description : 'Discord login was cancelled.');
}

$code = trim((string)($_GET['code'] ?? ''));
$state = trim((string)($_GET['state'] ?? ''));
$sessionState = trim((string)($_SESSION['discord_oauth_state'] ?? ''));
$roleKey = trim((string)($_SESSION['discord_oauth_role'] ?? ''));
$startedAt = (int)($_SESSION['discord_oauth_started_at'] ?? 0);

unset($_SESSION['discord_oauth_state'], $_SESSION['discord_oauth_role'], $_SESSION['discord_oauth_started_at']);

if ($code === '' || $state === '' || $sessionState === '') {
    redirectToLogin('Missing Discord authorization data.');
}

if (!hash_equals($sessionState, $state)) {
    redirectToLogin('Discord login session is invalid. Please try again.');
}

if ($startedAt > 0 && (time() - $startedAt) > 600) {
    redirectToLogin('Discord login session has expired. Please try again.');
}

$expectedRoleId = roleIdFromKey($roleKey);
if ($expectedRoleId === null) {
    redirectToLogin('Invalid role for Discord login.');
}

$clientId = trim((string)(getenv('DISCORD_CLIENT_ID') ?: (defined('DISCORD_CLIENT_ID') ? DISCORD_CLIENT_ID : '')));
$clientSecret = trim((string)(getenv('DISCORD_CLIENT_SECRET') ?: (defined('DISCORD_CLIENT_SECRET') ? DISCORD_CLIENT_SECRET : '')));
$redirectUri = trim((string)(getenv('DISCORD_REDIRECT_URI') ?: (defined('DISCORD_REDIRECT_URI') ? DISCORD_REDIRECT_URI : '')));

if ($clientId === '' || $clientSecret === '' || $redirectUri === '') {
    redirectToLogin('Discord Sign-In is not configured on server.');
}

$tokenResponse = postForm('https://discord.com/api/oauth2/token', [
    'client_id' => $clientId,
    'client_secret' => $clientSecret,
    'grant_type' => 'authorization_code',
    'code' => $code,
    'redirect_uri' => $redirectUri,
]);

if (!is_array($tokenResponse)) {
    redirectToLogin('Failed to authenticate with Discord.');
}

$accessToken = trim((string)($tokenResponse['access_token'] ?? ''));
if ($accessToken === '') {
    redirectToLogin('Discord did not return an access token.');
}

$discordUser = getJsonWithBearer('https://discord.com/api/users/@me', $accessToken);
if (!is_array($discordUser)) {
    redirectToLogin('Unable to fetch Discord profile.');
}

$email = strtolower(trim((string)($discordUser['email'] ?? '')));
$verified = (bool)($discordUser['verified'] ?? false);

if ($email === '') {
    redirectToLogin('Discord account has no email. Allow email scope and try again.');
}

if (!$verified) {
    redirectToLogin('Discord email must be verified.');
}

$query = "
    SELECT userid, UserRoleid
    FROM `user`
    WHERE LOWER(Email) = :email
    LIMIT 1
";

$stmt = $pdo->prepare($query);
$stmt->execute(['email' => $email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    redirectToLogin('No account found for this Discord email.');
}

$userId = (int)($user['userid'] ?? 0);
$userRoleId = (int)($user['UserRoleid'] ?? 0);

if ($userRoleId !== $expectedRoleId) {
    redirectToLogin('Selected role does not match this account.');
}

session_regenerate_id(true);
$_SESSION['userid'] = $userId;
$_SESSION['role'] = $userRoleId;

header('Location: ' . dashboardByRoleId($userRoleId));
exit;
