<?php 

function sendRequest($db, $requestType, $userId) {
  $stmt = $db->prepare('INSERT INTO requests (user_id, request_type)
                        VALUES (?, ?)');
  return $stmt->execute(array($userId, $requestType));
}

function getPendingRequests($db) {
  $stmt = $db->prepare('SELECT r.id, r.user_id, r.request_type, r.requested_at,
                              u.name, u.username, u.email, u.role
                        FROM requests r
                        JOIN users u ON r.user_id = u.id
                        WHERE u.active = 0 AND r.status = "pending"
                        ORDER BY r.requested_at ASC');
  $stmt->execute();
  return $stmt->fetchAll();
}

function approveRequest($db, $requestId, $userId) {
  $stmt = $db->prepare('UPDATE users SET active = 1, updated_at = datetime("now") WHERE id = ?');
  $stmt->execute(array($userId));
  
  $stmt = $db->prepare('DELETE FROM requests WHERE id = ?');
  return $stmt->execute(array($requestId));
}

function rejectRequest($db, $requestId, $userId) {
  $stmt = $db->prepare('DELETE FROM users WHERE id = ?');
  $stmt->execute(array($userId));
  
  $stmt = $db->prepare('DELETE FROM requests WHERE id = ?');
  return $stmt->execute(array($requestId));
}

?>
