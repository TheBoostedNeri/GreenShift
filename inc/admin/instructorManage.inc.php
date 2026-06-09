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

// Handle approve / reject or add instructor
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    // Handle weekly availability update
    if ($_POST['action'] === 'update_availability_week') {
        $userId = (int) $_POST['user_id'];
        $startTimes = $_POST['start_time'] ?? [];
        $endTimes = $_POST['end_time'] ?? [];

        // Remove existing availability for instructor
        $stmt = $pdo->prepare("
            DELETE FROM InstructorAvailability
            WHERE InstructorUserId = :id
        ");
        $stmt->execute(['id' => $userId]);

        // Insert new availability per day
        foreach ($startTimes as $day => $start) {
            $end = $endTimes[$day] ?? null;

            if ($start && $end && $start < $end) {
                $stmt = $pdo->prepare("
                    INSERT INTO InstructorAvailability
                    (InstructorUserId, DayOfWeek, StartTime, EndTime)
                    VALUES (:id, :day, :start, :end)
                ");
                $stmt->execute([
                    'id' => $userId,
                    'day' => (int)$day,
                    'start' => $start,
                    'end' => $end
                ]);
            }
        }
    }
    // Add instructor logic
    if ($_POST['action'] === 'add_instructor') {
        $first = trim($_POST['first_name'] ?? '');
        $infix = trim($_POST['infix'] ?? '');
        $last = trim($_POST['last_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $carModel = trim($_POST['car_model'] ?? '');
        $licensePlate = trim($_POST['license_plate'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        if ($password !== $confirmPassword) {
            header('Location: index.php?page=admin/instructorManage');
            exit;
        }
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("
            INSERT INTO `User`
                (FirstName, Infix, LastName, Email, Password, UserRoleId, CarModel, LicensePlate, packageApproved)
            VALUES
                (:first, :infix, :last, :email, :password, 2, :car_model, :license_plate, NULL)
        ");
        $stmt->execute([
            'first' => $first,
            'infix' => $infix,
            'last' => $last,
            'email' => $email,
            'password' => $hashedPassword,
            'car_model' => $carModel,
            'license_plate' => $licensePlate
        ]);

        $newInstructorId = $pdo->lastInsertId();

        $stmt = $pdo->prepare("
            INSERT INTO DrivingInstructors (InstructorUserId, IsApproved)
            VALUES (:id, NULL)
        ");
        $stmt->execute([
            'id' => $newInstructorId
        ]);
        header('Location: index.php?page=admin/instructorManage');
        exit;
    }

    if ($_POST['action'] === 'update_availability') {
        $userId = (int) $_POST['user_id'];
        $day = (int) $_POST['day'];            // 1–7
        $start = $_POST['start_time'];
        $end = $_POST['end_time'];

        if ($start >= $end) {
            header('Location: index.php?page=admin/instructorManage');
            exit;
        }

        // Remove existing availability for that day
        $stmt = $pdo->prepare("
            DELETE FROM InstructorAvailability
            WHERE InstructorUserId = :id
              AND DayOfWeek = :day
        ");
        $stmt->execute([
            'id' => $userId,
            'day' => $day
        ]);

        // Insert new availability
        $stmt = $pdo->prepare("
            INSERT INTO InstructorAvailability
            (InstructorUserId, DayOfWeek, StartTime, EndTime)
            VALUES (:id, :day, :start, :end)
        ");
        $stmt->execute([
            'id' => $userId,
            'day' => $day,
            'start' => $start,
            'end' => $end
        ]);
    }

    // Existing approve/reject/update_car logic
    if (isset($_POST['user_id'])) {
        $userId = (int)$_POST['user_id'];
    }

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

    if ($_POST['action'] === 'update_car' && isset($_POST['car_model'], $_POST['license_plate'])) {
        $carModel = trim($_POST['car_model']);
        $licensePlate = trim($_POST['license_plate']);

        $stmt = $pdo->prepare("
            UPDATE `User`
            SET CarModel = :car_model,
                LicensePlate = :license_plate
            WHERE UserId = :id
        ");

        $stmt->execute([
            'car_model' => $carModel,
            'license_plate' => $licensePlate,
            'id' => $userId
        ]);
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
        di.IsApproved,
        u.CarModel,
        u.LicensePlate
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

// Fetch all instructor availability and group by instructor
$availabilityByInstructor = [];
$stmt = $pdo->query("
    SELECT InstructorUserId, DayOfWeek, StartTime, EndTime
    FROM InstructorAvailability
");
foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
    $availabilityByInstructor[$row['InstructorUserId']][] = $row;
}
?>

<link rel="stylesheet" href="../../css/stylesheet.css">

<h1>Rijinstructeur beheren (Admin)</h1>

<button class="btn-primary" style="margin-bottom:15px;" onclick="openAddInstructorModal()">Add rijinstructeur</button>

<div id="add-instructor-modal" class="modal">
    <div class="modal-content" style="width:420px; max-width:90%; padding:24px;">
        <h3>Add new Rijinstructeur</h3>

<form method="post">
    <input type="hidden" name="action" value="add_instructor">

    <input type="text" name="first_name" placeholder="First name" required style="margin-bottom:10px;">
    <input type="text" name="infix" placeholder="Infix (optional)" style="margin-bottom:10px;">
    <input type="text" name="last_name" placeholder="Last name" required style="margin-bottom:10px;">
    <input type="email" name="email" placeholder="Email" required style="margin-bottom:10px;">
    <input type="password" name="password" placeholder="Temporary password" required style="margin-bottom:10px;">
    <input type="password" name="confirm_password" placeholder="Confirm password" required style="margin-bottom:10px;">
    <input type="text" name="car_model" placeholder="Car model" required style="margin-bottom:10px;">
    <input type="text" name="license_plate" placeholder="License plate" required style="margin-bottom:10px;">

    <div style="display:flex; gap:10px; margin-top:15px; justify-content:flex-end;">
        <button type="submit" class="btn-primary">Add instructor</button>
        <button type="button" class="btn-secondary" onclick="closeAddInstructorModal()">Cancel</button>
    </div>
</form>
    </div>
</div>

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

                    <?php if ($inst['IsApproved'] === null): ?>
                        <form method="post" style="display:inline-block; margin-top:6px;">
                            <input type="hidden" name="user_id" value="<?= $inst['UserId'] ?>">
                            <button type="submit" name="action" value="approve" class="btn-primary">
                                Approve
                            </button>
                            <button type="submit" name="action" value="reject" class="btn-secondary">
                                Reject
                            </button>
                        </form>
                    <?php endif; ?>

                    <button type="button"
                            class="btn-secondary"
                            onclick="openCarModal(<?= $inst['UserId'] ?>)">
                        Edit car
                    </button>

                    <button type="button"
                            class="btn-secondary"
                            onclick="openAvailabilityModal(<?= $inst['UserId'] ?>)">
                        Edit availability
                    </button>

                    <div id="car-modal-<?= $inst['UserId'] ?>" class="modal">
                        <div class="modal-content">
                            <h3>Edit car</h3>

                            <form method="post">
                                <input type="hidden" name="user_id" value="<?= $inst['UserId'] ?>">

                                <input type="text"
                                       name="car_model"
                                       placeholder="Car model"
                                       value="<?= htmlspecialchars($inst['CarModel'] ?? '') ?>"
                                       required>

                                <input type="text"
                                       name="license_plate"
                                       placeholder="License plate"
                                       value="<?= htmlspecialchars($inst['LicensePlate'] ?? '') ?>"
                                       required>

                                <div style="display:flex; gap:10px;">
                                    <button type="submit"
                                            name="action"
                                            value="update_car"
                                            class="btn-primary">
                                        Save
                                    </button>

                                    <button type="button"
                                            class="btn-secondary"
                                            onclick="closeCarModal(<?= $inst['UserId'] ?>)">
                                        Cancel
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div id="availability-modal-<?= $inst['UserId'] ?>" class="modal">
                        <div class="modal-content" style="width:460px;">
                            <h3>Edit availability</h3>

                            <?php
                            $currentAvailability = $availabilityByInstructor[$inst['UserId']] ?? [];
                            ?>

                            <?php if ($currentAvailability): ?>
                                <div style="margin-bottom:12px;">
                                    <strong>Current availability:</strong>
                                    <ul style="padding-left:18px; margin-top:6px;">
                                        <?php
                                        $days = ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'];
                                        foreach ($currentAvailability as $a):
                                        ?>
                                            <li>
                                                <?= $days[$a['DayOfWeek'] - 1] ?>
                                                <?= substr($a['StartTime'], 0, 5) ?>
                                                –
                                                <?= substr($a['EndTime'], 0, 5) ?>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php else: ?>
                                <p style="margin-bottom:12px; color:#777;">No availability set yet</p>
                            <?php endif; ?>

                            <form method="post">
                                <input type="hidden" name="action" value="update_availability_week">
                                <input type="hidden" name="user_id" value="<?= $inst['UserId'] ?>">

                                <small style="display:block; margin-bottom:10px; color:#555;">
                                    Times are in 24-hour format (HH:MM)
                                </small>

                                <?php
                                $daysFull = [
                                    1 => 'Monday',
                                    2 => 'Tuesday',
                                    3 => 'Wednesday',
                                    4 => 'Thursday',
                                    5 => 'Friday',
                                    6 => 'Saturday',
                                    7 => 'Sunday'
                                ];

                                // Index existing availability by day
                                $existingByDay = [];
                                foreach ($currentAvailability as $a) {
                                    $existingByDay[$a['DayOfWeek']] = $a;
                                }
                                ?>

                                <?php foreach ($daysFull as $dayNum => $dayName): ?>
                                    <div style="display:flex; align-items:center; gap:10px; margin-bottom:8px;">
                                        <strong style="width:150px;"><?= $dayName ?></strong>

                                        <input type="time"
                                               name="start_time[<?= $dayNum ?>]"
                                               min="00:00"
                                               max="23:59"
                                               step="60"
                                               inputmode="numeric"
                                               title="24-hour time (HH:MM)"
                                               value="<?= isset($existingByDay[$dayNum]) ? substr($existingByDay[$dayNum]['StartTime'],0,5) : '' ?>">

                                        <span>–</span>

                                        <input type="time"
                                               name="end_time[<?= $dayNum ?>]"
                                               min="00:00"
                                               max="23:59"
                                               step="60"
                                               inputmode="numeric"
                                               title="24-hour time (HH:MM)"
                                               value="<?= isset($existingByDay[$dayNum]) ? substr($existingByDay[$dayNum]['EndTime'],0,5) : '' ?>">
                                    </div>
                                <?php endforeach; ?>

                                <div style="display:flex; gap:10px; justify-content:flex-end; margin-top:15px;">
                                    <button type="submit" class="btn-primary">Save</button>
                                    <button type="button"
                                            class="btn-secondary"
                                            onclick="closeAvailabilityModal(<?= $inst['UserId'] ?>)">
                                        Cancel
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<script>
function toggleModalById(id, isOpen) {
    const modal = document.getElementById(id);
    if (!modal) {
        return;
    }

    modal.style.display = isOpen ? 'flex' : 'none';
    document.body.style.overflow = isOpen ? 'hidden' : '';
}

function openCarModal(id) {
    toggleModalById('car-modal-' + id, true);
}

function closeCarModal(id) {
    toggleModalById('car-modal-' + id, false);
}

function openAddInstructorModal() {
    toggleModalById('add-instructor-modal', true);
}

function closeAddInstructorModal() {
    toggleModalById('add-instructor-modal', false);
}

function openAvailabilityModal(id) {
    toggleModalById('availability-modal-' + id, true);
}

function closeAvailabilityModal(id) {
    toggleModalById('availability-modal-' + id, false);
}

document.addEventListener('click', function (event) {
    const modal = event.target.closest('.modal');
    if (modal && event.target === modal) {
        modal.style.display = 'none';
        document.body.style.overflow = '';
    }
});

document.addEventListener('keydown', function (event) {
    if (event.key !== 'Escape') {
        return;
    }

    document.querySelectorAll('.modal').forEach(function (modal) {
        modal.style.display = 'none';
    });
    document.body.style.overflow = '';
});
</script>
