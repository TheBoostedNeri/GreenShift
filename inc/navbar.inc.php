<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sliding Left Navbar</title>
</head>
<body>

<!-- Sliding nav with handle -->
<div id="navWrapper" class="nav-wrapper">
    <div class="side-navbar">
        <a href="?page=general/homepage">Home</a>
<?php if (!isset($_SESSION['role']) || $_SESSION['role'] !== 1): ?>
        <a href="?page=general/homepage#packages">Packages</a>
<?php endif; ?>
<?php if (isset($_SESSION['userid'], $_SESSION['role']) && $_SESSION['role'] === 2): ?>
    <a href="?page=general/InstructorDashboard">Instructor Dashboard</a>

<?php elseif (isset($_SESSION['userid'], $_SESSION['role']) && $_SESSION['role'] === 1): ?>
    <a href="?page=admin/instructorManage">Ride Instructors</a>
    <a href="?page=admin/PackageManage">Packages</a>

<?php elseif (isset($_SESSION['userid'], $_SESSION['role']) && $_SESSION['role'] === 3): ?>
    <a href="?page=clientDashboard">Dashboard</a>
<?php endif; ?>
        <a href="?page=general/about">About</a>
<?php if (!isset($_SESSION['userid'])): ?>
    <a href="?page=login">Login</a>
    <a href="?page=general/registerClient">Register</a>
<?php else: ?>
    <a href="../../Greenshift/php/logout.php">Logout</a>
<?php endif; ?>
    </div>

    <!-- Always-visible handle -->
    <div class="nav-handle"></div>
</div>

<!-- JavaScript -->
<script>
    const navWrapper = document.getElementById("navWrapper");

    document.addEventListener("mousemove", function (e) {
        if (e.clientX < 160) {
            navWrapper.style.left = "0px";
        } else {
            navWrapper.style.left = "-180px";
        }
    });
</script>

</body>
</html>
