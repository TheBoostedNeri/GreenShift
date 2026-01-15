<?php
session_start();
include '../Private/ConnectionGreenshift.php';

$firstname      = $_POST['FirstName'];
$infix          = $_POST['Infix'];
$lastname        = $_POST['LastName'];
$email          = $_POST['Email'];
$password       = $_POST['Password'];
$confirmpassword= $_POST['ConfirmPassword'];
$phonenumber    = $_POST['PhoneNumber'];
$address        = $_POST['Address'];
$licenseplate   = $_POST['LicensePlate'];
$carmodel       = $_POST['CarModel'];


// -----------------------------
//  1. Check if email is used
// -----------------------------
$sql = 'SELECT Email FROM user WHERE Email = :Email';
$statement = $pdo->prepare($sql);
$statement->bindParam(":Email", $email);
$statement->execute();
$result = $statement->fetch(PDO::FETCH_ASSOC);

if ($result) {
    $_SESSION['Error'] = "This email is already in use.";
    header("Location: ../index.php?page=registerInstructor");
    exit;
}


// -----------------------------
//  2. Check if passwords match
// -----------------------------
if ($password !== $confirmpassword) {
    $_SESSION['Error'] = "Passwords do not match.";
    header("Location: ../index.php?page=registerInstructor");
    exit;
}


// -----------------------------
//  3. Check password strength
// -----------------------------
$passwordPattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/';

if (!preg_match($passwordPattern, $password)) {
    $_SESSION['Error'] = "Password must contain at least one uppercase, one lowercase, a number and a special character.";
    header("Location: ../index.php?page=registerInstructor");
    exit;
}


// -----------------------------
//  4. Hash password
// -----------------------------
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);


// -----------------------------
//  5. Insert into user table
// -----------------------------
$sqlUser = "INSERT INTO user (UserId, FirstName, Infix, LastName, Email, Password, UserRoleId)
            VALUES (NULL, :FirstName, :Infix, :LastName, :Email, :Password, :UserRoleId)";

$stmt = $pdo->prepare($sqlUser);
$stmt->bindParam(':FirstName', $firstname);
$stmt->bindParam(':Infix', $infix);
$stmt->bindParam(':LastName', $lastname);
$stmt->bindParam(':Email', $email);
$stmt->bindParam(':Password', $hashedPassword);
$stmt->bindValue(':UserRoleId', '2');
$stmt->execute();


// -----------------------------
//  6. Get newly created UserId
// -----------------------------
$lastUserId = $pdo->lastInsertId();


// -----------------------------
//  7. Insert instructor details
// -----------------------------
$sqlInstructor = "INSERT INTO drivinginstructors 
                   (DrivingInstructorId, InstructorUserId, PhoneNumber, Address, LicensePlate, ModelName)
                   VALUES (NULL, :UserId, :PhoneNumber, :Address, :LicensePlate, :ModelName)";

$stmt2 = $pdo->prepare($sqlInstructor);
$stmt2->bindParam(':UserId',      $lastUserId);
$stmt2->bindParam(':PhoneNumber', $phonenumber);
$stmt2->bindParam(':Address',     $address);
$stmt2->bindParam(':LicensePlate', $licenseplate);
$stmt2->bindParam(':ModelName',   $carmodel);
$stmt2->execute();


// -----------------------------
//  8. Success
// -----------------------------
$_SESSION['Success'] = "Instructor successfully registered!";
header("Location: ../index.php?page=homepage");
exit;

?>
