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

$reservationId = filter_var($data['reservation_id'] ?? null, FILTER_VALIDATE_INT);
if ($reservationId === false || $reservationId < 1) {
  http_response_code(400);
  echo json_encode(['error' => 'reservation_id must be a positive integer']);
  exit;
}

$userId = (int)$user['id'];

try {
  $ok = EquipmentRepository::cancelEquipmentReservation($db, $reservationId, $userId);
} catch (PDOException $e) {
  http_response_code(400);
  echo json_encode(['error' => equipmentReservationErrorMessageFromPdo($e)]);
  exit;
}

if (!$ok) {
  http_response_code(404);
  echo json_encode(['error' => 'Reservation not found, already cancelled, or not owned by you.']);
  exit;
}

echo json_encode(['ok' => true, 'reservation_id' => $reservationId]);
