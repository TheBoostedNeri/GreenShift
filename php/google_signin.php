<?php
declare(strict_types=1);

session_start();
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../Private/ConnectionGreenshift.php';

function respond(int $status, array $payload): void
{
    http_response_code($status);
    echo json_encode($payload);
    exit;
}

function getRoleIdFromKey(string $role): ?int
{
    $map = [
        'admin' => 1,
        'instructor' => 2,
        'student' => 3,
    ];

    return $map[$role] ?? null;
}

function getDashboardByRoleId(int $roleId): string
{
    if ($roleId === 1) {
        return '../index.php?page=admin/instructorManage';
    }
    if ($roleId === 2) {
        return '../index.php?page=general/instructorDashboard';
    }
    if ($roleId === 3) {
        return '?page=clientDashboard';
    }

    return '../index.php?page=login';
}

function fetchGoogleTokenInfo(string $credential): ?array
{
    $endpoint = 'https://oauth2.googleapis.com/tokeninfo?id_token=' . rawurlencode($credential);

    if (function_exists('curl_init')) {
        $ch = curl_init($endpoint);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
        $response = curl_exec($ch);
        $statusCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($response === false || $statusCode !== 200) {
            return null;
        }

        $decoded = json_decode($response, true);
        return is_array($decoded) ? $decoded : null;
    }

    $response = @file_get_contents($endpoint);
    if ($response === false) {
        return null;
    }

    $decoded = json_decode($response, true);
    return is_array($decoded) ? $decoded : null;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(405, ['success' => false, 'message' => 'Method not allowed.']);
}

$rawBody = file_get_contents('php://input');
$payload = json_decode((string) $rawBody, true);
if (!is_array($payload)) {
    respond(400, ['success' => false, 'message' => 'Invalid request payload.']);
}

$credential = trim((string) ($payload['credential'] ?? ''));
$roleKey = trim((string) ($payload['role'] ?? ''));
$expectedRoleId = getRoleIdFromKey($roleKey);

if ($credential === '' || $expectedRoleId === null) {
    respond(400, ['success' => false, 'message' => 'Missing credential or role.']);
}

$clientId = trim((string) (getenv('GOOGLE_CLIENT_ID') ?: (defined('GOOGLE_CLIENT_ID') ? GOOGLE_CLIENT_ID : '')));
if ($clientId === '') {
    respond(500, ['success' => false, 'message' => 'Google Sign-In is not configured on server.']);
}

$tokenInfo = fetchGoogleTokenInfo($credential);
if (!is_array($tokenInfo)) {
    respond(401, ['success' => false, 'message' => 'Unable to verify Google token.']);
}

$audience = trim((string) ($tokenInfo['aud'] ?? ''));
$issuer = trim((string) ($tokenInfo['iss'] ?? ''));
$email = strtolower(trim((string) ($tokenInfo['email'] ?? '')));
$emailVerified = (string) ($tokenInfo['email_verified'] ?? '');
$expiry = (int) ($tokenInfo['exp'] ?? 0);
$now = time();

if ($audience !== $clientId) {
    respond(401, ['success' => false, 'message' => 'Google token audience mismatch.']);
}

if ($issuer !== 'accounts.google.com' && $issuer !== 'https://accounts.google.com') {
    respond(401, ['success' => false, 'message' => 'Google token issuer is invalid.']);
}

if ($expiry < $now) {
    respond(401, ['success' => false, 'message' => 'Google token has expired.']);
}

if ($email === '' || $emailVerified !== 'true') {
    respond(401, ['success' => false, 'message' => 'Google account email is not verified.']);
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
    respond(403, ['success' => false, 'message' => 'No account found for this Google email.']);
}

$userId = (int) ($user['userid'] ?? 0);
$userRoleId = (int) ($user['UserRoleid'] ?? 0);

if ($userRoleId !== $expectedRoleId) {
    respond(403, ['success' => false, 'message' => 'Selected role does not match this account.']);
}

session_regenerate_id(true);
$_SESSION['userid'] = $userId;
$_SESSION['role'] = $userRoleId;

respond(200, [
    'success' => true,
    'redirect' => getDashboardByRoleId($userRoleId),
]);
