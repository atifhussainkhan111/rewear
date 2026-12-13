<?php
require __DIR__ . '/includes/bootstrap.php';
$administrator = require_admin();
$applications = is_main_admin($administrator) ? rows("SELECT a.*,u.full_name,u.email,u.active FROM admin_applications a JOIN users u ON u.user_id=a.user_id ORDER BY a.created_at DESC") : [];
$pendingApplications = count(array_filter($applications, function ($a) { return $a['status'] === 'Pending'; }));
$title = 'Admin panel';
$users = rows('SELECT user_id,full_name,email,role,active FROM users ORDER BY user_id DESC');
$items = rows('SELECT l.*,c.name AS category,u.full_name AS seller FROM listings l JOIN categories c ON c.category_id=l.category_id JOIN users u ON u.user_id=l.seller_id WHERE ' . COLLECTION_FILTER . ' ORDER BY (l.moderation = \'Pending\') DESC,l.listing_id DESC');
$moderation = $_GET['moderation'] ?? 'All';
if (!in_array($moderation, ['All', 'Pending', 'Approved', 'Rejected'], true)) {
    $moderation = 'All';
}
$pendingCount = count(array_filter($items, function ($item) {
    return $item['moderation'] === 'Pending';
}));
$visibleItems = array_filter($items, function ($item) use ($moderation) {
    return $moderation === 'All' || $item['moderation'] === $moderation;
});
$requests = rows('SELECT r.*,l.item_name,u.full_name AS requester FROM item_requests r JOIN listings l ON l.listing_id=r.listing_id JOIN users u ON u.user_id=r.requester_id ORDER BY r.request_id DESC');
$reports = rows('SELECT r.*,l.item_name,u.full_name AS reporter FROM reports r JOIN listings l ON l.listing_id=r.listing_id JOIN users u ON u.user_id=r.reporter_id ORDER BY r.report_id DESC');
$contacts = rows('SELECT * FROM contact_messages ORDER BY contact_id DESC');
$cats = categories();
require __DIR__ . '/includes/header.php';

