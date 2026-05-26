<?php
    require_once(__DIR__ . '/api/dbConnection.php');
    require_once(__DIR__ . '/api/user.php');
    require_once(__DIR__ . '/api/lesson.php');
    
    session_start();

    $user = null;
    $profilePicture = '';
    $userRole = '';
    if (isset($_SESSION['user_id'])) {
        $userId = (int)$_SESSION['user_id'];
        $db = getDatabaseConnection();
        $user = getUserById($db, $userId);
        if (is_array($user)) {
            $profilePicture = $user['photo_path'] ?? './images/profilePlaceholder.png';
            $userRole = $user['role'] ?? '';
        }
    }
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

    </head>
    <body>
        
        <?php
            $date = date('Y-m-d');
            $db = getDatabaseConnection();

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
        ?>

        <c-header profilePhoto="<?=$profilePicture?>" userRole="<?=$userRole?>"></c-header>

        <main id="groupcalendar-main">
            <c-back-button onclick="window.history.back();"></c-back-button>
            <h1 id="page-title"><?= htmlspecialchars($selectedType, ENT_QUOTES, 'UTF-8') ?></h1>
            <section id="filters">
                <form method="GET" action="" class="filter-form">
                    <?php if (isset($_GET['type'])): ?>
                        <input type="hidden" name="type" value="<?= htmlspecialchars($_GET['type'], ENT_QUOTES, 'UTF-8') ?>">
                    <?php endif; ?>
                    
                    <?php if (isset($_GET['date'])): ?>
                        <input type="hidden" name="date" value="<?= htmlspecialchars($_GET['date'], ENT_QUOTES, 'UTF-8') ?>">
                    <?php endif; ?>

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
            </section>
        </main>

        <c-footer></c-footer>
        
    </body>
</html>