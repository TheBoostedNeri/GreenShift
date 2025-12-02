<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$page = $_GET['page'] ?? 'General/homepage';

include __DIR__ . '/Private/connection Greenshift.php';
?>

<html lang="nl">
<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Greenshift</title>
    <link rel="icon" href="img/greenshift-logo.png">
    <link rel="stylesheet" href="css/stylesheet.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

<?php
include 'inc/navbar/navbar.inc.php';
include 'inc/' . htmlspecialchars($page) . '.inc.php';
?>
</body>
</html>