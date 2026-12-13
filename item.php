<?php
require __DIR__ . '/includes/bootstrap.php';
$id = (int)($_GET['id'] ?? 0);
$item = listing($id);
$u = user();
if (!$item || (($item['moderation'] !== 'Approved' || !$item['seller_active']) && (!$u || ($u['user_id'] != $item['seller_id'] && $u['role'] !== 'admin')))) {
    http_response_code(404);
    $title = 'Not found';
    require __DIR__ . '/includes/header.php';
    echo '<main class="wrap page-space"><h1>Piece not found.</h1><a class="btn" href="browse.php">Back to wardrobe</a></main>';
    require __DIR__ . '/includes/footer.php';
    exit;
}
$title = $item['item_name'];
$own = $u && $u['user_id'] == $item['seller_id'];
$available = $item['availability'] === 'Available' && $item['moderation'] === 'Approved' && $item['seller_active'];
$offers = $u && $item['listing_type'] === 'Exchange' ? rows("SELECT listing_id,item_name FROM listings WHERE seller_id=? AND moderation='Approved' AND availability='Available' AND listing_type='Exchange'", [$u['user_id']]) : [];
require __DIR__ . '/includes/header.php';
?>
<main class="wrap page-space">
    <p class="crumb">
        <a href="browse.php">Wardrobe</a> / <?= e($item['category']) ?> / <?= e($item['item_name']) ?>
    </p>
    <div class="detail-grid">
        <div class="detail-image">
            <img src="<?= e(photo($item)) ?>" alt="<?= e($item['item_name']) ?>">
            <span class="tag"><?= e($item['listing_type']) ?></span>
        </div>
        <div>
            <p class="eyebrow">
                <?= e($item['category']) ?> / <?= e($item['item_condition']) ?>
            </p>
            <h1>
                <?= e($item['item_name']) ?>
            </h1>
            <p class="detail-price">
                <?= e(price($item)) ?>
            </p>
            <p>
                <?= nl2br(e($item['description'])) ?>
            </p>
            <dl class="specs">
                <div>
                    <dt>
                        Size
                    </dt>
                    <dd>
                        <?= e($item['item_size']) ?>
                    </dd>
                </div>
                <div>
                    <dt>
                        Condition
                    </dt>
                    <dd>
                        <?= e($item['item_condition']) ?>
                    </dd>
                </div>
                <div>
                    <dt>
                        Availability
                    </dt>
                    <dd>
                        <?= e($item['availability']) ?>
                    </dd>
                </div>
                <div>
                    <dt>
                        Listed by
                    </dt>
                    <dd>
                        <?= e($item['seller']) ?>
                    </dd>
                </div>
            </dl>
            <?php if ($own): ?>
                <a class="btn" href="sell.php?id=<?= $id ?>">Edit your listing</a>
            <?php elseif (!$available): ?>
                <p class="notice">
                    This piece is not currently available.
                </p>
            <?php elseif (!$u): ?>
                <a class="btn" href="login.php?next=item&amp;id=<?= $id ?>">Sign in to request this piece ↗</a>
            <?php else: ?>
                <form class="stack" action="action.php" method="post">
                    <?= csrf() ?>
                    <input type="hidden" name="action" value="request">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <?php if ($item['listing_type'] === 'Exchange'): ?>
                        <label>
                            Your exchange piece
                            <select name="offer" required>
                                <option value="">
                                    Choose your approved item
                                </option>
                                <?php foreach ($offers as $o): ?>
                                    <option value="<?= $o['listing_id'] ?>">
                                        <?= e($o['item_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <?php if (!$offers): ?>
                            <p class="small">
                                List an exchange item and have it approved first. <a class="text-link" href="sell.php">List item ↗</a>
                            </p>
                        <?php
                        endif;
                        endif;
                        ?>
                        <label>
                            Note to owner (optional)
                            <textarea name="note" maxlength="500" placeholder="Ask about the fit, rental dates or exchange..."></textarea>
                        </label>
                        <button class="btn" <?= ($item['listing_type'] === 'Exchange' && !$offers) ? 'disabled' : '' ?>>
                            <?= e(['Sale' => 'Request to buy', 'Rent' => 'Request rental', 'Exchange' => 'Request exchange'][$item['listing_type']]) ?> ↗
                        </button>
                    </form>
                    <p>
                        <a class="text-link" href="messages.php?item=<?= $id ?>&amp;with=<?= $item['seller_id'] ?>">Message the owner ↗</a>
                    </p>
                <?php endif; ?>
                <p class="small muted">
                    Requests are handled by the owner. Payment, delivery and rental return arrangements are coordinated directly.
                </p>
                <?php if ($u && !$own && $item['moderation'] === 'Approved'): ?>
                    <details class="report">
                        <summary>
                            Report this listing or seller
                        </summary>
                        <form class="stack" method="post" action="action.php">
                            <?= csrf() ?>
                            <input type="hidden" name="action" value="report">
                            <input type="hidden" name="id" value="<?= $id ?>">
                            <label>
                                Reason
                                <textarea name="reason" required maxlength="500"></textarea>
                            </label>
                            <button class="btn outline">
                                Submit report
                            </button>
                        </form>
                    </details>
                <?php endif; ?>
            </div>
        </div>
    </main>
    <?php require __DIR__ . '/includes/footer.php'; ?>
