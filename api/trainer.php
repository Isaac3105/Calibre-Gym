<?php
function getTrainers($db) {
  $stmt = $db->prepare('SELECT u.*, t.bio, t.specializations, t.certifications
                        FROM users u
                        LEFT JOIN trainers t ON u.id = t.user_id
                        WHERE u.role = ? AND u.active = 1
                        ORDER BY u.name ASC');
  $stmt->execute(array('trainer'));
  return $stmt;
}

?>