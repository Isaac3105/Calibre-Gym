<?php
session_start();

require_once(__DIR__ . '/../api/dbConnection.php');
require_once(__DIR__ . '/../api/user.php');
require_once(__DIR__ . '/../api/lesson.php');

if (!isset($_SESSION["user_id"])) {
    header('Location: ../logIn.php');
    exit();
}

$db = getDatabaseConnection();
$date = date('Y-m-d');
$user = getUserById($db, $_SESSION["user_id"]);


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $user['id'];
    $lesson_id = $_POST['lessonId'] ?? '0';
    $isEnroled = $_POST['isEnrolled'] ?? '';

    $lessonsStmt = getLessonById($db, $lesson_id);
    $lessons = $lessonsStmt->fetchAll(PDO::FETCH_ASSOC);
    if (!empty($lessons)) {$lesson = $lessons[0];}

    $lessonStart = strtotime($lesson['starts_at']); 
    $curTime = time();

    if ($user['role'] === 'member'){
        if ($lessonStart < $curTime) {
            $_SESSION['enroll_message'] = "Error: This class has already started.";
        } else if ($lesson['status'] !== 'scheduled') {
            if ($lesson['status'] === 'completed'){
                $_SESSION['enroll_message'] = "Error: This class has already been completed.";
            }
            if ($lesson['status'] === 'cancelled'){
                $_SESSION['enroll_message'] = "Error: This class has been cancelled.";
            }
        
        } else if ($isEnroled === 'Enroll'){
            
            $enrollmentStmt = getLessonEnrollmentsInLesson($db, $lesson_id);
            $enrollments = $enrollmentStmt->fetchAll(PDO::FETCH_ASSOC);

            $enrollmentUserStmt = getLessonEnrollmentsByMember($db, $user_id);
            $enrollmentsUser = $enrollmentUserStmt->fetchAll(PDO::FETCH_ASSOC);

            $plan = getUserPlanById($db, $user_id);
            if ($lesson['capacity'] <= count($enrollments)){
                $_SESSION['enroll_message'] = "Error: No available slots left for this class.";
            } else if ($plan['max_classes_per_week'] <= count($enrollmentsUser)) {
                $_SESSION['enroll_message'] = "Error: You have exceeded maximum enrollments for your plan.";
            } else {
                createEnrollment($db, $user_id, $lesson_id);
                $_SESSION['enroll_message'] = "You have successfully enrolled in this class!";
            }
            
        } else {
            cancelEnrollment($db, $user_id, $lesson_id);
            $_SESSION['enroll_message'] = "You are no longer enrolled in this class.";
        }
        
    }
    
}

header('Location: ../lesson_member.php?lesson=' . urlencode($lesson_id));
exit();
?>