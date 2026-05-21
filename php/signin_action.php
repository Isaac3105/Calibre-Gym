<?php
session_start();

require_once(__DIR__ . '/../api/dbConnection.php');
require_once(__DIR__ . '/../api/user.php');
require_once(__DIR__ . '/../api/member.php');
require_once(__DIR__ . '/../api/trainer.php');
require_once(__DIR__ . '/../api/request.php');

$db = getDatabaseConnection();

if ($_POST["role"] != "member" && $_POST["role"] != "trainer" && $_POST["role"] != "admin") {
  header('Location: ../signIn.php?error=2'); //unknown role
  exit();
}

if (getUserByUsername($db, $_POST["username"]) != null || getUserByEmail($db, $_POST["email"]) != null) {
  header('Location: ../signIn.php?error=1'); //email or username alrady in use
  exit();
}

createUser($db, $_POST["role"], $_POST["name"], $_POST["username"], $_POST["email"], $_POST["password"], $_POST["phone"]);

$user = getUserByUsername($db, $_POST["username"]);

if($_POST["role"] === "member") {
  createMember($db, $user["id"], 1); //plano mais básico
} else if($_POST["role"] === "trainer") {
  createTrainer($db, $user["id"], $_POST["bio"] ?? null, $_POST["specializations"] ?? null, $_POST["certifications"] ?? null);
  $user["active"] = 0;
  sendRequest($db, "signUpTrainer", $user["id"]);
  header('Location: ../signIn.php?success=1');
  exit();
} else if($_POST["role"] === "admin") {
  $user["role"] = "admin";
  $user["active"] = 0;
  sendRequest($db, "signUpAdmin", $user["id"]);
  header('Location: ../signIn.php?success=1');
  exit();
}

header('Location: ../logIn.php?sucess=1');
exit();

?>