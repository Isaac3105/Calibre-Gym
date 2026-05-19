<?php
declare(strict_types=1);

require_once(__DIR__ . '/api/connection.db.php');
require_once(__DIR__ . '/api/equipment.class.php');

require_once(__DIR__ . '/templates/common.tpl.php');
require_once(__DIR__ . '/templates/equipmentList_admin.tpl.php');

$db = getDatabaseConnection();
$zones = EquipmentRepository::getEquipmentByZone($db);

foreach ($zones as $i => $zone) {
  $zones[$i]['types'] = EquipmentRepository::getEquipmentTypes($db, (int)$zone['id']);
}

drawHtmlHead('Equipment List');
drawPageStart('equip-body');
drawEquipmentList($zones);
drawPageEnd();
?>