<?php

function getUsers($db) {
  $stmt = $db->prepare('SELECT * FROM users ORDER BY name ASC');
  $stmt->execute();
  return $stmt;
}

?>