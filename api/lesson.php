<?php //not sure if this works xd

function getLessons($db) {
  $stmt = $db->prepare('SELECT l.*, t.name AS trainer_name
                        FROM lessons l
                        JOIN trainers t ON l.trainer_id = t.id
                        WHERE l.active = 1
                        ORDER BY l.name ASC');
  $stmt->execute();
  return $stmt;
}

function getGroupLessons($db) {
  $stmt = $db->prepare('SELECT l.*, t.name AS trainer_name
                        FROM lessons l
                        JOIN trainers t ON l.trainer_id = t.id
                        WHERE l.active = 1 AND l.kind = "group"
                        ORDER BY l.name ASC');
  $stmt->execute();
  return $stmt;
}

function getGroupLessonsByType($db){
  $stmt = $db->prepare('SELECT l.*
                        FROM lessons l
                        GROUP BY l.type
                        ORDER BY l.name ASC');
  
}

function getLessonByKind($db, $kind) {
  $stmt = $db->prepare('SELECT l.*, t.name AS trainer_name
                        FROM lessons l
                        JOIN trainers t ON l.trainer_id = t.id
                        WHERE l.active = 1 AND l.kind = ? 
                        ORDER BY l.name ASC');
  $stmt->execute(array($kind));
  return $stmt;
}

function getPrivateLessons($db) {
  $stmt = $db->prepare('SELECT l.*, t.name AS trainer_name
                        FROM lessons l
                        JOIN trainers t ON l.trainer_id = t.id
                        WHERE l.active = 1 AND l.kind = "private"
                        ORDER BY l.name ASC');
  $stmt->execute();
  return $stmt;
}

function getLessonById($db, $id) {
  $stmt = $db->prepare('SELECT l.*, t.name AS trainer_name
                        FROM lessons l
                        JOIN trainers t ON l.trainer_id = t.id
                        WHERE l.id = ? AND l.active = 1');
  $stmt->execute(array($id));
  return $stmt->fetch();
}

function createLesson($db, $name, $description, $kind, $trainer_id) {
  $stmt = $db->prepare('INSERT INTO lessons (name, description, kind, trainer_id)
                        VALUES (?, ?, ?, ?)');
  return $stmt->execute(array($name, $description, $kind, $trainer_id));
}

function updateLesson($db, $id, $name, $description, $kind, $trainer_id) {
  $stmt = $db->prepare('UPDATE lessons
                        SET name = ?, description = ?, kind = ?, trainer_id = ?
                        WHERE id = ?');
  return $stmt->execute(array($name, $description, $kind, $trainer_id, $id));
}

?>