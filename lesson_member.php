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

        <?php
            require_once('./api/dbConnection.php');
            require_once('./api/lesson.php');
        ?>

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
        
        ?>

        <c-header></c-header>

        <main id="lesson-main">
            <c-back-button onclick="window.history.back();"></c-back-button>
            <div id="lesson-page">
                <section id="lesson-card">
                    <?php foreach($lessons as $lesson): ?>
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
                    <?php endforeach; ?>
                </section>
            </div>
        </main>

        <c-footer></c-footer>
        
    </body>
</html>