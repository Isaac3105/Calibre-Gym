<?php
    declare(strict_types=1);

    require_once(__DIR__ . '/api/dbConnection.php');
    require_once(__DIR__ . '/api/user.php');
    
    session_start();
    
    $user;    
    $profilePicture = "";
    $db = getDatabaseConnection();
    $users = getUsers($db);
    if (isset($_SESSION["user_id"])) {
        $userId = $_SESSION["user_id"];
        $user = getUserById($db, $userId);
        $profilePicture = $user["photo_path"] ?? "./images/profilePlaceholder.png";
        
        if ($user['role'] !== 'admin') {
            header('Location: ./index.php');
            exit();
        }
    } else {
        header('Location: ./logIn.php');
        exit();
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
        <link rel="stylesheet" href="./css/pages/userOverview.css">
        <link rel="stylesheet" href="./css/responsive.css">

        <script src="./js/components.js" defer></script>
        
        <title>Calibre Gymnasium - Users</title>
    </head>
    <body>
        <c-header profilePhoto="<?=$profilePicture?>" userRole="<?=$userRole?>"></c-header>
        <main id="users-list-main">
            <h1>Users</h1>

            <p id="page-desc">Check and update the status of our users</p>

            <section id="users-list">
                <?php 

                    foreach($users as $us) {
                        echo '
                        <a href="profile.php?id=' . $us['id'] . '" class="user-link">
                            <c-info-card class="user-card" 
                                title="' . $us['name'] . '" 
                                image="' . $us['photo_path'] . '"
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