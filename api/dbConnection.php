<?php
function getDatabaseConnection(){
  $db = new PDO('sqlite:' . './database/gym.sqlite');
  return $db;
}
?>