<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap_pages.php';
$session = new Session();

if (isset($_SESSION["user_id"])) {
    header('Location: ./index.php');
    exit();
}

require_once __DIR__ . '/../templates/common.tpl.php';
require_once __DIR__ . '/../templates/logIn.tpl.php';

$loginError = isset($_GET['error']) ? (int)$_GET['error'] : null;
if ($loginError !== 1 && $loginError !== 2) {
    $loginError = null;
}

drawHtmlHead('Calibre Gymnasium', ['css/pages/logIn.css']);
drawPageStart('', '', '');
?>

<?php drawLogInMain($loginError); ?>

<?php
drawPageEnd(static function (): void { ?>
    <script type="module">
        import { REGEX } from <?= json_encode(ltw_web_asset('js/validationRegex.js'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        import { setupValidation } from <?= json_encode(ltw_web_asset('js/formValidation.js'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

        setupValidation('login-forms', [
            { id: 'username', regex: REGEX.USERNAME, message: 'Username must be 3-16 characters and contain only letters, numbers, and underscores.' }
        ]);
    </script>
<?php });
