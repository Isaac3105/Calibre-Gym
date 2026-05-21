<?php
declare(strict_types=1);

function drawHtmlHead(string $title, string $profilePicture = ""): void { ?>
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

function drawPageStart(string $bodyId, string $profilePicture = "", string $trainPath = "equipmentList_pov.php"): void { ?>
    <c-header profilePhoto="<?=$profilePicture?>" trainType="<?=$trainPath?>"></c-header>
    <body id="<?=htmlspecialchars($bodyId)?>">
<?php }

function drawPageEnd(): void { ?>
    <c-footer></c-footer>
    </body>
    </html>
<?php }

