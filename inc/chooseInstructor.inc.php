<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['userid'])) {
    header('Location: index.php?page=login');
    exit;
}

require_once __DIR__ . '/../Private/ConnectionGreenshift.php';

$userId = $_SESSION['userid'];

// Check if user has approved package
$stmt = $pdo->prepare("
    SELECT PackageApproved, RemainingLessons
    FROM User
    WHERE UserId = :id
");
$stmt->execute([':id' => $userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user || $user['PackageApproved'] != 1 || $user['RemainingLessons'] <= 0) {
    die('You are not allowed to choose an instructor.');
}

// Check if instructor already chosen
$stmt = $pdo->prepare("
    SELECT StudentsInstructorId, InstructorApproved
    FROM students
    WHERE StudentUserId = :id
    ORDER BY StudentId DESC
    LIMIT 1
");
$stmt->execute([':id' => $userId]);
$existingInstructor = $stmt->fetch(PDO::FETCH_ASSOC);

$lastRejectedInstructorId = null;
if ($existingInstructor && $existingInstructor['InstructorApproved'] == -1) {
    $lastRejectedInstructorId = $existingInstructor['StudentsInstructorId'];
}

// Fetch instructors
$instructors = $pdo->query("
    SELECT 
        u.UserId,
        u.FirstName,
        u.LastName,
        u.CarModel,
        u.LicensePlate,
        u.PhoneNumber,
        u.Address
    FROM User u
    INNER JOIN DrivingInstructors di
        ON di.InstructorUserId = u.UserId
    WHERE 
        u.UserRoleId = 2
        AND di.IsApproved = 1
")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="dashboard-container">
    <h2>Choose Your Driving Instructor</h2>

    <?php if (
        $existingInstructor &&
        $existingInstructor['StudentsInstructorId'] !== null &&
        in_array($existingInstructor['InstructorApproved'], [0, 1], true)
    ): ?>
        <p class="no-package">You have already chosen an instructor.</p>
        <a href="index.php?page=clientDashboard" class="btn-primary">Back to Dashboard</a>

    <?php else: ?>

        <div class="instructor-grid">
            <?php foreach ($instructors as $instr): ?>
                <div class="instructor-card <?= ($lastRejectedInstructorId == $instr['UserId']) ? 'rejected-card' : '' ?>">
                    <div class="instructor-header">
                        <div class="instructor-avatar">
                            <?= strtoupper(substr($instr['FirstName'], 0, 1) . substr($instr['LastName'], 0, 1)) ?>
                        </div>
                        <h3><?= htmlspecialchars($instr['FirstName'] . ' ' . $instr['LastName']) ?></h3>
                    </div>
                    <p><strong>Car:</strong> <?= htmlspecialchars($instr['CarModel'] ?: 'N/A') ?></p>
                    <p><strong>License plate:</strong> <?= htmlspecialchars($instr['LicensePlate'] ?: 'N/A') ?></p>
                    <p><strong>Phone Number:</strong> <?= htmlspecialchars($instr['PhoneNumber'] ?: 'N/A') ?></p>
                    <p><strong>Address:</strong> <?= htmlspecialchars($instr['Address'] ?: 'N/A') ?></p>

                    <?php if ($lastRejectedInstructorId == $instr['UserId']): ?>
                        <p class="rejected-warning">
                            ⚠ You were previously rejected by this instructor.
                            You may request again if you wish.
                        </p>
                    <?php endif; ?>

                    <form method="post" action="php/assignInstructor.php">
                        <input type="hidden" name="instructor_id" value="<?= $instr['UserId'] ?>">
                        <button type="submit" class="btn-primary">
                            Choose Instructor
                        </button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>

        <a href="index.php?page=clientDashboard" class="btn-secondary">Cancel</a>

    <?php endif; ?>
</div>
<style>
    /* Instructor selection layout */
    .instructor-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 25px;
        margin-top: 30px;
    }

    /* Instructor card */
    .instructor-card {
        background: #ffffff;
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 6px 18px rgba(46, 125, 50, 0.12);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .instructor-header {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        margin-bottom: 15px;
        text-align: center;
    }

    .instructor-avatar {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: #2e7d32;
        color: #ffffff;
        font-size: 30px;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        text-transform: uppercase;
        flex-shrink: 0;
    }

    .instructor-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(46, 125, 50, 0.2);
    }

    /* Instructor name */
    .instructor-card h3 {
        margin: 0;
        color: #2e7d32;
        font-size: 20px;
    }

    /* Instructor info */
    .instructor-card p {
        margin: 6px 0;
        color: #2f4f3a;
        font-size: 15px;
    }

    /* Form inside card */
    .instructor-card form {
        margin-top: 15px;
    }

    /* Dashboard container spacing (if not already styled) */
    .dashboard-container {
        max-width: 1100px;
        margin: 0 auto;
        padding: 40px 20px;
    }

    /* Section title */
    .dashboard-container h2 {
        color: #2e7d32;
        margin-bottom: 20px;
    }

    /* Cancel button spacing */
    .btn-secondary {
        display: inline-block;
        margin-top: 30px;
    }

    /* Rejected instructor warning */
    .rejected-card {
        border: 2px solid #c77700;
    }

    .rejected-warning {
        background: #fff3e0;
        color: #8a4f00;
        padding: 8px 10px;
        border-radius: 6px;
        font-size: 14px;
        margin: 10px 0;
    }
</style>
