<?php
include '../private/connection.php';


/* =====================
   CHECK LOGGED-IN USER
===================== */
if (!isset($_SESSION['userid'])) {
    header("Location: index.php?page=login");
    exit;
}

$userid = $_SESSION['userid'];

/* =====================
   GET LOGGED-IN USER
===================== */
$stmt = $pdo->prepare("
    SELECT UserId, FirstName, Infix, LastName, UserRoleId
    FROM `user`
    WHERE UserId = :userid
    LIMIT 1
");
$stmt->execute(['userid'=>$userid]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) die("User not found.");

/* =====================
   CHECK ROLE: INSTRUCTOR ONLY
===================== */
if ((int)$user['UserRoleId'] !== 2) {
    die("Access denied. Only instructors allowed.");
}

/* =====================
   GET DRIVING INSTRUCTOR ID
===================== */
$stmt = $pdo->prepare("
    SELECT DrivingInstructorId
    FROM drivinginstructors
    WHERE InstructorUserId = :userid
    LIMIT 1
");
$stmt->execute(['userid'=>$userid]);
$instructor = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$instructor) die("No instructor record found. Please create one.");
$instructorId = $instructor['DrivingInstructorId'];

/* =====================
   GET STUDENTS
===================== */
$stmt = $pdo->prepare("
    SELECT s.StudentId, u.FirstName, u.Infix, u.LastName
    FROM students s
    JOIN user u ON s.StudentUserId = u.UserId
    WHERE s.StudentsInstructorId = :inst
");
$stmt->execute(['inst'=>$instructorId]);
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* =====================
   HANDLE FORM SUBMISSION
===================== */
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentId = $_POST['student_id'] ?? null;
    $datetime = $_POST['datetime'] ?? null;

    if (!$studentId || !$datetime) {
        $message = "Please select a student and date/time.";
    } else {
        // Check if already booked
        $stmt = $pdo->prepare("
            SELECT * FROM drivinglessons 
            WHERE InstructorsLessonId=:inst AND DateTime=:dt
        ");
        $stmt->execute(['inst'=>$instructorId,'dt'=>$datetime]);
        $exists = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($exists) {
            $message = "This slot is already booked.";
        } else {
            // Insert lesson
            $stmt = $pdo->prepare("
                INSERT INTO drivinglessons (StudentLessonId, InstructorsLessonId, DateTime)
                VALUES (:stu, :inst, :dt)
            ");
            $stmt->execute(['stu'=>$studentId,'inst'=>$instructorId,'dt'=>$datetime]);
            $message = "Lesson booked successfully!";
        }
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Book Lesson</title>
    <style>
        body{font-family:Arial;background:#f5f5f5;padding:30px;}
        .container{max-width:500px;margin:auto;background:#fff;padding:20px;border-radius:6px;border:1px solid #ccc;}
        h2{text-align:center;}
        label{display:block;margin:10px 0 5px;}
        select, input[type=datetime-local]{width:100%;padding:8px;margin-bottom:10px;}
        button{padding:10px 15px;cursor:pointer;}
        .message{margin:15px 0;padding:10px;border-radius:4px;}
        .success{background:#2ecc71;color:#fff;}
        .error{background:#e74c3c;color:#fff;}
    </style>
</head>
<body>

<div class="container">
    <h2>Book a Lesson</h2>

    <?php if($message): ?>
        <div class="message <?= strpos($message,'success')!==false ? 'success':'error' ?>"><?=htmlspecialchars($message)?></div>
    <?php endif; ?>

    <form method="post">
        <label for="student_id">Select Student:</label>
        <select name="student_id" id="student_id" required>
            <option value="">-- Select Student --</option>
            <?php foreach($students as $s):
                $name = $s['FirstName'] . ($s['Infix'] ? ' '.$s['Infix'] : '') . ' ' . $s['LastName'];
                ?>
                <option value="<?= $s['StudentId'] ?>"><?= htmlspecialchars($name) ?></option>
            <?php endforeach; ?>
        </select>

        <label for="datetime">Select Date & Time:</label>
        <input type="datetime-local" name="datetime" id="datetime" required>

        <button type="submit">Book Lesson</button>
    </form>

</div>

</body>
</html>
