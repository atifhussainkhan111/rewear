<?php
require __DIR__ . '/includes/bootstrap.php';
$u = require_user();
$uid = $u['user_id'];
$title = 'Messages';
$itemId = (int)($_GET['item'] ?? 0);
$other = (int)($_GET['with'] ?? 0);
$convos = rows('SELECT m.listing_id,l.item_name,CASE WHEN m.sender_id=? THEN m.receiver_id ELSE m.sender_id END AS partner, MAX(m.sent_at) AS latest FROM messages m JOIN listings l ON l.listing_id=m.listing_id WHERE m.sender_id=? OR m.receiver_id=? GROUP BY m.listing_id,l.item_name,partner ORDER BY latest DESC', [$uid, $uid, $uid]);
$item = $itemId ? listing($itemId) : null;
$partner = $other ? one('SELECT full_name FROM users WHERE user_id=? AND active=1', [$other]) : null;
$valid = $item && $partner && $other != $uid && ($item['seller_id'] == $uid || $item['seller_id'] == $other);
if ($valid && $item['moderation'] !== 'Approved' && !one('SELECT message_id FROM messages WHERE listing_id=? AND ((sender_id=? AND receiver_id=?) OR (sender_id=? AND receiver_id=?))', [$itemId, $uid, $other, $other, $uid]) && !one('SELECT request_id FROM item_requests WHERE listing_id=? AND requester_id=?', [$itemId, $item['seller_id'] == $uid ? $other : $uid])) $valid = false;
$chat = $valid ? rows('SELECT * FROM messages WHERE listing_id=? AND ((sender_id=? AND receiver_id=?) OR (sender_id=? AND receiver_id=?)) ORDER BY message_id', [$itemId, $uid, $other, $other, $uid]) : [];
require __DIR__ . '/includes/header.php';
?>
<main class="wrap page-space">
    <div class="page-heading">
        <p class="eyebrow">
            MEMBER SPACE / CONVERSATIONS
        </p>
        <h1>
            My <em>messages.</em>
        </h1>
        <p>
            Coordinate item details and arrangements with other members.
        </p>
    </div>
    <div class="chat-layout">
        <aside class="panel">
            <h3>
                Conversations
            </h3>
            <?php if (!$convos): ?>
                <p class="muted">
                    Start a conversation from a listing.
                </p>
            <?php
            endif;
            foreach ($convos as $c):
            $p = one('SELECT full_name FROM users WHERE user_id=?', [$c['partner']]);
            ?>
            <a class="conversation" href="messages.php?item=<?= $c['listing_id'] ?>&amp;with=<?= $c['partner'] ?>"><strong><?= e($p['full_name'] ?? 'Member') ?></strong><small><?= e($c['item_name']) ?></small></a>
        <?php endforeach; ?>
        <a class="text-link" href="browse.php">Browse pieces ↗</a>
    </aside>
    <section class="panel">
        <h2>
            <?= $valid ? e($partner['full_name']) : 'Select a conversation' ?>
        </h2>
        <?php if ($valid): ?>
            <a class="text-link" href="item.php?id=<?= $itemId ?>"><?= e($item['item_name']) ?> ↗</a>
            <div class="chat-messages">
                <?php if (!$chat): ?>
                    <p class="muted">
                        Say hello and ask about the item.
                    </p>
                <?php
                endif;
                foreach ($chat as $m):
                ?>
                    <div class="bubble <?= $m['sender_id'] == $uid ? 'mine' : '' ?>">
                        <?= nl2br(e($m['message'])) ?><small><?= e($m['sent_at']) ?></small>
                    </div>
                <?php endforeach; ?>
            </div>
            <form method="post" class="message-form" action="action.php">
                <?= csrf() ?>
                <input type="hidden" name="action" value="message">
                <input type="hidden" name="id" value="<?= $itemId ?>">
                <input type="hidden" name="with" value="<?= $other ?>">
                <input name="message" required maxlength="1000" placeholder="Write a message..." aria-label="Message">
                <button class="btn">
                    Send ↗
                </button>
            </form>
        <?php else: ?>
            <p class="muted">
                Your messages will appear here.
            </p>
        <?php endif; ?>
    </section>
</div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
