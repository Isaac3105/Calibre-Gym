<?php
declare(strict_types=1);

require_once(__DIR__ . '/api/dbConnection.php');
require_once(__DIR__ . '/api/user.php');
require_once(__DIR__ . '/api/equipment.class.php');

require_once(__DIR__ . '/templates/common.tpl.php');
require_once(__DIR__ . '/templates/equipmentList_admin.tpl.php');

session_start();

$db = getDatabaseConnection();
$user = null;
$profilePicture = '';
if (isset($_SESSION['user_id'])) {
  $user = getUserById($db, (int)$_SESSION['user_id']);
  if (is_array($user)) {
    $profilePicture = $user['photo_path'] ?? './images/profilePlaceholder.png';
  }
}

if (
  !isset($_SESSION['user_id'])
  || !is_array($user)
  || (($user['role'] ?? '') !== 'admin')
) {
  header('Location: equipmentList_pov.php', true, 302);
  exit;
}

$trainPath = equipmentListHrefForUser(is_array($user) ? $user : null);

$zones = EquipmentRepository::getEquipmentByZone($db);

foreach ($zones as $i => $zone) {
  $zones[$i]['types'] = EquipmentRepository::getEquipmentTypes($db, (int)$zone['id']);
}

drawHtmlHead('Equipment List', $profilePicture);
drawPageStart('equip-body', $profilePicture, $trainPath);
drawEquipmentList($zones);
drawPageEnd();
?>