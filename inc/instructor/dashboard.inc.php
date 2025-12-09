<?php
/**
 * Instructor Dashboard / Homepage
 * Location: inc/Instructor/dashboard.inc.php
 */

/** Security Check: Ensure only Instructors can access this page
if (!isset($_SESSION['role']) || stripos($_SESSION['role'], 'Instructor') === false) {
    header("Location: " . $base_dir . "index.php?page=User/login");
    exit();
} */

include __DIR__ . '/../../Private/ConnectionGreenshift.php';


ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


if (!isset($_SESSION['user_id'])) {
    // Manually assign an existing Instructor's UserId from your database for testing.
    // Replace '1' with a known Instructor's UserId.
    $_SESSION['user_id'] = 1;
}

// Fetch Instructor Details (using the newly added columns)
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM User WHERE UserId = :user_id";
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