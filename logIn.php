<?php
session_start();
if (isset($_SESSION["user_id"])) {
    header('Location: ./index.php');
    exit();
}

require_once __DIR__ . '/templates/common.tpl.php';
require_once __DIR__ . '/templates/logIn.tpl.php';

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
        import { REGEX } from './js/validationRegex.js';
        import { setupValidation } from './js/formValidation.js';

        setupValidation('login-forms', [
            { id: 'username', regex: REGEX.USERNAME, message: 'Username must be 3-16 characters and contain only letters, numbers, and underscores.' }
        ]);
    </script>
<?php });
