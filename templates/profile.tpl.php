<?php
declare(strict_types=1);

/**
 * @param array<string, mixed> $user
 * @param array<string, mixed>|null $trainerData
 * @param array<string, mixed> $memberData
 * @param array<int, array<string, mixed>> $allPlans
 */
function drawProfile(
    array $user,
    string $profilePicture,
    int $targetUserId,
    bool $permission,
    string $role,
    ?array $trainerData,
    array $memberData,
    string $planName,
    array $allPlans,
    ?string $jsonData,
    ?string $date
): void {
    $trainerData = $trainerData ?? [];
?>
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
          <form action="<?= htmlspecialchars(ltw_web_asset('actions/edit_profile_action.php'), ENT_QUOTES, 'UTF-8') ?>" id="edit-profile-form" method="POST" enctype="multipart/form-data">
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
<?php
}
