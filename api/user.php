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

function requireAdminJson(PDO $db): void {
  if (session_status() === PHP_SESSION_NONE) {
    session_start();
  }
  if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['error' => 'Forbidden: sign in required']);
    exit;
  }
  $user = getUserById($db, (int)$_SESSION['user_id']);
  if (!is_array($user) || ($user['role'] ?? '') !== 'admin') {
    http_response_code(403);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['error' => 'Forbidden: admin access required']);
    exit;
  }
}

function requireSessionUserJson(PDO $db): array {
  if (session_status() === PHP_SESSION_NONE) {
    session_start();
  }
  if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['error' => 'Forbidden: sign in required']);
    exit;
  }
  $user = getUserById($db, (int)$_SESSION['user_id']);
  if (!is_array($user)) {
    http_response_code(403);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['error' => 'Forbidden: sign in required']);
    exit;
  }
  return $user;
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

function getUserPlanById($db, $user_id){
  $stmt = $db->prepare('SELECT p.*
                        FROM plans p
                        JOIN members m ON p.id = m.plan_id
                        WHERE m.user_id = ?');
  $stmt->execute(array($user_id));
  return $stmt->fetch(PDO::FETCH_ASSOC);
}

function createUser($db, $role, $name, $username, $email, $password_hash, $phone = null) {
  $stmt = $db->prepare('INSERT INTO users (role, name, username, email, password_hash, phone, active, created_at)
                        VALUES (?, ?, ?, ?, ?, ?, 1, datetime("now"))');
  return $stmt->execute(array($role, $name, $username, $email, $password_hash, $phone));
}


function updateUser($db, $id, $name, $username, $email, $phone) {
  $stmt = $db->prepare('UPDATE users
                        SET name = ?, username = ?, email = ?, phone = ?, updated_at = datetime("now")
                        WHERE id = ?');
  return $stmt->execute(array($name, $username, $email, $phone, $id));
}

function updateUserPhoto($db, $id, $photo_path) {
  $stmt = $db->prepare('UPDATE users
                        SET photo_path = ?, updated_at = datetime("now")
                        WHERE id = ?');
  return $stmt->execute(array($photo_path, $id));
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

function deactivateUser($db, $id) {
  $stmt = $db->prepare('UPDATE users
                        SET active = 0, updated_at = datetime("now")
                        WHERE id = ?');
  return $stmt->execute(array($id));
}

function activateUser($db, $id) {
  $stmt = $db->prepare('UPDATE users
                        SET active = 1, updated_at = datetime("now")
                        WHERE id = ?');
  return $stmt->execute(array($id));
}

function elevateUserToAdmin($db, $id) {
  $stmt = $db->prepare('UPDATE users
                        SET role = "admin", updated_at = datetime("now")
                        WHERE id = ?');
  return $stmt->execute(array($id));
}

function authenticateUser($db, $username, $password) {
  $stmt = $db->prepare('SELECT * FROM users WHERE (username = ? )');
  $stmt->execute(array($username));
  $user = $stmt->fetch();
  if ($user && $password === $user['password_hash']) {
    if ($user["active"]) {
      return $user;
    } else {
      return 2;
    }
    
  }
  return 1;
}
?>