<?php 
include '../../Private/ConnectionGreenshift.php';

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
$stmt->execute(['userid' => $userid]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) die("User not found.");

/* =====================
   CHECK ROLE: STUDENT ONLY
===================== */
if ((int)$user['UserRoleId'] !== 3) {
    die("Access denied. Only students allowed.");
}

/* =====================
   GET STUDENT ID
===================== */
$stmt = $pdo->prepare("
    SELECT StudentId
    FROM students
    WHERE StudentUserId = :userid
    LIMIT 1
");
$stmt->execute(['userid' => $userid]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) die("No student record found. Please create one.");
$studentId = $student['StudentId'];

/* =====================
   GET CALENDAR OF SPECIFIC STUDENT
===================== */

$stmt = $pdo->prepare("
    SELECT 
        dl.LessonId,
        dl.DateTime,
        u.FirstName,
        u.Infix,
        u.LastName
    FROM drivinglessons dl
    JOIN drivinginstrucors di 
        ON dl.InstructorsLessonId = di.drivinginstructorId
    JOIN user u 
        ON di.InstructorUserId = u.UserId
    WHERE dl.StudentLessonId = :studentId
    ORDER BY dl.DateTime ASC
");
$stmt->execute(['studentId' => $studentId]);
$lessons = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!-- Calendar  -->
<div class="calendarPage">
    <div class="calendar">
        <div class="header">
            <button id="prevButton">&lt;</button>
            <div class="monthYear" id="monthYear"></div>
            <button id="nextButton">&gt;</button>
        </div>



        <div class="days">
            <div class="day" onclick="openDateModal($selectedDate)">Mon</div>
            <div class="day">Tue</div>
            <div class="day">Wed</div>
            <div class="day">Thu</div>
            <div class="day">Fri</div>
            <div class="day">Sat</div>
            <div class="day">Sun</div>
        </div>

        <div class="dates" id="dates"></div>
    </div>
</div>

<div class="lessonListWrapper">
    <h2>Your planned lessons</h2>

    <?php if (empty($lessons)): ?>
        <p>No lessons planned.</p>
    <?php else: ?>
        <ul class="lessonList">
            <?php foreach ($lessons as $lesson): ?>
                <li class="lessonItem">
                    <strong>
                        <?= date('d-m-Y H:i', strtotime($lesson['DateTime'])) ?>
                    </strong><br>

                    Instructor:
                    <?= htmlspecialchars(trim(
                        $lesson['FirstName'].' '.$lesson['Infix'].' '.$lesson['LastName']
                    )) ?>

                    <button onclick="openLessonModal(
                        <?= $lesson['LessonId'] ?>,
                        '<?= $lesson['DateTime'] ?>'
                    )">
                        Manage
                    </button>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>


<!-- Plan lesson modal -->
<div id="LessonModal" class="dateBlock" style="display:none;">
    <div class="containerPopUp">
        <h3 id="lessonTitle"></h3>

        <button id="changeLessonBtn">Change lesson</button>
        <button id="cancelLessonBtn">Cancel lesson</button>

        <p id="lessonFeedback"></p>

        <button onclick="closeLessonModal()">Close</button>
    </div>
</div>



<script src="./js/clientCalendar.js"></script>

<script>
          function openDateModal() {
        
    }
</script>