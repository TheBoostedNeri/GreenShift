<?php
// defaults
$pendingInstructorRequests = 0;
$studentNotif = null;
$packageApprovedNotif = null;

if (!isset($_SESSION['userid'])) {
    return;
}

// get role
$stmtRole = $pdo->prepare("
    SELECT UserRoleId
    FROM `User`
    WHERE UserId = :id
");
$stmtRole->execute(['id' => $_SESSION['userid']]);
$roleId = $stmtRole->fetchColumn();

/* ======================
   INSTRUCTOR NOTIFICATION
   ====================== */
if ($roleId == 2) {
    $stmtPending = $pdo->prepare("
        SELECT COUNT(*)
        FROM students
        WHERE StudentsInstructorId = :instructor
        AND InstructorApproved = 0
    ");
    $stmtPending->execute(['instructor' => $_SESSION['userid']]);
    $pendingInstructorRequests = (int) $stmtPending->fetchColumn();
}

/* ======================
   STUDENT NOTIFICATIONS
   ====================== */
if ($roleId == 3) {

    // instructor approve / reject
    $stmtStudentNotif = $pdo->prepare("
        SELECT InstructorApproved
        FROM students
        WHERE StudentUserId = :student
        ORDER BY StudentId DESC
        LIMIT 1
    ");
    $stmtStudentNotif->execute(['student' => $_SESSION['userid']]);
    $studentNotif = $stmtStudentNotif->fetchColumn();

    // package approved
    $stmtPackageNotif = $pdo->prepare("
        SELECT PackageApproved
        FROM `User`
        WHERE UserId = :student
    ");
    $stmtPackageNotif->execute(['student' => $_SESSION['userid']]);
    $packageApprovedNotif = $stmtPackageNotif->fetchColumn();
}