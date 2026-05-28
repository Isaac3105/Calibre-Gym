<?php

declare(strict_types=1);

class EquipmentRepository
{
  private static array $itemStatuses = ['available', 'reserved', 'broken'];

  public static function getEquipmentByZone(PDO $db): array
  {
    $stmt = $db->prepare(
      'SELECT
          z.id   AS zone_id,
          z.name AS zone_name,
          ei.id  AS item_id,
          ei.status AS item_status,
          ei.purchased_at AS item_purchased_at,
          et.id AS type_id,
          et.name AS type_name,
          et.description AS type_description,
          et.image_path AS type_image_path,
          et.image_alt  AS type_image_alt
        FROM zones z
        LEFT JOIN equipment_items ei ON ei.zone_id = z.id
        LEFT JOIN equipment_types et ON et.id = ei.equipment_type_id
        ORDER BY z.id, et.name, ei.id'
    );
    $stmt->execute();

    $zones = [];
    while ($row = $stmt->fetch()) {
      $zoneId = (int)$row['zone_id'];
      if (!isset($zones[$zoneId])) {
        $zones[$zoneId] = [
          'id' => $zoneId,
          'name' => (string)$row['zone_name'],
          'items' => []
        ];
      }

      if ($row['item_id'] === null) continue;

      $zones[$zoneId]['items'][] = [
        'id' => (int)$row['item_id'],
        'status' => (string)$row['item_status'],
        'purchased_at' => $row['item_purchased_at'] !== null ? (string)$row['item_purchased_at'] : null,
        'type' => [
          'id' => $row['type_id'] !== null ? (int)$row['type_id'] : null,
          'name' => $row['type_name'] !== null ? (string)$row['type_name'] : '',
          'description' => $row['type_description'] !== null ? (string)$row['type_description'] : '',
          'image_path' => $row['type_image_path'] !== null ? (string)$row['type_image_path'] : null,
          'image_alt' => $row['type_image_alt'] !== null ? (string)$row['type_image_alt'] : null
        ]
      ];
    }

    return array_values($zones);
  }

