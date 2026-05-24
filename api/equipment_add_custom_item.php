<?php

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

$zoneId =  filter_var($data['zone_id'] ?? null, FILTER_VALIDATE_INT);
$name = filter_var($data['name'] ?? null, FILTER_VALIDATE_INT);
$description= $data['description'] ?? '';
$imgPath = $data['image-path'] ?? '';
$imgAlt = $data['image-alt'] ?? '';


$z = $db->prepare('SELECT 1 FROM zones WHERE id = ?');
$z->execute([$zoneId]);

try {
  $equipmentType = EquipmentRepository::insertEquipmentType(
    $db,
    $zoneId,
    $name,
    $description,
    $imgPath,
    $imgAlt,
    )
} catch (InvalidArgumentException $e) {
  http_response_code(400);
  echo json_encode(['error' => $e->getMessage()]);
  exit;
} catch (PDOException) {
  http_response_code(400);
  echo json_encode(['error' => 'Could not create item']);
  exit;
}

$item = EquipmentRepository::getEquipmentItemById($db, $itemId);
if ($item === null) {
  http_response_code(500);
  echo json_encode(['error' => 'Item created but could not be loaded']);
  exit;
}

http_response_code(201);
echo json_encode(['item' => $item]);
