<?php

require_once __DIR__ . '/../utils/Session.php';
$session = new Session();
$session->validateCSRFTokenFromRequest();



require_once(__DIR__ . '/../api/dbConnection.php');
require_once(__DIR__ . '/../api/user.php');

if (!isset($_SESSION["user_id"])) {
    header('Location: ../pages/logIn.php');
    exit();
}

$db = getDatabaseConnection();
$admin = getUserById($db, (int)$_SESSION["user_id"]);
if (!$admin || $admin['role'] !== 'admin') {
    header('Location: ../pages/index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id'])) {
    $targetId = (int)$_POST['user_id'];
    try {
        $db->beginTransaction();
        $db->prepare('UPDATE requests SET reviewed_by = NULL WHERE reviewed_by = ?')->execute([$targetId]);
        $db->prepare('DELETE FROM articles WHERE author_id = ?')->execute([$targetId]);
        $db->prepare('DELETE FROM lessons WHERE trainer_id = ?')->execute([$targetId]);
        $db->prepare('DELETE FROM members WHERE user_id = ?')->execute([$targetId]);
        $db->prepare('DELETE FROM trainers WHERE user_id = ?')->execute([$targetId]);
        $db->prepare('DELETE FROM users WHERE id = ?')->execute([$targetId]);
        $db->commit();
    } catch (PDOException $e) {
        $db->rollBack();
    }
}

header('Location: ../pages/usersOverview.php');
exit();