  public static function getEquipmentTypes(PDO $db, int $zoneId): array
  {
    $stmt = $db->prepare(
      'SELECT id, name, description, image_path, image_alt
       FROM equipment_types
       WHERE zone_id = ?
       ORDER BY name COLLATE NOCASE ASC'
    );
    $stmt->execute([$zoneId]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $out = [];
    foreach ($rows as $row) {
      $out[] = [
        'id' => (int)$row['id'],
        'name' => (string)$row['name'],
        'description' => $row['description'] !== null ? (string)$row['description'] : null,
        'image_path' => $row['image_path'] !== null ? (string)$row['image_path'] : null,
        'image_alt' => $row['image_alt'] !== null ? (string)$row['image_alt'] : null,
      ];
    }
    return $out;
  }

  public static function isEquipmentTypeInZone(PDO $db, int $zoneId, int $equipmentTypeId): bool
  {
    $stmt = $db->prepare(
      'SELECT 1 FROM equipment_types WHERE id = ? AND zone_id = ?'
    );
    $stmt->execute([$equipmentTypeId, $zoneId]);
    return $stmt->fetchColumn() !== false;
  }

  public static function getEquipmentItemById(PDO $db, int $itemId): ?array
  {
    $stmt = $db->prepare(
      'SELECT ei.id AS item_id,
              ei.zone_id,
              ei.status AS item_status,
              ei.purchased_at AS item_purchased_at,
              et.id AS type_id,
              et.name AS type_name,
              et.description AS type_description,
              et.image_path AS type_image_path,
              et.image_alt AS type_image_alt
       FROM equipment_items ei
       INNER JOIN equipment_types et ON et.id = ei.equipment_type_id
       WHERE ei.id = ?'
    );
    $stmt->execute([$itemId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row === false) {
      return null;
    }

    return [
      'id' => (int)$row['item_id'],
      'zone_id' => $row['zone_id'] !== null ? (int)$row['zone_id'] : null,
      'status' => (string)$row['item_status'],
      'purchased_at' => $row['item_purchased_at'] !== null ? (string)$row['item_purchased_at'] : null,
      'type' => [
        'id' => (int)$row['type_id'],
        'name' => (string)$row['type_name'],
        'description' => $row['type_description'] !== null ? (string)$row['type_description'] : '',
        'image_path' => $row['type_image_path'] !== null ? (string)$row['type_image_path'] : null,
        'image_alt' => $row['type_image_alt'] !== null ? (string)$row['type_image_alt'] : null,
      ],
    ];
  }

  public static function insertEquipmentItem(
    PDO $db,
    int $zoneId,
    int $equipmentTypeId,
    string $status,
    ?string $purchasedAt = null,
    ?string $clientTimeZoneId = null
  ): int {
    $statusNorm = strtolower(trim($status));
    if (!in_array($statusNorm, self::$itemStatuses, true)) {
      throw new InvalidArgumentException(
        'Invalid status; expected one of: ' . implode(', ', self::$itemStatuses)
      );
    }
    $purchased = self::normalizeOptionalText($purchasedAt);
    self::assertPurchasedNotInFuture($purchased, $clientTimeZoneId);

    $stmt = $db->prepare(
      'INSERT INTO equipment_items (equipment_type_id, zone_id, status, purchased_at)
       VALUES (?, ?, ?, ?)'
    );
    $stmt->execute([$equipmentTypeId, $zoneId, $statusNorm, $purchased]);

    return (int)$db->lastInsertId();
  }

  public static function deleteEquipmentItem(PDO $db, int $itemId): bool
  {
    $stmt = $db->prepare('DELETE FROM equipment_items WHERE id = ?');
    $stmt->execute([$itemId]);
    return $stmt->rowCount() > 0;
  }

  public static function insertEquipmentType(
    PDO $db,
    int $zoneId,
    string $name,
    ?string $description = null,
    ?string $imagePath = null,
    ?string $imageAlt = null
  ): int {
    $nameTrim = trim($name);
    if ($nameTrim === '') {
      throw new InvalidArgumentException('equipment_types.name cannot be empty');
    }

    $stmt = $db->prepare(
      'INSERT INTO equipment_types (zone_id, name, description, image_path, image_alt)
       VALUES (?, ?, ?, ?, ?)'
    );
    $stmt->execute([
      $zoneId,
      $nameTrim,
      self::normalizeOptionalText($description),
      self::normalizeOptionalText($imagePath),
      self::normalizeOptionalText($imageAlt),
    ]);

    return (int)$db->lastInsertId();
  }

  public static function insertEquipmentTypeAndItem(
    PDO $db,
    string $typeName,
    int $zoneId,
    string $status,
    ?string $typeDescription = null,
    ?string $imagePath = null,
    ?string $imageAlt = null,
    ?string $purchasedAt = null
  ): array {
    $db->beginTransaction();
    try {
      $typeId = self::insertEquipmentType(
        $db,
        $zoneId,
        $typeName,
        $typeDescription,
        $imagePath,
        $imageAlt
      );
      $itemId = self::insertEquipmentItem($db, $zoneId, $typeId, $status, $purchasedAt, null);
      $db->commit();
      return ['type_id' => $typeId, 'item_id' => $itemId];
    } catch (Throwable $e) {
      if ($db->inTransaction()) {
        $db->rollBack();
      }
      throw $e;
    }
  }


  public static function insertEquipmentReservation(
    PDO $db,
    int $userId,
    int $itemId,
    string $startsAt,
    string $endsAt
  ): int {
    $startNorm = self::normalizeReservationDatetime($startsAt);
    $endNorm = self::normalizeReservationDatetime($endsAt);
    if ($startNorm === null || $endNorm === null) {
      throw new InvalidArgumentException(
        'starts_at and ends_at must be valid date/time values (e.g. ISO 8601 or YYYY-MM-DD HH:MM:SS).'
      );
    }
    if ($startNorm >= $endNorm) {
      throw new InvalidArgumentException('ends_at must be after starts_at.');
    }

    $status = self::getEquipmentItemStatus($db, $itemId);
    if ($status === null) {
      throw new InvalidArgumentException('Unknown equipment item.');
    }
    if ($status === 'broken') {
      throw new InvalidArgumentException('This equipment is out of service and cannot be reserved.');
    }

    $stmt = $db->prepare(
      'INSERT INTO equipment_reservations (item_id, member_id, starts_at, ends_at)
       VALUES (?, ?, ?, ?)'
    );
    $stmt->execute([$itemId, $userId, $startNorm, $endNorm]);

    return (int)$db->lastInsertId();
  }

  public static function cancelEquipmentReservation(PDO $db, int $reservationId, int $userId): bool
  {
    $stmt = $db->prepare(
      'UPDATE equipment_reservations
       SET cancelled_at = datetime(\'now\')
       WHERE id = ? AND member_id = ? AND cancelled_at IS NULL'
    );
    $stmt->execute([$reservationId, $userId]);
    return $stmt->rowCount() > 0;
  }

  public static function listEquipmentReservationsForUser(
    PDO $db,
    int $userId,
    bool $includeCancelled = false
  ): array {
    $sql = 'SELECT er.id,
                   er.item_id,
                   er.starts_at,
                   er.ends_at,
                   er.created_at,
                   er.cancelled_at,
                   ei.status AS item_status,
                   et.id AS type_id,
                   et.name AS type_name,
                   et.image_path AS type_image_path,
                   et.image_alt AS type_image_alt
            FROM equipment_reservations er
            INNER JOIN equipment_items ei ON ei.id = er.item_id
            INNER JOIN equipment_types et ON et.id = ei.equipment_type_id
            WHERE er.member_id = ?';
    if (!$includeCancelled) {
      $sql .= ' AND er.cancelled_at IS NULL';
    }
    $sql .= ' ORDER BY er.starts_at DESC';
    $stmt = $db->prepare($sql);
    $stmt->execute([$userId]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $out = [];
    foreach ($rows as $row) {
      $out[] = [
        'id' => (int)$row['id'],
        'item_id' => (int)$row['item_id'],
        'starts_at' => (string)$row['starts_at'],
        'ends_at' => (string)$row['ends_at'],
        'created_at' => (string)$row['created_at'],
        'cancelled_at' => $row['cancelled_at'] !== null ? (string)$row['cancelled_at'] : null,
        'item_status' => (string)$row['item_status'],
        'type' => [
          'id' => (int)$row['type_id'],
          'name' => (string)$row['type_name'],
          'image_path' => $row['type_image_path'] !== null ? (string)$row['type_image_path'] : null,
          'image_alt' => $row['type_image_alt'] !== null ? (string)$row['type_image_alt'] : null,
        ],
      ];
    }
    return $out;
  }

  public static function getEquipmentReservationByIdForUser(
    PDO $db,
    int $reservationId,
    int $userId
  ): ?array {
    $stmt = $db->prepare(
      'SELECT er.id,
              er.item_id,
              er.starts_at,
              er.ends_at,
              er.created_at,
              er.cancelled_at,
              ei.status AS item_status,
              et.id AS type_id,
              et.name AS type_name,
              et.image_path AS type_image_path,
              et.image_alt AS type_image_alt
       FROM equipment_reservations er
       INNER JOIN equipment_items ei ON ei.id = er.item_id
       INNER JOIN equipment_types et ON et.id = ei.equipment_type_id
       WHERE er.id = ? AND er.member_id = ?'
    );
    $stmt->execute([$reservationId, $userId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row === false) {
      return null;
    }
    return [
      'id' => (int)$row['id'],
      'item_id' => (int)$row['item_id'],
      'starts_at' => (string)$row['starts_at'],
      'ends_at' => (string)$row['ends_at'],
      'created_at' => (string)$row['created_at'],
      'cancelled_at' => $row['cancelled_at'] !== null ? (string)$row['cancelled_at'] : null,
      'item_status' => (string)$row['item_status'],
      'type' => [
        'id' => (int)$row['type_id'],
        'name' => (string)$row['type_name'],
        'image_path' => $row['type_image_path'] !== null ? (string)$row['type_image_path'] : null,
        'image_alt' => $row['type_image_alt'] !== null ? (string)$row['type_image_alt'] : null,
      ],
    ];
  }

  public static function getEquipmentItemStatus(PDO $db, int $itemId): ?string
  {
    $stmt = $db->prepare('SELECT status FROM equipment_items WHERE id = ?');
    $stmt->execute([$itemId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row === false) {
      return null;
    }
    return (string)$row['status'];
  }

  public static function adminMarkItemBroken(PDO $db, int $itemId): void
  {
    $current = self::getEquipmentItemStatus($db, $itemId);
    if ($current === null) {
      throw new InvalidArgumentException('Equipment item not found.');
    }
    if ($current === 'broken') {
      throw new InvalidArgumentException('Equipment is already marked as broken.');
    }

    $db->beginTransaction();
    try {
      $cancel = $db->prepare(
        'UPDATE equipment_reservations
         SET cancelled_at = datetime(\'now\')
         WHERE item_id = ? AND cancelled_at IS NULL'
      );
      $cancel->execute([$itemId]);

      $update = $db->prepare(
        "UPDATE equipment_items SET status = 'broken' WHERE id = ?"
      );
      $update->execute([$itemId]);
      if ($update->rowCount() !== 1) {
        throw new InvalidArgumentException('Equipment item not found.');
      }

      $db->commit();
    } catch (Throwable $e) {
      if ($db->inTransaction()) {
        $db->rollBack();
      }
      throw $e;
    }
  }

  public static function adminMarkItemAvailable(PDO $db, int $itemId): void
  {
    $stmt = $db->prepare(
      "UPDATE equipment_items SET status = 'available' WHERE id = ? AND status = 'broken'"
    );
    $stmt->execute([$itemId]);
    if ($stmt->rowCount() === 1) {
      return;
    }

    $current = self::getEquipmentItemStatus($db, $itemId);
    if ($current === null) {
      throw new InvalidArgumentException('Equipment item not found.');
    }
    throw new InvalidArgumentException(
      'Equipment can only be marked available when it is broken.'
    );
  }

  public static function getMemberPlanInfo(PDO $db, int $userId): ?array
  {
    $stmt = $db->prepare(
      'SELECT p.code AS plan_code,
              p.name AS plan_name,
              p.max_concurrent_equipment_reservations AS max_concurrent
         FROM members m
         JOIN plans p ON p.id = m.plan_id
        WHERE m.user_id = ?'
    );
    $stmt->execute([$userId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row === false) {
      return null;
    }
    return [
      'plan_code' => (string)$row['plan_code'],
      'plan_name' => (string)$row['plan_name'],
      'max_concurrent' => (int)$row['max_concurrent'],
    ];
  }

  public static function getTrainerReservationInfo(PDO $db, int $userId): ?array
  {
    $stmt = $db->prepare(
      'SELECT max_concurrent_equipment_reservations AS max_concurrent
         FROM trainers
        WHERE user_id = ?'
    );
    $stmt->execute([$userId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row === false) {
      return null;
    }
    return [
      'max_concurrent' => (int)$row['max_concurrent'],
    ];
  }

  public static function getCurrentReservationsByItem(PDO $db, ?int $forUserId = null): array
  {
    $nowStr = (new \DateTimeImmutable('now'))->format('Y-m-d H:i:s');
    $stmt = $db->prepare(
      "SELECT id, item_id, member_id
         FROM equipment_reservations
        WHERE cancelled_at IS NULL
          AND datetime(?) >= datetime(starts_at)
          AND datetime(?) <  datetime(ends_at)"
    );
    $stmt->execute([$nowStr, $nowStr]);
    $out = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      $itemId = (int)$row['item_id'];
      if (!isset($out[$itemId])) {
        $out[$itemId] = [
          'busy' => true,
          'mine_id' => null,
          'reserved_by_other' => false,
        ];
      }
      if ($forUserId !== null && (int)$row['member_id'] === $forUserId) {
        $out[$itemId]['mine_id'] = (int)$row['id'];
      } else {
        $out[$itemId]['reserved_by_other'] = true;
      }
    }
    return $out;
  }

  private static function normalizeReservationDatetime(string $raw): ?string
  {
    $t = trim($raw);
    if ($t === '') {
      return null;
    }
    $tz = new \DateTimeZone(date_default_timezone_get() ?: 'UTC');
    try {
      $dt = new \DateTimeImmutable($t, $tz);
      return $dt->format('Y-m-d H:i:s');
    } catch (\Throwable $_) {
      return null;
    }
  }

  private static function normalizeOptionalText(?string $value): ?string
  {
    if ($value === null) {
      return null;
    }
    $t = trim($value);
    return $t === '' ? null : $t;
  }

  private static function resolveClientTimeZone(?string $iana): \DateTimeZone
  {
    $t = $iana !== null ? trim($iana) : '';
    if ($t === '') {
      return new \DateTimeZone(date_default_timezone_get() ?: 'UTC');
    }
    try {
      return new \DateTimeZone($t);
    } catch (\Throwable $_) {
      return new \DateTimeZone(date_default_timezone_get() ?: 'UTC');
    }
  }

  private static function assertPurchasedNotInFuture(?string $purchasedAt, ?string $clientTimeZoneId = null): void
  {
    if ($purchasedAt === null) {
      return;
    }
    $datePart = strlen($purchasedAt) >= 10 ? substr($purchasedAt, 0, 10) : $purchasedAt;
    $tz = self::resolveClientTimeZone($clientTimeZoneId);
    $parsed = \DateTimeImmutable::createFromFormat('!Y-m-d', $datePart, $tz);
    if ($parsed === false) {
      return;
    }
    $today = new \DateTimeImmutable('today', $tz);
    if ($parsed > $today) {
      throw new InvalidArgumentException(
        'A data de compra não pode ser posterior à data atual.'
      );
    }
  }
}
