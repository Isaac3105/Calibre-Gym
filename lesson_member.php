<?php
    require_once(__DIR__ . '/api/dbConnection.php');
    require_once(__DIR__ . '/api/user.php');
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

    $role = $user['role'] ?? '';
    $trainerData = null;
    $memberData = [];
    $planName = '';
    $allPlans = [];

    if ($role === 'trainer') {
        $stmt = $db->prepare('SELECT bio, specializations, certifications FROM trainers WHERE user_id = ?');
        $stmt->execute([$userId]);
        $trainerData = $stmt->fetch();
    } elseif ($role === 'member') {
        $stmt = $db->prepare('SELECT m.plan_id, p.name as plan_name FROM members m JOIN plans p ON m.plan_id = p.id WHERE m.user_id = ?');
        $stmt->execute([$userId]);
        $memberData = $stmt->fetch() ?: [];
        $planName = $memberData['plan_name'] ?? '';

        $plansStmt = $db->prepare('SELECT id, name FROM plans');
        $plansStmt->execute();
        $allPlans = $plansStmt->fetchAll();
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
        <link rel="stylesheet" href="./css/pages/lesson_member.css">
        <link rel="stylesheet" href="./css/responsive.css">

        <script src="./js/components.js" defer></script>

        <title>Lesson</title>
        
        <script>
            document.addEventListener("DOMContentLoaded", () => {
                const popUp = document.getElementById("enroll-popup");
                const closeButton = document.getElementById("close-popup");

                const cancelClassPopUp = document.getElementById("cancel-class-popup");
                const closeCancelClassButton = document.getElementById("close-cancel-class-popup");
            
                if (popUp && popUp.dataset.open === "true") {
                    popUp.showModal();
                }

                if (popUp && closeButton) {
                    closeButton.addEventListener('click', () => {
                        popUp.close();
                    });
                }

                if (popUp) {
                    popUp.addEventListener('click', (event) => {
                        if(event.target === popUp) {
                            popUp.close();
                        }
                    });
                }

                if (cancelClassPopUp && cancelClassPopUp.dataset.open === "true") {
                    cancelClassPopUp.showModal();
                }

                if (cancelClassPopUp && closeCancelClassButton) {
                    closeCancelClassButton.addEventListener('click', () => {
                        cancelClassPopUp.close();
                    });
                }

                if (cancelClassPopUp) {
                    cancelClassPopUp.addEventListener('click', (event) => {
                        if(event.target === cancelClassPopUp) {
                            cancelClassPopUp.close();
                        }
                    });
                }
            });
        </script>

    </head>
    <body>
        
        <?php
        $db = getDatabaseConnection();
        if (isset($_GET['lesson'])) {
            $selectedId = $_GET['lesson'];
            $stmt = getLessonById($db, $selectedId);
        } else {
            $selectedId = '0'; //possibly send to error page
            $stmt = getLessonById($db, $selectedId);
        }
        
        $lessons = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $enrollmentStmt = getLessonEnrollmentsInLesson($db, $selectedId);
        $enrollments = $enrollmentStmt->fetchAll(PDO::FETCH_ASSOC);

        $popupInfo = '';
        if (isset($_SESSION['enroll_message'])) {
            $popupInfo = $_SESSION['enroll_message'];
            unset($_SESSION['enroll_message']);
        }

        $cancelClassPopupInfo = '';
        if (isset($_SESSION['cancel_message'])){
            $cancelClassPopupInfo = $_SESSION['cancel_message'];
            unset($_SESSION['cancel_message']);
        }
        ?>

        <c-header profilePhoto="<?=$profilePicture?>" userRole="<?=$userRole?>"></c-header>

        <main id="lesson-main">
            <c-back-button onclick="window.history.back();"></c-back-button>
            <div id="lesson-page">
                <section id="lesson-card">
                    <?php
                        if (!empty($lessons)){
                            $lesson = $lessons[0];
                        }
                    ?>
                    <div class="lesson-header">
                        <h1><?= htmlspecialchars($lesson['title'], ENT_QUOTES, 'UTF-8') ?></h1>
                        <span class="lesson-badge"><?= htmlspecialchars($lesson['type'] ?? 'Private', ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    
                    <div class="lesson-meta-grid">
                        <article class="meta-item">
                            <span class="meta-label">Format</span>
                            <span class="meta-value"><?= htmlspecialchars($lesson['kind'] ?? 'N/A', ENT_QUOTES, 'UTF-8') ?></span>
                        </article>
                        <article class="meta-item">
                            <span class="meta-label">Trainer</span>
                            <span class="meta-value"><?= htmlspecialchars($lesson['name'] ?? 'Unassigned', ENT_QUOTES, 'UTF-8') ?></span>
                        </article>
                        <article class="meta-item">
                            <span class="meta-label">Available Slots</span>
                            <span class="meta-value"><?= $lesson['capacity'] - count($enrollments) ?> - <?= htmlspecialchars($lesson['capacity'] ?? 'Unlimited', ENT_QUOTES, 'UTF-8') ?></span>
                        </article>
                        <article class="meta-item">
                            <span class="meta-label">Time</span>
                            <?php
                                $startParts = explode(' ', $lesson['starts_at']);
                                $endParts = explode(' ', $lesson['ends_at']);
                            ?>
                            <span class="meta-value"><?= htmlspecialchars($startParts[1] ?? 'N/A', ENT_QUOTES, 'UTF-8') ?> - <?= htmlspecialchars($endParts[1] ?? 'N/A', ENT_QUOTES, 'UTF-8') ?></span>
                        </article>
                        <article class="meta-item">
                            <span class="meta-label">Day</span>
                            <span class="meta-value"><?= htmlspecialchars($startParts[0] ?? 'Undefined', ENT_QUOTES, 'UTF-8') ?></span>
                        </article>
                        <article class="meta-item">
                            <span class="meta-label">Location</span>
                            <span class="meta-value"><?= htmlspecialchars($lesson['location'] ?? 'Undefined', ENT_QUOTES, 'UTF-8') ?></span>
                        </article>
                        <article class="meta-item">
                            <span class="meta-label">Status</span>
                            <span class="meta-value"><?= htmlspecialchars($lesson['status'] ?? 'Undefined', ENT_QUOTES, 'UTF-8') ?></span>
                        </article>
                        
                    </div>
                    <article class="meta-item description">
                        <span class="meta-label">Description</span>
                        <span class="meta-value"><?= htmlspecialchars($lesson['description'] ?? 'Undefined', ENT_QUOTES, 'UTF-8') ?></span>
                    </article>
                </section>
                
                <?php
                    if ($role == 'member' && $lesson['status'] === 'scheduled') {
                        $enrollmentStmt = getLessonEnrollmentsByMemberByLesson($db, $_SESSION['user_id'], $lesson['id']);
                        $enrollment = $enrollmentStmt->fetchAll(PDO::FETCH_ASSOC);
                        $isEnrolled = (count($enrollment) >= 1) ? 'Cancel' : 'Enroll';
                        
                        ?>
                        <form id="enroll-forms" action="./php/enroll_action.php" method="POST">
                            <input type="hidden" name="userId" value="<?= $_SESSION['user_id']?>">
                            <input type="hidden" name="lessonId" value="<?= $lesson['id'] ?>">
                            <input type="hidden" name="isEnrolled" value="<?= $isEnrolled ?>">
                            <button id="enroll-button" class="button1" type="submit"><?=$isEnrolled?></button>
                        </form>

                        <dialog id="enroll-popup" data-open="<?= !empty($popupInfo) ? 'true' : 'false' ?>">
                            <p><?= htmlspecialchars($popupInfo, ENT_QUOTES, 'UTF-8') ?></p>
                            <button id="close-popup" class="button1">Ok</button>
                        </dialog>

                        
                        <?php
                    }
                ?>

                <?php
                    if ($role === 'admin' || ($role === 'trainer' && (int)$_SESSION['user_id'] === (int)$lesson['trainer_id'])){ ?>

                        <form id="cancel-class-forms" action="./php/cancel_class_action.php" method="POST">
                            <input type="hidden" name="userId" value="<?= $_SESSION['user_id']?>">
                            <input type="hidden" name="lessonId" value="<?= $lesson['id'] ?>">
                            <button id="cancel-class-button" class="button1" type="submit">Cancel</button>
                        </form>

                        <dialog id="cancel-class-popup" data-open="<?= !empty($cancelClassPopupInfo) ? 'true' : 'false' ?>">
                            <p><?= htmlspecialchars($cancelClassPopupInfo, ENT_QUOTES, 'UTF-8') ?></p>
                            <button id="close-cancel-class-popup" class="button1">Ok</button>
                        </dialog>

                    <?php }
                ?>
                
            </div>
        </main>

        <c-footer></c-footer>
        
    </body>
</html>