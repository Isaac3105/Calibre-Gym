<?php
declare(strict_types=1);

require_once(__DIR__ . '/api/dbConnection.php');
require_once(__DIR__ . '/api/user.php');
require_once(__DIR__ . '/api/equipment.class.php');

require_once(__DIR__ . '/templates/common.tpl.php');
require_once(__DIR__ . '/templates/equipmentList_pov.tpl.php');

session_start();

$user;    
$profilePicture = "";
if(isset($_SESSION["user_id"]) || !is_array($user) || (($user['role'] ?? '') !== 'admin')){
    header('Location: equipmentList_admin.php', true, 302);
    exit;
}
else if (isset($_SESSION["user_id"])) {
    $userId = $_SESSION["user_id"];
    $db = getDatabaseConnection();
    $user = getUserById($db, $userId);
    $profilePicture = $user["photo_path"] ?? "./images/profilePlaceholder.png";
} else {
    $db = getDatabaseConnection();
}


$zones = EquipmentRepository::getEquipmentByZone($db);

drawHtmlHead('Equipment List', $profilePicture);
drawPageStart('equip-body', $profilePicture);
drawEquipmentList($zones);
drawPageEnd();
?>