<?php

function getUsers($db) {
  $stmt = $db->prepare('SELECT * FROM users ORDER BY name ASC');
  $stmt->execute();
  return $stmt;
}


function getUserById($db, $id) {
  $stmt = $db->prepare('SELECT * FROM users WHERE id = ?');
  $stmt->execute(array($id));
  return $stmt->fetch();
}

function getUserByUsername($db, $username) {
  $stmt = $db->prepare('SELECT * FROM users WHERE username = ?');
  $stmt->execute(array($username));
  return $stmt->fetch();
}

function getUserByEmail($db, $email) {
  $stmt = $db->prepare('SELECT * FROM users WHERE email = ?');
  $stmt->execute(array($email));
  return $stmt->fetch();
}

function createUser($db, $role, $name, $username, $email, $password_hash, $phone = null) {
  $stmt = $db->prepare('INSERT INTO users (role, name, username, email, password_hash, phone, active, created_at)
                        VALUES (?, ?, ?, ?, ?, ?, 1, datetime("now"))');
  return $stmt->execute(array($role, $name, $username, $email, $password_hash, $phone));
}


?>