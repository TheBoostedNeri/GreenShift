<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include '../Private/ConnectionGreenshift.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../index.php?page=login");
    exit;
}

$role     = trim($_POST['role'] ?? '');
$email    = trim($_POST['identifier'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($role === '' || $email === '' || $password === '') {
    $_SESSION['login_error'] = "Please fill in all required fields.";
    header("Location: ../index.php?page=login");
    exit;
}

/* ============================
   FETCH USER
=============================== */

$query = "
    SELECT userid, password, UserRoleid
    FROM `user`
    WHERE Email = :email
    LIMIT 1
";

$stmt = $pdo->prepare($query);
$stmt->execute(['email' => $email]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    $_SESSION['login_error'] = "Invalid email or password.";
    header("Location: ../index.php?page=login");
    exit;
}

/* ============================
   PASSWORD CHECK
   (PLAIN TEXT PASSWORDS)
=============================== */

if (!password_verify($password, $user['password'])) {
    $_SESSION['login_error'] = "Invalid email or password.";
    header("Location: ../index.php?page=login");
    exit;
}

/* ============================
   ROLE VALIDATION
=============================== */

$userid     = (int)$user['userid'];
$UserRoleid = (int)$user['UserRoleid'];

if ($role === 'admin' && $UserRoleid !== 1) {
    $_SESSION['login_error'] = "Access denied.";
    header("Location: ../index.php?page=login");
    exit;
}

if ($role === 'instructor' && $UserRoleid !== 2) {
    $_SESSION['login_error'] = "Access denied.";
    header("Location: ../index.php?page=login");
    exit;
}

if ($role === 'student' && $UserRoleid !== 3) {
    $_SESSION['login_error'] = "Access denied.";
    header("Location: ../index.php?page=login");
    exit;
}

/* ============================
   LOGIN SUCCESS
=============================== */

session_regenerate_id(true);

$_SESSION['userid'] = $userid;
$_SESSION['role']   = $UserRoleid;

if ($UserRoleid === 1) {
    // Admin
    header("Location: ../index.php?page=admin/instructorManage");
} elseif ($UserRoleid === 2) {
    // Instructor
    header("Location: ../index.php?page=general/instructorDashboard");
} elseif ($UserRoleid === 3) {
    // Student
    header("Location: ../index.php?page=clientDashboard");
} else {
    header("Location: ../index.php?page=login");
}
exit;
