<?php
function getDatabaseConnection(){
  $dbPath = __DIR__ . '/../database/gym.sqlite';
  $db = new PDO('sqlite:' . $dbPath);
  return $db;
}
?>