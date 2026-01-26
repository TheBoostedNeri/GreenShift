<?php
/**
 * Instructor Dashboard / Homepage
 * Location: inc/general/InstructorDashboard.inc.php
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ❌ Not logged in
if (!isset($_SESSION['userid']) && !isset($_SESSION['UserId'])) {
    header('Location: index.php?page=login');
    exit;
}

// normalize session key
if (!isset($_SESSION['userid']) && isset($_SESSION['UserId'])) {
    $_SESSION['userid'] = $_SESSION['UserId'];
}

$user_id = $_SESSION['userid'];

require_once __DIR__ . '/../../Private/ConnectionGreenshift.php';


ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Fetch Instructor Details (using the newly added columns)
$sql = "SELECT * FROM `User` WHERE UserId = :user_id";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
$stmt->execute();
$instructor_data = $stmt->fetch();
if (!$instructor_data) {
    die('Instructor not found');
}

if ($instructor_data['UserRoleId'] != 2) {
    header('Location: index.php?page=login');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['student_id'], $_POST['action'])) {
    $studentId = (int) $_POST['student_id'];

    if ($_POST['action'] === 'approve') {
        $stmt = $pdo->prepare("
            UPDATE students
            SET InstructorApproved = 1
            WHERE StudentUserId = :student
            AND StudentsInstructorId = :instructor
        ");
        $stmt->execute([
            'student' => $studentId,
            'instructor' => $user_id
        ]);

        $_SESSION['instructor_flash'] = [
            'type' => 'success',
            'message' => 'Student request approved successfully.'
        ];
    }

    if ($_POST['action'] === 'reject') {
        $stmt = $pdo->prepare("
            UPDATE students
            SET InstructorApproved = -1
            WHERE StudentUserId = :student
            AND StudentsInstructorId = :instructor
        ");
        $stmt->execute([
            'student' => $studentId,
            'instructor' => $user_id
        ]);

        $_SESSION['instructor_flash'] = [
            'type' => 'error',
            'message' => 'Student request rejected.'
        ];
    }

    header('Location: index.php?page=general/InstructorDashboard');
    exit;
}

$stmt = $pdo->prepare("
    SELECT 
        u.UserId,
        u.FirstName,
        u.Infix,
        u.LastName
    FROM students s
    JOIN `User` u ON u.UserId = s.StudentUserId
    WHERE s.StudentsInstructorId = :instructor
    AND s.InstructorApproved = 0
");
$stmt->execute(['instructor' => $user_id]);
$pendingStudents = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<link rel="stylesheet" href="../../css/stylesheet.css">
    <h1>Welcome, <?php echo htmlspecialchars($instructor_data['FirstName']); ?>!</h1>

<?php if (!empty($_SESSION['instructor_flash'])): ?>
    <div class="flash-message <?= $_SESSION['instructor_flash']['type'] ?>">
        <?= htmlspecialchars($_SESSION['instructor_flash']['message']); ?>
    </div>
    <?php unset($_SESSION['instructor_flash']); ?>
<?php endif; ?>

    <div class="dashboard-grid">

        <div class="card">
            <h3>Your Profile</h3>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($instructor_data['Email']); ?></p>
            <p><strong>Phone:</strong> <?php echo htmlspecialchars($instructor_data['PhoneNumber'] ?? 'Not set'); ?></p>
            <p><strong>Address:</strong> <?php echo htmlspecialchars($instructor_data['Address'] ?? 'Not set'); ?></p>
        </div>

        <div class="card">
            <h3>Vehicle Status</h3>
            <p><strong>Car Model:</strong> <?php echo htmlspecialchars($instructor_data['CarModel'] ?? 'Not assigned'); ?></p>
            <p><strong>License Plate:</strong> <?php echo htmlspecialchars($instructor_data['LicensePlate'] ?? 'Not assigned'); ?></p>
            <div class="vehicle-status">
                <i class="fa fa-battery-full"></i> Vehicle Ready for Lessons
            </div>
        </div>

<?php if (!empty($pendingStudents)): ?>
    <div class="card">
        <h3>Pending Student Requests</h3>

        <?php foreach ($pendingStudents as $student): ?>
            <div style="margin-bottom: 10px;">
                <strong>
                    <?= htmlspecialchars($student['FirstName']) ?>
                    <?= htmlspecialchars($student['Infix'] ?? '') ?>
                    <?= htmlspecialchars($student['LastName']) ?>
                </strong>

                <form method="post" style="display:inline;">
                    <input type="hidden" name="student_id" value="<?= $student['UserId'] ?>">
                    <button type="submit" name="action" value="approve" class="btn-primary">
                        Approve
                    </button>
                    <button type="submit" name="action" value="reject" class="btn-secondary">
                        Reject
                    </button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="card">
        <h3>Pending Student Requests</h3>
        <p>No pending requests.</p>
    </div>
<?php endif; ?>

    </div>

    <div class="quick-actions">
        <h3>Quick Actions</h3>
        <a href="<?php echo $base_dir; ?>index.php?page=Instructor/availability" class="btn-primary">Manage Availability</a>
        <a href="#" class="btn-secondary">View Upcoming Lessons</a>
    </div>
<style>
/* Instructor dashboard flash message */
.flash-message {
    margin: 18px 0 26px 0;
    padding: 14px 18px;

    border-radius: 8px;
    font-weight: 600;
    font-size: 15px;

    display: flex;
    align-items: center;
    gap: 10px;

    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
    animation: fadeSlideIn 0.3s ease-out;
}

/* Success (approve) */
.flash-message.success {
    background: #e8f5e9;
    color: #2e7d32;
    border-left: 6px solid #2e7d32;
}

.flash-message.success::before {
    content: "✔";
    font-size: 18px;
}

/* Error (reject) */
.flash-message.error {
    background: #fdecea;
    color: #c62828;
    border-left: 6px solid #c62828;
}

.flash-message.error::before {
    content: "✖";
    font-size: 18px;
}

/* Subtle entrance animation */
@keyframes fadeSlideIn {
    from {
        opacity: 0;
        transform: translateY(-6px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>