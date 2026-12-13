<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/catalog.php';
require __DIR__ . '/includes/cards.php';
$title = 'Wear it. Love it. Rewear it.';
$items = rows(CATALOG . ' ORDER BY l.created_at DESC,l.listing_id ASC LIMIT 4');
$collectionSections = [
    'Fancy' => ['Fancy Wear', 'Elegant dresses and occasion pieces.'],
    'Formal' => ['Formal Wear', 'Tailored outfits for polished occasions.'],
    'Casual' => ['Casual Wear', 'Relaxed sets and everyday essentials.']
];
$collectionCategories = [];
foreach (categories() as $category) {
    if (isset($collectionSections[$category['name']])) {
        $collectionCategories[$category['name']] = (int) $category['category_id'];
    }
}
require __DIR__ . '/includes/header.php';
?>
<main class="home-page">
    <section class="wrap hero" aria-label="Featured fashion edits" aria-roledescription="carousel">
        <div class="hero-slides">
            <article class="hero-slide is-active" aria-roledescription="slide" aria-label="1 of 3" aria-hidden="false">
                <div class="hero-copy">
                    <p class="eyebrow">
                        <span class="edit-mark"></span> THE FORMAL EDIT / 01
                    </p>
                    <h1>
                        Tailored.<br><em>Timeless.</em>
                    </h1>
                    <p class="hero-intro">
                        Discover refined formal ensembles for every occasion.
                    </p>
                    <div class="actions">
                        <a class="btn" href="browse.php?collection=Formal">Explore formal wear ↗</a>
                        <a class="btn outline" href="sell.php">+ List your pieces</a>
                    </div>
                    <p class="hero-note">
                        MORE STYLE. LESS WASTE. <span>EST. 2026</span>
                    </p>
                </div>
                <div class="hero-visual formal-edit">
                    <span class="visual-label">THE FORMAL EDIT <small>01 — REFINED STYLE</small></span>
                    <img class="hero-main-image" src="assets/photos/collection/ivory-pleated-skirt-suit.webp" alt="Ivory pleated formal ensemble" fetchpriority="high">
                    <div class="hero-inset">
                        <img src="assets/photos/collection/burgundy-tailored-suit.webp" alt="Burgundy tailored ensemble">
                        <span>THE CLASSIC</span>
                    </div>
                    <a class="visual-link" href="browse.php?collection=Formal">Discover formal wear ↗</a>
                </div>
            </article>
            <article class="hero-slide" aria-roledescription="slide" aria-label="2 of 3" aria-hidden="true" inert>
                <div class="hero-copy">
                    <p class="eyebrow">
                        <span class="edit-mark"></span> THE FANCY EDIT / 02
                    </p>
                    <h2>
                        Dress up.<br><em>Spend less.</em>
                    </h2>
                    <p class="hero-intro">
                        Make the moment yours. Find something special to borrow, wear and pass on.
                    </p>
                    <div class="actions">
                        <a class="btn" href="browse.php?collection=Fancy">Explore fancy wear ↗</a>
                        <a class="btn outline" href="how.php">How renting works</a>
                    </div>
                    <p class="hero-note">
                        A NEW LOOK, NOT A NEW WARDROBE. <span>EST. 2026</span>
                    </p>
                </div>
                <div class="hero-visual fancy-edit">
                    <span class="visual-label">THE FANCY EDIT <small>02 — DRESS FOR THE MOMENT</small></span>
                    <img class="hero-main-image" src="assets/photos/collection/burgundy-lace-ruffle.webp" alt="Burgundy lace evening dress">
                    <div class="hero-inset">
                        <img src="assets/photos/collection/black-crystal-cape.webp" alt="Black crystal evening gown">
                        <span>EVENING STYLE</span>
                    </div>
                    <a class="visual-link" href="browse.php?collection=Fancy">Discover fancy wear ↗</a>
                </div>
            </article>
            <article class="hero-slide" aria-roledescription="slide" aria-label="3 of 3" aria-hidden="true" inert>
                <div class="hero-copy">
                    <p class="eyebrow">
                        <span class="edit-mark"></span> THE CASUAL EDIT / 03
                    </p>
                    <h2>
                        New to you.<br><em>Better for all.</em>
                    </h2>
                    <p class="hero-intro">
                        Refresh your everyday essentials. Swap pieces you no longer wear for something you will love.
                    </p>
                    <div class="actions">
                        <a class="btn" href="browse.php?collection=Casual">Explore casual wear ↗</a>
                        <a class="btn outline" href="journal.php">Read the journal</a>
                    </div>
                    <p class="hero-note">
                        WEAR MORE. WASTE LESS. <span>EST. 2026</span>
                    </p>
                </div>
                <div class="hero-visual casual-edit">
                    <span class="visual-label">THE CASUAL EDIT <small>03 — THE ART OF REUSE</small></span>
                    <img class="hero-main-image" src="assets/photos/collection/cream-turtleneck-set.webp" alt="Cream knit ensemble">
                    <div class="hero-inset">
                        <img src="assets/photos/collection/taupe-hoodie-set.webp" alt="Taupe hoodie set">
                        <span>EVERYDAY BASIC</span>
                    </div>
                    <a class="visual-link" href="browse.php?collection=Casual">Discover casual wear ↗</a>
                </div>
            </article>
        </div>
        <div class="hero-controls" hidden>
            <div class="slide-position">
                <strong class="slide-count">01</strong><span>/ 03</span><span class="slide-divider"></span><span class="slide-name">The formal edit</span>
            </div>
            <div class="slide-dots" aria-label="Choose a slide">
                <button type="button" class="slide-dot is-active" aria-label="Show formal edit" aria-current="true">
                </button>
                <button type="button" class="slide-dot" aria-label="Show fancy edit">
                </button>
                <button type="button" class="slide-dot" aria-label="Show casual edit">
                </button>
            </div>
            <div class="slide-actions">
                <button type="button" class="slide-pause" aria-label="Pause slideshow" title="Pause slideshow">
                    Ⅱ
                </button>
                <button type="button" class="slide-prev" aria-label="Previous slide">
                    ←
                </button>
                <button type="button" class="slide-next" aria-label="Next slide">
                    →
                </button>
            </div>
        </div>
    </section>
    <section class="wrap categories-strip">
        <a href="browse.php?collection=Fancy"><span>01</span> Fancy Wear <b>↗</b></a>
        <a href="browse.php?collection=Formal"><span>02</span> Formal Wear <b>↗</b></a>
        <a href="browse.php?collection=Casual"><span>03</span> Casual Wear <b>↗</b></a>
    </section>
    <section class="wrap section">
        <div class="section-heading">
            <div>
                <p class="eyebrow">
                    FIND YOUR NEXT FAVOURITE
                </p>
                <h2>
                    Fresh from the wardrobe.
                </h2>
                <p class="muted">
                    Pre-loved pieces, ready for their next chapter.
                </p>
            </div>
            <a class="text-link" href="browse.php">View all items ↗</a>
        </div>
        <?php cards($items); ?>
    </section>
    <section class="wrap section">
        <div class="section-heading">
            <div>
                <p class="eyebrow">THE COLLECTIONS</p>
                <h2>Find your kind of style.</h2>
                <p class="muted">From special occasions to everyday essentials.</p>
            </div>
        </div>
    </section>
    <?php foreach ($collectionSections as $name => $section): ?>
        <?php if (isset($collectionCategories[$name])): ?>
            <?php
            $categoryId = $collectionCategories[$name];
            $collectionItems = rows(
                CATALOG . ' AND l.category_id = ? ORDER BY l.created_at DESC, l.listing_id DESC',
                [$categoryId]
            );
            ?>
            <section class="wrap section collection-products" id="<?= e(strtolower($name)) ?>-wear">
                <div class="section-heading">
                    <div>
                        <p class="eyebrow">THE REWEAR COLLECTION</p>
                        <h2><?= e($section[0]) ?></h2>
                        <p class="muted"><?= e($section[1]) ?> · <?= count($collectionItems) ?> available pieces</p>
                    </div>
                    <a class="text-link" href="browse.php?category=<?= $categoryId ?>">Shop <?= e($section[0]) ?> ↗</a>
                </div>
                <?php cards($collectionItems); ?>
            </section>
        <?php endif; ?>
    <?php endforeach; ?>
    <section class="wrap section">
        <div class="section-heading">
            <div>
                <p class="eyebrow">
                    CHOOSE YOUR WAY
                </p>
                <h2>
                    One wardrobe. Three ways.
                </h2>
            </div>
            <a class="text-link" href="how.php">How it works ↗</a>
        </div>
        <div class="three">
            <a class="way" href="browse.php?type=Sale"><span>01 / OWN IT</span>
            <h3>
                Buy & sell
            </h3>
            <p>
                Give timeless pieces a new home.
            </p>
            <b>Shop pre-loved ↗</b></a><a class="way" href="browse.php?type=Rent"><span>02 / BORROW IT</span>
            <h3>
                Rent
            </h3>
            <p>
                Dress for the moment, not forever.
            </p>
            <b>Find a rental ↗</b></a><a class="way" href="browse.php?type=Exchange"><span>03 / SWAP IT</span>
            <h3>
                Exchange
            </h3>
            <p>
                A new look without buying new.
            </p>
            <b>Explore swaps ↗</b></a>
        </div>
    </section>
    <section class="wrap section editorial">
        <div class="editorial-art">
            <img src="assets/photos/collection/black-crystal-cape.webp" alt="Black crystal evening gown">
            <span>THE STYLE<br>NOTEBOOK.</span>
        </div>
        <div>
            <p class="eyebrow">
                THE REWEAR JOURNAL / 001
            </p>
            <h2>
                Style is a cycle,<br><em>not a season.</em>
            </h2>
            <p>
                Build a wardrobe that lasts. Explore practical styling notes, care tips and the art of buying less, but better.
            </p>
            <a class="btn outline" href="journal.php">Read the Journal ↗</a>
        </div>
    </section>
    <section class="wrap section sell-banner">
        <p class="eyebrow">
            PASS IT ON
        </p>
        <h2>
            Your wardrobe has<br>more to give.
        </h2>
        <p>
            Turn the pieces you don't wear into someone else's next favourite.
        </p>
        <a class="btn light" href="sell.php">Start selling with REWEAR ↗</a>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
