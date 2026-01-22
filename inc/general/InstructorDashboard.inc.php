<?php
/**
 * Instructor Dashboard / Homepage
 * Location: inc/general/InstructorDashboard.inc.php
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ❌ Not logged in
if (!isset($_SESSION['userid'])) {
    header('Location: index.php?page=login');
    exit;
}

// ❌ Logged in but NOT instructor
if (
    !isset($_SESSION['role']) ||
    stripos($_SESSION['role'], 'Instructor') === false
) {
    $_SESSION = [];
    session_destroy();

    header('Location: index.php?page=login');
    exit;
}

include __DIR__ . '/../../Private/ConnectionGreenshift.php';


ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Fetch Instructor Details (using the newly added columns)
$user_id = $_SESSION['userid'];
$sql = "SELECT * FROM 'User' WHERE UserId = :user_id";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
$stmt->execute();
$instructor_data = $stmt->fetch();
?>
<link rel="stylesheet" href="../../css/stylesheet.css">
    <h1>Welcome back, <?php echo htmlspecialchars($instructor_data['FirstName']); ?>!</h1>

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

    </div>

    <div class="quick-actions">
        <h3>Quick Actions</h3>
        <a href="<?php echo $base_dir; ?>index.php?page=Instructor/availability" class="btn-primary">Manage Availability</a>
        <a href="#" class="btn-secondary">View Upcoming Lessons</a>
    </div>
</div>