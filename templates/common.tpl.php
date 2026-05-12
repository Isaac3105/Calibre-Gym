<?php
declare(strict_types=1);

function drawHtmlHead(string $title): void { ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="./css/reset.css">
    <link rel="stylesheet" href="./css/base.css">
    <link rel="stylesheet" href="./css/components.css" />
    <link rel="stylesheet" href="css/pages/equipment.css" />
    <link rel="stylesheet" href="./css/responsive.css" />
    <script src="./js/components.js"></script>
    <title><?=htmlspecialchars($title)?></title>
</head>
<?php }

function drawPageStart(string $bodyId): void { ?>
    <c-header></c-header>
    <body id="<?=htmlspecialchars($bodyId)?>">
<?php }

function drawPageEnd(): void { ?>
    <c-footer></c-footer>
    </body>
    </html>
<?php }

