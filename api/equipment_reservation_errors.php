<?php

declare(strict_types=1);


function equipmentReservationErrorMessageFromPdo(PDOException $e): string
{
  $msg = strtolower($e->getMessage());

  if (strpos($msg, 'equipment reservation not allowed for this account or plan') !== false) {
    return 'Reservations are only available for trainers and members on the Sargento or Almirante plan.';
  }
  if (strpos($msg, 'equipment reservation exceeds per-user concurrent limit') !== false) {
    return 'You already have the maximum number of overlapping equipment reservations allowed for your account.';
  }
  if (strpos($msg, 'equipment reservation overlaps existing reservation') !== false) {
    return 'That equipment is already reserved for part of this time window.';
  }
  if (strpos($msg, 'equipment reservation starts_at cannot be in the past') !== false) {
    return 'Reservation start time cannot be in the past.';
  }
  if (strpos($msg, 'check constraint failed') !== false) {
    return 'Invalid reservation times (end must be after start).';
  }
  if (strpos($msg, 'foreign key constraint failed') !== false) {
    return 'Unknown equipment or user reference.';
  }

  return 'Could not save the reservation. Please try again.';
}

function equipmentReservationHttpStatusFromPdo(PDOException $e): int
{
  $msg = strtolower($e->getMessage());
  if (strpos($msg, 'equipment reservation overlaps existing reservation') !== false) {
    return 409;
  }
  if (strpos($msg, 'equipment reservation exceeds per-user concurrent limit') !== false) {
    return 409;
  }
  return 400;
}

function equipmentReservationRequireMemberOrTrainer(array $user): void
{
  $role = $user['role'] ?? '';
  if (!in_array($role, ['member', 'trainer'], true)) {
    http_response_code(403);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['error' => 'Equipment reservations are only available to members and trainers.']);
    exit;
  }
}
