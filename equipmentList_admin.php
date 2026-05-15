<?php
declare(strict_types=1);

require_once(__DIR__ . '/api/connection.db.php');
require_once(__DIR__ . '/api/equipment.class.php');

require_once(__DIR__ . '/templates/common.tpl.php');
require_once(__DIR__ . '/templates/equipmentList_admin.tpl.php');

$db = getDatabaseConnection();
$zones = EquipmentRepository::getEquipmentByZone($db);
$equipmentTypes = EquipmentRepository::getEquipmentTypes($db);

drawHtmlHead('Equipment List');
drawPageStart('equip-body');
drawEquipmentList($zones, $equipmentTypes);
drawPageEnd();
?>