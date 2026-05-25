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

$loggedInUserId = (int)$_SESSION["user_id"];
$db = getDatabaseConnection();
$loggedInUser = getUserById($db, $loggedInUserId);

$targetUserId = $loggedInUserId;
if (isset($_POST['user_id']) && $loggedInUser['role'] === 'admin') {
    $targetUserId = (int)$_POST['user_id'];
}

$user = getUserById($db, $targetUserId);
if (!$user) {
    header('Location: ../index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? $user['email']);
    $phone = trim($_POST['phone'] ?? $user['phone']);
    
    $stmt = $db->prepare('SELECT id FROM users WHERE email = ? AND id != ?');
    $stmt->execute([$email, $user['id']]);
    if ($stmt->fetch()) {
        $queryString = ($targetUserId === $loggedInUserId) ? '?error=email_taken' : '?id=' . $targetUserId . '&error=email_taken';
        header('Location: ../profile.php' . $queryString);
        exit();
    }
    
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

if ($targetUserId === $loggedInUserId) {
    header('Location: ../profile.php');
} else {
    header('Location: ../profile.php?id=' . $targetUserId);
}
exit();
?>