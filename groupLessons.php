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

        <?php
            require_once('./api/dbConnection.php');
            require_once('./api/lesson.php');
        ?>

    </head>
    <body>

        <c-header></c-header>

        <main id="grouplessons-main">
            <c-back-button onclick="window.history.back();"></c-back-button>
            <h1 id="page-title">Classes</h1>
            <p id="page-desc">Check out our available classes</p>
            

            <section id="class-sections">
                <c-class-section 
                    buttontext="View"
                    title="All" 
                    description="A collection of all types of classes we have available at the moment." 
                    img="./images/group_lessons/lesson1.png"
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
                            img="./images/group_lessons/lesson1.png"
                            onclick="window.location.href='groupCalendar_member.php?type=' + encodeURIComponent('<?= htmlspecialchars($lessonType['type'], ENT_QUOTES, 'UTF-8') ?>')">
                        </c-class-section>
                <?php 
                    } 
                ?>
            </section>
        </main>

    <c-footer></c-footer>

        
    </body>
    
</html>