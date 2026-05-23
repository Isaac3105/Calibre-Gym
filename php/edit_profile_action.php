<?php
session_start();

require_once(__DIR__ . '/../api/dbConnection.php');
require_once(__DIR__ . '/../api/user.php');
require_once(__DIR__ . '/../api/member.php');
require_once(__DIR__ . '/../api/trainer.php');

if (!isset($_SESSION["user_id"])) {
    header('Location: ../logIn.php');
    exit();
}

$db = getDatabaseConnection();
$user = getUserById($db, $_SESSION["user_id"]);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? $user['email'];
    $phone = $_POST['phone'] ?? $user['phone'];
    
    updateUser($db, $user['id'], $user['name'], $email, $phone);
    
    if (!empty($_POST['password'])) {
        updateUserPassword($db, $user['id'], $_POST['password']);
    }
    
    if ($user['role'] === 'trainer') {
        updateTrainer($db, $user['id'], $_POST['bio'] ?? null, $_POST['specializations'] ?? null, $_POST['certifications'] ?? null);
    } else if ($user['role'] === 'member' && !empty($_POST['plan_id'])) {
        updateMemberPlan($db, $user['id'], $_POST['plan_id']);
    }
}

header('Location: ../profile.php');
exit();
?>