<?php

require_once __DIR__ . '/../utils/Session.php';
$session = new Session();
$session->validateCSRFTokenFromRequest();



require_once(__DIR__ . '/../api/dbConnection.php');
require_once(__DIR__ . '/../api/user.php');
require_once(__DIR__ . '/../api/lesson.php');

if (!isset($_SESSION["user_id"])) {
    header('Location: ../pages/logIn.php');
    exit();
}

$db = getDatabaseConnection();
$date = date('Y-m-d');
$user = getUserById($db, $_SESSION["user_id"]);


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $user['id'];
    $lesson_id = $_POST['lessonId'] ?? '0';

    
    $lessonsStmt = getLessonById($db, $lesson_id);
    
    if (is_array($lessonsStmt)) {
        $lesson = $lessonsStmt;
    } else {
        $lessons = $lessonsStmt ? $lessonsStmt->fetchAll(PDO::FETCH_ASSOC) : [];
        $lesson = !empty($lessons) ? $lessons[0] : null;
    }

    if (!$lesson) {
        $_SESSION['cancel_message'] = "Error: Target lesson could not be identified.";
        header('Location: ../pages/groupCalendar.php');
        exit();
    }

    $lessonStart = strtotime($lesson['starts_at']); 
    $curTime = time();

    if ($user['role'] === 'admin' || ($user['role'] === 'trainer' && (int)$_SESSION['user_id'] === (int)$lesson['trainer_id'])) {
        if ($lessonStart < $curTime) {
            $_SESSION['cancel_message'] = "Error: This class has already started.";
        } else if ($lesson['status'] !== 'scheduled') {
            if ($lesson['status'] === 'completed'){
                $_SESSION['cancel_message'] = "Error: This class has already been completed.";
            }
            if ($lesson['status'] === 'cancelled'){
                $_SESSION['cancel_message'] = "Error: This class has already been cancelled.";
            }
        
        } else {
            cancelLesson($db, $lesson_id);
            $_SESSION['cancel_message'] = "This class has been cancelled.";
        }
    }
    
}

header('Location: ../pages/lesson.php?lesson=' . urlencode($lesson_id));
exit();
?>