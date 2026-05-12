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


function updateUser($db, $id, $name, $email, $phone) {
  $stmt = $db->prepare('UPDATE users
                        SET name = ?, email = ?, phone = ?, updated_at = datetime("now")
                        WHERE id = ?');
  return $stmt->execute(array($name, $email, $phone, $id));
}

function updateUserPassword($db, $id, $password_hash) {
  $stmt = $db->prepare('UPDATE users
                        SET password_hash = ?, updated_at = datetime("now")
                        WHERE id = ?');
  return $stmt->execute(array($password_hash, $id));
}

function deleteUser($db, $id) {
  $stmt = $db->prepare('UPDATE users
                        SET active = 0, updated_at = datetime("now")
                        WHERE id = ?');
  return $stmt->execute(array($id));
}

function authenticateUser($db, $username, $password) {
  $stmt = $db->prepare('SELECT * FROM users WHERE (username = ? OR email = ?) AND active = 1');
  $stmt->execute(array($username, $username));
  $user = $stmt->fetch();
  
  if ($user) {
    // For development: support plain text passwords (starting with 'dev_hash_')
    // For production: use password_verify($password, $user['password_hash'])
    if (strpos($user['password_hash'], 'dev_hash_') === 0) {
      if ($password === $user['password_hash']) {
        return $user;
      }
    } else {
      if (password_verify($password, $user['password_hash'])) {
        return $user;
      }
    }
  }
  return null;
}
?>