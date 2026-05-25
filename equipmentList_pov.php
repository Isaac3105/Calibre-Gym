<?php
declare(strict_types=1);

require_once(__DIR__ . '/api/dbConnection.php');
require_once(__DIR__ . '/api/user.php');
require_once(__DIR__ . '/api/equipment_reservation_config.php');
require_once(__DIR__ . '/api/equipment.class.php');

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
    $profilePicture = $user['photo_path'] ?? './images/profilePlaceholder.png';
    $userRole = $user['role'] ?? '';
  }
}

// Admins use the dedicated admin list (add/remove); everyone else stays on POV.
if (isset($_SESSION['user_id']) && is_array($user) && (($user['role'] ?? '') === 'admin')) {
  header('Location: equipmentList_admin.php', true, 302);
  exit;
}

$zones = EquipmentRepository::getEquipmentByZone($db);

$viewerId = isset($_SESSION['user_id']) && is_array($user) ? (int)$user['id'] : null;
$eligibility = EquipmentRepository::getEquipmentReservationEligibilityForUser($db, is_array($user) ? $user : null);

$itemIds = [];
foreach ($zones as $z) {
  foreach ($z['items'] ?? [] as $it) {
    $itemIds[] = (int)($it['id'] ?? 0);
  }
}
$coverage = EquipmentRepository::getActiveEquipmentReservationCoverageNowByItems($db, $itemIds);

foreach ($zones as &$zone) {
  foreach ($zone['items'] as &$item) {
    $iid = (int)($item['id'] ?? 0);
    $phys = (string)($item['status'] ?? '');
    $cov = $coverage[$iid] ?? null;
    if ($phys === 'broken') {
      $item['pov_display_status'] = 'broken';
      $item['pov_hold'] = 'none';
    } elseif ($cov !== null) {
      $item['pov_display_status'] = 'reserved';
      $item['pov_hold'] = ($viewerId !== null && $cov['member_id'] === $viewerId) ? 'self' : 'other';
    } else {
      $item['pov_display_status'] = 'available';
      $item['pov_hold'] = 'none';
    }
  }
  unset($item);
}
unset($zone);

$reservationUi = [
  'viewer_logged_in' => $viewerId !== null,
  'can_reserve' => $eligibility['can_reserve'],
  'max_concurrent' => $eligibility['max_concurrent'],
  'role' => $eligibility['role'],
];

drawHtmlHead('Equipment List', $profilePicture);
drawPageStart('equip-body', $profilePicture, $userRole);
drawEquipmentList($zones, $reservationUi);
drawPageEnd();
