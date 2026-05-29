<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/config.php';

/**
 * @param array<int, array<string, mixed>> $trainers
 */
function drawTrainersList(array $trainers): void
{
    ?>
        <main id="trainerlist-main">
            <h1 id="page-title">Trainers</h1>
            <p id="page-desc">Have a look at our experienced trainers</p>

            <section id="trainers-list">
                <?php foreach ($trainers as $trainer) {
                    $photoPath = !empty($trainer['photo_path'])
                        ? USER_PHOTOS_WEB_DIR . ltrim((string)$trainer['photo_path'], '/')
                        : ltw_web_asset('images/profilePlaceholder.png');
                    $name = htmlspecialchars((string)$trainer['name'], ENT_QUOTES, 'UTF-8');
                    $bio = htmlspecialchars((string)($trainer['bio'] ?? ''), ENT_QUOTES, 'UTF-8');
                    $photoEsc = htmlspecialchars($photoPath, ENT_QUOTES, 'UTF-8');
                    $id = (int)$trainer['id'];
                    ?>
                        <a href="profile.php?id=<?= $id ?>" class="trainer-link">
                            <c-info-card class="trainer-card"
                                title="<?= $name ?>"
                                description="<?= $bio ?>"
                                img="<?= $photoEsc ?>"
                                status="none">
                            </c-info-card>
                        </a>
                <?php } ?>
            </section>
        </main>
    <?php
}
