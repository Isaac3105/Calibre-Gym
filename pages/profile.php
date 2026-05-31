<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap_pages.php';
$session = new Session();

    require_once(__DIR__ . '/../api/dbConnection.php');
    require_once(__DIR__ . '/../api/user.php');
    require_once(__DIR__ . '/../includes/config.php');
    require_once(__DIR__ . '/../api/lesson.php');
    require_once(__DIR__ . '/../templates/common.tpl.php');
    require_once(__DIR__ . '/../templates/profile.tpl.php');
    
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

    $loggedInProfilePicture = !empty($loggedInUser['photo_path']) ? USER_PHOTOS_WEB_DIR . ltrim($loggedInUser['photo_path'], '/') : ltw_web_asset('images/profilePlaceholder.png');
    $profilePicture = !empty($user['photo_path']) ? USER_PHOTOS_WEB_DIR . ltrim($user['photo_path'], '/') : ltw_web_asset('images/profilePlaceholder.png');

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

    drawHtmlHead('Profile', ['css/pages/profile.css', 'css/pages/groupCalendar.css'], 'en', function () use ($permission): void { ?>
  <script>
      document.addEventListener("DOMContentLoaded", () => {
        const editButton = document.getElementById("edit-profile-button");
        const cancelButton = document.getElementById("cancel-pop-up");
        const popUp = document.getElementById("edit-pop-up");

        if (editButton && cancelButton && popUp) {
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
        }

        <?php if ($permission): ?>
        const userPhoto = document.getElementById("user-photo");
        const profilePhotoInput = document.getElementById("profile_photo");

        if (userPhoto && profilePhotoInput) {
        userPhoto.style.cursor = 'pointer';
        userPhoto.title = 'Click to update profile photo';

        userPhoto.addEventListener('click', () => {
          profilePhotoInput.click();
          const dialog = document.getElementById("edit-pop-up");
          if (dialog) dialog.showModal();
        });
        }
        <?php endif; ?>
      });
    </script>
<?php });
    require_once __DIR__ . '/../includes/header_session.php';
    $navUserBadge = ltw_header_nav_badge($db, $loggedInUser);
    drawPageStart('', $loggedInProfilePicture, $loggedInUser['role'], $navUserBadge);
?>

  <?php drawProfile(
    $user,
    $profilePicture,
    $targetUserId,
    $permission,
    $role,
    is_array($trainerData) ? $trainerData : null,
    $memberData,
    $planName,
    $allPlans,
    $jsonData ?? null,
    $date ?? null
  ); ?>



<?php
drawPageEnd(static function (): void { ?>
  <script type="module">
      import { REGEX } from <?= json_encode(ltw_web_asset('js/validationRegex.js'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
      import { setupValidation } from <?= json_encode(ltw_web_asset('js/formValidation.js'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

      setupValidation('edit-profile-form', [
          { id: 'username', regex: REGEX.USERNAME, message: 'Username must be 3-16 characters and contain only letters, numbers, and underscores.' },
          { id: 'email', regex: REGEX.EMAIL, message: 'Please enter a valid email address.' },
          { id: 'password', regex: REGEX.PASSWORD_SIMPLE, message: 'Password must be at least 8 characters long and contain at least one letter and one number.' },
          { id: 'phone', regex: REGEX.PHONE, message: 'Please enter a valid phone number.' }
      ]);
  </script>
<?php });
