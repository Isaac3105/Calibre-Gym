<?php

declare(strict_types=1);

require_once __DIR__ . '/../utils/Session.php';
$session = new Session();
$session->validateCSRFTokenFromRequest();

require_once __DIR__ . '/../api/dbConnection.php';
require_once __DIR__ . '/../api/user.php';
require_once __DIR__ . '/../api/member.php';

header('Content-Type: application/json; charset=UTF-8');

$db = getDatabaseConnection();

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode([
        'status' => 'redirect',
        'message' => 'You must be logged in to select a plan.',
    ]);
    exit();
}

$user = getUserById($db, (int) $_SESSION['user_id']);
if (!is_array($user) || ($user['role'] ?? '') !== 'member') {
    http_response_code(403);
    echo json_encode([
        'status' => 'error',
        'message' => 'Only gym members can select subscription plans.',
    ]);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request method.',
    ]);
    exit();
}

if (!isset($_POST['plan'])) {
    http_response_code(400);
    echo json_encode([
        'status' => 'error',
        'message' => 'No plan selected.',
    ]);
    exit();
}

$success = updateMemberPlan($db, $user['id'], $_POST['plan']);
if ($success) {
    echo json_encode([
        'status' => 'success',
        'message' => 'Plan updated successfully.',
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Something went wrong. Please try again.',
    ]);
}