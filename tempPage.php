<!DOCTYPE html>
<html>
    <head>
        <link rel="stylesheet" href="./css/reset.css">
        <link rel="stylesheet" href="./css/base.css">
        <link rel="stylesheet" href="./css/components.css">

        <script src="./js/components.js" defer></script>

        <?php
            require_once('./api/dbConnection.php');
            require_once('./api/trainer.php');
        ?>

    </head>
    <body>

        <?php

            $db = getDatabaseConnection();
            $lessons = getGroupLessons($db);
        ?>

        <c-class-section title="Hello World" description="Goodbye World" onclick="window.location.href='index.html';"></c-class-section>
    </body>
    
</html>