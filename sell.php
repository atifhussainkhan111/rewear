<?php
require __DIR__ . '/includes/bootstrap.php';
$u = require_user('sell');
$id = (int)($_GET['id'] ?? 0);
$item = $id ? listing($id) : null;
if ($id && (!$item || $item['seller_id'] != $u['user_id'])) {
    http_response_code(403);
    exit('Access denied.');
}
$title = $id ? 'Edit listing' : 'List a piece';
$cats = categories();
require __DIR__ . '/includes/header.php';
?>
<main class="wrap page-space">
    <div class="page-heading">
        <p class="eyebrow">
            PASS IT ON / YOUR WARDROBE
        </p>
        <h1>
            <?= $id ? 'Edit your' : 'List a' ?> <em>piece.</em>
        </h1>
        <p>
            Give a good piece a new story. Listings are reviewed before publication.
        </p>
    </div>
    <form class="form-layout" method="post" action="action.php" enctype="multipart/form-data">
        <?= csrf() ?>
        <input type="hidden" name="action" value="save_listing">
        <input type="hidden" name="id" value="<?= $id ?>">
        <div class="panel stack">
            <p class="eyebrow">
                01 / THE DETAILS
            </p>
            <label>
                Item name
                <input name="name" maxlength="150" required value="<?= e($item['item_name'] ?? '') ?>" placeholder="e.g. Ivory knit set">
            </label>
            <label>
                Description
                <textarea name="description" maxlength="2000" required rows="5" placeholder="Tell us about its fabric, fit and any signs of wear."><?= e($item['description'] ?? '') ?></textarea>
            </label>
            <div class="two">
                <label>
                    Category
                    <select name="category" required>
                        <?php foreach ($cats as $c): ?>
                            <option value="<?= $c['category_id'] ?>" <?= ($item['category_id'] ?? 0) == $c['category_id'] ? 'selected' : '' ?>>
                                <?= e($c['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>
                    Listing type
                    <select name="type" id="listing-type">
                        <?php foreach (['Sale', 'Rent', 'Exchange'] as $v): ?>
                            <option <?= ($item['listing_type'] ?? 'Sale') === $v ? 'selected' : '' ?>>
                                <?= $v ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
            </div>
            <div class="two">
                <label>
                    Size
                    <select name="size">
                        <?php foreach (['XS', 'Small', 'Medium', 'Large', 'XL', 'One size'] as $v): ?>
                            <option <?= ($item['item_size'] ?? 'Medium') === $v ? 'selected' : '' ?>>
                                <?= $v ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>
                    Condition
                    <select name="condition">
                        <?php foreach (['Like new', 'Good', 'Fair'] as $v): ?>
                            <option <?= ($item['item_condition'] ?? 'Good') === $v ? 'selected' : '' ?>>
                                <?= $v ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
            </div>
            <label id="price-label">
                Price in Rs. (daily for rent, zero for swap)
                <input id="listing-price" type="number" name="price" min="0" max="99999999" step="0.01" value="<?= e($item['price'] ?? 0) ?>" required>
            </label>
            <button class="btn">
                Submit for review ↗
            </button>
            <a class="text-link" href="dashboard.php">Back to dashboard</a>
        </div>
        <div class="panel stack">
            <p class="eyebrow">
                02 / THE PHOTO
            </p>
            <img class="upload-preview" id="upload-preview" src="<?= e($item ? photo($item) : 'assets/placeholder.svg') ?>" alt="Listing photo preview">
            <label>
                Upload image
                <input id="photo-input" type="file" name="photo" accept="image/jpeg,image/png,image/webp" <?= empty($item['photo']) ? 'required' : '' ?>>
                <small>JPG, PNG or WebP · maximum 5 MB. <?= empty($item['photo']) ? 'Required for a new listing.' : 'Leave blank to keep your current photo.' ?></small>
            </label>
            <p class="muted">
                Natural lighting and a clear background help buyers see the details.
            </p>
        </div>
    </form>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
