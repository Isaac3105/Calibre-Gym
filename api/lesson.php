<?php //not sure if this works xd

function getLessons($db) { //returns all lessons
  $stmt = $db->prepare('SELECT l.*
                        FROM lessons l
                        WHERE l.active = 1
                        ORDER BY l.title ASC');
  $stmt->execute();
  return $stmt;
}

function getGroupLessons($db) { //returns only group lessons
  $stmt = $db->prepare('SELECT l.*
                        FROM lessons l
                        WHERE l.kind = "group"
                        ORDER BY l.title ASC');
  $stmt->execute();
  return $stmt;
}

function getGroupLessonsInWeek($db, $date){ //returns all group lessons in the next 7 days
  $startDate = date('Y-m-d', strtotime($date));
  $endDate = date('Y-m-d', strtotime($date . ' +6 days'));

  $stmt = $db->prepare('SELECT l.*, lt.type AS type, lt.short AS short
                        FROM lessons l
                        JOIN lesson_types lt ON l.type_id = lt.id
                        WHERE starts_at >= ? AND starts_at <= ? AND kind = "group"
                        ORDER BY starts_at ASC');
  $stmt->execute(array($startDate . ' 00:00:00', $endDate . ' 23:59:59'));
  return $stmt;
}

function getTypesOfLessons($db){ //returns all types of lessons
  $stmt = $db->prepare('SELECT lt.*
                        FROM lesson_types lt
                        ORDER BY lt.type ASC');
  $stmt->execute();
  return $stmt;
}

function getGroupLessonsByTypeByKindInWeek($db, $type, $kind, $date) { //returns all lessons of one type and one kind in the next 7 days
  $startDate = date('Y-m-d', strtotime($date));
  $endDate = date('Y-m-d', strtotime($date . ' +6 days'));
  $stmt = $db->prepare('SELECT l.*, lt.type AS type, lt.short AS short
                        FROM lessons l
                        JOIN lesson_types lt ON l.type_id = lt.id
                        WHERE lt.type = ? AND l.kind = ? AND l.starts_at >= ? AND l.starts_at <= ?
                        ORDER BY l.title ASC');
  $stmt->execute(array($type, $kind, $startDate . ' 00:00:00', $endDate . ' 23:59:59'));
  return $stmt;
}

function getLessonByKind($db, $kind) { //returns lessons that are either private or group
  $stmt = $db->prepare('SELECT l.*
                        FROM lessons l
                        WHERE l.kind = ? 
                        ORDER BY l.title ASC');
  $stmt->execute(array($kind));
  return $stmt;
}

function getPrivateLessons($db) { //returns all private lessons
  $stmt = $db->prepare('SELECT l.*
                        FROM lessons l
                        WHERE l.kind = "private"
                        ORDER BY l.title ASC');
  $stmt->execute();
  return $stmt;
}

function getLessonById($db, $id) { //returns one lesson based on id
  $stmt = $db->prepare('SELECT l.*
                        FROM lessons l
                        WHERE l.id = ?');
  $stmt->execute(array($id));
  return $stmt->fetch();
}

function getGroupLessonByDate($db, $date){ //returns all group lessons that start on date
  $stmt = $db->prepare('SELECT title, starts_at, ends_at 
                        FROM lessons l
                        WHERE date(starts_at) = date(?) AND l.kind = "group"
                        ORDER BY starts_at ASC');
  $stmt->execute([$date]);
  return $stmt->fetchAll();
}

function createLesson($db, $title, $description, $kind, $trainer_id) {
  $stmt = $db->prepare('INSERT INTO lessons (title, description, kind, trainer_id)
                        VALUES (?, ?, ?, ?)');
  return $stmt->execute(array($title, $description, $kind, $trainer_id));
}

function updateLesson($db, $id, $title, $description, $kind, $trainer_id) {
  $stmt = $db->prepare('UPDATE lessons
                        SET title = ?, description = ?, kind = ?, trainer_id = ?
                        WHERE id = ?');
  return $stmt->execute(array($title, $description, $kind, $trainer_id, $id));
}

?>