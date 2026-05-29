<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap_pages.php';
$session = new Session();

if (isset($_SESSION["user_id"])) {
    header('Location: ./index.php');
    exit();
}

require_once __DIR__ . '/../templates/common.tpl.php';
require_once __DIR__ . '/../templates/signIn.tpl.php';

$signInError = isset($_GET['error']) ? (int)$_GET['error'] : null;
if ($signInError !== 1 && $signInError !== 2 && $signInError !== 3) {
    $signInError = null;
}
$signInSuccess = isset($_GET['success']) && (string)$_GET['success'] === '1';

drawHtmlHead('Calibre Gymnasium', ['css/pages/signIn.css'], 'en', static function (): void { ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const roleSelect = document.getElementById('roles');
            const trainerFields = document.getElementById('trainer-fields');

            roleSelect.addEventListener('change', function() {
                if (this.value === 'trainer') {
                    trainerFields.style.display = 'flex';
                } else {
                    trainerFields.style.display = 'none';
                }
            });

            roleSelect.dispatchEvent(new Event('change'));
        });
    </script>
<?php });
drawPageStart('', '', '');
?>

<?php drawSignInMain($signInError, $signInSuccess); ?>

<?php
drawPageEnd(static function (): void { ?>
    <script type="module">
        import { REGEX } from <?= json_encode(ltw_web_asset('js/validationRegex.js'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        import { setupValidation } from <?= json_encode(ltw_web_asset('js/formValidation.js'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

        setupValidation('signin-forms', [
            { id: 'username', regex: REGEX.USERNAME, message: 'Username must be 3-16 characters and contain only letters, numbers, and underscores.' },
            { id: 'email', regex: REGEX.EMAIL, message: 'Please enter a valid email address.' },
            { id: 'password', regex: REGEX.PASSWORD_SIMPLE, message: 'Password must be at least 8 characters long and contain at least one letter and one number.' },
            { id: 'phone', regex: REGEX.PHONE, message: 'Please enter a valid phone number.' }
        ]);
    </script>
<?php });
