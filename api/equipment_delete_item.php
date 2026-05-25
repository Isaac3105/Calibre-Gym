WW<?php

require_once __DIR__ . '/dbConnection.php';
require_once __DIR__ . '/user.php';
require_once __DIR__ . '/equipment.class.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo json_encode(['error' => 'Method not allowed']);
  exit;
}

$db = getDatabaseConnection();
requireAdminJson($db);

$raw = file_get_contents('php://input');
$data = json_decode(is_string($raw) && $raw !== '' ? $raw : '{}', true);
if (!is_array($data)) {
  http_response_code(400);
  echo json_encode(['error' => 'Invalid JSON']);
  exit;
}

$itemId = filter_var($data['item_id'] ?? null, FILTER_VALIDATE_INT);
if ($itemId === false || $itemId < 1) {
  http_response_code(400);
  echo json_encode(['error' => 'item_id must be a positive integer']);
  exit;
}

try {
  $deleted = EquipmentRepository::deleteEquipmentItem($db, $itemId);
} catch (PDOException) {
  http_response_code(500);
  echo json_encode(['error' => 'Could not delete item']);
  exit;
}

if (!$deleted) {
  http_response_code(404);
  echo json_encode(['error' => 'Equipment item not found']);
  exit;
}

http_response_code(200);
echo json_encode(['ok' => true]);
