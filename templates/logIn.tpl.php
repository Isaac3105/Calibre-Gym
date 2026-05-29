<?php
declare(strict_types=1);

function drawLogInMain(?int $error = null): void
{
    ?>
    <main id="login-main">
        <h1> Login </h1>
        <section id="login-card">
            <h2> Check out our gym! </h2>
            <form id="login-forms" action="<?= htmlspecialchars(ltw_web_asset('actions/login_action.php'), ENT_QUOTES, 'UTF-8') ?>" method="POST">
                <?php if ($error === 1) { ?>
                    <div class="error-message">Invalid username or password. Please try again.</div>
                <?php } elseif ($error === 2) { ?>
                    <div class="error-message">Your account in under review. Please try again later.</div>
                <?php } ?>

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
}
