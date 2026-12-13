<?php
require __DIR__ . '/includes/bootstrap.php';
$title = 'Sign in';
$admin = isset($adminLogin) && $adminLogin;
$next = $_GET['next'] ?? '';
if (!in_array($next, ['item', 'sell'], true)) {
    $next = '';
}
$id = (int)($_GET['id'] ?? 0);
require __DIR__ . '/includes/header.php';
?>
<main class="wrap page-space auth-layout">
    <div class="auth-art">
        <p class="eyebrow">
            REWEAR / <?= $admin ? 'ADMINISTRATION' : 'MEMBERS' ?>
        </p>
        <h1>
            Good style.<br><em>Better stories.</em>
        </h1>
        <p>
            Wear it. Love it. Rewear it.
        </p>
        <img src="assets/photos/collection/ivory-pleated-skirt-suit.webp" alt="Ivory formal ensemble">
    </div>
    <div class="panel auth-form">
        <p class="eyebrow">
            <?= $admin ? 'RESTRICTED ACCESS' : 'WELCOME BACK' ?>
        </p>
        <h2>
            <?= $admin ? 'Admin sign in' : 'Sign in' ?>
        </h2>
        <form class="stack" method="post" action="action.php">
            <?= csrf() ?>
            <input type="hidden" name="action" value="login">
            <input type="hidden" name="admin" value="<?= $admin ? '1' : '0' ?>">
            <input type="hidden" name="next" value="<?= e($next) ?>">
            <input type="hidden" name="id" value="<?= $id ?>">
            <label>
                Email
                <input name="email" type="email" required autocomplete="username">
            </label>
            <label>
                Password
                <input name="password" type="password" required autocomplete="current-password">
            </label>
            <button class="btn">
                Sign in ↗
            </button>
        </form>
        <?php if (!$admin): ?>
            <p>
                New to REWEAR? <a class="text-link" href="register.php<?= $next === 'sell' ? '?next=sell' : '' ?>">Create an account</a>
            </p>
            <p><a class="btn outline" href="admin-login.php">Administrator sign in ↗</a></p>
        <?php else: ?>
            <p>
                <a class="text-link" href="login.php">Regular user login</a> · <a class="text-link" href="register.php">Apply for admin access</a>
            </p>
        <?php endif; ?>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
