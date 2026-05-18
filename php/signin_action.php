<?php
session_start();

require_once(__DIR__ . '/../api/dbConnection.php');
require_once(__DIR__ . '/../api/user.php');
require_once(__DIR__ . '/../api/member.php');

$db = getDatabaseConnection();
if (getUserByUsername($db, $_POST["username"]) != null || getUserByEmail($db, $_POST["email"]) != null) {
  header('Location: ../signIn.php?error=1'); //email or username alrady in use
}
createUser($db, $_POST["role"], $_POST["name"], $_POST["username"], $_POST["email"], $_POST["password"], $_POST["phone"]);

$user = getUserByUsername($db, $_POST["username"]);

if($_POST["role"] == "member") {
  createMember($db, $user["id"], 0); //plano mais básico
} else if($_POST["role"] == "trainer") {
  createTrainer($db, $user["id"], $_POST["bio"], $_POST["specializations"], $_POST["certifications"]);
} else if ($_POST["role"] != "admin") {
  header('Location: ../register.php?error=2'); //unknown role
  exit();
}

header('Location: ../logIn.php?sucess=1');
exit();

?>