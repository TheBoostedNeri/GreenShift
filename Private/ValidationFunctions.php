<?php

function isEmailTaken(PDO $pdo, string $email): bool {
    $sql = 'SELECT Email FROM user WHERE Email = :Email';
    $statement = $pdo->prepare($sql);
    $statement->bindParam(":Email", $email);
    $statement->execute();
    return (bool) $statement->fetch(PDO::FETCH_ASSOC);
}

function arePasswordsMatching(string $password, string $confirmPassword): bool {
    return $password === $confirmPassword;
}

function isPasswordStrong(string $password): bool {
    $passwordPattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/';
    return (bool) preg_match($passwordPattern, $password);
}
