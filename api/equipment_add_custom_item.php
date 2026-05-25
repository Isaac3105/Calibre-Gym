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

$zoneId = filter_var($data['zone_id'] ?? null, FILTER_VALIDATE_INT);
if ($zoneId === false || $zoneId < 1) {
  http_response_code(400);
  echo json_encode(['error' => 'zone_id must be a positive integer']);
  exit;
}

$nameRaw = $data['name'] ?? null;
if (!is_string($nameRaw)) {
  http_response_code(400);
  echo json_encode(['error' => 'name is required']);
  exit;
}
$name = trim($nameRaw);
if ($name === '') {
  http_response_code(400);
  echo json_encode(['error' => 'name is required']);
  exit;
}

$readOptionalString = static function (mixed $value): ?string {
  if ($value === null) {
    return null;
  }
  if (!is_string($value)) {
    return null;
  }
  $t = trim($value);
  return $t === '' ? null : $t;
};

$description = $readOptionalString($data['description'] ?? null);
$imagePath = $readOptionalString($data['image_path'] ?? null);
$imageAlt = $readOptionalString($data['image_alt'] ?? null);

$z = $db->prepare('SELECT 1 FROM zones WHERE id = ?');
$z->execute([$zoneId]);
if ($z->fetchColumn() === false) {
  http_response_code(400);
  echo json_encode(['error' => 'Unknown zone_id']);
  exit;
}

try {
  $typeId = EquipmentRepository::insertEquipmentType(
    $db,
    $zoneId,
    $name,
    $description,
    $imagePath,
    $imageAlt
  );
} catch (InvalidArgumentException $e) {
  http_response_code(400);
  echo json_encode(['error' => $e->getMessage()]);
  exit;
} catch (PDOException $e) {
  $msg = $e->getMessage();
  $info = $e->errorInfo;
  $isUnique =
    str_contains($msg, 'UNIQUE')
    || $e->getCode() === '23000'
    || (isset($info[1]) && (int)$info[1] === 19);
  if ($isUnique) {
    http_response_code(409);
    echo json_encode(['error' => 'An equipment type with this name already exists.']);
    exit;
  }
  http_response_code(400);
  echo json_encode(['error' => 'Could not create equipment type']);
  exit;
}

$type = [
  'id' => $typeId,
  'name' => $name,
  'description' => $description,
  'image_path' => $imagePath,
  'image_alt' => $imageAlt,
];

http_response_code(201);
echo json_encode(['type' => $type]);
