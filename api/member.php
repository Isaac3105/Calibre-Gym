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

function getMembersByClass($db, $class_id){
  $stmt = $db->prepare('SELECT u.*
                        FROM users u
                        JOIN class_enrollments c ON u.id = c.member_id
                        WHERE c.lesson_id = ? AND u.role = ? AND c.cancelled_at IS NULL
                        ORDER BY u.name ASC');
  $stmt->execute(array($class_id, 'member'));
  return $stmt->fetchAll();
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

function getMemberPlanDetails($db, $user_id) {
  $stmt = $db->prepare('SELECT m.plan_id, p.name as plan_name 
                        FROM members m 
                        JOIN plans p ON m.plan_id = p.id 
                        WHERE m.user_id = ?');
  $stmt->execute([$user_id]);
  return $stmt->fetch();
}

function getAllPlans($db) {
  $stmt = $db->prepare('SELECT id, name, monthly_fee_cents FROM plans');
  $stmt->execute();
  return $stmt->fetchAll();
}

function getPlanByName($db, $name) {
  $stmt = $db->prepare('SELECT id, name, monthly_fee_cents FROM plans WHERE name = ?');
  $stmt->execute([$name]);
  return $stmt->fetch();
}
