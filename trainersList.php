<?php
    require_once(__DIR__ . '/api/dbConnection.php');
    require_once(__DIR__ . '/api/user.php');
    require_once(__DIR__ . '/includes/config.php');
    require_once(__DIR__ . '/api/trainer.php');
    require_once(__DIR__ . '/templates/common.tpl.php');
    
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

    $db = getDatabaseConnection();
    $trainers = getTrainers($db);

    drawHtmlHead('Calibre Gymnasium - Trainers', ['css/pages/trainersList.css']);
    drawPageStart('', $profilePicture, $userRole);
?>

        <main id="trainerlist-main">
            <h1 id="page-title">Trainers</h1>
            <p id="page-desc">Have a look at our experienced trainers</p>

            <section id="trainers-list">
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

<?php drawPageEnd(); ?>