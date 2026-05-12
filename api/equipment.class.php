<?php
declare(strict_types=1);

class EquipmentRepository {
  public static function getEquipmentByZone(PDO $db): array {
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
}

