            <?php
session_start();
include '../Private/ConnectionGreenshift.php';

$firstname = $_POST['FirstName'];
$infix = $_POST['Infix'];
$lastname = $_POST['LastName'];
$email = $_POST['Email'];
$password = $_POST['Password'];
$confirmpassword = $_POST['ConfirmPassword'];

$sql = 'SELECT Email FROM user WHERE Email = :Email';
$statement = $pdo->prepare($sql);
$statement->bindparam(":Email", $email);
$statement->execute();
$result = $statement->fetch(PDO::FETCH_ASSOC);

if ($result) {
    $_SESSION['Error'] = "This email is already in use";
    header("Location: ../index.php?page=registerClient");
    exit;
}

// Check if passwords match
if ($password !== $confirmpassword) {
    $_SESSION['Error'] = "Passwords do not match.";
    header("Location: ../index.php?page=registerClient");
    exit;
}

// Check password strength
$passwordPattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/';

if (!preg_match($passwordPattern, $password)) {
    $_SESSION['Error'] = "Password must contain at least one uppercase letter, one lowercase letter, one number, and one special character.";
    header("Location: ../index.php?page=registerClient");
    exit;
} 



else {
    
    $_SESSION['Success'] = "You have been registered";
    $sql = 'INSERT INTO user VALUES(NULL, :FirstName, :Infix, :LastName, :Email, :Password, :UserRoleId)';
    $stmt = $pdo->prepare($sql);
    $stmt->bindparam(':FirstName', $firstname);
    $stmt->bindparam(':Infix', $password);
    $stmt->bindparam(':LastName', $lastname);
    $stmt->bindparam(':Email', $email);
    $stmt->bindparam(':Password', $password);
    $stmt->bindvalue(':UserRoleId', '3');
    $stmt->execute();


}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
$lastUserId = $pdo->lastInsertId();

$sqlInstructor = "INSERT INTO students 
                   (StudentId, StudentUserId, StudentsInstructorId, LessonPacket, RemainingLessons)
                   VALUES (NULL, :UserId, NULL, NULL, NULL)";

$stmt2 = $pdo->prepare($sqlInstructor);
$stmt2->bindParam(':UserId',      $lastUserId);
$stmt2->execute();

    header('Location: ../index.php?page=homepage');
?>