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

// Fetch availability for instructors
$availabilityByInstructor = [];

$stmt = $pdo->query("
    SELECT InstructorUserId, DayOfWeek, StartTime, EndTime
    FROM InstructorAvailability
    ORDER BY DayOfWeek, StartTime
");

foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
    $availabilityByInstructor[$row['InstructorUserId']][] = $row;
}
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

                    <?php
                    $availability = $availabilityByInstructor[$instr['UserId']] ?? [];
                    ?>

                    <div class="availability-block">
                        <strong>Availability:</strong>

                        <?php if ($availability): ?>
                            <ul class="availability-list">
                                <?php
                                $days = ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'];
                                foreach ($availability as $a):
                                ?>
                                    <li>
                                        <?= $days[$a['DayOfWeek'] - 1] ?>
                                        <?= substr($a['StartTime'], 0, 5) ?>
                                        –
                                        <?= substr($a['EndTime'], 0, 5) ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <p class="no-availability">No availability set</p>
                        <?php endif; ?>
                    </div>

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
