<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
    $showNavbar = true;
}

// database connection
include __DIR__ . '/Private/ConnectionGreenshift.php';

include __DIR__ . '/inc/notifications/notifications.logic.inc.php';

$page = $_GET['page'] ?? 'general/homepage';

$page = ltrim($page, '/');
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Greenshift</title>
    <link rel="icon" href="img/greenshift-logo.png">
    <link rel="stylesheet" href="css/stylesheet.css">
</head>
<body>

<?php include __DIR__ . '/inc/notifications/notifications.view.inc.php'; ?>

<?php
$file = __DIR__ . '/inc/' . $page . '.inc.php';

if (!file_exists($file)) {
    die('Page not found');
}

// include page FIRST (auth / redirects happen here)
include $file;

// include navbar AFTER page logic
if ($showNavbar) {
    include __DIR__ . '/inc/navbar.inc.php';
}
?>

<?php include __DIR__ . '/inc/notifications/notifications.js.inc.php'; ?>

</body>
</html>

<style>
    /* Pinned instructor notification */
    .pinned-notification {
        position: fixed;
        top: 90px;
        right: 24px;
        z-index: 9999;

        background: rgba(255, 255, 255, 0.66);
        border-left: 6px solid #2e7d32;
        padding: 14px 16px 14px 14px;
        border-radius: 8px;
        backdrop-filter: blur(25px);

        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.18);
        max-width: 300px;

        font-size: 14px;
        color: #2f4f3a;
        animation: slideInNotif 0.35s ease-out;
    }

    /* Notification title */
    .pinned-notification strong {
        color: #2e7d32;
        font-size: 15px;
    }

    /* Link inside notification */
    .pinned-notification .notif-link {
        display: inline-block;
        margin-top: 6px;
        color: #2e7d32;
        font-weight: 600;
        text-decoration: none;
    }

    .pinned-notification .notif-link:hover {
        text-decoration: underline;
    }

    /* Close button */
    .notif-close {
        position: absolute;
        top: 6px;
        right: 8px;
        border: none;
        background: none;
        font-size: 18px;
        cursor: pointer;
        color: #777;
    }

    .notif-close:hover {
        color: #000;
    }

    /* Slide-in animation */
    @keyframes slideInNotif {
        from {
            transform: translateX(20px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    /* Student notification variants */
    .pinned-notification.approved {
        border-left-color: #2e7d32;
    }

    .pinned-notification.rejected {
        border-left-color: #c62828;
    }
</style>