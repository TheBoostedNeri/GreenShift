<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

require '../Private/ConnectionGreenshift.php';
/** @var PDO $pdo */

$firstname = $_POST['FirstName'] ?? '';
$infix = $_POST['Infix'] ?? '';
$lastname = $_POST['LastName'] ?? '';
$email = $_POST['Email'] ?? '';
$password = $_POST['Password'] ?? '';
$confirmpassword = $_POST['ConfirmPassword'] ?? '';

// Email check
$sql = 'SELECT Email FROM `user` WHERE Email = :Email';
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':Email', $email);
$stmt->execute();

if ($stmt->fetch()) {
    $_SESSION['Error'] = "This email is already in use";
    header('Location: ../index.php?page=general/registerClient');
    exit;
}

// Password match
if ($password !== $confirmpassword) {
    $_SESSION['Error'] = "Passwords do not match";
    header('Location: ../index.php?page=general/registerClient');
    exit;
}

// Password strength
$passwordPattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).{8,}$/';

if (!preg_match($passwordPattern, $password)) {
    $_SESSION['Error'] = "Password is not strong enough";
    header('Location: ../index.php?page=general/registerClient');
    exit;
}

// Hash password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Insert user
$sql = 'INSERT INTO `user`
        (FirstName, Infix, LastName, Email, Password, UserRoleId, PackageApproved)
        VALUES (:FirstName, :Infix, :LastName, :Email, :Password, :RoleId, NULL)';

$stmt = $pdo->prepare($sql);
$stmt->bindParam(':FirstName', $firstname);
$stmt->bindParam(':Infix', $infix);
$stmt->bindParam(':LastName', $lastname);
$stmt->bindParam(':Email', $email);
$stmt->bindParam(':Password', $hashedPassword);
$stmt->bindValue(':RoleId', 3);
$stmt->execute();

$lastUserId = $pdo->lastInsertId();

// Insert student record
$sqlStudent = 'INSERT INTO students
               (StudentUserId)
               VALUES (:UserId)';

$stmt2 = $pdo->prepare($sqlStudent);
$stmt2->bindParam(':UserId', $lastUserId);
$stmt2->execute();

// Success
$_SESSION['Success'] = "You have been registered successfully";
header('Location: ../index.php?page=general/homepage');
exit;