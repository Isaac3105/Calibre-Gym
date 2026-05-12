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


function getTrainerById($db, $id) {
  $stmt = $db->prepare('SELECT u.*, t.bio, t.specializations, t.certifications
                        FROM users u
                        LEFT JOIN trainers t ON u.id = t.user_id
                        WHERE u.id = ? AND u.role = ?');
  $stmt->execute(array($id, 'trainer'));
  return $stmt->fetch();
}

function createTrainer($db, $user_id, $bio, $specializations, $certifications) {
  $stmt = $db->prepare('INSERT INTO trainers (user_id, bio, specializations, certifications)
                        VALUES (?, ?, ?, ?)');
  return $stmt->execute(array($user_id, $bio, $specializations, $certifications));
}

function updateTrainer($db, $user_id, $bio, $specializations, $certifications) {
  $stmt = $db->prepare('UPDATE trainers
                        SET bio = ?, specializations = ?, certifications = ?
                        WHERE user_id = ?');
  return $stmt->execute(array($bio, $specializations, $certifications, $user_id));
}

?>