function admin_button($action, $id, $value, $label) {
?>
<form method="post" action="action.php">
    <?= csrf() ?>
    <input type="hidden" name="action" value="<?= e($action) ?>">
    <input type="hidden" name="id" value="<?= $id ?>">
    <input type="hidden" name="value" value="<?= e($value) ?>">
    <button class="btn outline">
        <?= e($label) ?>
    </button>
</form>
<?php } ?>
<main class="wrap page-space">
    <div class="page-heading">
        <p class="eyebrow">
            RESTRICTED / ADMINISTRATION
        </p>
        <h1>
            ReWear <em>studio.</em>
        </h1>
        <p>
            Manage your marketplace and its community.
        </p>
    </div>
    <div class="four stats">
        <?php
        foreach (['Users' => count($users), 'Pending listings' => $pendingCount, 'Pending requests' => count(array_filter($requests, function ($r) {
            return $r['request_status'] === 'Pending';
        })), 'Open reports' => count(array_filter($reports, function ($r) {
            return $r['status'] === 'Pending';
        }))] as $k => $v):
        ?>
            <div class="panel">
                <span><?= e($k) ?></span><strong><?= $v ?></strong>
            </div>
        <?php endforeach; ?>
    </div>
    <nav class="tabs admin-tabs">
        <a href="#listings">Listings (<?= $pendingCount ?> pending)</a>
        <a href="#users">Users</a>
        <?php if (is_main_admin($administrator)): ?>
            <a href="#applications">Admin applications (<?= $pendingApplications ?>)</a>
        <?php endif; ?><a href="#requests">Requests</a><a href="#reports">Reports</a><a href="#categories">Categories</a><a href="#contact">Inbox</a>
    </nav>
    <section class="panel section" id="listings">
        <h2>
            Listing moderation
        </h2>
        <p class="muted">
            Approve new items or reject inappropriate listings.
        </p>
        <div class="tabs" aria-label="Filter listings">
            <?php foreach (['All', 'Pending', 'Approved', 'Rejected'] as $status): ?>
                <a class="<?= $moderation === $status ? 'selected' : '' ?>" href="admin.php?moderation=<?= e($status) ?>#listings">
                    <?= e($status) ?><?= $status === 'Pending' ? ' (' . $pendingCount . ')' : '' ?>
                </a>
            <?php endforeach; ?>
        </div>
        <?php if (!$visibleItems): ?>
            <p class="muted">No listings match this status.</p>
        <?php endif; ?>
        <?php foreach ($visibleItems as $i): ?>
            <article class="list-row">
                <img src="<?= e(photo($i)) ?>" alt="">
                <div class="grow">
                    <a href="item.php?id=<?= $i['listing_id'] ?>">
                    <h3>
                        <?= e($i['item_name']) ?> ↗
                    </h3>
                    </a>
                    <p class="small">
                        <?= e($i['seller']) ?> · <?= e($i['category']) ?> · <?= e(price($i)) ?>
                    </p>
                    <span class="status <?= strtolower(e($i['moderation'])) ?>"><?= e($i['moderation']) ?></span> <span class="status"><?= e($i['availability']) ?></span>
                </div>
                <div class="actions">
                    <?php
                    if ($i['moderation'] !== 'Approved') admin_button('admin_listing', $i['listing_id'], 'Approved', 'Approve');
                    if ($i['moderation'] !== 'Rejected') admin_button('admin_listing', $i['listing_id'], 'Rejected', 'Reject / remove');
                    ?>
                </div>
            </article>
        <?php endforeach; ?>
    </section>
    <section class="panel section" id="users">
        <h2>
            User management
        </h2>
        <?php foreach ($users as $v): ?>
            <div class="list-row">
                <div class="grow">
                    <h3>
                        <?= e($v['full_name']) ?>
                    </h3>
                    <p class="small">
                        <?= e($v['email']) ?> · <?= e($v['role']) ?>
                    </p>
                    <span class="status <?= $v['active'] ? 'approved' : 'rejected' ?>"><?= $v['active'] ? 'Active' : 'Suspended' ?></span>
                </div>
                <?php if ($v['role'] !== 'admin') admin_button('admin_user', $v['user_id'], $v['active'] ? '0' : '1', $v['active'] ? 'Suspend' : 'Restore'); ?>
            </div>
        <?php endforeach; ?>
    </section>
    <?php if (is_main_admin($administrator)): ?>
        <section class="panel section" id="applications">
            <h2>Administrator applications</h2>
            <p class="muted">Only the main administrator can approve new administrators.</p>
            <?php if (!$applications): ?><p>No applications yet.</p><?php endif; ?>
            <?php foreach ($applications as $application): ?>
                <div class="list-row">
                    <div class="grow">
                        <h3><?= e($application['full_name']) ?></h3>
                        <p><?= e($application['email']) ?> · <?= e($application['created_at']) ?></p>
                        <span class="status <?= strtolower(e($application['status'])) ?>"><?= e($application['status']) ?></span>
                    </div>
                    <?php if ($application['status'] === 'Pending' && $application['active']): ?>
                        <div class="actions">
                            <?php admin_button('admin_application', $application['user_id'], 'Approved', 'Approve admin'); ?>
                            <?php admin_button('admin_application', $application['user_id'], 'Rejected', 'Reject application'); ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>
    <section class="panel section" id="requests">
        <h2>
            Request monitoring
        </h2>
        <?php if (!$requests): ?>
            <p class="muted">
                No requests yet.
            </p>
        <?php
        endif;
        foreach ($requests as $r):
        ?>
            <div class="list-row">
                <div class="grow">
                    <h3>
                        <?= e($r['item_name']) ?>
                    </h3>
                    <p>
                        <?= e($r['requester']) ?> · <?= e($r['request_type']) ?> · <?= e($r['created_at']) ?>
                    </p>
                </div>
                <span class="status <?= strtolower(e($r['request_status'])) ?>"><?= e($r['request_status']) ?></span>
            </div>
        <?php endforeach; ?>
    </section>
    <section class="panel section" id="reports">
        <h2>
            Report management
        </h2>
        <?php if (!$reports): ?>
            <p class="muted">
                No reports submitted.
            </p>
        <?php
        endif;
        foreach ($reports as $r):
        ?>
            <div class="report-row">
                <h3>
                    <a href="item.php?id=<?= $r['listing_id'] ?>"><?= e($r['item_name']) ?> ↗</a>
                </h3>
                <p class="small muted">
                    Reported by <?= e($r['reporter']) ?>
                </p>
                <p>
                    <?= e($r['reason']) ?>
                </p>
                <form method="post" action="action.php" class="stack">
                    <?= csrf() ?>
                    <input type="hidden" name="action" value="admin_report">
                    <input type="hidden" name="id" value="<?= $r['report_id'] ?>">
                    <label>
                        Status
                        <select name="value">
                            <?php foreach (['Pending', 'Reviewed', 'Resolved'] as $v): ?>
                                <option <?= $r['status'] === $v ? 'selected' : '' ?>>
                                    <?= $v ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label>
                        Admin note
                        <input name="note" maxlength="500" value="<?= e($r['admin_note']) ?>">
                    </label>
                    <button class="btn">
                        Save review
                    </button>
                </form>
            </div>
        <?php endforeach; ?>
    </section>
    <section class="panel section" id="categories">
        <h2>
            Categories
        </h2>
        <div class="tabs">
            <?php foreach ($cats as $c): ?>
                <a href="browse.php?category=<?= $c['category_id'] ?>"><?= e($c['name']) ?> ↗</a>
            <?php endforeach; ?>
        </div>
        <p class="muted">The marketplace uses three fixed clothing collections.</p>
    </section>
    <section class="panel section" id="contact">
        <h2>
            Contact inbox
        </h2>
        <?php if (!$contacts): ?>
            <p class="muted">
                No messages yet.
            </p>
        <?php
        endif;
        foreach ($contacts as $c):
        ?>
            <div class="report-row">
                <h3>
                    <?= e($c['subject']) ?>
                </h3>
                <p class="small muted">
                    <?= e($c['full_name']) ?> · <?= e($c['email']) ?> · <?= e($c['created_at']) ?>
                </p>
                <p>
                    <?= nl2br(e($c['message'])) ?>
                </p>
            </div>
        <?php endforeach; ?>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
