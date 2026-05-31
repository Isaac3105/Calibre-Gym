<?php
declare(strict_types=1);

function drawGroupCalendar(
    string $selectedType,
    string $date,
    string $selectedTrainerId,
    array $trainers,
    string $jsonData,
    string $popupInfo,
    string $userRole,
    array $lessonTypes,
    \DateTimeInterface $currentDateTime
): void {
?>
<main id="groupcalendar-main">
            <c-back-button onclick="window.history.back();"></c-back-button>
            <h1 id="page-title"><?= htmlspecialchars($selectedType, ENT_QUOTES, 'UTF-8') ?></h1>
            <section id="filters">
                <form class="filter-form">
                    <?php if (isset($_GET['type'])): ?>
                        <input type="hidden" name="type" value="<?= htmlspecialchars($_GET['type'], ENT_QUOTES, 'UTF-8') ?>">
                    <?php endif; ?>
                    
                    <input type="hidden" name="date" value="<?= htmlspecialchars($date, ENT_QUOTES, 'UTF-8') ?>">

                    <div id="trainer-filter" class="filter">
                        <label for="trainer-select" class="filter-label">Filter by Trainer:</label>
                        <select name="trainer_id" id="trainer-select" onchange="this.form.submit()">
                            <option value="">All Active Trainers</option>
                            
                            <?php foreach ($trainers as $trainer): ?>
                                <?php $isSelected = ($trainer['id'] == $selectedTrainerId) ? 'selected' : ''; ?>
                                <option value="<?= htmlspecialchars((string)$trainer['id'], ENT_QUOTES, 'UTF-8') ?>" <?= $isSelected ?>>
                                    <?= htmlspecialchars($trainer['name'], ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                </form>
            </section>
            
            <section id="calendar">
                <c-day-timeline
                    starthour="8" 
                    endhour="20" 
                    startdate="<?= htmlspecialchars($date, ENT_QUOTES, 'UTF-8') ?>"
                    lessonsdata="<?= htmlspecialchars($jsonData, ENT_QUOTES, 'UTF-8') ?>">
                </c-day-timeline>

                <c-week-calendar
                    starthour="8" 
                    endhour="20" 
                    startdate="<?= htmlspecialchars($date, ENT_QUOTES, 'UTF-8') ?>"
                    lessonsdata="<?= htmlspecialchars($jsonData, ENT_QUOTES, 'UTF-8') ?>">
                </c-week-calendar>

                <div id="calendar-arrows">
                    <button id="left-arrow" class="button2"> < </button>
                    <span id="date-displayer"><?php
                    $weekStart = new \DateTimeImmutable($currentDateTime->format('Y-m-d'));
                    $endWeek = $weekStart->modify('+6 days')->format('Y-m-d');
                    echo $date . ' - ' . $endWeek;
                    ?></span>
                    <button id="right-arrow" class="button2"> > </button>
                </div>

            </section>

            <?php
                if ($userRole === 'admin'){
            ?>  
                    <button id="open-popup" class="button1">Schedule Class</button>

                    <dialog id="create-class-popup">
                        <form id="create-class-form" action="<?= htmlspecialchars(ltw_web_asset('actions/schedule_class_action.php'), ENT_QUOTES, 'UTF-8') ?>" method="POST">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                            <h2>Schedule new Class</h2>
                            <input name="page_type" type="hidden" value="<?= htmlspecialchars($selectedType, ENT_QUOTES, 'UTF-8') ?>">
                            <input name="kind" type="hidden" value="group">

                            <div class="form-group">
                                <label for="date">Date</label>
                                <input name="date" type="date" min="<?php echo date('Y-m-d')?>" max="<?php echo date('Y-m-d', strtotime('+1 year')) ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="time">Time</label>
                                <input name="time" type="time" step="3600">
                            </div>

                            <div class="form-group">
                                <label for="type_">Type</label>
                                <select name="type_">
                                    <option value="Other">Select Type</option>
                                    
                                    <?php foreach($lessonTypes as $lessonType): ?>
                                        <option value="<?= htmlspecialchars((string)$lessonType['id'], ENT_QUOTES, 'UTF-8') ?>">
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
                                        <option value="<?= htmlspecialchars((string)$trainer['id'], ENT_QUOTES, 'UTF-8') ?>">
                                            <?= htmlspecialchars($trainer['name'], ENT_QUOTES, 'UTF-8') ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="title">Title</label>
                                <input name="title" type="text" required>
                            </div>

                            <div class="form-group">
                                <label for="description">Description</label>
                                <input name="description" type="text">
                            </div>

                            <div class="form-group">
                                <label for="capacity">Capacity</label>
                                <input name="capacity" type="number" min="2" step="1" required>
                            </div>

                            <div class="form-group">
                                <label for="location">Location</label>
                                <input name="location" type="text" required>
                            </div>

                            <div class="dialog-actions">
                                <button type="button" id="close-popup" class="button1">Cancel</button>
                                <button type="submit" class="button1">Schedule</button>
                            </div>
                        </form>
                    </dialog>

                    <dialog id="info-popup" data-open="<?= !empty($popupInfo) ? 'true' : 'false' ?>">
                        <p><?= htmlspecialchars($popupInfo, ENT_QUOTES, 'UTF-8') ?></p>
                        <button id="close-info-popup" class="button1">Ok</button>
                    </dialog>
            <?php
                }
            ?>
        </main>
<?php }
