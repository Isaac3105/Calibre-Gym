<?php
session_start();

require_once('./api/dbConnection.php');
require_once('./api/user.php');

$db = getDatabaseConnection();
$user = authenticateUser($db, $_POST['username'] ?? '', $_POST['password'] ?? '');
if ($user !== null) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];
    header('Location: /login.php?success=1');
    exit();
}

header('Location: /login.php?error=1');
exit();
?>