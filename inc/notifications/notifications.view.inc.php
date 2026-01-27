<?php
$instructorApprovalNotif = $instructorApprovalNotif ?? null;
$pendingPackageApprovals = $pendingPackageApprovals ?? 0;
?>
<?php if (
    isset($_SESSION['role']) &&
    $_SESSION['role'] === 1 &&
    $pendingInstructorApprovals > 0 &&
    empty($_SESSION['dismiss_admin_instructor_notif'])
): ?>
    <div id="admin-instructor-notification" class="pinned-notification">
        <strong>🔔 Pending instructor approvals</strong><br>
        There are <?= $pendingInstructorApprovals ?> instructor(s) waiting for approval.
        <a href="index.php?page=admin/InstructorManage" class="notif-link">
            Review instructors
        </a>
        <button class="notif-close"
                onclick="dismissNotification('admin_instructor','admin-instructor-notification')">×</button>
    </div>
<?php endif; ?>
<?php if (
    isset($_SESSION['role']) &&
    $_SESSION['role'] === 1 &&
    $pendingPackageApprovals > 0 &&
    empty($_SESSION['dismiss_admin_package_notif'])
): ?>
    <div id="admin-package-notification" class="pinned-notification">
        <strong>🔔 Pending package approvals</strong><br>
        There are <?= $pendingPackageApprovals ?> package(s) waiting for approval.
        <a href="index.php?page=admin/PackageManage" class="notif-link">
            Review packages
        </a>
        <button class="notif-close"
                onclick="dismissNotification('admin_package','admin-package-notification')">×</button>
    </div>
<?php endif; ?>
<?php if ($pendingInstructorRequests > 0 && empty($_SESSION['dismiss_instructor_notif'])): ?>
    <div id="instructor-notification" class="pinned-notification">
        <strong>🔔 Pending student requests</strong><br>
        You have <?= $pendingInstructorRequests ?> student(s) waiting for approval.
        <a href="index.php?page=general/InstructorDashboard" class="notif-link">
            View requests
        </a>
        <button class="notif-close"
                onclick="dismissNotification('instructor','instructor-notification')">×</button>
    </div>
<?php endif; ?>

<?php if (
    isset($_SESSION['role']) &&
    $_SESSION['role'] === 2 &&
    $instructorApprovalNotif !== null &&
    empty($_COOKIE['dismiss_instructor_approval_notif'])
): ?>

    <?php if ($instructorApprovalNotif == 1): ?>
        <div id="instructor-approval-notification" class="pinned-notification approved">
            <strong>✔ Instructor account approved</strong><br>
            You can now manage availability and accept lessons.
            <a href="index.php?page=general/InstructorDashboard" class="notif-link">
                Go to dashboard
            </a>
            <button class="notif-close"
                    onclick="dismissNotification('instructor_approval','instructor-approval-notification')">×</button>
        </div>

    <?php elseif ($instructorApprovalNotif == -1): ?>
        <div id="instructor-approval-notification" class="pinned-notification rejected">
            <strong>❌ Instructor account rejected</strong><br>
            Please contact support for more information.
            <button class="notif-close"
                    onclick="dismissNotification('instructor_approval','instructor-approval-notification')">×</button>
        </div>
    <?php endif; ?>

<?php endif; ?>

<?php if ($studentNotif !== null && empty($_COOKIE['dismiss_student_notif'])): ?>

    <?php if ($studentNotif == 1): ?>
        <div id="student-notification" class="pinned-notification approved">
            <strong>✔ Instructor approved your request</strong><br>
            You can now start booking lessons.
            <a href="index.php?page=general/InstructorDashboard" class="notif-link">
                Go to instructor
            </a>
            <button class="notif-close"
                    onclick="dismissNotification('student','student-notification')">×</button>
        </div>

    <?php elseif ($studentNotif == -1): ?>
        <div id="student-notification" class="pinned-notification rejected">
            <strong>❌ Instructor rejected your request</strong><br>
            Please choose another instructor.
            <a href="index.php?page=chooseInstructor" class="notif-link">
                Choose instructor
            </a>
            <button class="notif-close"
                    onclick="dismissNotification('student','student-notification')">×</button>
        </div>
    <?php endif; ?>

<?php endif; ?>

<?php if (
    isset($_SESSION['role']) &&
    $_SESSION['role'] === 3 &&
    $packageApprovedNotif !== 0 &&
    $packageApprovedNotif !== null &&
    empty($_COOKIE['dismiss_package_notif'])
): ?>

    <?php if ($packageApprovedNotif == 1): ?>
        <div id="package-notification" class="pinned-notification approved">
            <strong>✔ Package approved</strong><br>
            Your lesson package has been approved.
            <a href="index.php?page=clientDashboard" class="notif-link">
                Go to dashboard
            </a>
            <button class="notif-close"
                    onclick="dismissNotification('package','package-notification')">×</button>
        </div>

    <?php elseif ($packageApprovedNotif == -1): ?>
        <div id="package-notification" class="pinned-notification rejected">
            <strong>❌ Package rejected</strong><br>
            Your lesson package was rejected.
            <a href="index.php?page=general/homepage#packages" class="notif-link">
                Choose another package
            </a>
            <button class="notif-close"
                    onclick="dismissNotification('package','package-notification')">×</button>
        </div>
    <?php endif; ?>

<?php endif; ?>