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
    $username = trim($_POST['username'] ?? $user['username']);
    $email = trim($_POST['email'] ?? $user['email']);
    $phone = trim($_POST['phone'] ?? $user['phone']);
    
    $stmt = $db->prepare('SELECT id FROM users WHERE email = ? AND id != ?');
    $stmt->execute([$email, $user['id']]);
    if ($stmt->fetch()) {
        $queryString = ($targetUserId === $loggedInUserId) ? '?error=email_taken' : '?id=' . $targetUserId . '&error=email_taken';
        header('Location: ../profile.php' . $queryString);
        exit();
    }
    
    $stmt = $db->prepare('SELECT id FROM users WHERE username = ? AND id != ?');
    $stmt->execute([$username, $user['id']]);
    if ($stmt->fetch()) {
        $queryString = ($targetUserId === $loggedInUserId) ? '?error=username_taken' : '?id=' . $targetUserId . '&error=username_taken';
        header('Location: ../profile.php' . $queryString);
        exit();
    }
    
    updateUser($db, $user['id'], $user['name'], $username, $email, $phone);
    
    if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/../images/users/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $fileExtension = strtolower(pathinfo($_FILES['profile_photo']['name'], PATHINFO_EXTENSION));
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($fileExtension, $allowedExtensions)) {
            $newFileName = 'user_' . $user['id'] . '_' . time() . '.' . $fileExtension;
            $destination = $uploadDir . $newFileName;
            if (move_uploaded_file($_FILES['profile_photo']['tmp_name'], $destination)) {
                $photoPath = './images/users/' . $newFileName;
                if (!empty($user["photo_path"])) {
                    if (file_exists(__DIR__ . '/../' . $user["photo_path"])) {
                        unlink(__DIR__ . '/../' . $user["photo_path"]);
                    }
                }
                updateUserPhoto($db, $user['id'], $photoPath);
            }
        }
    }
    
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