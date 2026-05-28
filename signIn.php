<?php
session_start();

if (isset($_SESSION["user_id"])) {
    header('Location: ./index.php');
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="./css/reset.css">
    <link rel="stylesheet" href="./css/base.css">
    <link rel="stylesheet" href="./css/components.css">
    <link rel="stylesheet" href="./css/pages/signIn.css">
    <link rel="stylesheet" href="./css/responsive.css">

    <script src="./js/components.js" defer></script>
    
    <title>Calibre Gymnasium</title>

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
</head>

<body>
    <c-header></c-header>

    <main id="signin-main">
        <h1> Sign Up </h1>
        <section id="signin-card">
            <h2> Fill your credentials! </h2>
            <form id="signin-forms" action="./php/signin_action.php" method="POST">
                <?php if (isset($_GET['error']) && $_GET["error"] == 1): ?>
                    <div class="error-message">Username or email already in use. Please try again.</div>
                <?php elseif (isset($_GET['error']) && $_GET["error"] == 2): ?>
                    <div class="error-message">Invalid role selected. Please try again.</div>
                <?php elseif (isset($_GET['error']) && $_GET["error"] == 3): ?>
                    <div class="error-message">Invalid format for username, email, or password. Please try again.</div>
                <?php elseif (isset($_GET['success']) && $_GET["success"] == 1): ?>
                    <div class="error-message">We have sent a request for your registration. Please wait until an admin can accept your application.</div>
                <?php endif; ?>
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

    <c-footer> </c-footer>
    <script type="module">
        import { REGEX } from './js/validationRegex.js';
        import { setupValidation } from './js/formValidation.js';

        setupValidation('signin-forms', [
            { id: 'username', regex: REGEX.USERNAME, message: 'Username must be 3-16 characters and contain only letters, numbers, and underscores.' },
            { id: 'email', regex: REGEX.EMAIL, message: 'Please enter a valid email address.' },
            { id: 'password', regex: REGEX.PASSWORD_SIMPLE, message: 'Password must be at least 8 characters long and contain at least one letter and one number.' },
            { id: 'phone', regex: REGEX.PHONE, message: 'Please enter a valid phone number.' }
        ]);
    </script>
</body>
</html>
