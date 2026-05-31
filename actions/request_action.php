<?php

require_once __DIR__ . '/../utils/Session.php';
$session = new Session();
$session->validateCSRFTokenFromRequest();



require_once(__DIR__ . '/../api/dbConnection.php');
require_once(__DIR__ . '/../api/user.php');
require_once(__DIR__ . '/../api/request.php');

$db = getDatabaseConnection();

if (!isset($_SESSION["user_id"])) {
    header('Location: ../pages/logIn.php');
    exit();
}

$adminUser = getUserById($db, $_SESSION["user_id"]);
if ($adminUser['role'] !== 'admin') {
    header('Location: ../pages/index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $requestId = $_POST['request_id'] ?? null;
    $userId = $_POST['user_id'] ?? null;
    $action = $_POST['action'] ?? null;

    if (!$requestId || !$userId || !$action) {
        header('Location: ../pages/adminDashboard.php?error=1');
        exit();
    }

    if ($action === 'approve') {
        approveRequest($db, $requestId, $userId);
        header('Location: ../pages/adminDashboard.php?success=1');
        exit();
    } else if ($action === 'reject') {
        rejectRequest($db, $requestId, $userId);
        header('Location: ../pages/adminDashboard.php?success=2');
        exit();
    }
}

header('Location: ../pages/adminDashboard.php');
exit();
?>
