<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 🔒 Must be logged in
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

<style>
    /* === PAYMENT PAGE === */
    .payment-page {
        min-height: 80vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 40px 20px;
        font-family: Arial, sans-serif;
    }

    .payment-card {
        max-width: 500px;
        width: 100%;
        background-color: #ffffff;
        padding: 30px 35px;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        text-align: center;
    }

    .payment-title {
        margin-bottom: 25px;
    }

    .payment-card h3 {
        margin-bottom: 15px;
    }

    .payment-card p {
        margin: 8px 0;
        font-size: 15px;
    }

    /* === PAYMENT BUTTON === */
    .payment-card .btn-primary {
        display: inline-block;
        margin-top: 20px;
        padding: 12px 22px;
        background-color: #1f7a3a;
        color: #ffffff;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
        border: none;
        cursor: pointer;
        transition: background-color 0.2s ease;
    }

    .payment-card .btn-primary:hover {
        background-color: #16632f;
    }

    /* === CANCEL LINK === */
    .payment-cancel {
        margin-top: 20px;
    }

    .payment-cancel a {
        color: #666;
        text-decoration: none;
        font-size: 14px;
    }

    .payment-cancel a:hover {
        text-decoration: underline;
    }
</style>