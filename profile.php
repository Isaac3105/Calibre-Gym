<?php
    require_once(__DIR__ . '/api/dbConnection.php');
    require_once(__DIR__ . '/api/user.php');
    require_once(__DIR__ . '/includes/config.php');
    require_once(__DIR__ . '/api/lesson.php');
    
    session_start();

    if (!isset($_SESSION['user_id'])) {
        header('Location: ./logIn.php');
        exit();
    }

    $loggedInUserId = (int)$_SESSION['user_id'];
    $db = getDatabaseConnection();
    $loggedInUser = getUserById($db, $loggedInUserId);
    if (!is_array($loggedInUser)) {
        header('Location: ./logIn.php');
        exit();
    }

    $targetUserId = $loggedInUserId;
    if (isset($_GET['id'])) {
        $targetUserId = (int)$_GET['id'];
    }

    $permission = ($loggedInUser['role'] === 'admin' || $loggedInUserId === $targetUserId);
    
    $user = getUserById($db, $targetUserId);
    if (!is_array($user)) {
        header('Location: ./index.php');
        exit();
    }

    $loggedInProfilePicture = !empty($loggedInUser['photo_path']) ? USER_PHOTOS_WEB_DIR . ltrim($loggedInUser['photo_path'], '/') : './images/profilePlaceholder.png';
    $profilePicture = !empty($user['photo_path']) ? USER_PHOTOS_WEB_DIR . ltrim($user['photo_path'], '/') : './images/profilePlaceholder.png';

    $role = $user['role'] ?? '';
    $trainerData = null;
    $memberData = [];
    $planName = '';
    $allPlans = [];

    if ($role === 'trainer') {
        $stmt = $db->prepare('SELECT bio, specializations, certifications FROM trainers WHERE user_id = ?');
        $stmt->execute([$targetUserId]);
        $trainerData = $stmt->fetch();
        
        $date = date('Y-m-d');
        $lessonsStmt = getGroupLessonsByTrainerInWeek($db, $targetUserId, $date);
        $jsonData = json_encode($lessonsStmt->fetchAll(PDO::FETCH_ASSOC));
    } elseif ($role === 'member') {
        $stmt = $db->prepare('SELECT m.plan_id, p.name as plan_name FROM members m JOIN plans p ON m.plan_id = p.id WHERE m.user_id = ?');
        $stmt->execute([$targetUserId]);
        $memberData = $stmt->fetch() ?: [];
        $planName = $memberData['plan_name'] ?? '';

        $plansStmt = $db->prepare('SELECT id, name FROM plans');
        $plansStmt->execute();
        $allPlans = $plansStmt->fetchAll();
    }
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="./css/reset.css">
  <link rel="stylesheet" href="./css/base.css">
  <link rel="stylesheet" href="./css/components.css" />
  <link rel="stylesheet" href="css/pages/profile.css" />
  <link rel="stylesheet" href="./css/pages/groupCalendar.css">
  <link rel="stylesheet" href="./css/responsive.css" />
  <script src="./js/components.js" defer></script>
  <title>Profile</title>

    <script>
      document.addEventListener("DOMContentLoaded", () => {
        const editButton = document.getElementById("edit-profile-button");
        const cancelButton = document.getElementById("cancel-pop-up");
        const popUp = document.getElementById("edit-pop-up");
      
        editButton.addEventListener('click', () => {
          popUp.showModal();
        });

        cancelButton.addEventListener('click', () => {
          popUp.close();
        });

        popUp.addEventListener('click', (event) => {
          if(event.target === popUp) {
            popUp.close();
          }
        });

        <?php if (isset($_GET['error']) && ($_GET['error'] === 'email_taken' || $_GET['error'] === 'username_taken')): ?>
        popUp.showModal();
        <?php endif; ?>

        <?php if ($permission): ?>
        const userPhoto = document.getElementById("user-photo");
        const profilePhotoInput = document.getElementById("profile_photo");

        userPhoto.style.cursor = 'pointer';
        userPhoto.title = 'Click to update profile photo';
        
        userPhoto.addEventListener('click', () => {
          profilePhotoInput.click();
          popUp.showModal();
        });
        <?php endif; ?>
      });
    </script>
</head>

