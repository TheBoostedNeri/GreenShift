<!DOCTYPE html>
<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include "Private/ConnectionGreenshift.php";
// Fetch lesson packages
$stmtPackages = $pdo->prepare("SELECT * FROM LessonPackages WHERE Active = 1");
$stmtPackages->execute();
$packages = $stmtPackages->fetchAll(PDO::FETCH_ASSOC);

// Determine the most expensive package
$mostExpensivePrice = 0;
if (!empty($packages)) {
    foreach ($packages as $p) {
        if ($p['Price'] > $mostExpensivePrice) {
            $mostExpensivePrice = $p['Price'];
        }
    }
}

// Fetch instructors
$stmtInstructors = $pdo->prepare("SELECT * FROM User WHERE UserRoleId = 2");
$stmtInstructors->execute();
$instructors = $stmtInstructors->fetchAll(PDO::FETCH_ASSOC);

// Fetch user's package approval status
$packageStatus = null;
if (isset($_SESSION['userid'])) {
    $stmtStatus = $pdo->prepare("
        SELECT PackageApproved
        FROM User
        WHERE UserId = :id
    ");
    $stmtStatus->execute([':id' => $_SESSION['userid']]);
    $packageStatus = $stmtStatus->fetchColumn();
}
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GreenShift | Driving School</title>
</head>
<body>

<section class="hero" id="hero">
    <div class="container">
        <h1>Drive Into the Future</h1>
        <p>Join the first driving school in the Netherlands. Sustainable, modern, and ready for you.</p>
        <?php if (isset($_SESSION['userid']) && $packageStatus !== null): ?>
            <?php if ($packageStatus == 1): ?>
                <div class="package-notification approved">
                    ✔ Your package is approved
                </div>
            <?php else: ?>
                <div class="package-notification pending">
                    ⏳ Your package is awaiting approval
                </div>
            <?php endif; ?>
        <?php endif; ?>
        <a href="#packages" class="btn-primary">View Packages</a>
    </div>
</section>

<section class="packages" id="packages">
    <div class="container">
        <h2 class="section-title">Our Packages <i class="fa-solid fa-box"></i></h2>
        <div class="package-grid">

            <?php
            $index = 0;
            foreach ($packages as $p):
                $index++;
                $cardClasses = 'package-card';
                if ($index === 2) {
                    $cardClasses .= ' featured-glow';
                }
                if ($p['Price'] == $mostExpensivePrice) {
                    $cardClasses .= ' most-expensive-glow';
                }
                ?>
                <div class="<?= $cardClasses ?>">
                    <div class="package-name"><?= htmlspecialchars($p['Name']) ?></div>
                    <div class="price">€<?= $p['Price'] ?></div>
                    <ul class="features fa-ul">
                        <li><span class="fa-li"><i class="fa-solid fa-book"></i></span><?= htmlspecialchars($p['Lessons']) ?> Driving Lessons</li>
                        <li><span class="fa-li"><i class="fas fa-check-circle"></i></span><?= htmlspecialchars($p['Description'] ?? '') ?></li>
                    </ul>
                    <?php if (isset($_SESSION['userid'])): ?>
                        <a href="index.php?page=general/payment&package_id=<?= $p['PackId'] ?>" class="btn-primary">
                            Choose <?= htmlspecialchars($p['Name']) ?>
                        </a>
                    <?php else: ?>
                        <?php
                        $_SESSION['redirect_after_login'] = "index.php?page=general/payment&package_id=" . $p['PackId'];
                        ?>
                        <a href="index.php?page=login" class="btn-primary">
                            Choose <?= htmlspecialchars($p['Name']) ?>
                        </a>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

        </div>
    </div>
</section>

<section class="instructors" id="instructors">
    <div class="container">
        <h2 class="section-title">Our Instructors</h2>
        <div class="instructor-grid">
            <?php foreach ($instructors as $instructor): ?>
                <?php
                $firstName = htmlspecialchars($instructor['FirstName']);
                $lastName = htmlspecialchars($instructor['LastName']);
                $initials = strtoupper(substr($firstName, 0, 1) . substr($lastName, 0, 1));
                ?>
                <div class="instructor-card">
                    <div class="instructor-initials"><?= $initials ?></div>
                    <div class="instructor-name"><?= $firstName . ' ' . $lastName ?></div>
                    <p><i class="fa-solid fa-envelope"></i> <?= htmlspecialchars($instructor['Email'] ?? '') ?></p>
                    <p><i class="fa-solid fa-phone"></i> <?= htmlspecialchars($instructor['PhoneNumber'] ?? 'Not available') ?></p>
                    <p><i class="fa-solid fa-location-dot"></i> <?= htmlspecialchars($instructor['Address'] ?? 'Not available')?></p>
                    <p><i class="fa-solid fa-car"></i> <?= htmlspecialchars($instructor['CarModel'] ?? 'Not assigned') ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="info-section">
    <div class="container">
        <h3>Why GreenShift?</h3>
        <p>We handle everything digitally. From registering online to scheduling your lessons directly with your preferred instructor.</p>
        <br>
        <p><strong>Available Lesson Times:</strong><br>
            Mon - Sat: 08:00 - 20:00 </p>
    </div>
</section>

<footer>
    <div class="container">
        <p>&copy; 2025 GreenShift. All Rights Reserved.</p>
    </div>
</footer>

</body>
<style>
.package-notification {
    margin-top: 15px;
    display: inline-block;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 14px;
    font-weight: 600;
}

.package-notification.approved {
    background: #e8f5e9;
    color: #2e7d32;
}

.package-notification.pending {
    background: #fff3e0;
    color: #c77700;
}
</style>
</html>