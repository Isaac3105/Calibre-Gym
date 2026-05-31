<?php
declare(strict_types=1);

function drawAdminDashboard(array $pendingRequests): void
{
    ?>
  <main id="admin-dashboard-main">
    <h1>Dashboard</h1>

    <section id="admin-dashboard-card">
        <h2>Account Requests</h2>
        <?php if (empty($pendingRequests)) { ?>
            <section id="no-requests">
                <p>No pending requests at the moment.</p>
            </section>
        <?php } else { ?>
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
                        <?php foreach ($pendingRequests as $request) { ?>
                            <tr>
                                <td><?= htmlspecialchars((string)$request['name'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string)$request['username'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string)$request['email'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string)$request['role'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string)$request['request_type'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string)$request['requested_at'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td class="actions">
                                    <form method="POST" action="<?= htmlspecialchars(ltw_web_asset('actions/request_action.php'), ENT_QUOTES, 'UTF-8') ?>" style="display: inline;">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="request_id" value="<?= (int)$request['id'] ?>">
                                        <input type="hidden" name="user_id" value="<?= (int)$request['user_id'] ?>">
                                        <button type="submit" name="action" value="approve" class="btn-approve">✔</button>
                                        <button type="submit" name="action" value="reject" class="btn-reject">✗</button>
                                    </form>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </section>
        <?php } ?>

        <div id="dashboard-actions">
            <c-button1 textvalue="Back to Profile" onclick="window.location.href='profile.php';"></c-button1>
        </div>
    </section>
  </main>
    <?php
}
