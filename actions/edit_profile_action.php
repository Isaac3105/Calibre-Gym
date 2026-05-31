<?php

require_once __DIR__ . '/../utils/Session.php';
$session = new Session();
$session->validateCSRFTokenFromRequest();



require_once(__DIR__ . '/../api/dbConnection.php');
require_once(__DIR__ . '/../api/user.php');
require_once(__DIR__ . '/../api/member.php');
require_once(__DIR__ . '/../api/trainer.php');
require_once(__DIR__ . '/../api/upload.php');
require_once(__DIR__ . '/../includes/config.php');
require_once(__DIR__ . '/../includes/validationRegex.php');

if (!isset($_SESSION["user_id"])) {
    header('Location: ../pages/logIn.php');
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
    header('Location: ../pages/index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? $user['username']);
    $email = trim($_POST['email'] ?? $user['email']);
    $phone = trim($_POST['phone'] ?? $user['phone']);
    $password = $_POST['password'] ?? '';

    if (!preg_match(REGEX_USERNAME, $username) || 
        !preg_match(REGEX_EMAIL, $email) || 
        !preg_match(REGEX_PHONE, $phone) ||
        (!empty($password) && !preg_match(REGEX_PASSWORD_SIMPLE, $password))) {
        
        $queryString = ($targetUserId === $loggedInUserId) ? '?error=invalid_format' : '?id=' . $targetUserId . '&error=invalid_format';
        header('Location: ../pages/profile.php' . $queryString);
        exit();
    }
    
    $stmt = $db->prepare('SELECT id FROM users WHERE email = ? AND id != ?');
    $stmt->execute([$email, $user['id']]);
    if ($stmt->fetch()) {
        $queryString = ($targetUserId === $loggedInUserId) ? '?error=email_taken' : '?id=' . $targetUserId . '&error=email_taken';
        header('Location: ../pages/profile.php' . $queryString);
        exit();
    }
    
    $stmt = $db->prepare('SELECT id FROM users WHERE username = ? AND id != ?');
    $stmt->execute([$username, $user['id']]);
    if ($stmt->fetch()) {
        $queryString = ($targetUserId === $loggedInUserId) ? '?error=username_taken' : '?id=' . $targetUserId . '&error=username_taken';
        header('Location: ../pages/profile.php' . $queryString);
        exit();
    }
    
    updateUser($db, $user['id'], $user['name'], $username, $email, $phone);
    
    $photoPath = uploadImage($_FILES['profile_photo'] ?? null, USER_PHOTOS_DIR, 'user_' . $user['id'], $user['photo_path']);
    if ($photoPath !== null) {
        updateUserPhoto($db, $user['id'], $photoPath);
    }
    
    if (!empty($_POST['password'])) {
        updateUserPassword($db, $user['id'], hashUserPassword($_POST['password']));
    }
    
    if ($user['role'] === 'trainer') {
        updateTrainer($db, $user['id'], $_POST['bio'] ?? null, $_POST['specializations'] ?? null, $_POST['certifications'] ?? null);
    } else if ($user['role'] === 'member' && !empty($_POST['plan_id'])) {
        updateMemberPlan($db, $user['id'], $_POST['plan_id']);
    }
}

if ($targetUserId === $loggedInUserId) {
    header('Location: ../pages/profile.php');
} else {
    header('Location: ../pages/profile.php?id=' . $targetUserId);
}
exit();
?>