<body>
  <c-header profilePhoto="<?=$loggedInProfilePicture?>" userRole="<?=$loggedInUser['role']?>"></c-header>

  <main id="profile-main">
    <h1>Profile</h1>
    <section id="profile-card">
      <article id="profile-content">
        <figure id="photo-container">
          <img id="user-photo" src="<?=$profilePicture?>" alt="user photo">
        </figure>
        <section id="profile-info" aria-labelledby="profile-name">
          <h2 id="profile-name"><?=htmlspecialchars($user['name'])?></h2>
          <h3><?=htmlspecialchars($user['role'])?></h3>
          <p id="bio">
            <?php if($role === 'admin') : ?>User Profile for <?=htmlspecialchars($user['username'])?><?php endif; ?>
            <?php if($role === 'trainer') : ?><?=htmlspecialchars($trainerData['bio'])?><?php endif; ?>
            <?php if($role === 'member') : ?>Member Profile for <?=htmlspecialchars($user['username'])?><?php endif; ?>
          </p>
        </section>
      </article>
      <section id="profile-stats" aria-label="Professional details">
        <section id="account-details">
          <h4>Account Details:</h4>
          <ul>
            <li>Email: <?=htmlspecialchars($user['email'])?></li>
            <li>Phone: <?=htmlspecialchars($user['phone'] ?? 'N/A')?></li>
            <?php if ($role === 'member' && !empty($planName)): ?>
            <li>Plan: <?=htmlspecialchars($planName)?></li>
            <?php endif; ?>
          </ul>
        </section>
        <?php if ($role === 'trainer'): ?>
        <section id="trainer-details">
          <h4>Trainer Specs:</h4>
          <ul>
            <li>Specializations: <?=htmlspecialchars($trainerData['specializations'] ?? 'None specified')?></li>
            <li>Certifications: <?=htmlspecialchars($trainerData['certifications'] ?? 'None specified')?></li>
          </ul>
        </section>
        <?php endif; ?>
      </section>

      <?php if ($role === 'trainer' && isset($jsonData)): ?>
      <section id="calendar" style="margin-top: 2rem;">
        <h2 style="margin-bottom: 1rem;">Trainer Calendar</h2>
        <c-day-timeline
            starthour="8"
            endhour="20"
            startdate="<?= htmlspecialchars($date, ENT_QUOTES, 'UTF-8') ?>"
            lessonsdata="<?= htmlspecialchars($jsonData, ENT_QUOTES, 'UTF-8') ?>">
        </c-day-timeline>

        <c-week-calendar
            starthour="8"
            endhour="20"
            startdate="<?= htmlspecialchars($date, ENT_QUOTES, 'UTF-8') ?>"
            lessonsdata="<?= htmlspecialchars($jsonData, ENT_QUOTES, 'UTF-8') ?>">
        </c-week-calendar>
      </section>
      <?php endif; ?>
      
      <section id="profile-details" aria-labelledby="contact-title">
        <h2 id="contact-title">Get in contact</h2>
        <dl>
          <dt>Email</dt>
          <dd><?=htmlspecialchars($user['email'])?></dd>
          <dt>Number</dt>
          <dd><?=htmlspecialchars($user['phone'] ?? 'N/A')?></dd>
        </dl>
      </section>

      <?php if ($permission): ?>
      <div id="edit-profile">
        <button id="edit-profile-button" class="button1">Edit</button>
        <dialog id="edit-pop-up">
          <form action="php/edit_profile_action.php" id="edit-profile-form" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="user_id" value="<?=$targetUserId?>">
            <h2>Edit Profile</h2>
            <?php if (isset($_GET['error']) && $_GET['error'] === 'email_taken'): ?>
                <div class="error-message">This email is already in use by another account.</div>
            <?php elseif (isset($_GET['error']) && $_GET['error'] === 'username_taken'): ?>
                <div class="error-message">This username is already in use by another account.</div>
            <?php elseif (isset($_GET['error']) && $_GET['error'] === 'invalid_format'): ?>
                <div class="error-message">Invalid format for username, email, or password. Please try again.</div>
            <?php endif; ?>
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Edit your username" value="<?=htmlspecialchars($user['username'] ?? '')?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="text" id="email" name="email" placeholder="Edit your email" value="<?=htmlspecialchars($user['email'] ?? '')?>" required>
            </div>
            <div class="form-group">
                <label for="profile_photo">Profile Photo</label>
                <input type="file" id="profile_photo" name="profile_photo" class="form-file-input" accept="image/png, image/jpeg, image/gif">
            </div>
            <?php if($role === "trainer") : ?>
              <div id="trainer-fields" style="display: flex">
            <?php else : ?>
              <div id="trainer-fields">
            <?php endif ?>
              <div class="form-group">
                    <label for="edit-bio">Bio</label>
                    <textarea id="edit-bio" name="bio" placeholder="Edit your bio"><?=htmlspecialchars($trainerData['bio'] ?? '')?></textarea>
                </div>
                <div class="form-group">
                    <label for="edit-specializations">Specializations</label>
                    <input type="text" id="edit-specializations" name="specializations" placeholder="Edit your specializations" value="<?=htmlspecialchars($trainerData['specializations'] ?? '')?>">
                </div>
                <div class="form-group">
                    <label for="certifications">Certifications</label>
                    <input type="text" id="certifications" name="certifications" placeholder="Edit your certifications" value="<?=htmlspecialchars($trainerData['certifications'] ?? '')?>">
                </div>
            </div>
            
            <?php if ($role === "member") : ?>
              <div id="member-fields" class="form-group">
                  <label for="plan_id">Plan</label>
                  <select name="plan_id" id="plan_id">
                    <?php foreach ($allPlans as $plan): ?>
                      <option value="<?=$plan['id']?>" <?= ($memberData['plan_id'] == $plan['id']) ? 'selected' : '' ?>><?=htmlspecialchars($plan['name'])?></option>
                    <?php endforeach; ?>
                  </select>
              </div>
            <?php endif ?>

            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone" placeholder="Enter your phone number" value="<?=htmlspecialchars($user['phone'] ?? '')?>" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter your password" required>
            </div>
            
            <div class="dialog-actions">
              <button type="button" id="cancel-pop-up" class="button1">Cancel</button>
              <button type="submit" class="button1">Submit</button>
            </div>
          </form>
        </dialog>
      </div>
      <?php endif; ?>
    </section>
  </main>
  
  <c-footer></c-footer>
  <script type="module">
      import { REGEX } from './js/validationRegex.js';
      import { setupValidation } from './js/formValidation.js';

      setupValidation('edit-profile-form', [
          { id: 'username', regex: REGEX.USERNAME, message: 'Username must be 3-16 characters and contain only letters, numbers, and underscores.' },
          { id: 'email', regex: REGEX.EMAIL, message: 'Please enter a valid email address.' },
          { id: 'password', regex: REGEX.PASSWORD_SIMPLE, message: 'Password must be at least 8 characters long and contain at least one letter and one number.' },
          { id: 'phone', regex: REGEX.PHONE, message: 'Please enter a valid phone number.' }
      ]);
  </script>
</body>

</html>
