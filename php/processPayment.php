<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 🔒 Must be logged in
if (!isset($_SESSION['userid'])) {
    header('Location: index.php?page=login');
    exit;
}

require_once __DIR__ . '/../Private/ConnectionGreenshift.php';

$userId = $_SESSION['userid'];
$packageId = $_POST['package_id'] ?? null;

// 🔎 Validate input
if (!$packageId || !is_numeric($packageId)) {
    die('Invalid package');
}

// 🔐 Check if user already has an active package
$stmt = $pdo->prepare("
    SELECT RemainingLessons, PackageApproved
    FROM User
    WHERE UserId = :id
");
$stmt->execute([':id' => $userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && $user['PackageApproved'] == 1 && $user['RemainingLessons'] > 0) {
    die('You already have an active package');
}

// 📦 Fetch package data
$stmt = $pdo->prepare("
    SELECT Lessons
    FROM LessonPackages
    WHERE PackId = :id AND Active = 1
");
$stmt->execute([':id' => $packageId]);
$package = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$package) {
    die('Package not found');
}

// 💳 SIMULATED PAYMENT (always successful)
$stmt = $pdo->prepare("
    UPDATE User
    SET LessonPacket = :packet,
        RemainingLessons = :lessons,
        PackageApproved = 0
    WHERE UserId = :user
");

$stmt->execute([
    ':packet' => $packageId,
    ':lessons' => $package['Lessons'],
    ':user' => $userId
]);

// ✅ Redirect after success
header('Location: ../index.php?page=general/orderConfirmed');
exit;