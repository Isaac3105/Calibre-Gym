<?php
    declare(strict_types=1);

    require_once(__DIR__ . '/api/dbConnection.php');
    require_once(__DIR__ . '/api/user.php');
    require_once(__DIR__ . '/api/request.php');
    require_once(__DIR__ . '/includes/config.php');
    
    session_start();
    
    $user;    
    $profilePicture = "";
    if (isset($_SESSION["user_id"])) {
        $userId = $_SESSION["user_id"];
        $db = getDatabaseConnection();
        $user = getUserById($db, $userId);
        $profilePicture = !empty($user["photo_path"]) ? USER_PHOTOS_WEB_DIR . ltrim($user["photo_path"], '/') : "./images/profilePlaceholder.png";
        
        if ($user['role'] !== 'admin') {
            header('Location: ./index.php');
            exit();
        }
        
        $pendingRequests = getPendingRequests($db);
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
  <link rel="stylesheet" href="./css/pages/adminDashboard.css" />
  <link rel="stylesheet" href="./css/responsive.css" />
  <script src="./js/components.js" defer></script>
  <title>Admin Dashboard</title>
</head>

<body>
  <c-header profilePhoto="<?=$profilePicture?>" userRole="<?=$user['role']?>"></c-header>

  <main id="admin-dashboard-main">
    <h1>Dashboard</h1>
    
    <section id="admin-dashboard-card">
        <h2>Account Requests</h2>
        <?php if (empty($pendingRequests)): ?>
            <section id="no-requests">
                <p>No pending requests at the moment.</p>
            </section>
        <?php else: ?>
            <section id="requests-container">
                <table id="requests-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Request Type</th>
                            <th>Requested At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pendingRequests as $request): ?>
                            <tr>
                                <td><?= htmlspecialchars($request['name']) ?></td>
                                <td><?= htmlspecialchars($request['username']) ?></td>
                                <td><?= htmlspecialchars($request['email']) ?></td>
                                <td><?= htmlspecialchars($request['role']) ?></td>
                                <td><?= htmlspecialchars($request['request_type']) ?></td>
                                <td><?= htmlspecialchars($request['requested_at']) ?></td>
                                <td class="actions">
                                    <form method="POST" action="./php/request_action.php" style="display: inline;">
                                        <input type="hidden" name="request_id" value="<?= $request['id'] ?>">
                                        <input type="hidden" name="user_id" value="<?= $request['user_id'] ?>">
                                        <button type="submit" name="action" value="approve" class="btn-approve">✔</button>
                                        <button type="submit" name="action" value="reject" class="btn-reject">✗</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </section>
        <?php endif; ?>

        <div id="dashboard-actions">
            <c-button1 textvalue="Back to Profile" onclick="window.location.href='./profile.php';"></c-button1>
        </div>
    </section>
  </main>
  
  <c-footer></c-footer>
</body>

</html>
