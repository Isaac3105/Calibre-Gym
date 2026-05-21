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

/** Relative path to the equipment list page for nav (admin vs everyone else). */
function equipmentListHrefForUser($user): string {
  if (is_array($user) && ($user['role'] ?? '') === 'admin') {
    return 'equipmentList_admin.php';
  }
  return 'equipmentList_pov.php';
}

/**
 * For JSON API scripts: require an authenticated admin (verified against the DB).
 * Sends 403 JSON and exits otherwise. Starts the session if needed.
 */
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
  $stmt = $db->prepare('SELECT * FROM users WHERE (username = ? ) AND active = 1');
  $stmt->execute(array($username));
  $user = $stmt->fetch();
  
  if ($user && $password === $user['password_hash']) {
    return $user;
  }
  return null;
}
?>