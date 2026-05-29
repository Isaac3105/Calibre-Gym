<?php

declare(strict_types=1);

function reviewErrorMessageFromPdo(PDOException $e): string
{
  $msg = strtolower($e->getMessage());

  if (strpos($msg, 'reviews.member_id must be an active member') !== false) {
    return 'Only active members can leave class reviews.';
  }
  if (strpos($msg, 'reviews only allowed for completed group lessons') !== false) {
    return 'You can only review completed group classes.';
  }
  if (strpos($msg, 'review requires active enrollment') !== false) {
    return 'You must have been enrolled in this class to leave a review.';
  }
  if (strpos($msg, 'unique constraint failed') !== false && strpos($msg, 'reviews') !== false) {
    return 'You have already reviewed this class.';
  }
  if (strpos($msg, 'check constraint failed') !== false && strpos($msg, 'rating') !== false) {
    return 'Rating must be between 1 and 5.';
  }
  if (strpos($msg, 'foreign key constraint failed') !== false) {
    return 'Unknown class or user reference.';
  }

  return 'Could not save the review. Please try again.';
}

function reviewHttpStatusFromPdo(PDOException $e): int
{
  $msg = strtolower($e->getMessage());
  if (strpos($msg, 'unique constraint failed') !== false) {
    return 409;
  }
  return 400;
}
