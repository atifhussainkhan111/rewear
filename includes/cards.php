<?php

function cards($items) {
    if (!$items) {
        echo '<div class="empty"><h3>No pieces found.</h3><p>Try a different search or filter.</p><a class="btn outline" href="browse.php">Browse all</a></div>';
        return;
    }
?>
<div class="product-grid">
    <?php foreach ($items as $item): ?>
        <article class="product">
            <a class="product-image" href="item.php?id=<?= (int) $item['listing_id'] ?>">
            <img src="<?= e(photo($item)) ?>" alt="<?= e($item['item_name']) ?>" loading="lazy">
            <span class="tag"><?= e($item['listing_type']) ?></span></a>
            <div class="product-info">
                <p class="small muted">
                    <?= e($item['category']) ?> · <?= e($item['item_size']) ?> · <?= e($item['item_condition']) ?>
                </p>
                <a href="item.php?id=<?= (int) $item['listing_id'] ?>">
                <h3>
                    <?= e($item['item_name']) ?>
                </h3>
                </a>
                <div class="product-bottom">
                    <strong><?= e(price($item)) ?></strong><a class="round-link" aria-label="View <?= e($item['item_name']) ?>" href="item.php?id=<?= (int) $item['listing_id'] ?>">↗</a>
                </div>
            </div>
        </article>
    <?php endforeach; ?>
</div>
<?php } ?>
