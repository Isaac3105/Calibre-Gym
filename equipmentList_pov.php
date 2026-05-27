<?php
declare(strict_types=1);

require_once(__DIR__ . '/api/dbConnection.php');
require_once(__DIR__ . '/api/user.php');
require_once(__DIR__ . '/api/equipment.class.php');
require_once(__DIR__ . '/includes/config.php');

require_once(__DIR__ . '/templates/common.tpl.php');
require_once(__DIR__ . '/templates/equipmentList_pov.tpl.php');

session_start();

$db = getDatabaseConnection();
$user = null;
$profilePicture = '';
$userRole = '';

if (isset($_SESSION['user_id'])) {
  $user = getUserById($db, (int)$_SESSION['user_id']);
  if (is_array($user)) {
    $profilePicture = !empty($user['photo_path']) ? USER_PHOTOS_WEB_DIR . ltrim($user['photo_path'], '/') : './images/profilePlaceholder.png';
    $userRole = $user['role'] ?? '';
  }
}

// Admins use the dedicated admin list (add/remove); everyone else stays on POV.
if (isset($_SESSION['user_id']) && is_array($user) && (($user['role'] ?? '') === 'admin')) {
  header('Location: equipmentList_admin.php', true, 302);
  exit;
}

$zones = EquipmentRepository::getEquipmentByZone($db);

drawHtmlHead('Equipment List', $profilePicture);
drawPageStart('equip-body', $profilePicture, $userRole);
drawEquipmentList($zones);
drawPageEnd();
