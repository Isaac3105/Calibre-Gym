<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <link rel="stylesheet" href="./css/reset.css">
        <link rel="stylesheet" href="./css/base.css">
        <link rel="stylesheet" href="./css/components.css">
        <link rel="stylesheet" href="./css/pages/groupCalendar.css">
        <link rel="stylesheet" href="./css/responsive.css">

        <script src="./js/components.js" defer></script>

        <title>Calendar</title>

        <?php
            require_once('./api/dbConnection.php');
            require_once('./api/lesson.php');
            require_once('./api/user.php');
        ?>

    </head>
    <body>
        
        <?php
            session_start();
    
            if (!isset($_SESSION["user_id"])) {
                header('Location: ./logIn.php');
                exit();
            }
            
            $db = getDatabaseConnection();
            $userId = (int)$_SESSION["user_id"];
            $user = getUserById($db, $userId);
            
            if (!is_array($user) || $user['role'] !== 'trainer') {
                header('Location: ./index.php');
                exit();
            }

            $date = date('Y-m-d');
            $stmt = getGroupLessonsByTrainerInWeek($db, $user['id'], $date);

            $jsonData = json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));

            $profilePicture = !empty($user['profile_photo']) ? USER_PHOTOS_WEB_DIR . ltrim($user['profile_photo'], '/') : './images/profilePlaceholder.png';
            $userRole = $user['role'];
        ?>

        <c-header profilePhoto="<?=$profilePicture?>" userRole="<?=$userRole?>"></c-header>

        <main id="groupcalendar-main">
            <c-back-button onclick="window.history.back();"></c-back-button>
            <section id="filters">
                <form method="GET" action="" class="filter-form">
                    <?php if (isset($_GET['type'])): ?>
                        <input type="hidden" name="type" value="<?= htmlspecialchars($_GET['type'], ENT_QUOTES, 'UTF-8') ?>">
                    <?php endif; ?>
                    
                    <?php if (isset($_GET['date'])): ?>
                        <input type="hidden" name="date" value="<?= htmlspecialchars($_GET['date'], ENT_QUOTES, 'UTF-8') ?>">
                    <?php endif; ?>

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