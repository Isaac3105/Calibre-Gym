<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap_pages.php';
$session = new Session();

require_once(__DIR__ . '/../api/dbConnection.php');
require_once(__DIR__ . '/../api/user.php');
require_once(__DIR__ . '/../api/equipment.class.php');
require_once(__DIR__ . '/../includes/config.php');
require_once(__DIR__ . '/../templates/common.tpl.php');
require_once(__DIR__ . '/../templates/equipmentList_pov.tpl.php');

$db = getDatabaseConnection();
$user = null;
$profilePicture = '';
$userRole = '';

if (isset($_SESSION['user_id'])) {
  $user = getUserById($db, (int)$_SESSION['user_id']);
  if (is_array($user)) {
    $profilePicture = !empty($user['photo_path']) ? USER_PHOTOS_WEB_DIR . ltrim($user['photo_path'], '/') : ltw_web_asset('images/profilePlaceholder.png');
    $userRole = $user['role'] ?? '';
  }
}

$navUserBadge = '';
if (is_array($user)) {
  require_once __DIR__ . '/../includes/header_session.php';
  $navUserBadge = ltw_header_nav_badge($db, $user);
}


if (isset($_SESSION['user_id']) && is_array($user) && (($user['role'] ?? '') === 'admin')) {
  header('Location: equipmentList_admin.php', true, 302);
  exit;
}

$canReserve = false;
$maxConcurrent = 0;
$planInfo = null;
$userId = null;
$myReservations = [];

if (is_array($user)) {
  $userId = (int)$user['id'];
  $role = (string)($user['role'] ?? '');
  $active = ((int)($user['active'] ?? 0)) === 1;

  if ($active && $role === 'trainer') {
    $trainerInfo = EquipmentRepository::getTrainerReservationInfo($db, $userId);
    if ($trainerInfo !== null && $trainerInfo['max_concurrent'] > 0) {
      $canReserve = true;
      $maxConcurrent = $trainerInfo['max_concurrent'];
    }
  } elseif ($active && $role === 'member') {
    $planInfo = EquipmentRepository::getMemberPlanInfo($db, $userId);
    if ($planInfo !== null && $planInfo['max_concurrent'] > 0) {
      $canReserve = true;
      $maxConcurrent = $planInfo['max_concurrent'];
    }
  }

  if ($canReserve) {
    $allMine = EquipmentRepository::listEquipmentReservationsForUser($db, $userId, false);
    $nowStr = (new DateTimeImmutable('now'))->format('Y-m-d H:i:s');
    $myReservations = array_values(array_filter(
      $allMine,
      static fn(array $r): bool => isset($r['ends_at']) && (string)$r['ends_at'] > $nowStr
    ));
  }
}

$zones = EquipmentRepository::getEquipmentByZone($db);
$currentReservations = EquipmentRepository::getCurrentReservationsByItem($db, $userId);

$viewer = [
  'logged_in' => is_array($user),
  'role' => $userRole,
  'user_id' => $userId,
  'can_reserve' => $canReserve,
  'max_concurrent' => $maxConcurrent,
  'plan_info' => $planInfo,
];

drawHtmlHead('Equipment List', ['css/pages/equipment.css']);
drawPageStart('equip-body', $profilePicture, $userRole, $navUserBadge);
drawEquipmentList($zones, $viewer, $currentReservations, $myReservations);
drawPageEnd();
