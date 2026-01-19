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
$stmt->execute(['userid' => $userid]);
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
$stmt->execute(['userid' => $userid]);
$instructor = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$instructor) die("No instructor record found. Please create one.");
$instructorId = $instructor['DrivingInstructorId'];

/* =====================
   GET STUDENTS OF THIS INSTRUCTOR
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
   HANDLE AJAX REQUESTS
===================== */
if (isset($_POST['action'])) {
    $action = $_POST['action'];
    $dt = $_POST['datetime'] ?? null;

    if ($action === 'set_status' && $dt) {
        $status = $_POST['status'];
        $studentId = $_POST['student_id'] ?? null;

        if ($status === 'free') {
            $pdo->prepare("DELETE FROM instructoravailabledates WHERE InstructorDateId=:inst AND Availability=:dt")
                ->execute(['inst'=>$instructorId,'dt'=>$dt]);
            $pdo->prepare("DELETE FROM drivinglessons WHERE InstructorsLessonId=:inst AND DateTime=:dt")
                ->execute(['inst'=>$instructorId,'dt'=>$dt]);

        } elseif ($status === 'unavailable') {
            $stmt = $pdo->prepare("INSERT IGNORE INTO instructoravailabledates (InstructorDateId, Availability) VALUES (:inst,:dt)");
            $stmt->execute(['inst'=>$instructorId,'dt'=>$dt]);

        } elseif ($status === 'booked' && $studentId) {
            $stmt = $pdo->prepare("
                INSERT INTO drivinglessons (StudentLessonId, InstructorsLessonId, DateTime)
                VALUES (:stu, :inst, :dt)
            ");
            $stmt->execute(['stu'=>$studentId,'inst'=>$instructorId,'dt'=>$dt]);
        }

        echo json_encode(['success'=>true]);
        exit;
    }

    if ($action === 'fetch') {
        $data = [];
        $stmt = $pdo->prepare("SELECT DateTime FROM drivinglessons WHERE InstructorsLessonId=:inst");
        $stmt->execute(['inst'=>$instructorId]);
        foreach($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) $data[$row['DateTime']] = 'booked';

        $stmt = $pdo->prepare("SELECT Availability FROM instructoravailabledates WHERE InstructorDateId=:inst");
        $stmt->execute(['inst'=>$instructorId]);
        foreach($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            if(!isset($data[$row['Availability']])) $data[$row['Availability']] = 'unavailable';
        }

        echo json_encode($data);
        exit;
    }
}

/* =====================
   PAGE SETUP
===================== */
$personName = $user['FirstName'] . ($user['Infix'] ? ' ' . $user['Infix'] : '') . ' ' . $user['LastName'];
$weekStart = new DateTime('monday this week');
$days=[]; for($i=0;$i<5;$i++) $days[] = (clone $weekStart)->modify("+$i days");
$times=[]; for($h=8;$h<=17;$h++) $times[] = sprintf('%02d:00',$h);

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Instructor Agenda</title>
    <style>
        body{font-family:Arial;background:#f5f5f5;}
        .info{position:absolute;top:15px;left:15px;background:#fff;padding:10px 15px;border:1px solid #ccc;border-radius:4px;}
        .info b{display:block;}
        h2{text-align:center;}
        table{border-collapse:collapse;width:100%;background:#fff;margin-top:80px;}
        th,td{border:1px solid #ccc;height:45px;text-align:center;}
        th{background:#eee;}
        .free{background:#fff;cursor:pointer;}
        .booked{background:#e74c3c;color:#fff;cursor:pointer;}
        .unavailable{background:#f1c40f;cursor:pointer;}
        button{padding:8px 12px;margin:5px 0;cursor:pointer;}
        #popup{position:fixed;inset:0;background:rgba(0,0,0,0.5);display:none;}
        #popup .box{background:#fff;width:300px;margin:120px auto;padding:20px;border-radius:4px;}
    </style>
</head>
<body>

<div class="info">
    <b><?=htmlspecialchars($personName)?></b>
    User ID: <?=htmlspecialchars($userid)?>
</div>

<h2>Instructor Agenda</h2>

<table>
    <tr>
        <th>Time</th>
        <?php foreach($days as $d): ?><th><?=$d->format('D d-m')?></th><?php endforeach; ?>
    </tr>

    <?php foreach($times as $time): ?>
        <tr>
            <td><?=$time?></td>
            <?php foreach($days as $d):
                $dt = $d->format('Y-m-d').' '.$time.':00';
                ?>
                <td class="free" data-dt="<?=$dt?>" data-status="free"></td>
            <?php endforeach; ?>
        </tr>
    <?php endforeach; ?>
</table>

<div id="popup">
    <div class="box">
        <h3 id="popTitle"></h3>
        <div id="popBody"></div>
        <br>
        <button onclick="closePop()">Close</button>
    </div>
</div>

<script>
    let activeCell = null;
    let students = <?=json_encode($students)?>;

    function fetchData(){
        fetch('<?=basename(__FILE__)?>',{
            method:'POST',
            headers:{'Content-Type':'application/x-www-form-urlencoded'},
            body:'action=fetch'
        }).then(r=>r.json())
            .then(data=>{
                document.querySelectorAll('td[data-dt]').forEach(td=>{
                    let dt = td.dataset.dt;
                    td.dataset.status = data[dt]||'free';
                    td.className = td.dataset.status;
                });
            });
    }

    fetchData();

    document.querySelectorAll('td[data-dt]').forEach(td=>{
        td.onclick = ()=>{
            activeCell = td;
            let dt = td.dataset.dt;
            let status = td.dataset.status;
            document.getElementById('popTitle').innerText = dt;

            let html = '';
            if(status==='free'){
                html += '<label>Select Student:</label>';
                html += '<select id="studentSelect"><option value="">-- Select Student --</option>';
                students.forEach(s=>{
                    let name = s.FirstName + (s.Infix ? ' '+s.Infix : '') + ' ' + s.LastName;
                    html += `<option value="${s.StudentId}">${name}</option>`;
                });
                html += '<br><button onclick="bookStudent()">Book Lesson</button>';
                html += '<button onclick="setStatus(\'unavailable\')">Set unavailable</button>';
            } else if(status==='unavailable'){
                html += '<button onclick="setStatus(\'free\')">Make available</button>';
            } else if(status==='booked'){
                let lessonTime = new Date(dt);
                let now = new Date();
                if((lessonTime-now)/1000/3600 >= 24){
                    html += '<button onclick="setStatus(\'free\')">Remove student</button>';
                } else html += 'Cannot remove student within 24 hours';
            }

            document.getElementById('popBody').innerHTML = html;
            document.getElementById('popup').style.display = 'block';
        };
    });

    function bookStudent(){
        let select = document.getElementById('studentSelect');
        if(!select.value){ alert("Select a student"); return; }
        setStatus('booked', select.value);
    }

    function setStatus(status, studentId=null){
        let dt = activeCell.dataset.dt;
        let body = 'action=set_status&datetime='+encodeURIComponent(dt)+'&status='+encodeURIComponent(status);
        if(studentId) body += '&student_id='+encodeURIComponent(studentId);

        fetch('<?=basename(__FILE__)?>',{
            method:'POST',
            headers:{'Content-Type':'application/x-www-form-urlencoded'},
            body:body
        }).then(r=>r.json())
            .then(()=>{ fetchData(); closePop(); });
    }

    function closePop(){ document.getElementById('popup').style.display='none'; }

</script>

</body>
</html>
