            <?php
session_start();
include 'Private/ConnectionGreenshift.php';

$firstname = $_POST['FirstName'];
$infix = $_POST['Infix'];
$surname = $_POST['Surname'];
$email = $_POST['Email'];
$password = $_POST['Password'];
$confirmpassword = $_POST['ConfirmPassword'];
$phonenumber = $_POST['PhoneNumber'];
$address = $_POST['Address'];
$licenseplate = $_POST['LicensePlate'];
$carmodel = $_POST['CarModel'];

$sql = 'SELECT Email FROM user WHERE Email = :Email';
$statement = $pdo->prepare($sql);
$statement->bindparam(":Email", $email);
$statement->execute();
$result = $statement->fetch(PDO::FETCH_ASSOC);

if ($result) {
    $_SESSION['Error'] = "This email is already in use";
    header("Location: ../index.php?page=Register-Page");
    exit;
}

// Check if passwords match
if ($password !== $confirmpassword) {
    $_SESSION['Error'] = "Passwords do not match.";
    header("Location: ../index.php?page=Register");
    exit;
}

// Check password strength
$passwordPattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/';

if (!preg_match($passwordPattern, $password)) {
    $_SESSION['Error'] = "Password must contain at least one uppercase letter, one lowercase letter, one number, and one special character.";
    header("Location: ../index.php?page=Register");
    exit;
} else {
    $_SESSION['Success'] = "You have been registered";
    $sql = 'INSERT INTO user VALUES(NULL, :Email, :Password, :Role, :Username, :FirstName, :Infix, :Surname, NULL, NULL, NULL)';
    $stmt = $pdo->prepare($sql);
    $stmt->bindparam(':Email', $email);
    $stmt->bindparam(':Password', $password);
    $stmt->bindvalue(':Role', 'User');
    $stmt->bindparam(':Username', $username);
    $stmt->bindparam(':FirstName', $firstname);
    $stmt->bindparam(':Infix', $infix);
    $stmt->bindparam(':Surname', $surname);
    $stmt->execute();

    header('Location: ../index.php?page=home');
}
?>