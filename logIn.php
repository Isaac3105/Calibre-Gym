<?php
session_start();
if (isset($_SESSION["user_id"])) {
    header('Location: ./index.php');
    exit();
}

require_once __DIR__ . '/templates/common.tpl.php';

drawHtmlHead('Calibre Gymnasium', ['css/pages/logIn.css']);
drawPageStart('', '', '');
?>

    <main id="login-main">
        <h1> Login </h1>
        <section id="login-card">
            <h2> Check out our gym! </h2>
            <form id="login-forms" action="./php/login_action.php" method="POST">
                <?php if (isset($_GET['error']) && $_GET['error'] == 1): ?>
                    <div class="error-message">Invalid username or password. Please try again.</div>
                <?php elseif (isset($_GET['error']) && $_GET['error'] == 2): ?>
                    <div class="error-message">Your account in under review. Please try again later.</div>
                <?php endif; ?>

                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="Enter your username" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>
                </div>
                <button type="submit" class="button1">Submit</button>
            </form>
            <p id="link-sign-up">Don't have an account yet? <a href="signIn.php">Sign Up!</a></p>
        </section>

    </main>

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
