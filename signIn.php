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
                        <option value="member">Membro</option>
                        <option value="trainer">Trainer</option>
                        <option value="admin">Admin</option>
                    </select>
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
</body>
</html>
