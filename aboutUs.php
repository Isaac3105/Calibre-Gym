<?php
    require_once(__DIR__ . '/api/dbConnection.php');
    require_once(__DIR__ . '/api/user.php');
    require_once(__DIR__ . '/includes/config.php');
    
    session_start();
    
    $user;
    $profilePicture = "";
    $userRole = "";
    if (isset($_SESSION["user_id"])) {
        $userId = $_SESSION["user_id"];
        $db = getDatabaseConnection();
        $user = getUserById($db, $userId);
        $profilePicture = !empty($user["photo_path"]) ? USER_PHOTOS_WEB_DIR . ltrim($user["photo_path"], '/') : "./images/profilePlaceholder.png";
        $userRole = $user["role"] ?? "";
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="./css/reset.css">
    <link rel="stylesheet" href="./css/base.css">
    <link rel="stylesheet" href="./css/components.css">
    <link rel="stylesheet" href="./css/pages/aboutUs.css">
    <link rel="stylesheet" href="./css/responsive.css">

    <script src="./js/components.js" defer></script>
    <title>About Us - Calibre Gymnasium</title>
</head>
<body>
    <c-header profilePhoto="<?=$profilePicture?>" userRole="<?=$userRole?>"></c-header>

    <main id="about-us-main">
        <section class="hero-section">
            <h1 class="page-title">Our Legacy</h1>
            <p class="page-subtitle">Discipline, Merit, and Power. The story of Calibre Gymnasium.</p>
        </section>

        <section class="about-timeline-container">
            <h2 class="section-title">The Journey</h2>
            <div class="about-timeline">
                
                <div class="about-timeline-item">
                    <div class="about-timeline-content">
                        <h3>2018 - The First Spark</h3>
                        <p>Founders Isaac Santos, Dalton Djoesman, and David Ferreira opened the very first Calibre gym in a modest warehouse on the outskirts of the city. Fueled by a shared vision of unparalleled training, they worked day and night.</p>
                    </div>
                </div>

                <div class="about-timeline-item">
                    <div class="about-timeline-content">
                        <h3>2019 - Working Hard</h3>
                        <p>With a growing community of dedicated members, the founders continued trying and pushing boundaries. They reinvested everything into better equipment and refining the training methodology that would define Calibre.</p>
                    </div>
                </div>

                <div class="about-timeline-item">
                    <div class="about-timeline-content">
                        <h3>2021 - The Next Step</h3>
                        <p>Their hard work culminated in the opening of the second, much larger gym in the downtown area. It was a massive leap, solidifying the brand's reputation for premium fitness.</p>
                    </div>
                </div>

                <div class="about-timeline-item">
                    <div class="about-timeline-content">
                        <h3>Today - A National Presence</h3>
                        <p>Now with over 500 locations nationwide, Calibre Gymnasium remains committed to its core philosophy. The same passion that built the first gym continues to drive our expansion and excellence.</p>
                    </div>
                </div>

            </div>
        </section>

        <section>
            <div class="founders-section">

                <h2 class="section-title">Meet the Founders</h2>
                <div class="founders-grid">
                    <div class="founder-card">
                        <div class="founder-info">
                            <h3>Isaac Santos</h3>
                            <p>Co-Founder & Visionary</p>
                        </div>
                    </div>
                    <div class="founder-card">
                        <div class="founder-info">
                            <h3>Dalton Djoesman</h3>
                            <p>Co-Founder & Head of Operations</p>
                        </div>
                    </div>
                    <div class="founder-card">
                        <div class="founder-info">
                            <h3>David Ferreira</h3>
                            <p>Co-Founder & Master Trainer</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <c-footer></c-footer>
</body>
</html>
