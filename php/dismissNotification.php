<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Must be logged in and must send a type
if (!isset($_SESSION['userid'], $_POST['type'])) {
    http_response_code(400);
    exit;
}

$type   = $_POST['type'];
$userId = $_SESSION['userid'];

switch ($type) {

    // Instructor: session-based
    case 'instructor':
        $_SESSION['dismiss_instructor_notif'] = true;
        break;

    // Student instructor approval/rejection: permanent dismissal via cookie (1 year)
    case 'student':
        // Permanent dismiss via cookie (1 year)
        setcookie(
            'dismiss_student_notif',
            '1',
            time() + (365 * 24 * 60 * 60),
            '/',
            '',
            false,
            true
        );
        break;

    // Package approved: permanent dismissal via cookie (1 year)
    case 'package':
        // Permanent dismiss via cookie (1 year)
        setcookie(
            'dismiss_package_notif',
            '1',
            time() + (365 * 24 * 60 * 60),
            '/',
            '',
            false,
            true
        );
        break;

    // Instructor approval/rejection: permanent dismissal via cookie (1 year)
    case 'instructor_approval':
        setcookie(
            'dismiss_instructor_approval_notif',
            '1',
            time() + (365 * 24 * 60 * 60),
            '/',
            '',
            false,
            true
        );
        break;

    // Admin instructor approval: session-based
    case 'admin_instructor':
        $_SESSION['dismiss_admin_instructor_notif'] = true;
        break;

    default:
        http_response_code(400);
        exit;
}

// No output, just success
http_response_code(204);
exit;