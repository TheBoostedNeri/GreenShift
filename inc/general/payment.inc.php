<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Must be logged in
if (!isset($_SESSION['userid'])) {
    header('Location: index.php?page=login');
    exit;
}

require_once __DIR__ . '/../../Private/ConnectionGreenshift.php';

$stmtRole = $pdo->prepare("
    SELECT UserRoleId
    FROM `User`
    WHERE UserId = :id
");
$stmtRole->execute(['id' => $_SESSION['userid']]);
$roleId = $stmtRole->fetchColumn();

// Block instructors (role_id = 2)
if ($roleId != 3) {
    $showNavbar = true;
    include __DIR__ . '/../navbar.inc.php';

    echo '
        <div class="payment-page">
            <div class="payment-card">
                <h2>Access denied</h2>
                <p>This page is only available for students.</p>
                <p>Instructors cannot purchase lesson packages.</p>
                <a href="index.php?page=general/homepage" class="btn-primary">Go back to homepage</a>
            </div>
        </div>
    ';
    exit;
}

// Fetch package
$stmt = $pdo->prepare("
    SELECT Name, Lessons, Price, Description
    FROM LessonPackages
    WHERE PackId = :id AND Active = 1
");
$packageId = $_GET['package_id'] ?? null;
if (!$packageId || !is_numeric($packageId)) {
    die('Invalid package selection');
}
$stmt->bindParam(':id', $packageId, PDO::PARAM_INT);
$stmt->execute();

$package = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$package) {
    die('Package not found');
}
?>

<div class="payment-page">
        <form method="post" action="php/processPayment.php">
            <input type="hidden" name="package_id" value="<?= (int)$packageId ?>">

            <h2 class="payment-title">Payment Confirmation</h2>

            <h3><?= htmlspecialchars($package['Name']) ?></h3>
            <p><strong>Lessons:</strong> <?= htmlspecialchars($package['Lessons']) ?></p>
            <p><strong>Price:</strong> €<?= htmlspecialchars($package['Price']) ?></p>
            <p><?= htmlspecialchars($package['Description']) ?></p>

            <button type="submit" class="btn-primary">
                Confirm & Pay
            </button>

            <div class="payment-cancel">
                <a href="index.php?page=general/homepage#packages">Cancel</a>
            </div>
        </form>
</div>