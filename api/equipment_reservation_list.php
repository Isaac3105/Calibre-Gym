<?php

declare(strict_types=1);

require_once __DIR__ . '/dbConnection.php';
require_once __DIR__ . '/user.php';
require_once __DIR__ . '/equipment.class.php';
require_once __DIR__ . '/equipment_reservation_errors.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
  http_response_code(405);
  echo json_encode(['error' => 'Method not allowed']);
  exit;
}

$db = getDatabaseConnection();
$user = requireSessionUserJson($db);
equipmentReservationRequireMemberOrTrainer($user);

$includeCancelled = isset($_GET['include_cancelled'])
  && ($_GET['include_cancelled'] === '1' || strtolower((string)$_GET['include_cancelled']) === 'true');

$userId = (int)$user['id'];

try {
  $list = EquipmentRepository::listEquipmentReservationsForUser($db, $userId, $includeCancelled);
} catch (PDOException $e) {
  http_response_code(500);
  echo json_encode(['error' => 'Could not load reservations.']);
  exit;
}

echo json_encode(['reservations' => $list]);
