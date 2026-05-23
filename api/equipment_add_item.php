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

$zoneId = filter_var($data['zone_id'] ?? null, FILTER_VALIDATE_INT);
$equipmentTypeId = filter_var($data['equipment_type_id'] ?? null, FILTER_VALIDATE_INT);
$status = $data['status'] ?? '';
$clientTimeZoneId = $data['client_timezone'] ?? null;
$clientTimeZoneId = is_string($clientTimeZoneId) ? $clientTimeZoneId : null;
$purchasedAtRaw = $data['purchased_at'] ?? null;
if (!is_string($purchasedAtRaw) || trim($purchasedAtRaw) === '') {
  $purchasedAt = date('Y-m-d');
} else {
  $purchasedAt = trim($purchasedAtRaw);
  $parsed = DateTimeImmutable::createFromFormat('Y-m-d', $purchasedAt);
  if ($parsed === false || $parsed->format('Y-m-d') !== $purchasedAt) {
    http_response_code(400);
    echo json_encode(['error' => 'purchased_at must be a date in YYYY-MM-DD format']);
    exit;
  }
}

if ($zoneId === false || $zoneId < 1 || $equipmentTypeId === false || $equipmentTypeId < 1) {
  http_response_code(400);
  echo json_encode(['error' => 'zone_id and equipment_type_id must be positive integers']);
  exit;
}

if (!is_string($status) || trim($status) === '') {
  http_response_code(400);
  echo json_encode(['error' => 'status is required']);
  exit;
}

$z = $db->prepare('SELECT 1 FROM zones WHERE id = ?');
$z->execute([$zoneId]);
$t = $db->prepare('SELECT 1 FROM equipment_types WHERE id = ?');
$t->execute([$equipmentTypeId]);
if ($z->fetchColumn() === false || $t->fetchColumn() === false) {
  http_response_code(400);
  echo json_encode(['error' => 'Unknown zone_id or equipment_type_id']);
  exit;
}

if (!EquipmentRepository::isEquipmentTypeInZone($db, $zoneId, $equipmentTypeId)) {
  http_response_code(400);
  echo json_encode(['error' => 'This equipment type does not belong to the selected zone']);
  exit;
}

try {
  $itemId = EquipmentRepository::insertEquipmentItem(
    $db,
    $zoneId,
    $equipmentTypeId,
    $status,
    $purchasedAt,
    $clientTimeZoneId
  );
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
