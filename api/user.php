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

function validateCSRFTokenJson(): void {
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = null;
    if (isset($_SERVER['HTTP_X_CSRF_TOKEN'])) {
      $token = $_SERVER['HTTP_X_CSRF_TOKEN'];
    } else {
      if (function_exists('apache_request_headers')) {
        $headers = apache_request_headers();
        if (isset($headers['X-CSRF-Token'])) {
          $token = $headers['X-CSRF-Token'];
        }
      }
      if ($token === null) {
        $raw = @file_get_contents('php://input');
        $data = json_decode(is_string($raw) && $raw !== '' ? $raw : '{}', true);
        if (is_array($data) && isset($data['csrf_token'])) {
          $token = $data['csrf_token'];
        }
      }
    }

    if (!isset($_SESSION['csrf_token']) || $token === null || !hash_equals($_SESSION['csrf_token'], $token)) {
      http_response_code(403);
      header('Content-Type: application/json; charset=utf-8');
      echo json_encode(['error' => 'Forbidden: Invalid or missing CSRF token']);
      exit;
    }
  }
}

function requireAdminJson(PDO $db): void {
  if (session_status() === PHP_SESSION_NONE) {
    session_start();
  }
  validateCSRFTokenJson();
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
  validateCSRFTokenJson();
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

/** Hash a plain-text password for storage (bcrypt via PASSWORD_DEFAULT). */
function hashUserPassword(string $plain): string {
  return password_hash($plain, PASSWORD_DEFAULT);
}

/**
 * Validates credentials. Returns user row on success, 1 on auth failure, 2 if account inactive.
 * Migrates legacy plain-text password_hash values to bcrypt on successful login.
 */
function authenticateUser($db, $username, $password) {
  $stmt = $db->prepare('SELECT * FROM users WHERE (username = ? )');
  $stmt->execute(array($username));
  $user = $stmt->fetch(PDO::FETCH_ASSOC);
  if (!is_array($user)) {
    return 1;
  }

  $stored = (string)($user['password_hash'] ?? '');
  $valid = false;

  if ($stored !== '' && password_verify($password, $stored)) {
    $valid = true;
    if (password_needs_rehash($stored, PASSWORD_DEFAULT)) {
      updateUserPassword($db, (int)$user['id'], hashUserPassword($password));
    }
  } else {
    $info = password_get_info($stored);
    if (($info['algo'] ?? 0) === 0 && $stored !== '' && hash_equals($stored, $password)) {
      $valid = true;
      updateUserPassword($db, (int)$user['id'], hashUserPassword($password));
    }
  }

  if (!$valid) {
    return 1;
  }
  if (empty($user['active'])) {
    return 2;
  }
  return $user;
}
?>