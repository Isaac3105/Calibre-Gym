<?php

declare(strict_types=1);

function getReviewByLessonAndMember(PDO $db, int $lessonId, int $memberId): ?array
{
  $stmt = $db->prepare('
    SELECT r.id, r.lesson_id, r.member_id, r.rating, r.text, r.created_at,
           u.name AS member_name, u.username AS member_username
    FROM reviews r
    JOIN users u ON u.id = r.member_id
    WHERE r.lesson_id = ? AND r.member_id = ?
  ');
  $stmt->execute([$lessonId, $memberId]);
  $row = $stmt->fetch(PDO::FETCH_ASSOC);
  return $row === false ? null : $row;
}

function getReviewsByLesson(PDO $db, int $lessonId): array
{
  $stmt = $db->prepare('
    SELECT r.id, r.lesson_id, r.member_id, r.rating, r.text, r.created_at,
           u.name AS member_name, u.username AS member_username
    FROM reviews r
    JOIN users u ON u.id = r.member_id
    WHERE r.lesson_id = ?
    ORDER BY r.created_at DESC
  ');
  $stmt->execute([$lessonId]);
  return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function canMemberReview(PDO $db, int $lessonId, int $memberId): bool
{
  return getMemberReviewEligibilityError($db, $lessonId, $memberId) === null;
}

function getMemberReviewEligibilityError(PDO $db, int $lessonId, int $memberId): ?string
{
  $userStmt = $db->prepare('
    SELECT id FROM users
    WHERE id = ? AND active = 1 AND role = "member"
  ');
  $userStmt->execute([$memberId]);
  if (!$userStmt->fetch()) {
    return 'Only active members can leave class reviews.';
  }

  $lessonStmt = $db->prepare('
    SELECT kind, status FROM lessons WHERE id = ?
  ');
  $lessonStmt->execute([$lessonId]);
  $lesson = $lessonStmt->fetch(PDO::FETCH_ASSOC);
  if (!$lesson) {
    return 'Class not found.';
  }
  if (($lesson['kind'] ?? '') !== 'group') {
    return 'Reviews are only available for group classes.';
  }
  if (($lesson['status'] ?? '') !== 'completed') {
    return 'You can only review classes that have already finished.';
  }

  $enrollmentStmt = $db->prepare('
    SELECT 1 FROM class_enrollments
    WHERE lesson_id = ? AND member_id = ? AND cancelled_at IS NULL
  ');
  $enrollmentStmt->execute([$lessonId, $memberId]);
  if (!$enrollmentStmt->fetch()) {
    return 'You must have been enrolled in this class to leave a review.';
  }

  if (getReviewByLessonAndMember($db, $lessonId, $memberId) !== null) {
    return 'You have already reviewed this class.';
  }

  return null;
}

function createReview(PDO $db, int $lessonId, int $memberId, int $rating, ?string $text): array
{
  if ($rating < 1 || $rating > 5) {
    throw new InvalidArgumentException('Rating must be between 1 and 5.');
  }

  $eligibilityError = getMemberReviewEligibilityError($db, $lessonId, $memberId);
  if ($eligibilityError !== null) {
    throw new InvalidArgumentException($eligibilityError);
  }

  $textValue = $text !== null ? trim($text) : '';
  if ($textValue === '') {
    $textValue = null;
  } elseif (strlen($textValue) > 2000) {
    throw new InvalidArgumentException('Review text cannot exceed 2000 characters.');
  }

  $stmt = $db->prepare('
    INSERT INTO reviews (lesson_id, member_id, rating, text)
    VALUES (?, ?, ?, ?)
  ');
  $stmt->execute([$lessonId, $memberId, $rating, $textValue]);

  $review = getReviewByLessonAndMember($db, $lessonId, $memberId);
  if ($review === null) {
    throw new RuntimeException('Review was created but could not be loaded.');
  }

  return $review;
}

function reviewRequireMember(array $user): void
{
  if (($user['role'] ?? '') !== 'member') {
    http_response_code(403);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['error' => 'Class reviews are only available to members.']);
    exit;
  }
}
