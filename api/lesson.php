<?php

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

function getTypeOfLessonsByType($db, $type){ //returns one type of lessons
  $stmt = $db->prepare('SELECT lt.*
                        FROM lesson_types lt
                        WHERE lt.type = ?
                        ORDER BY lt.type ASC');
  $stmt->execute(array($type));
  return $stmt;
}

function getTypeOfLessonsById($db, $type_id){ //returns one type of lessons
  $stmt = $db->prepare('SELECT lt.*
                        FROM lesson_types lt
                        WHERE lt.id = ?
                        ORDER BY lt.type ASC');
  $stmt->execute(array($type_id));
  return $stmt->fetch(PDO::FETCH_ASSOC);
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
                        WHERE l.starts_at = ? AND l.kind = "group"
                        ORDER BY l.starts_at ASC');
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

function getLessonEnrollmentsByMember($db, $user_id){
  $stmt = $db->prepare('SELECT ce.*, u.name, l.title
                        FROM class_enrollments ce
                        JOIN users u ON ce.member_id = u.id
                        JOIN lessons l ON ce.lesson_id = l.id
                        WHERE u.id = ? AND ce.cancelled_at IS NULL AND l.starts_at > DATETIME("now")
                        ORDER BY u.name ASC');
                        
  $stmt->execute(array($user_id));
  
  return $stmt;
}

function getLessonEnrollmentsByMemberByLesson($db, $user_id, $lesson_id){
  $stmt = $db->prepare('SELECT ce.*, u.name, l.title
                        FROM class_enrollments ce
                        JOIN users u ON ce.member_id = u.id
                        JOIN lessons l ON ce.lesson_id = l.id
                        WHERE u.id = ? AND l.id = ? AND ce.cancelled_at IS NULL AND l.starts_at > DATETIME("now")
                        ORDER BY u.name ASC');
                        
  $stmt->execute(array($user_id, $lesson_id));
  
  return $stmt;
}

function createLesson($db, $kind, $title, $description, $type_id, $trainer_id, $starts_at, $ends_at, $capacity, $location) {
    
    if ($kind === 'private') {
        $capacity = null; 
    } else {
        $capacity = (empty($capacity) || $capacity < 1) ? null : (int)$capacity;
    }

    $description = empty($description) ? null : $description;
    $location = empty($location) ? null : $location;

    $stmt = $db->prepare('
        INSERT INTO lessons (kind, title, description, type_id, trainer_id, starts_at, ends_at, capacity, location, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, "scheduled")
    ');

    return $stmt->execute([
        $kind,
        $title,
        $description,
        $type_id,
        $trainer_id,
        $starts_at,
        $ends_at,
        $capacity,
        $location
    ]);
}

function updateLesson($db, $kind, $title, $description, $type_id, $trainer_id, $starts_at, $ends_at, $capacity, $location, $status, $id) {
    
    if ($kind === 'private') {
        $capacity = null; 
    } else {
        $capacity = (empty($capacity) || $capacity < 1) ? null : (int)$capacity;
    }

    $description = empty($description) ? null : $description;
    $location = empty($location) ? null : $location;

    $stmt = $db->prepare('
        UPDATE lessons 
        SET 
            kind = ?, 
            title = ?, 
            description = ?, 
            type_id = ?, 
            trainer_id = ?, 
            starts_at = ?, 
            ends_at = ?, 
            capacity = ?, 
            location = ?,
            status = ?
        WHERE id = ?
    ');

    return $stmt->execute([
        $kind,
        $title,
        $description,
        $type_id,
        $trainer_id,
        $starts_at,
        $ends_at,
        $capacity,
        $location,
        $status,
        $id
    ]);
}

function cancelLesson($db, $id) {
    try {
        $db->beginTransaction();

        try {
            $stmtLesson = $db->prepare('UPDATE lessons SET status = "cancelled" WHERE id = ?');
            $stmtLesson->execute([$id]);
        } catch (PDOException $e) {
            $stmtLesson = $db->prepare('UPDATE lessons SET status = "cancelled" WHERE lesson_id = ?');
            $stmtLesson->execute([$id]);
        }

        $stmtEnrollments = $db->prepare('
            UPDATE class_enrollments 
            SET cancelled_at = DATETIME("now") 
            WHERE lesson_id = ? AND cancelled_at IS NULL
        ');
        $stmtEnrollments->execute([$id]);

        return $db->commit();

    } catch (PDOException $e) {
        $db->rollBack();
        return false;
    }
}

function createEnrollment($db, $user_id, $lesson_id) {
  $checkStmt = $db->prepare('SELECT id
                             FROM lessons
                             WHERE id = ? AND starts_at > DATETIME("now")');
  $checkStmt->execute([$lesson_id]);
  
  if (!$checkStmt->fetch()) {
    return false; 
  }
  
  $stmt = $db->prepare('SELECT cancelled_at
                        FROM class_enrollments 
                        WHERE member_id = ? AND lesson_id = ?');
  $stmt->execute([$user_id, $lesson_id]);
  $existing = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($existing) {
    if ($existing['cancelled_at'] !== null) {
      $updateStmt = $db->prepare("UPDATE class_enrollments 
                                  SET cancelled_at = NULL, enrolled_at = DATETIME('now') 
                                  WHERE member_id = ? AND lesson_id = ?");
      return $updateStmt->execute([$user_id, $lesson_id]);
    }
    return true; 
  }

  $insertStmt = $db->prepare("INSERT INTO class_enrollments (lesson_id, member_id, enrolled_at) 
                              VALUES (?, ?, DATETIME('now'))");
  return $insertStmt->execute([$lesson_id, $user_id]);
}

function cancelEnrollment($db, $user_id, $lesson_id) {
  $stmt = $db->prepare("UPDATE class_enrollments 
                        SET cancelled_at = DATETIME('now') 
                        WHERE member_id = ? 
                        AND lesson_id = ? 
                        AND cancelled_at IS NULL
                        AND lesson_id IN (SELECT id
                                          FROM lessons
                                          WHERE starts_at > DATETIME('now'))");
                          
  return $stmt->execute(array($user_id, $lesson_id));
}

function deleteEnrollment($db, $user_id, $lesson_id) {
  $stmt = $db->prepare('DELETE FROM class_enrollments
                        WHERE member_id = ? AND lesson_id = ?');
  $stmt->execute(array($user_id, $lesson_id));
}

function completePastScheduledLessons($db) {
  $stmt = $db->prepare('
    UPDATE lessons
    SET status = "completed"
    WHERE status = "scheduled"
      AND datetime(ends_at) < datetime("now")
  ');
  $stmt->execute();
  return $stmt->rowCount();
}

?>