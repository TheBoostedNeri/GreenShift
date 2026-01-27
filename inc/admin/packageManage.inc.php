<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Admin only
if (!isset($_SESSION['userid'], $_SESSION['role']) || $_SESSION['role'] !== 1) {
    header('Location: index.php');
    exit;
}

require_once __DIR__ . '/../../Private/ConnectionGreenshift.php';

/* ======================
   HANDLE APPROVE / REJECT
   ====================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id'], $_POST['action'])) {
    $userId = (int) $_POST['user_id'];

    if ($_POST['action'] === 'approve') {
        $stmt = $pdo->prepare("
            UPDATE User
            SET PackageApproved = 1
            WHERE UserId = :id
        ");
        $stmt->execute(['id' => $userId]);
    }

    if ($_POST['action'] === 'reject') {
        $stmt = $pdo->prepare("
            UPDATE User
            SET PackageApproved = -1
            WHERE UserId = :id
        ");
        $stmt->execute(['id' => $userId]);
    }

    header('Location: index.php?page=admin/PackageManage');
    exit;
}

/* ======================
   FETCH ALL PACKAGE REQUESTS
   ====================== */
$stmt = $pdo->prepare("
    SELECT
        u.UserId,
        u.FirstName,
        u.Infix,
        u.LastName,
        u.PackageApproved,
        lp.Name,
        lp.Lessons,
        lp.Price
    FROM User u
    INNER JOIN LessonPackages lp ON lp.Packid = u.LessonPacket
    ORDER BY
        CASE
            WHEN u.PackageApproved = 0 THEN 0      -- Pending first
            WHEN u.PackageApproved = -1 THEN 1     -- Rejected second
            WHEN u.PackageApproved = 1 THEN 2      -- Approved last
        END,
        u.LastName
");
$stmt->execute();

$packageRequests = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h1>Admin Package Payment Approval</h1>

<div class="card">
    <h3>All Requested Packages</h3>

    <?php if (empty($packageRequests)): ?>
        <p>There are no package requests.</p>
    <?php else: ?>
        <?php foreach ($packageRequests as $req): ?>
            <div class="student-request">
                <div class="student-name">
                    <strong>
                        <?= htmlspecialchars($req['FirstName']) ?>
                        <?= htmlspecialchars($req['Infix'] ?? '') ?>
                        <?= htmlspecialchars($req['LastName']) ?>
                    </strong><br>

                    <small>
                        <?= htmlspecialchars($req['Name']) ?>
                        (<?= (int)$req['Lessons'] ?> lessons – €<?= number_format($req['Price'], 2) ?>)
                        —
                        <strong>
                            <?php
                            if ($req['PackageApproved'] == 1) {
                                echo '<span style="color: green;">Approved</span>';
                            } elseif ($req['PackageApproved'] == -1) {
                                echo '<span style="color: red;">Rejected</span>';
                            } else {
                                echo '<span style="color: orange;">Pending</span>';
                            }
                            ?>
                        </strong>
                    </small>
                </div>

                <?php if ((int)$req['PackageApproved'] === 0): ?>
                    <form method="post" class="student-actions">
                        <input type="hidden" name="user_id" value="<?= $req['UserId'] ?>">

                        <button type="submit"
                                name="action"
                                value="approve"
                                class="btn-primary">
                            Approve
                        </button>

                        <button type="submit"
                                name="action"
                                value="reject"
                                class="btn-secondary">
                            Reject
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<style>
/* Center package approval layout */
.student-request {
    display: flex;
    align-items: center;        /* vertical centering */
    justify-content: space-between;
    gap: 16px;
}

.student-name {
    flex: 1;
}

.student-actions {
    display: flex;
    align-items: center;        /* center buttons vertically */
    gap: 8px;
}
</style>