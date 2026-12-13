<?php
require __DIR__ . '/includes/bootstrap.php';
$u = require_user();
$uid = $u['user_id'];
$title = 'My requests';
$sql = 'SELECT r.*,l.item_name,l.seller_id,l.photo,u.full_name AS requester,s.full_name AS owner,o.item_name AS offered FROM item_requests r JOIN listings l ON l.listing_id=r.listing_id JOIN users u ON u.user_id=r.requester_id JOIN users s ON s.user_id=l.seller_id LEFT JOIN listings o ON o.listing_id=r.offered_listing_id';
$incoming = rows($sql . ' WHERE l.seller_id=? ORDER BY r.request_id DESC', [$uid]);
$outgoing = rows($sql . ' WHERE r.requester_id=? ORDER BY r.request_id DESC', [$uid]);
require __DIR__ . '/includes/header.php';
?>
<main class="wrap page-space">
    <div class="page-heading">
        <p class="eyebrow">
            MEMBER SPACE / TRANSACTIONS
        </p>
        <h1>
            My <em>requests.</em>
        </h1>
        <p>
            Follow the next chapter of your wardrobe.
        </p>
    </div>
    <div class="tabs">
        <a href="dashboard.php">My listings</a>
        <a class="selected" href="requests.php">Requests</a><a href="messages.php">Messages</a>
    </div>
    <?php foreach (['Incoming requests' => $incoming, 'Sent requests' => $outgoing] as $heading => $items): ?>
        <section class="panel section">
            <h2>
                <?= e($heading) ?>
            </h2>
            <?php if (!$items): ?>
                <p class="muted">
                    No requests yet.
                </p>
            <?php
            endif;
            foreach ($items as $r):
            ?>
                <article class="list-row">
                    <img src="<?= e(photo($r)) ?>" alt="">
                    <div class="grow">
                        <a href="item.php?id=<?= $r['listing_id'] ?>">
                        <h3>
                            <?= e($r['item_name']) ?> ↗
                        </h3>
                        </a>
                        <p class="small muted">
                            <?= e($r['request_type']) ?> · From <?= e($r['requester']) ?> · To <?= e($r['owner']) ?>
                        </p>
                        <?php if ($r['offered']): ?>
                            <p>
                                Offered: <?= e($r['offered']) ?>
                            </p>
                        <?php endif; ?>
                        <p>
                            <?= e($r['note']) ?>
                        </p>
                        <span class="status <?= strtolower(e($r['request_status'])) ?>"><?= e($r['request_status']) ?></span>
                    </div>
                    <div class="actions">
                        <?php
                        if ($r['request_status'] === 'Pending'):
                        foreach ($r['seller_id'] == $uid ? ['Accepted' => 'Accept', 'Rejected' => 'Decline'] : ['Cancelled' => 'Cancel'] as $value => $label):
                        ?>
                            <form method="post" action="action.php">
                                <?= csrf() ?>
                                <input type="hidden" name="action" value="request_status">
                                <input type="hidden" name="id" value="<?= $r['request_id'] ?>">
                                <input type="hidden" name="value" value="<?= $value ?>">
                                <button class="btn <?= $value === 'Accepted' ? '' : 'outline' ?>">
                                    <?= $label ?>
                                </button>
                            </form>
                        <?php
                        endforeach;
                        endif;
                        ?>
                        <a class="text-link" href="messages.php?item=<?= $r['listing_id'] ?>&amp;with=<?= $r['seller_id'] == $uid ? $r['requester_id'] : $r['seller_id'] ?>">Message ↗</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </section>
    <?php endforeach; ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
