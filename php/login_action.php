<?php
session_start();

require_once(__DIR__ . '/../api/dbConnection.php');
require_once(__DIR__ . '/../api/user.php');

$db = getDatabaseConnection();
$usernameRegex = '/^[a-zA-Z0-9_]{3,16}$/';

if (!preg_match($usernameRegex, $_POST["username"] ?? '')) {
    header('Location: ../logIn.php?error=1');
    exit();
}

$user = authenticateUser($db, $_POST['username'] ?? '', $_POST['password'] ?? '');
if ($user === 1) {
    header('Location: ../logIn.php?error=1');
    exit();
} else if ($user == 2) {
    header('Location: ../logIn.php?error=2');
    exit();
}
else {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];
    header('Location: ../index.php');
    exit();
}
?>