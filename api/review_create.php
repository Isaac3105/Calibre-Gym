<?php

declare(strict_types=1);

require_once __DIR__ . '/dbConnection.php';
require_once __DIR__ . '/user.php';
require_once __DIR__ . '/review.php';
require_once __DIR__ . '/review_errors.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo json_encode(['error' => 'Method not allowed']);
  exit;
}

$db = getDatabaseConnection();
$user = requireSessionUserJson($db);
reviewRequireMember($user);

$raw = file_get_contents('php://input');
$data = json_decode(is_string($raw) && $raw !== '' ? $raw : '{}', true);
if (!is_array($data)) {
  http_response_code(400);
  echo json_encode(['error' => 'Invalid JSON']);
  exit;
}

$lessonId = filter_var($data['lesson_id'] ?? null, FILTER_VALIDATE_INT);
$rating = filter_var($data['rating'] ?? null, FILTER_VALIDATE_INT);
$text = $data['text'] ?? null;

if ($lessonId === false || $lessonId < 1) {
  http_response_code(400);
  echo json_encode(['error' => 'lesson_id must be a positive integer']);
  exit;
}

if ($rating === false || $rating < 1 || $rating > 5) {
  http_response_code(400);
  echo json_encode(['error' => 'rating must be an integer between 1 and 5']);
  exit;
}

if ($text !== null && !is_string($text)) {
  http_response_code(400);
  echo json_encode(['error' => 'text must be a string when provided']);
  exit;
}

$memberId = (int)$user['id'];

try {
  $review = createReview($db, $lessonId, $memberId, $rating, $text);
} catch (InvalidArgumentException $e) {
  http_response_code(400);
  echo json_encode(['error' => $e->getMessage()]);
  exit;
} catch (PDOException $e) {
  $code = reviewHttpStatusFromPdo($e);
  http_response_code($code);
  echo json_encode(['error' => reviewErrorMessageFromPdo($e)]);
  exit;
}

http_response_code(201);
echo json_encode(['review' => $review]);
