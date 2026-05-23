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
