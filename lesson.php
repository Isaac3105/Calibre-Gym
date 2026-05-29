<?php
    require_once(__DIR__ . '/api/dbConnection.php');
    require_once(__DIR__ . '/api/user.php');
    require_once(__DIR__ . '/api/lesson.php');
    require_once(__DIR__ . '/api/trainer.php');
    require_once(__DIR__ . '/api/member.php');
    require_once(__DIR__ . '/includes/config.php');
    
    session_start();

    $db = getDatabaseConnection();

    $selectedId = $_GET['lesson'] ?? '0';
    $stmt = getLessonById($db, $selectedId);
    $lessons = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $lesson = !empty($lessons) ? $lessons[0] : null;

    $enrollmentStmt = getLessonEnrollmentsInLesson($db, $selectedId);
    $enrollments = $enrollmentStmt->fetchAll(PDO::FETCH_ASSOC);

    $user = null;
    $profilePicture = '';
    $userRole = '';
    $userId = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;

    if ($userId !== null) {
        $user = getUserById($db, $userId);
        if (is_array($user)) {
            $profilePicture = !empty($user['photo_path']) ? USER_PHOTOS_WEB_DIR . ltrim($user['photo_path'], '/') : './images/profilePlaceholder.png';
            $userRole = $user['role'] ?? '';
        }
    }
    $role = $userRole;

    $trainerData = null;
    $memberData = [];
    $planName = '';
    $allPlans = [];
    $isEnrolled = false;
    $members = getMembersByClass($db, $lesson['id']);

    if ($role === 'trainer') {
        $trainerData = getTrainerById($db, $userId);
    } elseif ($role === 'member') {
        $memberPlanDetails = getMemberPlanDetails($db, $userId);
        if ($memberPlanDetails) {
            $memberData = $memberPlanDetails;
            $planName = $memberPlanDetails['plan_name'] ?? '';
        }
        $allPlans = getAllPlans($db);

        if ($lesson && $lesson['status'] === 'scheduled') {
            $enrollmentMemberStmt = getLessonEnrollmentsByMemberByLesson($db, $userId, $lesson['id']);
            $enrollmentMember = $enrollmentMemberStmt->fetchAll(PDO::FETCH_ASSOC);
            $isEnrolled = (count($enrollmentMember) >= 1) ? 'Cancel' : 'Enroll';
        }
    }

    $date = date('Y-m-d');
    $lessonTypes = getTypesOfLessons($db);
    $trainerStmt = getTrainersWithLessonsInWeek($db, $date);
    $trainers = $trainerStmt->fetchAll(PDO::FETCH_ASSOC);

    $popupInfo = '';
    if (isset($_SESSION['editError'])) {
        $popupInfo = $_SESSION['editError'];
        unset($_SESSION['editError']);
    } else if (isset($_SESSION['editSuccess'])) {
        $popupInfo = $_SESSION['editSuccess'];
        unset($_SESSION['editSuccess']);
    }

    $cancelClassPopupInfo = '';
    if (isset($_SESSION['cancel_message'])){
        $cancelClassPopupInfo = $_SESSION['cancel_message'];
        unset($_SESSION['cancel_message']);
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
        <link rel="stylesheet" href="./css/pages/lesson.css">
        <link rel="stylesheet" href="./css/responsive.css">

        <script src="./js/components.js" defer></script>

        <title>Lesson</title>
        
        <script>
            document.addEventListener("DOMContentLoaded", () => {
                const popUp = document.getElementById("enroll-popup");
                const closeButton = document.getElementById("close-popup");

                const cancelClassPopUp = document.getElementById("cancel-class-popup");
                const closeCancelClassButton = document.getElementById("close-cancel-class-popup");

                const editClassPopUp = document.getElementById("edit-class-popup");
                const openEditClassPopUp = document.getElementById("open-edit-class-popup"); 
                const closeEditClassPopUp = document.getElementById("close-edit-class-popup");
                const infoPopup = document.getElementById("info-popup");
                const closeInfoButton = document.getElementById("close-info-popup");
            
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

                if (editClassPopUp && editClassPopUp.dataset.open === "true") {
                    editClassPopUp.showModal();
                }

                if (openEditClassPopUp) {
                    openEditClassPopUp.addEventListener('click', () => {
                        editClassPopUp.showModal();
                    });
                }

                if (closeEditClassPopUp) {
                    closeEditClassPopUp.addEventListener('click', () => {
                        editClassPopUp.close();
                    });
                }

                if (infoPopup && infoPopup.dataset.open === "true") {
                    infoPopup.showModal();
                }

                if (closeInfoButton && infoPopup) {
                    closeInfoButton.addEventListener('click', () => {
                        infoPopup.close();
                    });
                }

                infoPopup.addEventListener('click', (event) => {
                    if(event.target === infoPopup) {
                        infoPopup.close();
                    }
                });


            });
        </script>

    </head>
    <body>
        


        <c-header profilePhoto="<?=$profilePicture?>" userRole="<?=$userRole?>"></c-header>

        <main id="lesson-main">
            <c-back-button onclick="window.history.back();"></c-back-button>
            <div id="lesson-page">
                <section id="lesson-card">

                    <div class="lesson-header">
                        <h1><?= htmlspecialchars($lesson['title'], ENT_QUOTES, 'UTF-8') ?></h1>
                        <span class="lesson-badge"><?= htmlspecialchars($lesson['type'] ?? 'Private', ENT_QUOTES, 'UTF-8') ?></span>
                        <?php
                            if (($userRole === "trainer" && (int)$_SESSION['user_id'] === (int)$lesson['trainer_id']) || $userRole === "admin") { ?>
                                <div id="members-container">
                                <?php
                                    foreach ($members as $m) {
                                        $mPhoto = !empty($m['photo_path']) ? USER_PHOTOS_WEB_DIR . ltrim($m['photo_path'], '/') : './images/profilePlaceholder.png';
                                       
                                        echo "<a href='./profile.php?id={$m['id']}'><img width='40em' src='{$mPhoto}' alt='{$m['name']}'> </a>";

                                    }
                                ?>
                            </div>
                            <?php }
                        ?>
                        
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
                            <span class="meta-value"><?= $lesson['capacity'] - count($enrollments) ?> / <?= htmlspecialchars($lesson['capacity'] ?? 'Unlimited', ENT_QUOTES, 'UTF-8') ?></span>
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
                        ?>
                        <div class="action-row">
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
                        </div>
                        
                        <?php
                    }
                ?>
                <div class="action-row">
                    <?php
                        if ($role === 'admin' && !empty($lesson)) { ?>
                        <button id="open-edit-class-popup" class="button1">Edit</button>
                    <?php } ?>

                    <?php
                    if ($role === 'admin' || ($role === 'trainer' && (int)$_SESSION['user_id'] === (int)$lesson['trainer_id'])){ ?>

                        <form id="cancel-class-forms" action="./php/cancel_class_action.php" method="POST">
                            <input type="hidden" name="userId" value="<?= $_SESSION['user_id']?>">
                            <input type="hidden" name="lessonId" value="<?= $lesson['id'] ?>">
                            <button id="cancel-class-button" class="button1" type="submit">Cancel</button>
                        </form>
                
                    <?php } ?>
                </div>
                
                <dialog id="edit-class-popup">
                    <form id="edit-class-form" action="./php/edit_class_action.php" method="POST">
                        <h2>Edit Class</h2>
                        <input type="hidden" name="userId" value="<?= $_SESSION['user_id']?>">
                        <input type="hidden" name="lessonId" value="<?= $lesson['id'] ?>">
                        <input name="kind" type="hidden" value="group">

                        <?php [$lessonDate, $lessonTime] = explode(' ', $lesson['starts_at']); ?>

                        <div class="form-group">
                            <label for="date">Date</label>
                            <input name="date" type="date" min="<?php echo date('Y-m-d')?>" max="<?php echo date('Y-m-d', strtotime('+1 year')) ?>" value="<?= $lessonDate?>" required>
                        </div>

                        <div class="form-group">
                            <label for="time">Time</label>
                            <input name="time" type="time" step="3600" value="<?= $lessonTime?>">
                        </div>

                        <div class="form-group">
                            <label for="type_">Type</label>
                            <select name="type_">
                                <option value="Other">Select Type</option>
                                
                                <?php foreach($lessonTypes as $lessonType): ?>
                                    <option value="<?= htmlspecialchars($lessonType['id'], ENT_QUOTES, 'UTF-8') ?>"
                                        <?php 
                                        $isSelected = ($lesson['type'] === $lessonType['type']) ? 'selected' : '';
                                        echo $isSelected;
                                        ?>
                                    >
                                        <?= htmlspecialchars($lessonType['type'], ENT_QUOTES, 'UTF-8') ?>
                                        
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="trainer">Trainer</label>
                            <select name="trainer">
                                <option value="">Select a Trainer</option>
                                
                                <?php foreach ($trainers as $trainer): ?>
                                    <option value="<?= htmlspecialchars($trainer['id'], ENT_QUOTES, 'UTF-8') ?>"
                                        <?php 
                                        $isSelected = ($lesson['name'] === $trainer['name']) ? 'selected' : '';
                                        echo $isSelected;
                                        ?>
                                    >
                                        <?= htmlspecialchars($trainer['name'], ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="title">Title</label>
                            <input name="title" type="text" value="<?= $lesson['title']?>" required>
                        </div>

                        <div class="form-group">
                            <label for="description">Description</label>
                            <input name="description" type="text" value="<?= $lesson['description']?>">
                        </div>

                        <div class="form-group">
                            <label for="capacity">Capacity</label>
                            <input name="capacity" type="number" min="2" step="1" value="<?= $lesson['capacity']?>" required>
                        </div>

                        <div class="form-group">
                            <label for="location">Location</label>
                            <input name="location" type="text" value="<?= $lesson['location']?>" required>
                        </div>

                        <div class="dialog-actions">
                            <button type="button" id="close-edit-class-popup" class="button1">Cancel</button>
                            <button type="submit" class="button1">Edit</button>
                        </div>
                    </form>
                </dialog>

                <dialog id="info-popup" data-open="<?= !empty($popupInfo) ? 'true' : 'false' ?>">
                    <p><?= htmlspecialchars($popupInfo, ENT_QUOTES, 'UTF-8') ?></p>
                    <button id="close-info-popup" class="button1">Ok</button>
                </dialog>
        

        
                

                <dialog id="cancel-class-popup" data-open="<?= !empty($cancelClassPopupInfo) ? 'true' : 'false' ?>">
                    <p><?= htmlspecialchars($cancelClassPopupInfo, ENT_QUOTES, 'UTF-8') ?></p>
                    <button id="close-cancel-class-popup" class="button1">Ok</button>
                </dialog>

                

                
                
            </div>
        </main>

        <c-footer></c-footer>
        
    </body>
</html>