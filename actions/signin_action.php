<?php

require_once __DIR__ . '/../utils/Session.php';
$session = new Session();



require_once(__DIR__ . '/../api/dbConnection.php');
require_once(__DIR__ . '/../api/user.php');
require_once(__DIR__ . '/../api/member.php');
require_once(__DIR__ . '/../api/trainer.php');
require_once(__DIR__ . '/../api/request.php');
require_once(__DIR__ . '/../includes/validationRegex.php');

$db = getDatabaseConnection();

if ($_POST["role"] != "member" && $_POST["role"] != "trainer" && $_POST["role"] != "admin") {
  header('Location: ../pages/signIn.php?error=2'); //unknown role
  exit();
}

if (getUserByUsername($db, $_POST["username"]) != null || getUserByEmail($db, $_POST["email"]) != null) {
  header('Location: ../pages/signIn.php?error=1'); //email or username alrady in use
  exit();
}

if (!preg_match(REGEX_USERNAME, $_POST["username"]) || 
    !preg_match(REGEX_EMAIL, $_POST["email"]) || 
    !preg_match(REGEX_PASSWORD_SIMPLE, $_POST["password"]) ||
    !preg_match(REGEX_PHONE, $_POST["phone"])) {
  header('Location: ../pages/signIn.php?error=3'); //invalid format
  exit();
}


createUser($db, $_POST["role"], $_POST["name"], $_POST["username"], $_POST["email"], $_POST["password"], $_POST["phone"]);

$user = getUserByUsername($db, $_POST["username"]);

if($_POST["role"] === "member") {
  createMember($db, $user["id"], 1); //plano mais básico
} else if($_POST["role"] === "trainer") {
  createTrainer($db, $user["id"], $_POST["bio"] ?? null, $_POST["specializations"] ?? null, $_POST["certifications"] ?? null);
  deactivateUser($db, $user["id"]);
  sendRequest($db, "signUpTrainer", $user["id"]);
  header('Location: ../pages/signIn.php?success=1');
  exit();
} else if($_POST["role"] === "admin") {
  deactivateUser($db, $user["id"]);
  sendRequest($db, "signUpAdmin", $user["id"]);
  header('Location: ../pages/signIn.php?success=1');
  exit();
}

header('Location: ../pages/logIn.php?sucess=1');
exit();

?>