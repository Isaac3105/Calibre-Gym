<?php

function getMembers($db) {
  $stmt = $db->prepare('SELECT u.*, m.plan_id
                        FROM users u
                        LEFT JOIN members m ON u.id = m.user_id
                        WHERE u.role = ? AND u.active = 1
                        ORDER BY u.name ASC');
  $stmt->execute(array('member'));
  return $stmt;
}

function getMemberById($db, $id) {
  $stmt = $db->prepare('SELECT u.*, m.plan_id
                        FROM users u
                        LEFT JOIN members m ON u.id = m.user_id
                        WHERE u.id = ? AND u.role = ?');
  $stmt->execute(array($id, 'member'));
  return $stmt->fetch();
}

function createMember($db, $user_id, $plan_id) {
  $stmt = $db->prepare('INSERT INTO members (user_id, plan_id)
                        VALUES (?, ?)');
  return $stmt->execute(array($user_id, $plan_id));
}

function updateMemberPlan($db, $user_id, $plan_id) {
  $stmt = $db->prepare('UPDATE members
                        SET plan_id = ? 
                        WHERE user_id = ?');
  return $stmt->execute(array($plan_id, $user_id));
}
?>