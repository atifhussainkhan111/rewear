<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/articles.php';
$key = $_GET['story'] ?? '';
if (!isset($articles[$key])) {
    http_response_code(404);
    $title = 'Story not found';
    require __DIR__ . '/includes/header.php';
    echo '<main class="wrap page-space"><h1>Story not found.</h1><a href="journal.php" class="btn">Back to Journal</a></main>';
    require __DIR__ . '/includes/footer.php';
    exit;
}
$a = $articles[$key];
$title = $a['title'];
require __DIR__ . '/includes/header.php';
?>
<main class="wrap page-space">
    <a class="text-link" href="journal.php">← Back to the Journal</a>
    <div class="page-heading">
        <p class="eyebrow">
            <?= e($a['label']) ?>
        </p>
        <h1>
            <?= e($a['title']) ?>.
        </h1>
        <p>
            <?= e($a['intro']) ?>
        </p>
    </div>
    <div class="article-layout">
        <img src="<?= e($a['image']) ?>" alt="<?= e($a['title']) ?>">
        <div class="article-copy">
            <?php foreach ($a['body'] as $p): ?>
                <p>
                    <?= e($p) ?>
                </p>
            <?php endforeach; ?>
            <a class="btn" href="<?= e($a['link']) ?>">Explore the related edit ↗</a>
        </div>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
