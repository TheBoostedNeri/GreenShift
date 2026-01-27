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

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
        }

        /* Wrapper so handle moves with navbar */
        .nav-wrapper {
            position: fixed;
            top: 0;
            left: -180px;
            width: 200px; /* navbar + handle */
            height: 100%;
            display: flex;
            transition: left 0.3s ease;
            z-index: 1000;
        }

        /* Side navbar */
        .side-navbar {
            width: 180px;
            background-color: #333;
            padding-top: 20px;
            display: flex;
            flex-direction: column;
        }

        .side-navbar a {
            padding: 15px 20px;
            color: white;
            text-decoration: none;
            font-size: 16px;
        }

        .side-navbar a:hover {
            background: #0000ff;
        }

        /* Green handle (visible indicator) */
        .nav-handle {
            width: 20px;
            background-color: #00c853; /* green */
            cursor: pointer;
        }

        .nav-handle::after {
            content: "☰";
            color: white;
            font-size: 20px;
            display: block;
            text-align: center;
            margin-top: 20px;
        }

        /* Page content spacing */
        .content-spacer {
            padding: 20px;
        }
    </style>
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

<style>
    /* === DASHBOARD BASE === */
    .dashboard-container,
    .dashboard-grid {
        max-width: 1000px;
        margin: 50px auto;
        padding: 20px;
        font-family: Arial, sans-serif;
    }

    h1 {
        text-align: center;
        margin-bottom: 35px;
    }

    /* === GRID LAYOUT === */
    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 25px;
    }

    /* === CARDS === */
    .card {
        background-color: #ffffff;
        padding: 22px 25px;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
    }

    .card h3 {
        margin-bottom: 15px;
    }

    .card p {
        margin: 6px 0;
        font-size: 15px;
    }

    /* === VEHICLE STATUS === */
    .vehicle-status {
        margin-top: 15px;
        padding: 10px;
        background-color: #e6f7ec;
        color: #1f7a3a;
        border-radius: 6px;
        font-weight: bold;
        font-size: 14px;
    }

    /* === QUICK ACTIONS === */
    .quick-actions {
        max-width: 1000px;
        margin: 40px auto 0;
        text-align: center;
    }

    .quick-actions h3 {
        margin-bottom: 20px;
    }

    /* === BUTTONS === */
    .btn-primary,
    .btn-secondary {
        display: inline-block;
        padding: 12px 20px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
        margin: 5px;
        transition: background-color 0.2s ease;
    }

    .btn-primary {
        background-color: #1f7a3a;
        color: #ffffff;
    }

    .btn-primary:hover {
        background-color: #16632f;
    }

    .btn-secondary {
        background-color: #dddddd;
        color: #333333;
    }

    .btn-secondary:hover {
        background-color: #cfcfcf;
    }
</style>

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
