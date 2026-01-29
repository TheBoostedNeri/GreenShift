<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
    $showNavbar = true;
}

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

include $file;

if ($showNavbar) {
    include __DIR__ . '/inc/navbar.inc.php';
}
?>

<?php include __DIR__ . '/inc/notifications/notifications.js.inc.php'; ?>

</body>
</html>