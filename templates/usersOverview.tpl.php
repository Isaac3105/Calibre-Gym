<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/config.php';

function drawUsersOverview(array $users): void
{
    ?>
        <main id="users-list-main">
            <h1>Users</h1>

            <p>Check and update the status of our users</p>

            <input type="text" id="user-search" placeholder="Search users">

            <section id="users-list">
                <?php foreach ($users as $us) {
                    $photoUrl = !empty($us['photo_path']) ? USER_PHOTOS_WEB_DIR . ltrim((string)$us['photo_path'], '/') : ltw_web_asset('images/profilePlaceholder.png');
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
                                <form action="<?= htmlspecialchars(ltw_web_asset('actions/elevate_user_action.php'), ENT_QUOTES, 'UTF-8') ?>" method="POST" onclick="event.stopPropagation();">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="user_id" value="<?= (int)$us['id'] ?>">
                                    <button type="submit" class="button2">Elevate to Admin</button>
                                </form>
                            <?php } ?>
                            <form action="<?= htmlspecialchars(ltw_web_asset('actions/' . ($us['active'] ? 'deactivate' : 'activate') . '_user_action.php'), ENT_QUOTES, 'UTF-8') ?>" method="POST" onclick="event.stopPropagation();">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                <input type="hidden" name="user_id" value="<?= (int)$us['id'] ?>">
                                <button type="submit" class="button2"><?= $us['active'] ? 'Deactivate' : 'Activate' ?></button>
                            </form>
                            <form action="<?= htmlspecialchars(ltw_web_asset('actions/delete_user_action.php'), ENT_QUOTES, 'UTF-8') ?>" method="POST" onclick="event.stopPropagation();">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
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
            function escapeHTML(str) {
                if (!str) return '';
                return str.replace(/[&<>'"]/g, 
                    tag => ({
                        '&': '&amp;',
                        '<': '&lt;',
                        '>': '&gt;',
                        "'": '&#39;',
                        '"': '&quot;'
                    }[tag] || tag)
                );
            }

            const LTW_PREFIX = <?= json_encode(ltw_web_prefix(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
            const CSRF_TOKEN = <?= json_encode($_SESSION['csrf_token'] ?? '', JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
            const searchBar = document.getElementById("user-search");
            const results = document.getElementById("users-list");
            let timeoutId;

            searchBar.addEventListener("input", () => {
                const current = searchBar.value.trim();
                clearTimeout(timeoutId);

                timeoutId = setTimeout(() => {
                    fetch(`${LTW_PREFIX}api/searchUsers.php?query=${encodeURIComponent(current)}`)
                        .then(response => response.json())
                        .then(data => {
                            results.innerHTML = '';
                            data.forEach(us => {
                                const userCard = document.createElement("article");
                                userCard.className = "user-overview-card";
                                userCard.onclick = () => window.location.href = `profile.php?id=${us.id}`;

                                const roleCapitalized = us.role.charAt(0).toUpperCase() + us.role.slice(1);
                                const planHtml = us.role === 'member' ? `<p><strong>Plan:</strong> ${escapeHTML(us.plan_name || 'None')}</p>` : '';
                                const statusText = parseInt(us.active) ? 'Active' : 'Inactive';

                                let actionsHtml = '';
                                if (us.role !== 'admin') {
                                    actionsHtml += `
                                        <form action="${LTW_PREFIX}actions/elevate_user_action.php" method="POST" onclick="event.stopPropagation();">
                                            <input type="hidden" name="csrf_token" value="${escapeHTML(CSRF_TOKEN)}">
                                            <input type="hidden" name="user_id" value="${us.id}">
                                            <button type="submit" class="button2">Elevate to Admin</button>
                                        </form>`;
                                }

                                actionsHtml += `
                                    <form action="${LTW_PREFIX}actions/${parseInt(us.active) ? 'deactivate' : 'activate'}_user_action.php" method="POST" onclick="event.stopPropagation();">
                                        <input type="hidden" name="csrf_token" value="${escapeHTML(CSRF_TOKEN)}">
                                        <input type="hidden" name="user_id" value="${us.id}">
                                        <button type="submit" class="button2">${parseInt(us.active) ? 'Deactivate' : 'Activate'}</button>
                                    </form>
                                    <form action="${LTW_PREFIX}actions/delete_user_action.php" method="POST" onclick="event.stopPropagation();">
                                        <input type="hidden" name="csrf_token" value="${escapeHTML(CSRF_TOKEN)}">
                                        <input type="hidden" name="user_id" value="${us.id}">
                                        <button type="submit" class="button2">Delete</button>
                                    </form>`;

                                userCard.innerHTML = `
                                    <div class="user-info">
                                        <img src="${escapeHTML(us.photo_url)}" alt="User Photo" class="user-photo">
                                        <h3>${escapeHTML(us.name)}</h3>
                                        <p><strong>Username:</strong> ${escapeHTML(us.username)}</p>
                                        <p><strong>Role:</strong> ${escapeHTML(roleCapitalized)}</p>
                                        ${planHtml}
                                        <p><strong>Status:</strong> ${escapeHTML(statusText)}</p>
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
