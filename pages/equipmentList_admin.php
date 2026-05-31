<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap_pages.php';
$session = new Session();

require_once(__DIR__ . '/../api/dbConnection.php');
require_once(__DIR__ . '/../api/user.php');
require_once(__DIR__ . '/../api/equipment.class.php');
require_once(__DIR__ . '/../includes/config.php');

require_once(__DIR__ . '/../templates/common.tpl.php');
require_once(__DIR__ . '/../templates/equipmentList_admin.tpl.php');

if (!isset($_SESSION['user_id'])) {
  header('Location: ./logIn.php');
  exit;
}

$db = getDatabaseConnection();
$user = getUserById($db, (int)$_SESSION['user_id']);

if (!is_array($user)) {
  header('Location: ./logIn.php');
  exit;
}

$profilePicture = !empty($user['photo_path']) ? USER_PHOTOS_WEB_DIR . $user['photo_path'] : ltw_web_asset('images/profilePlaceholder.png');
$userRole = (string)($user['role'] ?? '');

require_once __DIR__ . '/../includes/header_session.php';
$navUserBadge = ltw_header_nav_badge($db, $user);

if (($user['role'] ?? '') !== 'admin') {
  header('Location: equipmentList_pov.php', true, 302);
  exit;
}

$zones = EquipmentRepository::getEquipmentByZone($db);

foreach ($zones as $i => $zone) {
  $zones[$i]['types'] = EquipmentRepository::getEquipmentTypes($db, (int)$zone['id']);
}

$currentReservations = EquipmentRepository::getCurrentReservationsByItem($db, null);

drawHtmlHead('Equipment List', ['css/pages/equipment.css']);
drawPageStart('equip-body', $profilePicture, $userRole, $navUserBadge);
drawEquipmentList($zones, $currentReservations);
drawPageEnd();
?>