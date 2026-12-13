<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/articles.php';
$title = 'The Journal';
require __DIR__ . '/includes/header.php';
?>
<main class="wrap page-space">
    <div class="page-heading">
        <p class="eyebrow">
            THE REWEAR JOURNAL / ISSUE 01
        </p>
        <h1>
            Notes on <em>style.</em>
        </h1>
        <p>
            Less waste. More imagination. Stories for a wardrobe that keeps evolving.
        </p>
    </div>
    <div class="journal-grid">
        <?php foreach ($articles as $key => $a): ?>
            <article class="journal-card">
                <a href="article.php?story=<?= e($key) ?>">
                <img src="<?= e($a['image']) ?>" alt="<?= e($a['title']) ?>">
                </a>
                <p class="eyebrow">
                    <?= e($a['label']) ?>
                </p>
                <h2>
                    <a href="article.php?story=<?= e($key) ?>"><?= e($a['title']) ?></a>
                </h2>
                <p>
                    <?= e($a['intro']) ?>
                </p>
                <a class="text-link" href="article.php?story=<?= e($key) ?>">Read the story ↗</a>
            </article>
        <?php endforeach; ?>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
