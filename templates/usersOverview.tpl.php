<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/config.php';

/**
 * @param array<int, array<string, mixed>> $users
 */
function drawUsersOverview(array $users): void
{
    ?>
        <main id="users-list-main">
            <h1>Users</h1>

            <p>Check and update the status of our users</p>

            <input type="text" id="user-search" placeholder="Search users">

            <section id="users-list">
                <?php foreach ($users as $us) {
                    $photoUrl = !empty($us['photo_path']) ? USER_PHOTOS_WEB_DIR . ltrim((string)$us['photo_path'], '/') : './images/profilePlaceholder.png';
                    $roleCapitalized = ucfirst((string)$us['role']);
                    $statusText = $us['active'] ? 'Active' : 'Inactive';
                    ?>
                    <article class="user-overview-card" onclick="window.location.href = 'profile.php?id=<?= (int)$us['id'] ?>'">
                        <div class="user-info">
                            <img src="<?= htmlspecialchars($photoUrl, ENT_QUOTES, 'UTF-8') ?>" alt="User Photo" class="user-photo">
                            <h3><?= htmlspecialchars((string)$us['name']) ?></h3>
                            <p><strong>Username:</strong> <?= htmlspecialchars((string)$us['username']) ?></p>
                            <p><strong>Role:</strong> <?= htmlspecialchars($roleCapitalized) ?></p>
                            <?php if ($us['role'] === 'member') { ?>
                                <p><strong>Plan:</strong> <?= htmlspecialchars((string)($us['plan_name'] ?? 'None')) ?></p>
                            <?php } ?>
                            <p><strong>Status:</strong> <?= htmlspecialchars($statusText) ?></p>
                        </div>
                        <div class="user-actions">
                            <?php if ($us['role'] !== 'admin') { ?>
                                <form action="./actions/elevate_user_action.php" method="POST" onclick="event.stopPropagation();">
                                    <input type="hidden" name="user_id" value="<?= (int)$us['id'] ?>">
                                    <button type="submit" class="button2">Elevate to Admin</button>
                                </form>
                            <?php } ?>
                            <form action="./actions/<?= $us['active'] ? 'deactivate' : 'activate' ?>_user_action.php" method="POST" onclick="event.stopPropagation();">
                                <input type="hidden" name="user_id" value="<?= (int)$us['id'] ?>">
                                <button type="submit" class="button2"><?= $us['active'] ? 'Deactivate' : 'Activate' ?></button>
                            </form>
                            <form action="./actions/delete_user_action.php" method="POST" onclick="event.stopPropagation();">
                                <input type="hidden" name="user_id" value="<?= (int)$us['id'] ?>">
                                <button type="submit" class="button2">Delete</button>
                            </form>
                        </div>
                    </article>
                <?php } ?>
            </section>
        </main>
    <?php
}

function drawUsersOverviewSearchScript(): void
{
    ?>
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
                                        <form action="./actions/elevate_user_action.php" method="POST" onclick="event.stopPropagation();">
                                            <input type="hidden" name="user_id" value="${us.id}">
                                            <button type="submit" class="button2">Elevate to Admin</button>
                                        </form>`;
                                }

                                actionsHtml += `
                                    <form action="./actions/${parseInt(us.active) ? 'deactivate' : 'activate'}_user_action.php" method="POST" onclick="event.stopPropagation();">
                                        <input type="hidden" name="user_id" value="${us.id}">
                                        <button type="submit" class="button2">${parseInt(us.active) ? 'Deactivate' : 'Activate'}</button>
                                    </form>
                                    <form action="./actions/delete_user_action.php" method="POST" onclick="event.stopPropagation();">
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
    <?php
}
