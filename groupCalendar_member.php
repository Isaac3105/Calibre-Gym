<?php
    require_once(__DIR__ . '/api/dbConnection.php');
    require_once(__DIR__ . '/api/user.php');
    require_once(__DIR__ . '/api/lesson.php');
    
    session_start();

    $db = getDatabaseConnection();

    $user = null;
    $profilePicture = '';
    $userRole = '';
    if (isset($_SESSION['user_id'])) {
        $userId = (int)$_SESSION['user_id'];
        $user = getUserById($db, $userId);
        if (is_array($user)) {
            $profilePicture = $user['photo_path'] ?? './images/profilePlaceholder.png';
            $userRole = $user['role'] ?? '';
        }
    }

    $lessonTypes = getTypesOfLessons($db);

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
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <link rel="stylesheet" href="./css/reset.css">
        <link rel="stylesheet" href="./css/base.css">
        <link rel="stylesheet" href="./css/components.css">
        <link rel="stylesheet" href="./css/pages/groupCalendar_member.css">
        <link rel="stylesheet" href="./css/responsive.css">

        <script src="./js/components.js" defer></script>

        <title>Calendar</title>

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
                        changeCalendarWeek("<?= $prevWeekDateString ?>");
                    });
                }

                if (rightArrow) {
                    rightArrow.addEventListener('click', () => {
                        changeCalendarWeek("<?= $nextWeekDateString ?>");
                    });
                }
            });
        </script>

    </head>
    <body>
        
        <?php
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
        ?>

        <c-header profilePhoto="<?=$profilePicture?>" userRole="<?=$userRole?>"></c-header>

        <main id="groupcalendar-main">
            <c-back-button onclick="window.history.back();"></c-back-button>
            <h1 id="page-title"><?= htmlspecialchars($selectedType, ENT_QUOTES, 'UTF-8') ?></h1>
            <section id="filters">
                <form class="filter-form">
                    <?php if (isset($_GET['type'])): ?>
                        <input type="hidden" name="type" value="<?= htmlspecialchars($_GET['type'], ENT_QUOTES, 'UTF-8') ?>">
                    <?php endif; ?>
                    
                    <input type="hidden" name="date" value="<?= htmlspecialchars($date, ENT_QUOTES, 'UTF-8') ?>">

                    <div id="trainer-filter" class="filter">
                        <label for="trainer-select" class="filter-label">Filter by Trainer:</label>
                        <select name="trainer_id" id="trainer-select" onchange="this.form.submit()">
                            <option value="">All Active Trainers</option>
                            
                            <?php foreach ($trainers as $trainer): ?>
                                <?php $isSelected = ($trainer['id'] == $selectedTrainerId) ? 'selected' : ''; ?>
                                <option value="<?= htmlspecialchars($trainer['id'], ENT_QUOTES, 'UTF-8') ?>" <?= $isSelected ?>>
                                    <?= htmlspecialchars($trainer['name'], ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                </form>
            </section>
            
            <section id="calendar">
                <c-day-timeline 
                    starthour="8" 
                    endhour="20" 
                    startdate="<?= htmlspecialchars($date, ENT_QUOTES, 'UTF-8') ?>"
                    lessonsdata="<?= htmlspecialchars($jsonData, ENT_QUOTES, 'UTF-8') ?>">
                </c-day-timeline>

                <c-week-calendar
                    starthour="8" 
                    endhour="20" 
                    startdate="<?= htmlspecialchars($date, ENT_QUOTES, 'UTF-8') ?>"
                    lessonsdata="<?= htmlspecialchars($jsonData, ENT_QUOTES, 'UTF-8') ?>">
                </c-week-calendar>

                <div id="calendar-arrows">
                    <button id="left-arrow" class="button2"> < </button>
                    <span id="date-displayer"><?php
                    $endWeekDateTime = clone $currentDateTime;
                    $endWeekDateTime->modify('+6 days');
                    $endWeek = $endWeekDateTime->format('Y-m-d');
                    echo $date . ' - ' . $endWeek;
                    ?></span>
                    <button id="right-arrow" class="button2"> > </button>
                </div>

            </section>

            <?php
                if ($userRole === 'admin'){
            ?>  
                    <button id="open-popup" class="button1">Schedule Class</button>

                    <dialog id="create-class-popup">
                        <form id="create-class-form" action="./php/schedule_class_action.php" method="POST">
                            <h2>Schedule new Class</h2>
                            <input name="page_type" type="hidden" value="<?= $selectedType ?>">
                            <input name="kind" type="hidden" value="group">

                            <div class="form-group">
                                <label for="date">Date</label>
                                <input name="date" type="date" min="<?php echo date('Y-m-d')?>" max="<?php echo date('Y-m-d', strtotime('+1 year')) ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="time">Time</label>
                                <input name="time" type="time" step="3600">
                            </div>

                            <div class="form-group">
                                <label for="type_">Type</label>
                                <select name="type_">
                                    <option value="Other">Select Type</option>
                                    
                                    <?php foreach($lessonTypes as $lessonType): ?>
                                        <option value="<?= htmlspecialchars($lessonType['id'], ENT_QUOTES, 'UTF-8') ?>">
                                            <?= htmlspecialchars($lessonType['type'], ENT_QUOTES, 'UTF-8') ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="trainer">Trainer</label>
                                <select name="trainer">
                                    <option value="">Select a Trainer</option>
                                    
                                    <?php foreach ($trainers as $trainer): ?>
                                        <option value="<?= htmlspecialchars($trainer['id'], ENT_QUOTES, 'UTF-8') ?>">
                                            <?= htmlspecialchars($trainer['name'], ENT_QUOTES, 'UTF-8') ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="title">Title</label>
                                <input name="title" type="text" required>
                            </div>

                            <div class="form-group">
                                <label for="description">Description</label>
                                <input name="description" type="text">
                            </div>

                            <div class="form-group">
                                <label for="capacity">Capacity</label>
                                <input name="capacity" type="number" min="2" step="1" required>
                            </div>

                            <div class="form-group">
                                <label for="location">Location</label>
                                <input name="location" type="text" required>
                            </div>

                            <div class="dialog-actions">
                                <button type="button" id="close-popup" class="button1">Cancel</button>
                                <button type="submit" class="button1">Schedule</button>
                            </div>
                        </form>
                    </dialog>

                    <dialog id="info-popup" data-open="<?= !empty($popupInfo) ? 'true' : 'false' ?>">
                        <p><?= htmlspecialchars($popupInfo, ENT_QUOTES, 'UTF-8') ?></p>
                        <button id="close-info-popup" class="button1">Ok</button>
                    </dialog>
            <?php
                }
            ?>
        </main>

        <c-footer></c-footer>
    </body>
</html>