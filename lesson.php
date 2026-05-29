<?php
    require_once(__DIR__ . '/api/dbConnection.php');
    require_once(__DIR__ . '/api/user.php');
    require_once(__DIR__ . '/api/lesson.php');
    require_once(__DIR__ . '/api/review.php');
    require_once(__DIR__ . '/api/trainer.php');
    require_once(__DIR__ . '/api/member.php');
    require_once(__DIR__ . '/includes/config.php');

    function lessonRenderStars(int $rating): string
    {
        $html = '<span class="lesson-stars-display" aria-label="' . $rating . ' out of 5 stars">';
        for ($i = 1; $i <= 5; $i++) {
            $filled = $i <= $rating ? ' is-filled' : '';
            $html .= '<span class="lesson-star' . $filled . '" aria-hidden="true">★</span>';
        }
        $html .= '</span>';
        return $html;
    }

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
    $members = [];
    if ($lesson !== null) {
        $members = getMembersByClass($db, (int)$lesson['id']);
    }

    if ($role === 'trainer' && $userId !== null) {
        $trainerData = getTrainerById($db, $userId);
    } elseif ($role === 'member' && $userId !== null) {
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

    $lessonReviews = [];
    $memberReview = null;
    $canSubmitReview = false;
    $reviewsAverage = null;

    if ($lesson !== null && ($lesson['kind'] ?? '') === 'group') {
        $lessonId = (int)$lesson['id'];
        $lessonReviews = getReviewsByLesson($db, $lessonId);

        if (!empty($lessonReviews)) {
            $sum = 0;
            foreach ($lessonReviews as $reviewRow) {
                $sum += (int)$reviewRow['rating'];
            }
            $reviewsAverage = round($sum / count($lessonReviews), 1);
        }

        if ($role === 'member' && isset($_SESSION['user_id'])) {
            $memberId = (int)$_SESSION['user_id'];
            $memberReview = getReviewByLessonAndMember($db, $lessonId, $memberId);
            $canSubmitReview = $memberReview === null && canMemberReview($db, $lessonId, $memberId);
        }
    }

    $showReviewsSection = $lesson !== null
        && ($lesson['kind'] ?? '') === 'group'
        && (($lesson['status'] ?? '') === 'completed' || count($lessonReviews) > 0);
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

                if (openEditClassPopUp && editClassPopUp) {
                    openEditClassPopUp.addEventListener('click', () => {
                        editClassPopUp.showModal();
                    });
                }

                if (closeEditClassPopUp && editClassPopUp) {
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

                if (infoPopup) {
                    infoPopup.addEventListener('click', (event) => {
                        if(event.target === infoPopup) {
                            infoPopup.close();
                        }
                    });
                }

                const reviewForm = document.getElementById('lesson-review-form');
                if (reviewForm) {
                    const errorEl = document.getElementById('lesson-review-error');
                    const submitBtn = document.getElementById('lesson-review-submit');

                    reviewForm.addEventListener('submit', async (event) => {
                        event.preventDefault();
                        if (errorEl) {
                            errorEl.textContent = '';
                            errorEl.hidden = true;
                        }

                        const lessonId = Number(reviewForm.dataset.lessonId);
                        const ratingInput = reviewForm.querySelector('input[name="rating"]:checked');
                        const textInput = reviewForm.querySelector('#lesson-review-text');
                        const rating = ratingInput ? Number(ratingInput.value) : 0;
                        const text = textInput ? textInput.value.trim() : '';

                        if (!rating || rating < 1 || rating > 5) {
                            if (errorEl) {
                                errorEl.textContent = 'Please select a rating from 1 to 5 stars.';
                                errorEl.hidden = false;
                            }
                            return;
                        }

                        if (submitBtn) {
                            submitBtn.disabled = true;
                        }

                        try {
                            const res = await fetch('./api/review_create.php', {
                                method: 'POST',
                                credentials: 'same-origin',
                                headers: { 'Content-Type': 'application/json' },
                                body: JSON.stringify({
                                    lesson_id: lessonId,
                                    rating,
                                    text: text || null,
                                }),
                            });
                            const data = await res.json().catch(() => ({}));
                            if (!res.ok) {
                                if (errorEl) {
                                    errorEl.textContent = data.error || 'Could not submit your review.';
                                    errorEl.hidden = false;
                                }
                                return;
                            }
                            window.location.reload();
                        } catch {
                            if (errorEl) {
                                errorEl.textContent = 'Could not submit your review. Please try again.';
                                errorEl.hidden = false;
                            }
                        } finally {
                            if (submitBtn) {
                                submitBtn.disabled = false;
                            }
                        }
                    });
                }
            });
        </script>

    </head>
    <body>

        <c-header profilePhoto="<?=$profilePicture?>" userRole="<?=$userRole?>"></c-header>

        <main id="lesson-main">
            <c-back-button onclick="window.history.back();"></c-back-button>
            <div id="lesson-page">
                <?php if ($lesson === null): ?>
                    <section id="lesson-card">
                        <p class="lesson-empty">Class not found.</p>
                    </section>
                <?php else: ?>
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

                <?php if ($canSubmitReview): ?>
                    <section id="lesson-review-form-section" class="lesson-reviews-panel">
                        <h2 class="lesson-reviews-title">Rate this class</h2>
                        <p class="lesson-reviews-hint">You attended this class. Share a rating and optional comment (one review per class).</p>
                        <form id="lesson-review-form" class="lesson-review-form" data-lesson-id="<?= (int)$lesson['id'] ?>">
                            <fieldset class="lesson-star-fieldset">
                                <legend class="lesson-star-legend">Your rating</legend>
                                <div class="lesson-star-input" role="radiogroup" aria-label="Rating from 1 to 5 stars">
                                    <?php for ($star = 5; $star >= 1; $star--): ?>
                                        <input
                                            type="radio"
                                            name="rating"
                                            id="lesson-rating-<?= $star ?>"
                                            value="<?= $star ?>"
                                            required
                                        />
                                        <label for="lesson-rating-<?= $star ?>" title="<?= $star ?> star<?= $star === 1 ? '' : 's' ?>">
                                            <span aria-hidden="true">★</span>
                                        </label>
                                    <?php endfor; ?>
                                </div>
                            </fieldset>
                            <label class="lesson-review-text-label" for="lesson-review-text">Comment (optional)</label>
                            <textarea
                                id="lesson-review-text"
                                name="text"
                                class="lesson-review-text"
                                rows="4"
                                maxlength="2000"
                                placeholder="How was the class?"
                            ></textarea>
                            <p id="lesson-review-error" class="lesson-review-error" hidden></p>
                            <button id="lesson-review-submit" class="button1" type="submit">Submit review</button>
                        </form>
                    </section>
                <?php elseif ($role === 'member' && $memberReview !== null): ?>
                    <section id="lesson-review-own" class="lesson-reviews-panel lesson-reviews-panel--own">
                        <h2 class="lesson-reviews-title">Your review</h2>
                        <p class="lesson-reviews-hint">You have already reviewed this class. Reviews cannot be edited.</p>
                        <article class="lesson-review-card lesson-review-card--own">
                            <header class="lesson-review-card-header">
                                <span class="lesson-review-author"><?= htmlspecialchars($memberReview['member_name'], ENT_QUOTES, 'UTF-8') ?></span>
                                <?= lessonRenderStars((int)$memberReview['rating']) ?>
                            </header>
                            <?php if (!empty($memberReview['text'])): ?>
                                <p class="lesson-review-body"><?= nl2br(htmlspecialchars($memberReview['text'], ENT_QUOTES, 'UTF-8')) ?></p>
                            <?php endif; ?>
                            <time class="lesson-review-date" datetime="<?= htmlspecialchars($memberReview['created_at'], ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars($memberReview['created_at'], ENT_QUOTES, 'UTF-8') ?>
                            </time>
                        </article>
                    </section>
                <?php endif; ?>

                <?php if ($showReviewsSection): ?>
                    <section id="lesson-reviews" class="lesson-reviews-panel">
                        <header class="lesson-reviews-header">
                            <h2 class="lesson-reviews-title">Reviews</h2>
                            <?php if ($reviewsAverage !== null): ?>
                                <p class="lesson-reviews-summary">
                                    <?= lessonRenderStars((int)round($reviewsAverage)) ?>
                                    <span class="lesson-reviews-average"><?= htmlspecialchars((string)$reviewsAverage, ENT_QUOTES, 'UTF-8') ?></span>
                                    <span class="lesson-reviews-count">· <?= count($lessonReviews) ?> review<?= count($lessonReviews) === 1 ? '' : 's' ?></span>
                                </p>
                            <?php endif; ?>
                        </header>
                        <?php if (empty($lessonReviews)): ?>
                            <p class="lesson-reviews-empty">No reviews yet.</p>
                        <?php else: ?>
                            <ul class="lesson-reviews-list">
                                <?php foreach ($lessonReviews as $reviewItem): ?>
                                    <li class="lesson-review-card<?= $memberReview !== null && (int)$reviewItem['member_id'] === (int)$memberReview['member_id'] ? ' lesson-review-card--highlight' : '' ?>">
                                        <header class="lesson-review-card-header">
                                            <span class="lesson-review-author"><?= htmlspecialchars($reviewItem['member_name'], ENT_QUOTES, 'UTF-8') ?></span>
                                            <?= lessonRenderStars((int)$reviewItem['rating']) ?>
                                        </header>
                                        <?php if (!empty($reviewItem['text'])): ?>
                                            <p class="lesson-review-body"><?= nl2br(htmlspecialchars($reviewItem['text'], ENT_QUOTES, 'UTF-8')) ?></p>
                                        <?php endif; ?>
                                        <time class="lesson-review-date" datetime="<?= htmlspecialchars($reviewItem['created_at'], ENT_QUOTES, 'UTF-8') ?>">
                                            <?= htmlspecialchars($reviewItem['created_at'], ENT_QUOTES, 'UTF-8') ?>
                                        </time>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </section>
                <?php endif; ?>

                <?php endif; ?>
            </div>
        </main>

        <c-footer></c-footer>
        
    </body>
</html>