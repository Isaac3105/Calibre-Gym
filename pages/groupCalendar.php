<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap_pages.php';
$session = new Session();

    require_once(__DIR__ . '/../api/dbConnection.php');
    require_once(__DIR__ . '/../api/user.php');
    require_once(__DIR__ . '/../api/lesson.php');
    require_once(__DIR__ . '/../includes/config.php');
    require_once(__DIR__ . '/../templates/common.tpl.php');
    require_once(__DIR__ . '/../templates/groupCalendar.tpl.php');

        $db = getDatabaseConnection();

    $user = null;
    $profilePicture = '';
    $userRole = '';
    if (isset($_SESSION['user_id'])) {
        $userId = (int)$_SESSION['user_id'];
        $user = getUserById($db, $userId);
        if (is_array($user)) {
            $profilePicture = !empty($user['photo_path'])
                ? USER_PHOTOS_WEB_DIR . ltrim((string)$user['photo_path'], '/')
                : ltw_web_asset('images/profilePlaceholder.png');
            $userRole = $user['role'] ?? '';
        }
    }

    $navUserBadge = '';
    if (is_array($user)) {
        require_once __DIR__ . '/../includes/header_session.php';
        $navUserBadge = ltw_header_nav_badge($db, $user);
    }

    $lessonTypes = getTypesOfLessons($db)->fetchAll(PDO::FETCH_ASSOC);

    $dateString = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
    
    try {
        $currentDateTime = new DateTime($dateString);
    } catch (Exception $e) {
        $currentDateTime = new DateTime();
    }

    $date = $currentDateTime->format('Y-m-d');

    $prevWeekObj = clone $currentDateTime;
    $prevWeekObj->modify('-7 days');
    $prevWeekDateString = $prevWeekObj->format('Y-m-d');

    $nextWeekObj = clone $currentDateTime;
    $nextWeekObj->modify('+7 days');
    $nextWeekDateString = $nextWeekObj->format('Y-m-d');

    $selectedTrainerId = isset($_GET['trainer_id']) ? $_GET['trainer_id'] : '';
    $selectedType = isset($_GET['type']) ? $_GET['type'] : 'All';

    if ($selectedTrainerId !== '') {
        if ($selectedType !== 'All') {
            $stmt = getGroupLessonsByFilterAndTrainer($db, $selectedType, 'group', $date, $selectedTrainerId);
        } else {
            $stmt = getGroupLessonsByTrainerInWeek($db, $selectedTrainerId, $date);
        }
    } else {
        if ($selectedType !== 'All') {
            $stmt = getGroupLessonsByTypeByKindInWeek($db, $selectedType, 'group', $date);
        } else {
            $stmt = getGroupLessonsInWeek($db, $date);
        }
    }

    $trainerStmt = getTrainersWithLessonsInWeek($db, $date);
    $trainers = $trainerStmt->fetchAll(PDO::FETCH_ASSOC);

    $jsonData = json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));

    $popupInfo = '';
    if (isset($_SESSION['scheduleError'])) {
        $popupInfo = $_SESSION['scheduleError'];
        unset($_SESSION['scheduleError']);
    }
    if (isset($_SESSION['scheduleSuccess'])) {
        $popupInfo = $_SESSION['scheduleSuccess'];
        unset($_SESSION['scheduleSuccess']);
    }

    drawHtmlHead('Calendar', ['css/pages/groupCalendar.css'], 'en', function () use ($prevWeekDateString, $nextWeekDateString): void { ?>
        <script>
            document.addEventListener("DOMContentLoaded", () => {
                const popUp = document.getElementById("create-class-popup");
                const infoPopup = document.getElementById("info-popup");
                const openButton = document.getElementById('open-popup');
                const closeButton = document.getElementById("close-popup");
                const closeInfoButton = document.getElementById("close-info-popup");

                const leftArrow = document.getElementById('left-arrow');
                const rightArrow = document.getElementById('right-arrow');

                if (popUp && popUp.dataset.open === "true") {
                    popUp.showModal();
                }

                if (openButton) {
                    openButton.addEventListener('click', () => {
                        popUp.showModal();
                    });
                }

                if (closeButton) {
                    closeButton.addEventListener('click', () => {
                        popUp.close();
                    });
                }

                if (infoPopup && infoPopup.dataset.open === "true") {
                    infoPopup.showModal();
                }

                if (closeInfoButton && infoPopup) {
                    closeInfoButton.addEventListener('click', () => {
                        infoPopup.close();
                    });
                }

                if (popUp) {
                    popUp.addEventListener('click', (event) => {
                        if(event.target === popUp) {
                            popUp.close();
                        }
                    });
                }

                if (infoPopup) {
                    infoPopup.addEventListener('click', (event) => {
                        if(event.target === infoPopup) {
                            infoPopup.close();
                        }
                    });
                }

                function changeCalendarWeek(targetDate) {
                    const currentUrl = new URL(window.location.href);
                    currentUrl.searchParams.set('date', targetDate);
                    window.location.href = currentUrl.toString();
                }

                if (leftArrow) {
                    leftArrow.addEventListener('click', () => {
                        changeCalendarWeek("<?= htmlspecialchars($prevWeekDateString, ENT_QUOTES, 'UTF-8') ?>");
                    });
                }

                if (rightArrow) {
                    rightArrow.addEventListener('click', () => {
                        changeCalendarWeek("<?= htmlspecialchars($nextWeekDateString, ENT_QUOTES, 'UTF-8') ?>");
                    });
                }
            });
        </script>
    <?php });
    drawPageStart('', $profilePicture, $userRole, $navUserBadge);
?>

                <?php drawGroupCalendar(
            $selectedType,
            $date,
            (string)$selectedTrainerId,
            $trainers,
            $jsonData,
            $popupInfo,
            $userRole,
            $lessonTypes,
            $currentDateTime
        ); ?>



<?php drawPageEnd(); ?>