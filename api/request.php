<?php 

function sendRequest($db, $requestType, $userId) {
  $stmt = $db->prepare('INSERT INTO requests (user_id, request_type)
                        VALUES (?, ?)');
  return $stmt->execute(array($userId, $requestType));
}


?>