<?php
declare(strict_types=1);

require_once(__DIR__ . '/api/dbConnection.php');
require_once(__DIR__ . '/api/equipment.class.php');
require_once(__DIR__ . '/api/user.php');

require_once(__DIR__ . '/templates/common.tpl.php');
require_once(__DIR__ . '/templates/equipmentList_admin.tpl.php');

session_start();

if (!isset($_SESSION["user_id"])) {
    header('Location: ./logIn.php');
    exit();
}

$db = getDatabaseConnection();

$adminUser = getUserById($db, $_SESSION["user_id"]);
if ($adminUser['role'] !== 'admin') {
    header('Location: ./index.php');
    exit();
}

$zones = EquipmentRepository::getEquipmentByZone($db);

foreach ($zones as $i => $zone) {
  $zones[$i]['types'] = EquipmentRepository::getEquipmentTypes($db, (int)$zone['id']);
}

drawHtmlHead('Equipment List');
drawPageStart('equip-body');
drawEquipmentList($zones);
drawPageEnd();
?>