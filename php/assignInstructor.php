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

$studentUserId = $_SESSION['userid'];
$instructorId  = $_POST['instructor_id'] ?? null;

// 🔎 Validate input
if (!$instructorId || !is_numeric($instructorId)) {
    die('Invalid instructor selection');
}

// 🔎 Verify user is a STUDENT with approved package
$stmt = $pdo->prepare("
    SELECT UserRoleId, PackageApproved, RemainingLessons
    FROM `User`
    WHERE UserId = :id
");
$stmt->execute(['id' => $studentUserId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (
    !$user ||
    $user['UserRoleId'] != 3 ||
    $user['PackageApproved'] != 1 ||
    $user['RemainingLessons'] <= 0
) {
    die('You are not allowed to choose an instructor');
}

// 🔎 Check if student already has an instructor
$stmt = $pdo->prepare("
    SELECT StudentId, InstructorApproved, StudentsInstructorId
    FROM students
    WHERE StudentUserId = :id
    ORDER BY StudentId DESC
    LIMIT 1
");
$stmt->execute(['id' => $studentUserId]);
$existing = $stmt->fetch(PDO::FETCH_ASSOC);

if (
    $existing &&
    $existing['StudentsInstructorId'] !== null &&
    in_array($existing['InstructorApproved'], [0, 1], true)
) {
    die('You already have an instructor request in progress.');
}

// 🔎 Verify instructor exists and is instructor
$stmt = $pdo->prepare("
    SELECT UserId
    FROM `User`
    WHERE UserId = :id AND UserRoleId = 2
");
$stmt->execute(['id' => $instructorId]);
$validInstructor = $stmt->fetchColumn();

if (!$validInstructor) {
    die('Invalid instructor');
}

// ✅ Assign instructor (pending approval)
if ($existing && $existing['InstructorApproved'] == -1) {
    // Re-request after rejection → reuse row
    $stmt = $pdo->prepare("
        UPDATE students
        SET StudentsInstructorId = :instructor,
            InstructorApproved = 0
        WHERE StudentId = :studentId
    ");
    $stmt->execute([
        'instructor' => $instructorId,
        'studentId'  => $existing['StudentId']
    ]);
} else {
    // First-time request → update existing row created at registration
    $stmt = $pdo->prepare("
        UPDATE students
        SET
            StudentsInstructorId = :instructor,
            InstructorApproved = 0
        WHERE StudentUserId = :student
    ");
    $stmt->execute([
        'student'    => $studentUserId,
        'instructor' => $instructorId
    ]);
}

// 🎉 Success → back to dashboard
header('Location: ../index.php?page=clientDashboard');
exit;