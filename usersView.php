<?php

require_once(__DIR__ . '/api/dbConnection.php');
require_once(__DIR__ . '/api/user.php');

session_start();

if (!isset($_SESSION["user_id"])) {
  header('Location: ./logIn.php');
  exit();
}

$db = getDatabaseConnection();
$user = getUserById($db, $_SESSION["user_id"]);

if (!isset($user["role"]) || $user["role"] !== "admin") {
  header('Location: ./index.php');
  exit();
}



?>