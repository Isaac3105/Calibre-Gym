<?php
    declare(strict_types=1);

    require_once(__DIR__ . '/api/dbConnection.php');
    require_once(__DIR__ . '/api/user.php');
    require_once(__DIR__ . '/includes/config.php');
    
    session_start();
    
    if (!isset($_SESSION["user_id"])) {
        header('Location: ./logIn.php');
        exit();
    }
    
    $db = getDatabaseConnection();
    $userId = (int)$_SESSION["user_id"];
    $user = getUserById($db, $userId);
    
    if (!is_array($user) || $user['role'] !== 'admin') {
        header('Location: ./index.php');
        exit();
    }
    
    $profilePicture = !empty($user["photo_path"]) ? USER_PHOTOS_WEB_DIR . ltrim($user["photo_path"], '/') : "./images/profilePlaceholder.png";
    $userRole = $user["role"] ?? "";
    
    $stmt = $db->query('
        SELECT u.*, p.name as plan_name 
        FROM users u 
        LEFT JOIN members m ON u.id = m.user_id 
        LEFT JOIN plans p ON m.plan_id = p.id 
        ORDER BY u.name ASC
    ');
    $users = $stmt->fetchAll();
    
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <link rel="stylesheet" href="./css/reset.css">
        <link rel="stylesheet" href="./css/base.css">
        <link rel="stylesheet" href="./css/components.css">
        <link rel="stylesheet" href="./css/pages/userOverview.css">
        <link rel="stylesheet" href="./css/responsive.css">

        <script src="./js/components.js" defer></script>
        
        <title>Calibre Gymnasium - Users</title>
    </head>

    <body>
        <c-header profilePhoto="<?=$profilePicture?>" userRole="<?=$userRole?>"></c-header>
        <main id="users-list-main">
            <h1>Users</h1>

            <p>Check and update the status of our users</p>

            <input type="text" id="user-search" placeholder="Search users">

            <section id="users-list">
                <?php foreach ($users as $us): ?>
                    <?php 
                        $photoUrl = !empty($us["photo_path"]) ? USER_PHOTOS_WEB_DIR . ltrim($us["photo_path"], '/') : "./images/profilePlaceholder.png";
                        $roleCapitalized = ucfirst($us["role"]);
                        $statusText = $us["active"] ? 'Active' : 'Inactive';
                    ?>
                    <article class="user-overview-card" onclick="window.location.href = 'profile.php?id=<?=$us['id']?>'">
                        <div class="user-info">
                            <img src="<?=$photoUrl?>" alt="User Photo" class="user-photo">
                            <h3><?=htmlspecialchars($us["name"])?></h3>
                            <p><strong>Username:</strong> <?=htmlspecialchars($us["username"])?></p>
                            <p><strong>Role:</strong> <?=$roleCapitalized?></p>
                            <?php if ($us["role"] === 'member'): ?>
                                <p><strong>Plan:</strong> <?=htmlspecialchars($us["plan_name"] ?? 'None')?></p>
                            <?php endif; ?>
                            <p><strong>Status:</strong> <?=$statusText?></p>
                        </div>
                        <div class="user-actions">
                            <?php if ($us["role"] !== 'admin'): ?>
                                <form action="php/elevate_user_action.php" method="POST" onclick="event.stopPropagation();">
                                    <input type="hidden" name="user_id" value="<?=$us['id']?>">
                                    <button type="submit" class="button2">Elevate to Admin</button>
                                </form>
                            <?php endif; ?>
                            <form action="php/<?=$us["active"] ? 'deactivate' : 'activate'?>_user_action.php" method="POST" onclick="event.stopPropagation();">
                                <input type="hidden" name="user_id" value="<?=$us['id']?>">
                                <button type="submit" class="button2"><?=$us["active"] ? 'Deactivate' : 'Activate'?></button>
                            </form>
                            <form action="php/delete_user_action.php" method="POST" onclick="event.stopPropagation();">
                                <input type="hidden" name="user_id" value="<?=$us['id']?>">
                                <button type="submit" class="button2">Delete</button>
                            </form>
                        </div>
                    </article>
                <?php endforeach; ?>
            </section>
        </main>
        <c-footer></c-footer>

        <script>
            const searchBar = document.getElementById("user-search");
            const results = document.getElementById("users-list");
            let timeoutId;

            searchBar.addEventListener("input", () => {
                const current = searchBar.value.trim();
                clearTimeout(timeoutId);

                timeoutId = setTimeout(() => {
                    fetch(`./api/searchUsers.php?query=${encodeURIComponent(current)}`)
                        .then(response => response.json())
                        .then(data => {
                            results.innerHTML = '';
                            data.forEach(us => {
                                const userCard = document.createElement("article");
                                userCard.className = "user-overview-card";
                                userCard.onclick = () => window.location.href = `profile.php?id=${us.id}`;
                                
                                const roleCapitalized = us.role.charAt(0).toUpperCase() + us.role.slice(1);
                                const planHtml = us.role === 'member' ? `<p><strong>Plan:</strong> ${us.plan_name || 'None'}</p>` : '';
                                const statusText = parseInt(us.active) ? 'Active' : 'Inactive';
                                
                                let actionsHtml = '';
                                if (us.role !== 'admin') {
                                    actionsHtml += `
                                        <form action="php/elevate_user_action.php" method="POST" onclick="event.stopPropagation();">
                                            <input type="hidden" name="user_id" value="${us.id}">
                                            <button type="submit" class="button2">Elevate to Admin</button>
                                        </form>`;
                                }
                                
                                actionsHtml += `
                                    <form action="php/${parseInt(us.active) ? 'deactivate' : 'activate'}_user_action.php" method="POST" onclick="event.stopPropagation();">
                                        <input type="hidden" name="user_id" value="${us.id}">
                                        <button type="submit" class="button2">${parseInt(us.active) ? 'Deactivate' : 'Activate'}</button>
                                    </form>
                                    <form action="php/delete_user_action.php" method="POST" onclick="event.stopPropagation();">
                                        <input type="hidden" name="user_id" value="${us.id}">
                                        <button type="submit" class="button2">Delete</button>
                                    </form>`;

                                userCard.innerHTML = `
                                    <div class="user-info">
                                        <img src="${us.photo_url}" alt="User Photo" class="user-photo">
                                        <h3>${us.name}</h3>
                                        <p><strong>Username:</strong> ${us.username}</p>
                                        <p><strong>Role:</strong> ${roleCapitalized}</p>
                                        ${planHtml}
                                        <p><strong>Status:</strong> ${statusText}</p>
                                    </div>
                                    <div class="user-actions">
                                        ${actionsHtml}
                                    </div>
                                `;
                                results.appendChild(userCard);
                            });
                        })
                        .catch(error => console.error("Error searching for users:", error));
                }, 300)
                
            });
        </script>
    </body>
</html>