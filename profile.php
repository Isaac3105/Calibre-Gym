<?php
    require_once(__DIR__ . '/api/dbConnection.php');
    require_once(__DIR__ . '/api/user.php');
    
    session_start();
    
    $user;    
    $profilePicture = "";
    if (isset($_SESSION["user_id"])) {
        $userId = $_SESSION["user_id"];
        $db = getDatabaseConnection();
        $user = getUserById($db, $userId);
        $profilePicture = $user["photo_path"] ?? "./images/profilePlaceholder.png";
    } else {
        header('Location: ./logIn.php');
        exit();
    }
    $role = $user["role"];
    $trainerData = null;
    if ($role === "trainer") {
        $stmt = $db->prepare('SELECT bio, specializations, certifications FROM trainers WHERE user_id = ?');
        $stmt->execute([$userId]);
        $trainerData = $stmt->fetch();
    } else if ($role === "member") {
        $stmt = $db->prepare('SELECT m.plan_id, p.name as plan_name FROM members m JOIN plans p ON m.plan_id = p.id WHERE m.user_id = ?');
        $stmt->execute([$userId]);
        $memberData = $stmt->fetch();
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
      });
    </script>
</head>

<body>
  <c-header profilePhoto="<?=$profilePicture?>"></c-header>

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
            User Profile for <?=htmlspecialchars($user['username'])?>
          </p>
        </section>
      </article>
      <section id="profile-stats" aria-label="Professional details">
        <section id="specializations">
          <h4 id="specializations-title">Account Details:</h4>
          <ul>
            <li>Email: <?=htmlspecialchars($user['email'])?></li>
            <li>Phone: <?=htmlspecialchars($user['phone'] ?? 'N/A')?></li>
            <?php if ($role === 'member' && !empty($planName)): ?>
            <li>Plan: <?=htmlspecialchars($planName)?></li>
            <?php endif; ?>
          </ul>
        </section>
      </section>
      <section id="profile-details" aria-labelledby="contact-title">
        <h2 id="contact-title">Get in contact</h2>
        <dl>
          <dt>Email</dt>
          <dd><?=htmlspecialchars($user['email'])?></dd>
          <dt>Number</dt>
          <dd><?=htmlspecialchars($user['phone'] ?? 'N/A')?></dd>
        </dl>
      </section>
      <div id="edit-profile">
        <?php if ($user['role'] === 'admin'): ?>
          <c-button1 textvalue="Account Requests" onclick="window.location.href='./adminDashboard.php';"></c-button1>
        <?php endif; ?>
        <form action="php/logout_action.php"><button type="submit" class="button1">Logout</button></form>
        <button id="edit-profile-button" class="button1">Edit</button>
        <dialog id="edit-pop-up">
          <form action="php/edit_profile_action.php" id="edit-profile-form" method="POST">
            <h2>Edit Profile</h2>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="text" id="email" name="email" placeholder="Edit your email" value="<?=htmlspecialchars($user['email'] ?? '')?>" required>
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
    </section>
  </main>
  
  <c-footer></c-footer>
</body>

</html>
