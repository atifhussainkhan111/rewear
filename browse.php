<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/catalog.php';
require __DIR__ . '/includes/cards.php';
$title = 'Browse the wardrobe';
$q = trim((string)($_GET['q'] ?? ''));
$cat = (int)($_GET['category'] ?? 0);
$cats = categories();
$collection = (string) ($_GET['collection'] ?? '');
if ($collection !== '') {
    $cat = 0;
    foreach ($cats as $category) {
        if ($category['name'] === $collection) {
            $cat = (int) $category['category_id'];
            break;
        }
    }
}
if ($cat && !in_array($cat, array_map('intval', array_column($cats, 'category_id')), true)) {
    $cat = 0;
}
$type = (string)($_GET['type'] ?? '');
$size = (string)($_GET['size'] ?? '');
$min = $_GET['min'] ?? '';
$max = $_GET['max'] ?? '';
$sort = $_GET['sort'] ?? 'new';
$sql = CATALOG;
$p = [];
if ($q !== '') {
    $sql .= ' AND (l.item_name LIKE ? OR l.description LIKE ? OR c.name LIKE ?)';
    $p[] = '%' . $q . '%';
    $p[] = '%' . $q . '%';
    $p[] = '%' . $q . '%';
}
if ($cat) {
    $sql .= ' AND l.category_id=?';
    $p[] = $cat;
}
if (in_array($type, ['Sale', 'Rent', 'Exchange'], true)) {
    $sql .= ' AND l.listing_type=?';
    $p[] = $type;
}
if (in_array($size, ['XS', 'Small', 'Medium', 'Large', 'XL', 'One size'], true)) {
    $sql .= ' AND l.item_size=?';
    $p[] = $size;
}
if (is_numeric($min) && $min >= 0) {
    $sql .= ' AND l.price>=?';
    $p[] = $min;
}
if (is_numeric($max) && $max >= 0) {
    $sql .= ' AND l.price<=?';
    $p[] = $max;
}
$sql .= ' ORDER BY ' . (['low' => 'l.price ASC', 'high' => 'l.price DESC', 'new' => 'l.created_at DESC,l.listing_id DESC'][$sort] ?? 'l.listing_id DESC');
$items = rows($sql, $p);
$categoryName = '';
foreach ($cats as $category) {
    if ((int) $category['category_id'] === $cat) {
        $categoryName = $category['name'];
        break;
    }
}
$categoryLabels = ['Fancy' => 'Fancy Wear', 'Formal' => 'Formal Wear', 'Casual' => 'Casual Wear'];
$categoryLabel = $categoryLabels[$categoryName] ?? $categoryName;
if ($categoryLabel !== '') {
    $title = $categoryLabel;
}
require __DIR__ . '/includes/header.php';
?>
<main class="wrap page-space">
    <div class="page-heading">
        <p class="eyebrow">
            THE CIRCULAR WARDROBE / SHOP
        </p>
        <h1>
            <?php if ($categoryLabel !== ''): ?>
                <?= e($categoryLabel) ?>
            <?php else: ?>
                Explore the <em>wardrobe.</em>
            <?php endif; ?>
        </h1>
        <p>
            Discover pieces with a past and a future.
        </p>
    </div>
    <nav class="tabs collection-tabs" aria-label="Clothing categories">
        <a class="<?= !$cat ? 'selected' : '' ?>" href="browse.php">All categories</a>
        <?php foreach ($cats as $category): ?>
            <a class="<?= $cat === (int) $category['category_id'] ? 'selected' : '' ?>"
               href="browse.php?category=<?= (int) $category['category_id'] ?>">
                <?= e($categoryLabels[$category['name']] ?? $category['name']) ?>
            </a>
        <?php endforeach; ?>
    </nav>
    <div class="tabs">
        <?php foreach (['' => 'All pieces', 'Sale' => 'Buy', 'Rent' => 'Rent', 'Exchange' => 'Exchange'] as $key => $label): ?>
            <?php
            $query = [];
            if ($cat) {
                $query['category'] = $cat;
            }
            if ($key !== '') {
                $query['type'] = $key;
            }
            $url = 'browse.php' . ($query ? '?' . http_build_query($query) : '');
            ?>
            <a class="<?= $type === $key ? 'selected' : '' ?>" href="<?= e($url) ?>"><?= e($label) ?></a>
        <?php endforeach; ?>
    </div>
    <form class="filter-bar" method="get" action="browse.php">
        <label>
            Search
            <input name="q" type="search" value="<?= e($q) ?>" placeholder="Dress, formal set, knitwear...">
        </label>
        <label>
            Category
            <select name="category">
                <option value="0">
                    All categories
                </option>
                <?php foreach ($cats as $c): ?>
                    <option value="<?= $c['category_id'] ?>" <?= $cat == $c['category_id'] ? 'selected' : '' ?>>
                        <?= e($categoryLabels[$c['name']] ?? $c['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>
            Size
            <select name="size">
                <option value="">
                    All sizes
                </option>
                <?php foreach (['XS', 'Small', 'Medium', 'Large', 'XL', 'One size'] as $s): ?>
                    <option <?= $size === $s ? 'selected' : '' ?>>
                        <?= e($s) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>
            Min Rs.
            <input type="number" name="min" min="0" value="<?= e($min) ?>" placeholder="0">
        </label>
        <label>
            Max Rs.
            <input type="number" name="max" min="0" value="<?= e($max) ?>" placeholder="Any">
        </label>
        <label>
            Sort
            <select name="sort">
                <option value="new">
                    Newest
                </option>
                <option value="low" <?= $sort === 'low' ? 'selected' : '' ?>>
                    Price low to high
                </option>
                <option value="high" <?= $sort === 'high' ? 'selected' : '' ?>>
                    Price high to low
                </option>
            </select>
        </label>
        <input type="hidden" name="type" value="<?= e($type) ?>">
        <button class="btn">
            Apply filters
        </button>
    </form>
    <div class="results">
        <span><?= count($items) ?> <?= count($items) === 1 ? 'piece' : 'pieces' ?> found</span><a href="browse.php<?= $cat ? '?category=' . $cat : '' ?>">Clear filters ×</a>
    </div>
    <?php cards($items); ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
