<!DOCTYPE html>
<html>
    <head>
        <link rel="stylesheet" href="./css/reset.css">
        <link rel="stylesheet" href="./css/base.css">
        <link rel="stylesheet" href="./css/components.css">

        <script src="./js/components.js" defer></script>

        <?php
            require_once('./api/dbConnection.php');
            require_once('./api/lesson.php');
        ?>

    </head>
    <body>
        <?php
        $date = date('Y-m-d'); 
        $db = getDatabaseConnection();
        $stmt = getLessonsInWeek($db, $date);
        $jsonData = json_encode($stmt->fetchAll());
        ?>

        <c-day-timeline 
            starthour="8" 
            endhour="22" 
            startdate="<?= htmlspecialchars($date, ENT_QUOTES, 'UTF-8') ?>"
            lessonsdata="<?= htmlspecialchars($jsonData, ENT_QUOTES, 'UTF-8') ?>">
        </c-day-timeline>
    </body>
</html>