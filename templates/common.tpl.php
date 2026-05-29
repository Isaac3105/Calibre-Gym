<?php
declare(strict_types=1);

/**
 * Page shell aligned with the course pattern (cf. Chinook): logic in the PHP file,
 * then drawHtmlHead → drawPageStart → content → drawPageEnd.
 *
 * @param string[] $pageCss Paths to extra stylesheets after components.css (e.g. 'css/pages/homepage.css')
 * @param callable|null $extraHead Echo arbitrary tags inside <head> after <title> (e.g. inline scripts)
 * @param callable|null $beforeCloseBody Echo before </body> after <c-footer> (e.g. module scripts)
 */
function drawHtmlHead(
    string $title,
    array $pageCss = [],
    string $htmlLang = 'en',
    ?callable $extraHead = null
): void { ?>
<!doctype html>
<html lang="<?= htmlspecialchars($htmlLang, ENT_QUOTES, 'UTF-8') ?>">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="./css/reset.css">
    <link rel="stylesheet" href="./css/base.css">
    <link rel="stylesheet" href="./css/components.css" />
    <?php foreach ($pageCss as $href): ?>
    <link rel="stylesheet" href="<?= htmlspecialchars($href, ENT_QUOTES, 'UTF-8') ?>">
    <?php endforeach; ?>
    <link rel="stylesheet" href="./css/responsive.css" />
    <script src="./js/components.js" defer></script>
    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
    <?php
    if ($extraHead !== null) {
        $extraHead();
    }
    ?>
</head>
<?php }

function drawPageStart(string $bodyClass, string $profilePicture = '', string $userRole = ''): void { ?>
    <body<?= $bodyClass !== '' ? ' class="' . htmlspecialchars($bodyClass, ENT_QUOTES, 'UTF-8') . '"' : '' ?>>
    <c-header profilePhoto="<?= htmlspecialchars($profilePicture, ENT_QUOTES, 'UTF-8') ?>" userRole="<?= htmlspecialchars($userRole, ENT_QUOTES, 'UTF-8') ?>"></c-header>
<?php }

function drawPageEnd(?callable $beforeCloseBody = null): void { ?>
    <c-footer></c-footer>
    <?php
    if ($beforeCloseBody !== null) {
        $beforeCloseBody();
    }
    ?>
    </body>
    </html>
<?php }
