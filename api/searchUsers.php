<?php
require_once(__DIR__ . "/dbConnection.php");
require_once(__DIR__ . "/user.php");
require_once(__DIR__ . "/../includes/config.php");

session_start();
if(!isset($_SESSION["user_id"])) {
  header("Location: ../logIn.php");
  exit();
}

$db = getDatabaseConnection();
$user = getUserById($db, $_SESSION["user_id"]);

if ($user["role"] != "admin") {
  header("Location: ../index.php");
  exit();
}

$query = '';

if (isset($_GET["query"])) {
  $query = $_GET["query"];
}

$stmt = $db->prepare('SELECT u.*, p.name as plan_name 
                      FROM users u 
                      LEFT JOIN members m ON u.id = m.user_id 
                      LEFT JOIN plans p ON m.plan_id = p.id 
                      WHERE u.name LIKE ?
                      ORDER BY u.name ASC
                    ');
$stmt->execute(['%' . $query . '%']);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($users as &$us) {
    $us['photo_url'] = !empty($us['photo_path']) ? USER_PHOTOS_WEB_DIR . ltrim($us['photo_path'], '/') : './images/profilePlaceholder.png';
}

header('Content-Type: application/json');
echo json_encode($users);
exit();
?>
