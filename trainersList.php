<?php
    require_once(__DIR__ . '/api/dbConnection.php');
    require_once(__DIR__ . '/api/user.php');
    require_once(__DIR__ . '/includes/config.php');
    require_once(__DIR__ . '/api/trainer.php');
    
    session_start();

    $user = null;
    $profilePicture = '';
    $userRole = '';
    if (isset($_SESSION['user_id'])) {
        $userId = (int)$_SESSION['user_id'];
        $db = getDatabaseConnection();
        $user = getUserById($db, $userId);
        if (is_array($user)) {
            $profilePicture = !empty($user['photo_path']) ? USER_PHOTOS_WEB_DIR . ltrim($user['photo_path'], '/') : './images/profilePlaceholder.png';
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
        <link rel="stylesheet" href="./css/pages/trainersList.css">
        <link rel="stylesheet" href="./css/responsive.css">

        <script src="./js/components.js" defer></script>
        
        <title>Calibre Gymnasium - Trainers</title>
    </head>
    <body>
        <c-header profilePhoto="<?=$profilePicture?>" userRole="<?=$userRole?>"></c-header>
        <main id="trainerlist-main">
            <h1 id="page-title">Trainers</h1>
            <p id="page-desc">Have a look at our experienced trainers</p>

            <section id="trainers-list">
                <?php
                    $db = getDatabaseConnection();
                    $trainers = getTrainers($db);?>

                <?php 

                    foreach( $trainers as $trainer) {
                        $photoPath = !empty($trainer['photo_path']) ? USER_PHOTOS_WEB_DIR . ltrim($trainer['photo_path'], '/') : './images/profilePlaceholder.png';
                        echo '
                        <a href="profile.php?id=' . $trainer['id'] . '" class="trainer-link">
                            <c-info-card class="trainer-card" 
                                title="' . $trainer['name'] . '" 
                                description="' . $trainer['bio'] . '" 
                                img="' . $photoPath . '"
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