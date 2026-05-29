<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/config.php';

/**
 * @param array<int, array<string, mixed>> $lessonTypes
 */
function drawGroupLessons(array $lessonTypes): void
{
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
                    img="<?= GROUP_LESSONS_PHOTOS_WEB_DIR . 'lesson1.png' ?>"
                    onclick="window.location.href='groupCalendar.php'">
                </c-class-section>
                <?php foreach ($lessonTypes as $lessonType) { ?>
                        <c-class-section
                            buttontext="View"
                            title="<?= htmlspecialchars($lessonType['type']) ?>"
                            description="<?= htmlspecialchars($lessonType['description']) ?>"
                            img="<?= GROUP_LESSONS_PHOTOS_WEB_DIR . $lessonType['image'] ?>"
                            onclick="window.location.href='groupCalendar.php?type=' + encodeURIComponent('<?= htmlspecialchars($lessonType['type'], ENT_QUOTES, 'UTF-8') ?>')">
                        </c-class-section>
                <?php } ?>
            </section>
        </main>
    <?php
}
