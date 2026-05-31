<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap_pages.php';
$session = new Session();

    require_once(__DIR__ . '/../api/dbConnection.php');
    require_once(__DIR__ . '/../api/user.php');
    require_once(__DIR__ . '/../api/lesson.php');
    require_once(__DIR__ . '/../api/review.php');
    require_once(__DIR__ . '/../api/trainer.php');
    require_once(__DIR__ . '/../api/member.php');
    require_once(__DIR__ . '/../includes/config.php');
    require_once(__DIR__ . '/../templates/common.tpl.php');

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

    require_once(__DIR__ . '/../templates/lesson.tpl.php');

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
            $profilePicture = !empty($user['photo_path']) ? USER_PHOTOS_WEB_DIR . ltrim($user['photo_path'], '/') : ltw_web_asset('images/profilePlaceholder.png');
            $userRole = $user['role'] ?? '';
        }
    }
    $role = $userRole;

    $navUserBadge = '';
    if (is_array($user)) {
        require_once __DIR__ . '/../includes/header_session.php';
        $navUserBadge = ltw_header_nav_badge($db, $user);
    }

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
    $lessonTypes = getTypesOfLessons($db)->fetchAll(PDO::FETCH_ASSOC);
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
    drawHtmlHead('Lesson', ['css/pages/lesson.css'], 'en', static function (): void { ?>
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
                            const res = await fetch(<?= json_encode(ltw_web_asset('api/review_create.php'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>, {
                                method: 'POST',
                                credentials: 'same-origin',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                                },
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
    <?php });
    drawPageStart('', $profilePicture, $userRole, $navUserBadge);
?>

        <?php drawLessonPage(
            $lesson,
            $enrollments,
            $members,
            $userRole,
            $role,
            $isEnrolled,
            $popupInfo,
            $cancelClassPopupInfo,
            $lessonTypes,
            $trainers,
            $canSubmitReview,
            $memberReview,
            $showReviewsSection,
            $lessonReviews,
            $reviewsAverage
        ); ?>

<?php drawPageEnd(); ?>