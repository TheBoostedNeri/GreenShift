<?php
/**
 * Admin – Manage Instructors
 * Location: inc/admin/InstructorManage.inc.php
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Must be logged in
if (!isset($_SESSION['userid'], $_SESSION['role'])) {
    header('Location: index.php?page=login');
    exit;
}

require_once __DIR__ . '/../../Private/ConnectionGreenshift.php';

// Handle approve / reject
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id'], $_POST['action'])) {
    $userId = (int) $_POST['user_id'];

    if ($_POST['action'] === 'approve') {
        // Approve instructor
        $stmt = $pdo->prepare("
            UPDATE DrivingInstructors
            SET IsApproved = 1
            WHERE InstructorUserId = :id
        ");
        $stmt->execute(['id' => $userId]);
    }

    if ($_POST['action'] === 'reject') {
        // Reject instructor
        $stmt = $pdo->prepare("
            UPDATE DrivingInstructors
            SET IsApproved = -1
            WHERE InstructorUserId = :id
        ");
        $stmt->execute(['id' => $userId]);
    }

    header('Location: index.php?page=admin/instructorManage');
    exit;
}

// Fetch all driving instructors with approval status, ordered by status
$stmt = $pdo->prepare("
    SELECT 
        u.UserId,
        u.FirstName,
        u.Infix,
        u.LastName,
        u.Email,
        di.IsApproved
    FROM User u
    INNER JOIN DrivingInstructors di 
        ON di.InstructorUserId = u.UserId
    ORDER BY 
        CASE 
            WHEN di.IsApproved IS NULL THEN 0   -- Pending first
            WHEN di.IsApproved = -1 THEN 1      -- Rejected second
            WHEN di.IsApproved = 1 THEN 2       -- Approved last
        END,
        u.LastName
");
$stmt->execute();

$pendingInstructors = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<link rel="stylesheet" href="../../css/stylesheet.css">

<h1>Rijinstructeur beheren (Admin)</h1>

<div class="card">
    <h3>All Rijinstructeurs</h3>

    <?php if (empty($pendingInstructors)): ?>
        <p>No pending instructors.</p>
    <?php else: ?>
        <?php foreach ($pendingInstructors as $inst): ?>
            <div class="student-request">
                <div class="student-name">
                    <strong>
                        <?= htmlspecialchars($inst['FirstName']) ?>
                        <?= htmlspecialchars($inst['Infix'] ?? '') ?>
                        <?= htmlspecialchars($inst['LastName']) ?>
                    </strong><br>
                    <small>
                        <?= htmlspecialchars($inst['Email']) ?> —
                        <strong>
                            <?php
                                if ($inst['IsApproved'] == 1) {
                                    echo '<span style="color: green;">Approved</span>';
                                } elseif ($inst['IsApproved'] == -1) {
                                    echo '<span style="color: red;">Rejected</span>';
                                } else {
                                    echo '<span style="color: orange;">Pending</span>';
                                }
                            ?>
                        </strong>
                    </small>
                </div>

                <?php if ($inst['IsApproved'] === null): ?>
                    <form method="post" class="student-actions">
                        <input type="hidden" name="user_id" value="<?= $inst['UserId'] ?>">

                        <button type="submit"
                                name="action"
                                value="approve"
                                class="btn-primary">
                            Accept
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
    /* Reuse same layout logic as student approval */
    .student-request {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 14px;
        flex-wrap: wrap;
    }

    .student-name {
        flex: 1;
        min-width: 0;
    }

    .student-actions {
        display: flex;
        gap: 8px;
        flex-shrink: 0;
    }
</style>
