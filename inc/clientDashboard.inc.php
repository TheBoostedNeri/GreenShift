<?php

if (!isset($_SESSION['userid'])) {
    header("Location: index.php?page=login");
    exit;
}

$userid = $_SESSION['userid'];

$query = "
    SELECT 
        UserId,
        FirstName,
        Infix,
        LastName,
        Email,
        UserRoleId
    FROM `user`
    WHERE UserId = :userid
    LIMIT 1
";

$stmt = $pdo->prepare($query);
$stmt->execute(['userid' => $userid]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo "User not found.";
    exit;
}

// fetch package
$packageQuery = "
    SELECT 
        lp.Name,
        u.RemainingLessons,
        u.PackageApproved
    FROM `user` u
    JOIN LessonPackages lp ON lp.PackId = u.LessonPacket
    WHERE u.UserId = :userid
    LIMIT 1
";

$packageStmt = $pdo->prepare($packageQuery);
$packageStmt->execute(['userid' => $userid]);
$package = $packageStmt->fetch(PDO::FETCH_ASSOC);

$canChooseInstructor = false;

if ($package && $package['PackageApproved'] == 1 && $package['RemainingLessons'] > 0) {
    $canChooseInstructor = true;
}
?>
<div class="dashboard-container">
    <h2>Logged in user</h2>

<p><strong>User ID:</strong> <?= ($user['UserId']) ?></p>

<p><strong>Name:</strong>
    <?= ($user['FirstName']) ?>
    <?= ($user['Infix'] ?? '') ?>
    <?= ($user['LastName']) ?>
</p>

<p><strong>Email:</strong> <?= ($user['Email']) ?></p>

<hr>

<h3>Your Package</h3>

<?php if ($package): ?>

    <?php if ($package['PackageApproved'] == 1): ?>
        <p>
            <strong>Package:</strong> <?= htmlspecialchars($package['Name']) ?>
            <span class="status approved">✔ Approved</span>
        </p>
    <?php else: ?>
        <p>
            <strong>Package:</strong> <?= htmlspecialchars($package['Name']) ?>
            <span class="status pending">⏳ Waiting approval</span>
        </p>
    <?php endif; ?>

    <p><strong>Lessons:</strong> <?= htmlspecialchars($package['RemainingLessons']) ?></p>

<?php else: ?>
    <p class="no-package">You do not have a package yet.</p>
<?php endif; ?>

<?php if ($canChooseInstructor): ?>

    <hr>
    <h3>Choose Your Driving Instructor</h3>

    <a href="index.php?page=chooseInstructor" class="btn-primary">
        View & Choose Driving Instructor
    </a>

<?php elseif ($package): ?>
    <p class="no-package">You must have an approved package to choose an instructor.</p>
<?php endif; ?>
</div>

<style>
        .dashboard-container {
        max-width: 600px;
        margin: 60px auto;
        padding: 25px 30px;
        background-color: #ffffff;
        border-radius: 10px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        font-family: Arial, sans-serif;
        }

        .dashboard-container h2 {
        text-align: center;
        margin-bottom: 20px;
        }

        .dashboard-container h3 {
        margin-top: 25px;
        }

        .dashboard-container p {
        margin: 8px 0;
        font-size: 15px;
        }

        .dashboard-container hr {
        margin: 25px 0;
        border: none;
        border-top: 1px solid #ddd;
        }

        .no-package {
        color: #777;
        font-style: italic;
        }

.status {
    margin-left: 8px;
    font-size: 14px;
    font-weight: 600;
}

.status.approved {
    color: #2e7d32;
}

.status.pending {
    color: #c77700;
}
</style>
