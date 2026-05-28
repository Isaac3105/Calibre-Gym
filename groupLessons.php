<?php
    require_once(__DIR__ . '/api/dbConnection.php');
    require_once(__DIR__ . '/api/user.php');
    require_once(__DIR__ . '/includes/config.php');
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
        <link rel="stylesheet" href="./css/pages/groupLessons.css">
        <link rel="stylesheet" href="./css/responsive.css">

        <script src="./js/components.js" defer></script>

        <title>group-lessons</title>

    </head>
    <body>

        <c-header profilePhoto="<?=$profilePicture?>" userRole="<?=$userRole?>"></c-header>

        <main id="grouplessons-main">
            <c-back-button onclick="window.history.back();"></c-back-button>
            <h1 id="page-title">Classes</h1>
            <p id="page-desc">Check out our available classes</p>
            

            <section id="class-sections">
                <c-class-section 
                    buttontext="View"
                    title="All" 
                    description="A collection of all types of classes we have available at the moment." 
                    img="<?=GROUP_LESSONS_PHOTOS_WEB_DIR . 'lesson1.png'?>"
                    onclick="window.location.href='groupCalendar_member.php'">
                </c-class-section>
                <?php
                    $db = getDatabaseConnection();
                    $lessonTypes = getTypesOfLessons($db);

                    foreach($lessonTypes as $lessonType){ 
                ?>
                        <c-class-section 
                            buttontext="View"
                            title="<?= htmlspecialchars($lessonType['type']) ?>" 
                            description="<?= htmlspecialchars($lessonType['description']) ?>" 
<<<<<<< HEAD
                            img="./images/group_lessons/lesson1.png"
                            onclick="window.location.href='groupCalendar.php?type=' + encodeURIComponent('<?= htmlspecialchars($lessonType['type'], ENT_QUOTES, 'UTF-8') ?>')">
=======
                            img="<?= GROUP_LESSONS_PHOTOS_WEB_DIR . $lessonType['image'] ?>"
                            onclick="window.location.href='groupCalendar_member.php?type=' + encodeURIComponent('<?= htmlspecialchars($lessonType['type'], ENT_QUOTES, 'UTF-8') ?>')">
>>>>>>> 8ecf140a590f9df2bc888141c65f015560277753
                        </c-class-section>
                <?php 
                    } 
                ?>
            </section>
        </main>

    <c-footer></c-footer>

        
    </body>
    
</html>