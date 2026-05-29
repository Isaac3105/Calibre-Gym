<?php
    require_once(__DIR__ . '/api/dbConnection.php');
    require_once(__DIR__ . '/api/user.php');
    require_once(__DIR__ . '/includes/config.php');
    require_once(__DIR__ . '/api/lesson.php');
    require_once(__DIR__ . '/templates/common.tpl.php');
    
    session_start();

    $db = getDatabaseConnection();
    $user = null;
    $profilePicture = '';
    $userRole = '';
    if (isset($_SESSION['user_id'])) {
        $userId = (int)$_SESSION['user_id'];
        $user = getUserById($db, $userId);
        if (is_array($user)) {
            $profilePicture = !empty($user['photo_path'])
                ? USER_PHOTOS_WEB_DIR . ltrim((string)$user['photo_path'], '/')
                : './images/profilePlaceholder.png';
            $userRole = $user['role'] ?? '';
        }
    }
?>

<?php
drawHtmlHead('Classes - Calibre Gymnasium', ['css/pages/groupLessons.css']);
drawPageStart('', $profilePicture, $userRole);
?>

        <main id="grouplessons-main">
            <c-back-button onclick="window.history.back();"></c-back-button>
            <h1>Classes</h1>
            <p>Check out our available classes</p>
            

            <section id="class-sections">
                <c-class-section 
                    buttontext="View"
                    title="All" 
                    description="A collection of all types of classes we have available at the moment." 
                    img="<?=GROUP_LESSONS_PHOTOS_WEB_DIR . 'lesson1.png'?>"
                    onclick="window.location.href='groupCalendar.php'">
                </c-class-section>
                <?php
                    $lessonTypes = getTypesOfLessons($db);

                    foreach($lessonTypes as $lessonType){ 
                ?>
                        <c-class-section 
                            buttontext="View"
                            title="<?= htmlspecialchars($lessonType['type']) ?>" 
                            description="<?= htmlspecialchars($lessonType['description']) ?>" 
                            img="<?= GROUP_LESSONS_PHOTOS_WEB_DIR . $lessonType['image'] ?>"
                            onclick="window.location.href='groupCalendar.php?type=' + encodeURIComponent('<?= htmlspecialchars($lessonType['type'], ENT_QUOTES, 'UTF-8') ?>')">
                        </c-class-section>
                <?php 
                    }
                ?>
            </section>
        </main>

<?php drawPageEnd(); ?>