<?php
$me = user();
$current = basename($_SERVER['SCRIPT_NAME']);
$activeCollection = $current === 'browse.php' ? ($categoryName ?? '') : '';
$navLinks = [
    ['index.php', 'Home', $current === 'index.php'],
    ['browse.php?collection=Casual', 'Casual Wear', $activeCollection === 'Casual'],
    ['browse.php?collection=Fancy', 'Fancy Wear', $activeCollection === 'Fancy'],
    ['browse.php?collection=Formal', 'Formal Wear', $activeCollection === 'Formal'],
    ['journal.php', 'The Journal', in_array($current, ['journal.php', 'article.php'], true)],
    ['how.php', 'How it works', $current === 'how.php'],
    ['contact.php', 'Contact', $current === 'contact.php']
];
?>
<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>
            <?= e($title ?? 'ReWear') ?> | REWEAR.
        </title>
        <link rel="stylesheet" href="assets/css/style.css?v=20261213d">
        <link rel="stylesheet" href="assets/css/interface.css?v=20261213d">
        <script src="assets/js/search.js?v=20261213d" defer></script>
        <script src="assets/js/reveal.js?v=20261213d" defer></script>
        <?php if ($current === 'index.php'): ?>
            <link rel="stylesheet" href="assets/css/home.css?v=20261213d">
            <script src="assets/js/slideshow.js?v=20261213d" defer>
            </script>
        <?php endif; ?>
        <link rel="stylesheet" href="assets/css/signature.css?v=20261213d">
        <link rel="stylesheet" href="assets/css/header.css?v=20261213d">
        <script src="assets/js/main.js?v=20261213d" defer>
        </script>
    </head>
    <body class="page-<?= e(pathinfo($current, PATHINFO_FILENAME)) ?>">
        <div class="announcement rewear-announcement">
            THE CIRCULAR WARDROBE <span>·</span> BUY <span>·</span> RENT <span>·</span> EXCHANGE
        </div>
        <header class="topbar rewear-header">
            <nav class="nav" aria-label="Main navigation">
                <a class="signature-lockup" href="index.php" aria-label="ReWear — Home">
                    <img class="signature-monogram" src="assets/brand-monogram.png" alt="" width="120" height="72">
                    <span class="signature-wordmark">
                        <span class="signature-name">ReWear</span>
                        <span class="signature-tagline">THE CIRCULAR WARDROBE</span>
                    </span>
                </a>
                <button class="mobile-toggle" type="button" aria-expanded="false" aria-controls="navlinks">
                    <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <span class="header-sr-only">Menu</span>
                </button>
                <div class="links" id="navlinks">
                    <?php foreach ($navLinks as [$url, $label, $active]): ?>
                        <a class="<?= $active ? 'active' : '' ?>" href="<?= e($url) ?>"<?= $active ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
                    <?php endforeach; ?>
                    <a class="mobile-all-pieces" href="browse.php">All pieces</a>
                </div>
                <div class="nav-actions">
                    <button class="nav-search header-icon" id="open-search" type="button" aria-label="Search wardrobe" title="Search wardrobe" aria-haspopup="dialog">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.8"/><path d="m15.7 15.7 5.1 5.1"/></svg>
                    </button>
                    <a class="header-icon" href="<?= $me ? 'dashboard.php' : 'login.php' ?>" aria-label="Customer account" title="Customer account">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="7" r="3.5"/><path d="M4.5 21v-2.5a7.5 7.5 0 0 1 15 0V21z"/></svg>
                    </a>
                    <a class="header-icon" href="requests.php" aria-label="My buy, rent and exchange requests" title="My requests">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 8h14l1.3 13H3.7L5 8Z"/><path d="M9 9V5.5a3 3 0 0 1 6 0V9"/></svg>
                    </a>
                    <a class="header-icon header-list" href="sell.php" aria-label="List an item" title="List an item">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                    </a>
                    <div class="header-session">
                        <?php if ($me): ?>
                            <details class="account">
                                <summary><?= e(explode(' ', $me['full_name'])[0]) ?> ▾</summary>
                                <div class="account-menu">
                                    <a href="dashboard.php">Customer panel</a>
                                    <a href="account.php">Account settings</a>
                                    <a href="sell.php">List an item</a>
                                    <a href="requests.php">My requests</a>
                                    <a href="messages.php">Messages</a>
                                    <?php if ($me['role'] === 'admin'): ?>
                                        <a href="admin.php">Admin panel</a>
                                    <?php endif; ?>
                                    <form method="post" action="action.php">
                                        <?= csrf() ?>
                                        <input type="hidden" name="action" value="logout">
                                        <button type="submit">Sign out</button>
                                    </form>
                                </div>
                            </details>
                        <?php else: ?>
                            <a class="nav-login" href="login.php">Sign in ↗</a>
                        <?php endif; ?>
                    </div>
                </div>
            </nav>
        </header>
        <dialog class="wardrobe-search" id="wardrobe-search" aria-labelledby="search-title">
            <div class="search-heading">
                <div><p class="eyebrow">REWEAR / DISCOVER</p><h2 id="search-title">Find your next piece.</h2></div>
                <button type="button" id="close-search" class="search-close" aria-label="Close search">×</button>
            </div>
            <form class="wardrobe-search-form" action="browse.php" method="get">
                <input type="search" id="wardrobe-query" name="q" placeholder="Search dresses, formal sets, knitwear..." aria-label="Search products" autocomplete="off">
                <button class="btn" type="submit">Search ↗</button>
            </form>
            <div class="search-quick"><a href="browse.php?collection=Fancy">Fancy Wear</a><a href="browse.php?collection=Formal">Formal Wear</a><a href="browse.php?collection=Casual">Casual Wear</a></div>
            <p class="search-status" id="search-status" role="status">Discover the wardrobe</p>
            <div class="search-results-list" id="search-results"></div>
            <a class="text-link" id="search-all" href="browse.php">View all matching pieces ↗</a>
        </dialog>
        <?php
        if (isset($_SESSION['flash'])):
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        ?>
        <div class="wrap flash <?= e($f[1]) ?>" role="status">
            <?= e($f[0]) ?>
        </div>
    <?php endif; ?>
