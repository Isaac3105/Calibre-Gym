<?php
declare(strict_types=1);

/** @return non-empty-string Prefix for URLs in HTML (./ at project root, ../ under pages/) */
function ltw_web_prefix(): string
{
    return defined('LTW_WEB_PREFIX') ? LTW_WEB_PREFIX : './';
}

/** Path relative to web root segment (e.g. css/base.css), with correct prefix for current entry script. */
function ltw_web_asset(string $path): string
{
    return ltw_web_prefix() . ltrim($path, '/');
}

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
    <script>
        window.LTW_WEB_PREFIX = <?= json_encode(ltw_web_prefix(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    </script>
    <link rel="stylesheet" href="<?= htmlspecialchars(ltw_web_asset('css/reset.css'), ENT_QUOTES, 'UTF-8') ?>">
    <link rel="stylesheet" href="<?= htmlspecialchars(ltw_web_asset('css/base.css'), ENT_QUOTES, 'UTF-8') ?>">
    <link rel="stylesheet" href="<?= htmlspecialchars(ltw_web_asset('css/components.css'), ENT_QUOTES, 'UTF-8') ?>" />
    <?php foreach ($pageCss as $href): ?>
    <link rel="stylesheet" href="<?= htmlspecialchars(ltw_web_asset($href), ENT_QUOTES, 'UTF-8') ?>">
    <?php endforeach; ?>
    <link rel="stylesheet" href="<?= htmlspecialchars(ltw_web_asset('css/responsive.css'), ENT_QUOTES, 'UTF-8') ?>" />
    <script src="<?= htmlspecialchars(ltw_web_asset('js/components.js'), ENT_QUOTES, 'UTF-8') ?>" defer></script>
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
