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
        <form action="php/logout_action.php"><button type="submit" class="button1">Logout</button></form>
        <c-button1 textvalue="Edit"></c-button1>
        <c-button1 textvalue="Submit"></c-button1>
        <?php if ($user['role'] === 'admin'): ?>
          <c-button1 textvalue="Account Requests" onclick="window.location.href='./adminDashboard.php';"></c-button1>
        <?php endif; ?>
      </div>
    </section>
  </main>
  
  <c-footer></c-footer>
</body>

</html>
