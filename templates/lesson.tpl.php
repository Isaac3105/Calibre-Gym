<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/config.php';

function drawLessonPage(
    ?array $lesson,
    array $enrollments,
    array $members,
    string $userRole,
    string $role,
    mixed $isEnrolled,
    string $popupInfo,
    string $cancelClassPopupInfo,
    array $lessonTypes,
    array $trainers,
    bool $canSubmitReview,
    ?array $memberReview,
    bool $showReviewsSection,
    array $lessonReviews,
    ?float $reviewsAverage
): void {
?>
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
                            $viewerId = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;
                            if (($userRole === "trainer" && $viewerId === (int)$lesson['trainer_id']) || $userRole === "admin") { ?>
                                <div id="members-container">
                                <?php
                                    foreach ($members as $m) {
                                        $mPhoto = !empty($m['photo_path']) ? USER_PHOTOS_WEB_DIR . ltrim($m['photo_path'], '/') : ltw_web_asset('images/profilePlaceholder.png');
                                        $escapedUrl = htmlspecialchars('./profile.php?id=' . (int)$m['id'], ENT_QUOTES, 'UTF-8');
                                        $escapedPhoto = htmlspecialchars($mPhoto, ENT_QUOTES, 'UTF-8');
                                        $escapedName = htmlspecialchars($m['name'], ENT_QUOTES, 'UTF-8');
                                        echo "<a href='{$escapedUrl}'><img width='40em' src='{$escapedPhoto}' alt='{$escapedName}'> </a>";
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
                            <span class="meta-value"><?= (int)$lesson['capacity'] - count($enrollments) ?> / <?= htmlspecialchars((string)($lesson['capacity'] ?? ''), ENT_QUOTES, 'UTF-8') ?></span>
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
                            <form id="enroll-forms" action="<?= htmlspecialchars(ltw_web_asset('actions/enroll_action.php'), ENT_QUOTES, 'UTF-8') ?>" method="POST">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                <input type="hidden" name="userId" value="<?= isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0 ?>">
                                <input type="hidden" name="lessonId" value="<?= (int)$lesson['id'] ?>">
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
                    if ($role === 'admin' || ($role === 'trainer' && $viewerId === (int)$lesson['trainer_id'])){ ?>

                        <form id="cancel-class-forms" action="<?= htmlspecialchars(ltw_web_asset('actions/cancel_class_action.php'), ENT_QUOTES, 'UTF-8') ?>" method="POST">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                            <input type="hidden" name="userId" value="<?= isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0 ?>">
                            <input type="hidden" name="lessonId" value="<?= (int)$lesson['id'] ?>">
                            <button id="cancel-class-button" class="button1" type="submit">Cancel</button>
                        </form>
                
                    <?php } ?>
                </div>
                
                <dialog id="edit-class-popup">
                    <form id="edit-class-form" action="<?= htmlspecialchars(ltw_web_asset('actions/edit_class_action.php'), ENT_QUOTES, 'UTF-8') ?>" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                        <h2>Edit Class</h2>
                        <input type="hidden" name="userId" value="<?= isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0 ?>">
                        <input type="hidden" name="lessonId" value="<?= (int)$lesson['id'] ?>">
                        <input name="kind" type="hidden" value="group">

                        <?php [$lessonDate, $lessonTime] = explode(' ', $lesson['starts_at']); ?>

                        <div class="form-group">
                            <label for="date">Date</label>
                            <input name="date" type="date" min="<?php echo date('Y-m-d')?>" max="<?php echo date('Y-m-d', strtotime('+1 year')) ?>" value="<?= htmlspecialchars($lessonDate, ENT_QUOTES, 'UTF-8') ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="time">Time</label>
                            <input name="time" type="time" step="3600" value="<?= htmlspecialchars($lessonTime, ENT_QUOTES, 'UTF-8') ?>">
                        </div>

                        <div class="form-group">
                            <label for="type_">Type</label>
                            <select name="type_">
                                <option value="Other">Select Type</option>
                                
                                <?php foreach($lessonTypes as $lessonType): ?>
                                    <option value="<?= htmlspecialchars((string)$lessonType['id'], ENT_QUOTES, 'UTF-8') ?>"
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
                                    <option value="<?= htmlspecialchars((string)$trainer['id'], ENT_QUOTES, 'UTF-8') ?>"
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
                            <input name="title" type="text" value="<?= htmlspecialchars($lesson['title'], ENT_QUOTES, 'UTF-8') ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="description">Description</label>
                            <input name="description" type="text" value="<?= htmlspecialchars($lesson['description'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                        </div>

                        <div class="form-group">
                            <label for="capacity">Capacity</label>
                            <input name="capacity" type="number" min="2" step="1" value="<?= htmlspecialchars((string)$lesson['capacity'], ENT_QUOTES, 'UTF-8') ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="location">Location</label>
                            <input name="location" type="text" value="<?= htmlspecialchars($lesson['location'], ENT_QUOTES, 'UTF-8') ?>" required>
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
<?php }
