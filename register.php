<?php
require __DIR__ . '/includes/bootstrap.php';
$title = 'Create account';
require __DIR__ . '/includes/header.php';
?>
<main class="wrap page-space auth-layout">
    <div class="auth-art">
        <p class="eyebrow">
            JOIN THE CIRCULAR WARDROBE
        </p>
        <h1>
            Make room<br>for <em>more.</em>
        </h1>
        <p>
            Join the community making fashion go further.
        </p>
        <img src="assets/photos/collection/burgundy-lace-ruffle.webp" alt="Burgundy lace gown">
    </div>
    <div class="panel auth-form">
        <p class="eyebrow">
            YOUR NEXT CHAPTER
        </p>
        <h2>
            Create an account
        </h2>
        <form class="stack" method="post" action="action.php">
            <?= csrf() ?>
            <input type="hidden" name="action" value="register">
            <input type="hidden" name="next" value="<?= ($_GET['next'] ?? '') === 'sell' ? 'sell' : '' ?>">
            <label>
                Full name
                <input name="name" required maxlength="100" autocomplete="name">
            </label>
            <label>
                Email
                <input name="email" required type="email" maxlength="150" autocomplete="email">
            </label>
            <label>
                Password
                <input name="password" type="password" required minlength="8" autocomplete="new-password">
                <small>At least 8 characters.</small>
            </label>
            <label>
                Confirm password
                <input name="confirm" type="password" required minlength="8" autocomplete="new-password">
            </label>
            <label>
                Account type
                <select name="account_type" id="account-type">
                    <option value="user">Customer account</option>
                    <option value="admin">Apply for administrator account</option>
                </select>
                <small>Administrator access requires approval from the main administrator.</small>
            </label>
            <button class="btn">
                Create account ↗
            </button>
        </form>
        <p>
            Already a member? <a class="text-link" href="login.php">Sign in</a>
        </p>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
