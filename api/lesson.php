<?php //not sure if this works xd

function getLessons($db) { //returns all lessons
  $stmt = $db->prepare('SELECT l.*
                        FROM lessons l
                        ORDER BY l.title ASC');
  $stmt->execute();
  return $stmt;
}

function getLessonById($db, $id) {
  $stmt = $db->prepare('SELECT l.*, lt.type AS type, u.name AS name
                        FROM lessons l
                        JOIN lesson_types lt ON l.type_id = lt.id
                        JOIN users u ON l.trainer_id = u.id
                        WHERE l.id = ?
                        ORDER BY l.id ASC');
  $stmt->execute(array($id));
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

function getGroupLessonsByTrainerInWeek($db, $trainer_id, $date){
  $startDate = date('Y-m-d', strtotime($date));
  $endDate = date('Y-m-d', strtotime($date . ' +6 days'));

  $stmt = $db->prepare('SELECT l.*, lt.type AS type, lt.short AS short, u.name AS name
                        FROM lessons l
                        JOIN lesson_types lt ON l.type_id = lt.id
                        JOIN users u ON l.trainer_id = u.id
                        WHERE u.id = ? AND l.starts_at >= ? AND l.starts_at <= ? AND kind = "group"
                        ORDER BY l.starts_at ASC');
  $stmt->execute(array($trainer_id, $startDate . ' 00:00:00', $endDate . ' 23:59:59'));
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

function getGroupLessonByDate($db, $date){ //returns all group lessons that start on date
  $stmt = $db->prepare('SELECT l.* 
                        FROM lessons l
                        WHERE date(starts_at) = date(?) AND l.kind = "group"
                        ORDER BY starts_at ASC');
  $stmt->execute([$date]);
  return $stmt;
}

function getGroupLessonsByFilterAndTrainer($db, $type, $kind, $date, $trainer_id) {
  $startDate = date('Y-m-d', strtotime($date));
  $endDate = date('Y-m-d', strtotime($date . ' +6 days'));
  
  $stmt = $db->prepare('SELECT l.*, lt.type AS type, lt.short AS short, u.name AS trainer_name
                        FROM lessons l
                        JOIN lesson_types lt ON l.type_id = lt.id
                        JOIN users u ON l.trainer_id = u.id
                        WHERE lt.type = ? 
                          AND l.kind = ? 
                          AND u.id = ?
                          AND l.starts_at >= ? 
                          AND l.starts_at <= ?
                        ORDER BY l.title ASC');
                        
  $stmt->execute(array(
    $type, 
    $kind, 
    $trainer_id, 
    $startDate . ' 00:00:00', 
    $endDate . ' 23:59:59'
  ));
  
  return $stmt;
}

function getTrainersWithLessonsInWeek($db, $date) {
  $startDate = date('Y-m-d', strtotime($date));
  $endDate = date('Y-m-d', strtotime($date . ' +6 days'));
  
  $stmt = $db->prepare('SELECT DISTINCT u.id, u.name
                        FROM users u
                        JOIN lessons l ON u.id = l.trainer_id
                        WHERE l.starts_at >= ? AND l.starts_at <= ?
                        ORDER BY u.name ASC');
                        
  $stmt->execute(array(
    $startDate . ' 00:00:00', 
    $endDate . ' 23:59:59'
  ));
  
  return $stmt;
}

function getLessonEnrollmentsInLesson($db, $lesson_id){
  
  $stmt = $db->prepare('SELECT ce.*, u.name, l.title
                        FROM class_enrollments ce
                        JOIN users u ON ce.member_id = u.id
                        JOIN lessons l ON ce.lesson_id = l.id
                        WHERE l.id = ? AND ce.cancelled_at IS NULL
                        ORDER BY u.name ASC');
                        
  $stmt->execute(array($lesson_id));
  
  return $stmt;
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