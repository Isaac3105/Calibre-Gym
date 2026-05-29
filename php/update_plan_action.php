<?php
session_start();

require_once(__DIR__ . '/../api/dbConnection.php');
require_once(__DIR__ . '/../api/user.php');
require_once(__DIR__ . '/../api/member.php');

$db = getDatabaseConnection();

if (!isset($_SESSION['user_id'])) {
    header('Location: ../logIn.php');
    exit();
}

$user = getUserById($db, $_SESSION['user_id']);
if ($user['role'] !== 'member') {
    header('Location: ../index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['plan'])) {
        header('Location: ../index.php');
        exit();
    }
    updateMemberPlan($db, $user['id'], $_POST['plan']);
}

header('Location: ../index.php');
exit();
?>