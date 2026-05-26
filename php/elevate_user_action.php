<?php
session_start();

require_once(__DIR__ . '/../api/dbConnection.php');
require_once(__DIR__ . '/../api/user.php');

if (!isset($_SESSION["user_id"])) {
    header('Location: ../logIn.php');
    exit();
}

$db = getDatabaseConnection();
$admin = getUserById($db, (int)$_SESSION["user_id"]);
if (!$admin || $admin['role'] !== 'admin') {
    header('Location: ../index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id'])) {
    elevateUserToAdmin($db, (int)$_POST['user_id']);
}

header('Location: ../usersOverview.php');
exit();
