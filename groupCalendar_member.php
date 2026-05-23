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

        <?php
            require_once('./api/dbConnection.php');
            require_once('./api/lesson.php');
        ?>

    </head>
    <body>
        
        <?php
        $date = date('Y-m-d');
        $db = getDatabaseConnection();
        if (isset($_GET['type'])) {
            $selectedType = $_GET['type'];
            $stmt = getGroupLessonsByTypeByKindInWeek($db, $selectedType, 'group', $date);
        } else {
            $selectedType = 'All';
            $stmt = getGroupLessonsInWeek($db, $date);
        }
        
        
        $jsonData = json_encode($stmt->fetchAll());
        
        ?>

        <c-header></c-header>

        <main id="groupcalendar-main">
            <h1 id="page-title"><?= $selectedType ?></h1>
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