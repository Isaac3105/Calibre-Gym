<?php
declare(strict_types=1);

function drawSignInMain(?int $error = null, bool $success = false): void
{
    ?>
    <main id="signin-main">
        <h1> Sign Up </h1>
        <section id="signin-card">
            <h2> Fill your credentials! </h2>
            <form id="signin-forms" action="<?= htmlspecialchars(ltw_web_asset('actions/signin_action.php'), ENT_QUOTES, 'UTF-8') ?>" method="POST">
                <?php if ($error === 1) { ?>
                    <div class="error-message">Username or email already in use. Please try again.</div>
                <?php } elseif ($error === 2) { ?>
                    <div class="error-message">Invalid role selected. Please try again.</div>
                <?php } elseif ($error === 3) { ?>
                    <div class="error-message">Invalid format for username, email, or password. Please try again.</div>
                <?php } elseif ($success) { ?>
                    <div class="error-message">We have sent a request for your registration. Please wait until an admin can accept your application.</div>
                <?php } ?>
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" placeholder="Enter your full name" required>
                </div>
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="Enter your username" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="text" id="email" name="email" placeholder="Enter your email" required>
                </div>
                <div class="form-group">
                    <label for="role">Role</label>
                    <select name="role" id="roles">
                        <option value="member">Member</option>
                        <option value="trainer">Trainer</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>

                <div id="trainer-fields" style="display: none;">
                    <div class="form-group">
                        <label for="bio">Bio</label>
                        <textarea id="bio" name="bio" placeholder="Tell us a little bit about yourself"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="specializations">Specializations</label>
                        <input type="text" id="specializations" name="specializations" placeholder="E.g. Yoga, HIIT, Powerlifting">
                    </div>
                    <div class="form-group">
                        <label for="certifications">Certifications</label>
                        <input type="text" id="certifications" name="certifications" placeholder="E.g. RKC Level 1, CPR">
                    </div>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" placeholder="Enter your phone number" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>
                </div>
                <button type="submit" class="button1">Submit</button>
            </form>
            <p id="link-log-in">Already have an account? <a href="logIn.php">Log In!</a></p>
        </section>

    </main>
    <?php
}
