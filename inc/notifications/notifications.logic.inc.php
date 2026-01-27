<?php
// defaults
$pendingInstructorRequests = 0;
$pendingInstructorApprovals = 0;
$pendingPackageApprovals = 0;
$studentNotif = null;
$packageApprovedNotif = null;
$instructorApprovalNotif = null;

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

    // Pending student requests (existing logic)
    $stmtPending = $pdo->prepare("
        SELECT COUNT(*)
        FROM students
        WHERE 
            StudentsInstructorId = :instructor
            AND StudentsInstructorId IS NOT NULL
            AND InstructorApproved = 0
    ");
    $stmtPending->execute(['instructor' => $_SESSION['userid']]);
    $pendingInstructorRequests = (int) $stmtPending->fetchColumn();

    // Instructor approval / rejection (new logic)
    $stmtInstructorApproval = $pdo->prepare("
        SELECT IsApproved
        FROM DrivingInstructors
        WHERE InstructorUserId = :id
    ");
    $stmtInstructorApproval->execute(['id' => $_SESSION['userid']]);
    $rawInstructorApproval = $stmtInstructorApproval->fetchColumn();
    $instructorApprovalNotif = ($rawInstructorApproval === null) ? null : (int)$rawInstructorApproval;
}

/* ======================
   ADMIN NOTIFICATIONS
   ====================== */
if ($roleId == 1) {

    // Pending instructor approvals
    $stmtAdminPending = $pdo->prepare("
        SELECT COUNT(*)
        FROM DrivingInstructors
        WHERE IsApproved IS NULL
    ");
    $stmtAdminPending->execute();
    $pendingInstructorApprovals = (int) $stmtAdminPending->fetchColumn();

    // Pending package approvals (students only)
    $stmtPendingPackages = $pdo->prepare("
        SELECT COUNT(*)
        FROM `User`
        WHERE PackageApproved = 0
    ");
    $stmtPendingPackages->execute();
    $pendingPackageApprovals = (int) $stmtPendingPackages->fetchColumn();
}

/* ======================
   STUDENT NOTIFICATIONS
   ====================== */
if ($roleId == 3) {

    // instructor approve / reject
    $stmtStudentNotif = $pdo->prepare("
        SELECT InstructorApproved
        FROM students
        WHERE 
            StudentUserId = :student
            AND StudentsInstructorId IS NOT NULL
    ");
    $stmtStudentNotif->execute(['student' => $_SESSION['userid']]);

    $rawStudentNotif = $stmtStudentNotif->fetchColumn();
    $studentNotif = ($rawStudentNotif === false) ? null : (int)$rawStudentNotif;

    // package approved
    $stmtPackageNotif = $pdo->prepare("
        SELECT PackageApproved
        FROM `User`
        WHERE UserId = :student
    ");
    $stmtPackageNotif->execute(['student' => $_SESSION['userid']]);
    $rawPackageApproved = $stmtPackageNotif->fetchColumn();
    $packageApprovedNotif = ($rawPackageApproved === null) ? null : (int)$rawPackageApproved;
}