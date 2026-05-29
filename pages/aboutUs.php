<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap_pages.php';
$session = new Session();

    require_once(__DIR__ . '/../api/dbConnection.php');
    require_once(__DIR__ . '/../api/user.php');
    require_once(__DIR__ . '/../includes/config.php');
    require_once(__DIR__ . '/../templates/common.tpl.php');
    require_once(__DIR__ . '/../templates/aboutUs.tpl.php');

        $user = null;
    $profilePicture = "";
    $userRole = "";
    if (isset($_SESSION["user_id"])) {
        $userId = $_SESSION["user_id"];
        $db = getDatabaseConnection();
        $user = getUserById($db, $userId);
        $profilePicture = !empty($user["photo_path"]) ? USER_PHOTOS_WEB_DIR . ltrim($user["photo_path"], '/') : ltw_web_asset('images/profilePlaceholder.png');
        $userRole = $user["role"] ?? "";
    }

    drawHtmlHead('About Us - Calibre Gymnasium', ['css/pages/aboutUs.css']);
    drawPageStart('', $profilePicture, $userRole);
?>

<?php drawAboutUs(); ?>

<?php drawPageEnd(); ?>
