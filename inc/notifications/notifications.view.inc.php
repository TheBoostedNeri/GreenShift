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

<?php if ($studentNotif !== null && empty($_COOKIE['dismiss_student_notif'])): ?>

    <?php if ($studentNotif == 1): ?>
        <div id="student-notification" class="pinned-notification approved">
            <strong>✔ Instructor approved you</strong><br>
            You can now start booking lessons.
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

<?php if ($packageApprovedNotif == 1 && empty($_COOKIE['dismiss_package_notif'])): ?>
    <div id="package-notification" class="pinned-notification approved">
        <strong>✔ Package approved</strong><br>
        Your lesson package has been approved.
        <a href="index.php?page=clientDashboard" class="notif-link">
            Go to dashboard
        </a>
        <button class="notif-close"
                onclick="dismissNotification('package','package-notification')">×</button>
    </div>
<?php endif; ?>