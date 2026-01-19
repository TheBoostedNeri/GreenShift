welp here we are
<?php
include '../private/connection.php';

if (!isset($_SESSION['userid'])) {
    header("Location: index.php?page=login");
    exit;
}

$userid = $_SESSION['userid'];

$query = "
    SELECT 
        UserId,
        FirstName,
        Infix,
        LastName,
        UserRoleId
    FROM `user`
    WHERE UserId = :userid
    LIMIT 1
";

$stmt = $pdo->prepare($query);
$stmt->execute(['userid' => $userid]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo "User not found.";
    exit;
}
?>
<h2>Logged in user</h2>

<p><strong>User ID:</strong> <?= ($user['UserId']) ?></p>

<p><strong>Name:</strong>
    <?= ($user['FirstName']) ?>
    <?= ($user['Infix'] ?? '') ?>
    <?= ($user['LastName']) ?>
</p>

<p><strong>User Role ID:</strong> <?=($user['UserRoleId']) ?></p>

<p><strong>Role (selected at login):</strong> <?= ($_SESSION['role']) ?></p>
