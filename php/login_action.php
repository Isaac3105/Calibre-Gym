<?php
  session_start();

  require_once('./api/dbConnection.php');
  require_once('./api/user.php');

  $db = getDatabaseConnection();
  if (authenticateUser($db, $_POST['username'], $_POST['password']) !== null)
    $_SESSION['username'] = $_POST['username'];
?>