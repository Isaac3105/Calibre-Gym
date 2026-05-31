<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap_pages.php';
$session = new Session();

    require_once(__DIR__ . '/../api/dbConnection.php');
    require_once(__DIR__ . '/../api/user.php');
    require_once(__DIR__ . '/../includes/config.php');
    require_once(__DIR__ . '/../templates/common.tpl.php');
    require_once(__DIR__ . '/../templates/usersOverview.tpl.php');

        if (!isset($_SESSION["user_id"])) {
        header('Location: ./logIn.php');
        exit();
    }

    $db = getDatabaseConnection();
    $userId = (int)$_SESSION["user_id"];
    $user = getUserById($db, $userId);

    if (!is_array($user) || $user['role'] !== 'admin') {
        header('Location: ./index.php');
        exit();
    }

    $profilePicture = !empty($user["photo_path"]) ? USER_PHOTOS_WEB_DIR . ltrim($user["photo_path"], '/') : ltw_web_asset('images/profilePlaceholder.png');
    $userRole = $user["role"] ?? "";

    require_once __DIR__ . '/../includes/header_session.php';
    $navUserBadge = ltw_header_nav_badge($db, $user);

    $stmt = $db->prepare('
        SELECT u.*, p.name as plan_name 
        FROM users u 
        LEFT JOIN members m ON u.id = m.user_id 
        LEFT JOIN plans p ON m.plan_id = p.id 
        ORDER BY u.name ASC
    ');
    $stmt->execute();
    $users = $stmt->fetchAll();

    drawHtmlHead('Calibre Gymnasium - Users', ['css/pages/userOverview.css']);
    drawPageStart('', $profilePicture, $userRole, $navUserBadge);
?>

<?php drawUsersOverview($users); ?>

<?php
drawPageEnd(static function (): void {
    drawUsersOverviewSearchScript();
});
