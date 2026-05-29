<?php

declare(strict_types=1);

require_once(__DIR__ . '/../utils/Session.php');
$session = new Session();

require_once(__DIR__ . '/../api/dbConnection.php');
require_once(__DIR__ . '/../api/user.php');
require_once(__DIR__ . '/../includes/validationRegex.php');

$db = getDatabaseConnection();

if (!preg_match(REGEX_USERNAME, $_POST["username"] ?? '')) {
    header('Location: ../pages/logIn.php?error=1');
    exit();
}

$user = authenticateUser($db, $_POST['username'] ?? '', $_POST['password'] ?? '');
if ($user === 1) {
    header('Location: ../pages/logIn.php?error=1');
    exit();
} else if ($user == 2) {
    header('Location: ../pages/logIn.php?error=2');
    exit();
}
else {
    $session->setUserSession((int)$user['id'], (string)$user['username'], (string)$user['role']);
    header('Location: ../pages/index.php');
    exit();
}
?>