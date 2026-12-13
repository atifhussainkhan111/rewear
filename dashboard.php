<?php
require __DIR__ . '/includes/bootstrap.php';
$u = require_user();
$uid = $u['user_id'];
$title = 'My dashboard';
$items = rows('SELECT l.*,c.name AS category FROM listings l JOIN categories c ON l.category_id=c.category_id WHERE seller_id=? ORDER BY listing_id DESC', [$uid]);
$pendingCount = count(array_filter($items, function ($item) {
    return $item['moderation'] === 'Pending';
}));
$incoming = one("SELECT COUNT(*) AS n FROM item_requests r JOIN listings l ON l.listing_id=r.listing_id WHERE l.seller_id=? AND r.request_status='Pending'", [$uid])['n'];
$outgoing = one('SELECT COUNT(*) AS n FROM item_requests WHERE requester_id=?', [$uid])['n'];
require __DIR__ . '/includes/header.php';
?>
<main class="wrap page-space">
    <div class="section-heading page-heading">
        <div>
            <p class="eyebrow">
                MEMBER SPACE / MY WARDROBE
            </p>
            <h1>
                Hello, <em><?= e(explode(' ', $u['full_name'])[0]) ?>.</em>
            </h1>
            <p>
                Manage the pieces you share and the ones you discover.
            </p>
        </div>
        <a class="btn" href="sell.php">+ New listing</a>
    </div>
    <div class="three stats">
        <div class="panel">
            <span>MY LISTINGS</span><strong><?= count($items) ?></strong>
            <p class="small muted"><?= $pendingCount ?> awaiting approval</p>
        </div>
        <a class="panel" href="requests.php"><span>PENDING INCOMING</span><strong><?= $incoming ?></strong></a>
        <a class="panel" href="requests.php"><span>MY REQUESTS</span><strong><?= $outgoing ?></strong></a>
    </div>
    <div class="tabs">
        <a class="selected" href="dashboard.php">My listings</a>
        <a href="requests.php">Requests ↗</a>
        <a href="messages.php">Messages ↗</a>
        <a href="account.php">Account settings ↗</a>
        <?php if ($u['role'] === 'admin'): ?>
            <a href="admin.php">Admin ↗</a>
        <?php endif; ?>
    </div>
    <div class="panel">
        <h2>
            Your listings
        </h2>
        <?php if (!$items): ?>
            <div class="empty">
                <p>
                    You have not listed any pieces yet.
                </p>
                <a class="btn" href="sell.php">List your first piece</a>
            </div>
        <?php else: ?>
            <?php foreach ($items as $item): ?>
                <article class="list-row">
                    <img src="<?= e(photo($item)) ?>" alt="">
                    <div class="grow">
                        <a href="item.php?id=<?= $item['listing_id'] ?>">
                        <h3>
                            <?= e($item['item_name']) ?> ↗
                        </h3>
                        </a>
                        <p class="muted small">
                            <?= e($item['category']) ?> · <?= e(price($item)) ?>
                        </p>
                        <span class="status <?= strtolower(e($item['moderation'])) ?>"><?= e($item['moderation']) ?></span> <span class="status"><?= e($item['availability']) ?></span>
                        <?php if ($item['moderation'] === 'Pending'): ?>
                            <p class="small muted">Awaiting admin approval. Not yet visible in Browse.</p>
                        <?php elseif ($item['moderation'] === 'Rejected'): ?>
                            <p class="small muted">Rejected. Edit and submit again for review.</p>
                        <?php elseif ($item['availability'] === 'Available'): ?>
                            <p class="small muted">Published in the public wardrobe.</p>
                        <?php endif; ?>
                    </div>
                    <div class="actions">
                        <?php if ($item['availability'] === 'Available'): ?>
                            <a class="btn outline" href="sell.php?id=<?= $item['listing_id'] ?>">Edit</a>
                        <?php endif; ?>
                        <?php if ($item['availability'] !== 'Sold Out'): ?>
                            <form method="post" action="action.php">
                                <?= csrf() ?>
                                <input type="hidden" name="action" value="availability">
                                <input type="hidden" name="id" value="<?= $item['listing_id'] ?>">
                                <input type="hidden" name="value" value="<?= $item['availability'] === 'Available' ? 'Unavailable' : 'Available' ?>">
                                <button class="btn outline">
                                    <?= $item['availability'] === 'Available' ? 'Hide' : ($item['listing_type'] === 'Rent' ? 'Make available / returned' : 'Make available') ?>
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </article>
            <?php
            endforeach;
            endif;
            ?>
        </div>
    </main>
    <?php require __DIR__ . '/includes/footer.php'; ?>
