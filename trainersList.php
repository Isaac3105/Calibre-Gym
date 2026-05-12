<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <link rel="stylesheet" href="./css/reset.css">
        <link rel="stylesheet" href="./css/base.css">
        <link rel="stylesheet" href="./css/components.css">
        <link rel="stylesheet" href="./css/pages/trainersList.css">
        <link rel="stylesheet" href="./css/responsive.css">

        <script src="./js/components.js" defer></script>

        <?php
            require_once('./api/dbConnection.php');
            require_once('./api/trainer.php');
        ?>
        
        
        <title>Calibre Gymnasium - Trainers</title>
    </head>
    <body>
        <c-header></c-header>
        <main id="trainerlist-main">
            <h1 id="page-title">Trainers</h1>
            <p id="page-desc">Have a look at our experienced trainers</p>

            <section id="trainers-list">
                <?php
                    $db = getDatabaseConnection();
                    $trainers = getTrainers($db);?>

                <?php 

                    foreach( $trainers as $trainer) {
                        echo '
                        <a href="profile.html?id=' . $trainer['id'] . '" class="trainer-link">
                            <c-info-card class="trainer-card" 
                                title="' . $trainer['name'] . '" 
                                description="' . $trainer['bio'] . '" 
                                image="' . $trainer['photo_path'] . '"
                                status="none">
                            </c-info-card>
                        </a>
                        ';
                    }

                ?>
            </section>
        </main>
        <c-footer></c-footer>
    </body>
</html>