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
  $stmt = $db->prepare('SELECT l.*
                        FROM lessons l
                        WHERE l.kind = "group"
                        ORDER BY l.name ASC');
  $stmt->execute();
  return $stmt;
}

function getLessonsInWeek($db, $date){
  $startDate = date('Y-m-d', strtotime($date));
  $endDate = date('Y-m-d', strtotime($date . ' +6 days'));

  $stmt = $db->prepare('SELECT title, starts_at, ends_at 
                        FROM lessons 
                        WHERE starts_at >= ? AND starts_at <= ? AND kind = "group"
                        ORDER BY starts_at ASC');
  $stmt->execute(array($startDate . ' 00:00:00', $endDate . ' 23:59:59'));
  return $stmt;
}

function getTypesOfLessons($db){
  $stmt = $db->prepare('SELECT lt.*
                        FROM lesson_types lt
                        ORDER BY lt.type ASC');
  $stmt->execute();
  return $stmt;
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

function getGroupLessonByDate($db, $date){
  $stmt = $db->prepare('SELECT title, starts_at, ends_at 
                        FROM lessons l
                        WHERE date(starts_at) = date(?) AND l.kind = "group"
                        ORDER BY starts_at ASC');
  $stmt->execute([$date]);
  return $stmt->fetchAll();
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