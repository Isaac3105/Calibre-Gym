<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap_pages.php';
$session = new Session();

require_once(__DIR__ . '/../api/dbConnection.php');
require_once(__DIR__ . '/../api/user.php');
require_once(__DIR__ . '/../api/request.php');
require_once(__DIR__ . '/../includes/config.php');
require_once(__DIR__ . '/../templates/common.tpl.php');
require_once(__DIR__ . '/../templates/adminDashboard.tpl.php');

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

if (($user['role'] ?? '') !== 'admin') {
  header('Location: ./index.php');
  exit;
}

$profilePicture = !empty($user['photo_path'])
  ? USER_PHOTOS_WEB_DIR . ltrim($user['photo_path'], '/')
  : ltw_web_asset('images/profilePlaceholder.png');

require_once __DIR__ . '/../includes/header_session.php';
$navUserBadge = ltw_header_nav_badge($db, $user);

$pendingRequests = getPendingRequests($db);

drawHtmlHead('Admin Dashboard', ['css/pages/adminDashboard.css']);
drawPageStart('', $profilePicture, $user['role'] ?? '', $navUserBadge);
?>

<?php drawAdminDashboard($pendingRequests); ?>

<?php drawPageEnd(); ?>
