<?php

declare(strict_types=1);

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

$action = $data['action'] ?? null;
if (!is_string($action)) {
  http_response_code(400);
  echo json_encode(['error' => 'action must be a string']);
  exit;
}
$actionNorm = strtolower(trim($action));
if (!in_array($actionNorm, ['mark_broken', 'mark_available'], true)) {
  http_response_code(400);
  echo json_encode(['error' => 'action must be mark_broken or mark_available']);
  exit;
}

try {
  if ($actionNorm === 'mark_broken') {
    EquipmentRepository::adminMarkItemBroken($db, $itemId);
    http_response_code(200);
    echo json_encode(['ok' => true, 'status' => 'broken']);
    exit;
  }
  EquipmentRepository::adminMarkItemAvailable($db, $itemId);
  http_response_code(200);
  echo json_encode(['ok' => true, 'status' => 'available']);
  exit;
} catch (InvalidArgumentException $e) {
  http_response_code(400);
  echo json_encode(['error' => $e->getMessage()]);
  exit;
} catch (PDOException) {
  http_response_code(500);
  echo json_encode(['error' => 'Could not update equipment status']);
  exit;
}
