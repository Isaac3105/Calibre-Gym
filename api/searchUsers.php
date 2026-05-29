<?php
require_once(__DIR__ . "/dbConnection.php");
require_once(__DIR__ . "/user.php");
require_once(__DIR__ . "/../includes/config.php");

require_once __DIR__ . '/../utils/Session.php';
$session = new Session();
if (!$session->isLoggedIn()) {
  header("Location: ../pages/logIn.php");
  exit();
}

$db = getDatabaseConnection();
$user = getUserById($db, $session->getUserId());

if (!is_array($user) || $user["role"] != "admin") {
  header("Location: ../pages/index.php");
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
    $us['photo_url'] = !empty($us['photo_path']) ? USER_PHOTOS_WEB_DIR . ltrim($us['photo_path'], '/') : '/images/profilePlaceholder.png';
}

header('Content-Type: application/json');
echo json_encode($users);
exit();
?>
