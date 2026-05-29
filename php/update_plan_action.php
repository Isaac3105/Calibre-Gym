<?php
session_start();

require_once(__DIR__ . '/../api/dbConnection.php');
require_once(__DIR__ . '/../api/user.php');
require_once(__DIR__ . '/../api/member.php');

$db = getDatabaseConnection();

if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        'status' => 'redirect',
        'message' => 'You must be logged in to select a plan.'
    ]);
    exit();
}

$user = getUserById($db, $_SESSION['user_id']);
if ($user['role'] !== 'member') {
    echo json_encode([
        'status' => 'success',
        'message' => 'Only members can have a plan.'
    ]);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['plan'])) {
        exit();
    }
    $success = updateMemberPlan($db, $user['id'], $_POST['plan']);
    if ($success) {
    echo json_encode([
        'status' => 'success',
        'message' => 'Plan updated successfully!.'
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Something went wrong. Please try again.'
    ]);
}
} else {
    $_SESSION['updatePlanError'] = 'Something went wrong. Please try again.';
}

exit();
?>