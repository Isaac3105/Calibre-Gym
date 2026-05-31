<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap_pages.php';
$session = new Session();

    require_once(__DIR__ . '/../api/dbConnection.php');
    require_once(__DIR__ . '/../api/user.php');
    require_once(__DIR__ . '/../includes/config.php');
    require_once(__DIR__ . '/../api/trainer.php');
    require_once(__DIR__ . '/../templates/common.tpl.php');
    require_once(__DIR__ . '/../templates/trainersList.tpl.php');
    
        $user = null;
    $profilePicture = '';
    $userRole = '';
    if (isset($_SESSION['user_id'])) {
        $userId = (int)$_SESSION['user_id'];
        $db = getDatabaseConnection();
        $user = getUserById($db, $userId);
        if (is_array($user)) {
            $profilePicture = !empty($user['photo_path']) ? USER_PHOTOS_WEB_DIR . ltrim($user['photo_path'], '/') : ltw_web_asset('images/profilePlaceholder.png');
            $userRole = $user['role'] ?? '';
        }
    }

    $db = getDatabaseConnection();
    $navUserBadge = '';
    if (is_array($user)) {
        require_once __DIR__ . '/../includes/header_session.php';
        $navUserBadge = ltw_header_nav_badge($db, $user);
    }
    $trainers = getTrainers($db)->fetchAll(PDO::FETCH_ASSOC);

    drawHtmlHead('Calibre Gymnasium - Trainers', ['css/pages/trainersList.css']);
    drawPageStart('', $profilePicture, $userRole, $navUserBadge);
?>

<?php drawTrainersList($trainers); ?>

<?php drawPageEnd(); ?>