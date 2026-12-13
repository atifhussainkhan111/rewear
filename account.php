<?php
require __DIR__ . '/includes/bootstrap.php';
$u = require_user();
$title = 'Account settings';
$application = one('SELECT status FROM admin_applications WHERE user_id=?', [$u['user_id']]);
require __DIR__ . '/includes/header.php';
?>
<main class="wrap page-space">
    <div class="page-heading">
        <p class="eyebrow">MEMBER SPACE / SECURITY</p>
        <h1>Account <em>settings.</em></h1>
        <p><?= e($u['full_name']) ?> · <?= e($u['email']) ?></p>
    </div>
    <div class="tabs">
        <a href="dashboard.php">Customer panel</a>
        <?php if ($u['role'] === 'admin'): ?>
            <a href="admin.php">Admin panel</a>
        <?php endif; ?>
        <a class="selected" href="account.php">Account settings</a>
    </div>
    <?php if ($application): ?>
        <section class="panel section"><h3>Administrator application</h3><p>Status: <?= e($application['status']) ?></p></section>
    <?php endif; ?>
    <section class="panel account-settings">
        <h2>Change password</h2>
        <form method="post" action="action.php" class="stack">
            <?= csrf() ?>
            <input type="hidden" name="action" value="change_password">
            <label>
                Current password
                <input type="password" name="current_password" autocomplete="current-password" required>
            </label>
            <label>
                New password
                <input type="password" name="new_password" minlength="8" maxlength="72" autocomplete="new-password" required>
            </label>
            <label>
                Confirm new password
                <input type="password" name="confirm" minlength="8" maxlength="72" autocomplete="new-password" required>
            </label>
            <button class="btn">Update password</button>
        </form>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
