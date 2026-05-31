<?php

require_once __DIR__ . '/../utils/Session.php';
$session = new Session();
$session->validateCSRFTokenFromRequest();



require_once(__DIR__ . '/../api/dbConnection.php');
require_once(__DIR__ . '/../api/user.php');
require_once(__DIR__ . '/../api/lesson.php');
require_once(__DIR__ . '/../api/trainer.php');

if (!isset($_SESSION["user_id"])) {
    header('Location: ../pages/logIn.php');
    exit();
}



$db = getDatabaseConnection();
$date = date('Y-m-d');
$time = time();
$user = getUserById($db, $_SESSION["user_id"]);


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $user['id'];    

    $page_type    = filter_var($_POST['page_type'] ?? 'All', FILTER_UNSAFE_RAW, FILTER_FLAG_STRIP_LOW);
    $l_kind       = filter_var($_POST['kind'], FILTER_UNSAFE_RAW, FILTER_FLAG_STRIP_LOW);
    $l_date       = filter_var($_POST['date'], FILTER_UNSAFE_RAW, FILTER_FLAG_STRIP_LOW);
    $l_time       = filter_var($_POST['time'], FILTER_UNSAFE_RAW, FILTER_FLAG_STRIP_LOW);
    
    $l_type       = filter_var($_POST['type_'], FILTER_SANITIZE_NUMBER_INT);
    $l_trainer_id = filter_var($_POST['trainer'] ?? 0, FILTER_SANITIZE_NUMBER_INT);
    $l_capacity   = filter_var($_POST['capacity'], FILTER_SANITIZE_NUMBER_INT);
    $l_id         = filter_var($_POST['lessonId'], FILTER_SANITIZE_NUMBER_INT);

    $l_title    = trim(filter_var($_POST['title'], FILTER_UNSAFE_RAW, FILTER_FLAG_STRIP_LOW));
    $l_desc     = trim(filter_var($_POST['description'], FILTER_UNSAFE_RAW, FILTER_FLAG_STRIP_LOW));
    $l_location = trim(filter_var($_POST['location'], FILTER_UNSAFE_RAW, FILTER_FLAG_STRIP_LOW));
    
    $willReturn = false;

    if ($user['role'] === 'admin'){

        $lesson = getLessonById($db, $l_id)->fetch();
        if (!is_array($lesson) || empty($lesson)) {
            $_SESSION['editError'] = "Error: Lesson not found.";
            $willReturn = true;
        }

        if (empty($l_date) || empty($l_time)) {
            $_SESSION['editError'] = "Error: Please provide both a date and a time slot.";
            $willReturn = true;
            $dateTime = false;
        } else {
            $dateTimeString = $l_date . ' ' . $l_time;
            $dateTime = strtotime($dateTimeString);

            if ($dateTime === false) {
                $_SESSION['editError'] = "Error: Invalid date or time format provided.";
                $willReturn = true;
            }
        }

        if ($dateTime && $dateTime < $time) {
            $_SESSION['editError'] = "Error: Cannot schedule classes in the past.";
            $willReturn = true;
        }

        if ($dateTime && $dateTime > strtotime('+1 year')) {
            $_SESSION['editError'] = "Error: Cannot schedule classes this far into the future.";
            $willReturn = true;
        } 

        if ($dateTime && substr($l_time, -3) !== ':00') {
            $_SESSION['editError'] = "Error: Classes can only be scheduled on the hour (e.g., 14:00).";
            $willReturn = true;
        }

        if ($dateTime && ($l_time < '08:00' || $l_time > '19:00')) {
            $_SESSION['editError'] = "Error: Classes can only be scheduled during business hours (8h-19h).";
            $willReturn = true;
        }

        if ($l_kind !== 'group' && $l_kind !== 'private'){
            $_SESSION['editError'] = "Error: Invalid class format.";
            $willReturn = true;
        }

        $classType = getTypeOfLessonsById($db, $l_type);
        if (empty($classType)) {
            $_SESSION['editError'] = "Error: Invalid class type.";
            $willReturn = true;
        }

        $trainer = getTrainerById($db, $l_trainer_id);
        if (!is_array($trainer) || empty($trainer)) {
            $_SESSION['editError'] = "Error: Trainer not found.";
            $willReturn = true;
        }

        if (strlen(trim($l_title)) <= 0){
            $_SESSION['editError'] = "Error: Please input a title.";
            $willReturn = true;
        }

        if (strlen(trim($l_title)) >= 50){
            $_SESSION['editError'] = "Error: Title length limit exceeded (50 characters).";
            $willReturn = true;
        }

        if (strlen(trim($l_desc)) >= 1000){
            $_SESSION['editError'] = "Error: Description length limit exceeded (1000 characters).";
            $willReturn = true;
        }

        if ($l_capacity < 2 && $l_kind === 'group'){
            $_SESSION['editError'] = "Error: Capacity too low for a group class (min: 2).";
            $willReturn = true;
        }

        if ($l_capacity > 100 && $l_kind === 'group'){
            $_SESSION['editError'] = "Error: Capacity too high for a group class (max: 100).";
            $willReturn = true;
        }

        if ($l_capacity !== '' && $l_kind === 'private'){
            $_SESSION['editError'] = "Error: Private classes need to have null capacity.";
            $willReturn = true;
        }

        if (strlen(trim($l_location)) <= 0){
            $_SESSION['editError'] = "Error: Please input a location.";
            $willReturn = true;
        }

        if (strlen(trim($l_location)) >= 100){
            $_SESSION['editError'] = "Error: Location name length limit exceeded (100 characters).";
            $willReturn = true;
        }

        if ($willReturn) {

            if ($page_type === 'All'){
                header('Location: ../pages/lesson.php?lesson=' . urlencode($l_id));
            } else {
                header('Location: ../pages/lesson.php?lesson=' . urlencode($l_id));
            }
            exit();
        }

        if ($l_kind === 'private'){
            $l_capacity = null;
        } else {
            $l_capacity = (int)$l_capacity;
        }
        
        $startsAt = date('Y-m-d H:i:s', $dateTime);
        $endsAt   = date('Y-m-d H:i:s', strtotime($startsAt . ' +1 hour'));

        $simultaneousLessonsStmt = getGroupLessonByDate($db, $startsAt);
        $simultaneousLessons = $simultaneousLessonsStmt->fetchAll(PDO::FETCH_ASSOC);
        if (!empty($simultaneousLessons)) {
            foreach ($simultaneousLessons as $simultaneousLesson):
                if ((int)$simultaneousLesson['id'] !== (int)$l_id){
                    $_SESSION['editError'] = "Error: There is already a class happening at the selected time.";
                if ($page_type === 'All'){
                    header('Location: ../pages/lesson.php?lesson=' . urlencode($l_id));
                } else {
                    header('Location: ../pages/lesson.php?lesson=' . urlencode($l_id));
                }
                exit();
                    }
            endforeach;
        }
        
        $success = updateLesson($db, $l_kind, $l_title, $l_desc, $l_type, $l_trainer_id, $startsAt, $endsAt, $l_capacity, $l_location, 'scheduled', $l_id);
        
        if ($success) {
            $_SESSION['editSuccess'] = "Lesson edited successfully!";
        } else {
            $_SESSION['editError'] = "Database insertion failed. Review backend schema constraints.";
        }

    }
    
}

if ($page_type === 'All'){
    header('Location: ../pages/lesson.php?lesson=' . urlencode($l_id));
} else {
    header('Location: ../pages/lesson.php?lesson=' . urlencode($l_id));
}
exit();
?>