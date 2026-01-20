<?php
// Navbar does not need PHP logic yet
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
        <a href="?page=instructor/dashboard">Info</a>
        <a href="">About</a>
        <a href="?page=general/registerClient">Register</a>
        <a href="?page=login">Login</a>
        <a href="../../Greenshift/php/logout.php">Logout</a>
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
