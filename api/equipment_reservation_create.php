<?php

declare(strict_types=1);

require_once __DIR__ . '/dbConnection.php';
require_once __DIR__ . '/user.php';
require_once __DIR__ . '/equipment.class.php';
require_once __DIR__ . '/equipment_reservation_errors.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo json_encode(['error' => 'Method not allowed']);
  exit;
}

$db = getDatabaseConnection();
$user = requireSessionUserJson($db);
equipmentReservationRequireMemberOrTrainer($user);

$raw = file_get_contents('php://input');
$data = json_decode(is_string($raw) && $raw !== '' ? $raw : '{}', true);
if (!is_array($data)) {
  http_response_code(400);
  echo json_encode(['error' => 'Invalid JSON']);
  exit;
}

$itemId = filter_var($data['item_id'] ?? null, FILTER_VALIDATE_INT);
$startsAt = $data['starts_at'] ?? null;
$endsAt = $data['ends_at'] ?? null;

if ($itemId === false || $itemId < 1) {
  http_response_code(400);
  echo json_encode(['error' => 'item_id must be a positive integer']);
  exit;
}
if (!is_string($startsAt) || !is_string($endsAt)) {
  http_response_code(400);
  echo json_encode(['error' => 'starts_at and ends_at are required strings']);
  exit;
}

$userId = (int)$user['id'];

try {
  $reservationId = EquipmentRepository::insertEquipmentReservation(
    $db,
    $userId,
    $itemId,
    $startsAt,
    $endsAt
  );
} catch (InvalidArgumentException $e) {
  http_response_code(400);
  echo json_encode(['error' => $e->getMessage()]);
  exit;
} catch (PDOException $e) {
  $code = equipmentReservationHttpStatusFromPdo($e);
  http_response_code($code);
  echo json_encode(['error' => equipmentReservationErrorMessageFromPdo($e)]);
  exit;
}

$created = EquipmentRepository::getEquipmentReservationByIdForUser($db, $reservationId, $userId);

http_response_code(201);
echo json_encode([
  'reservation' => $created ?? ['id' => $reservationId, 'item_id' => $itemId],
]);
