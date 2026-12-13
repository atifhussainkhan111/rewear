<?php
require __DIR__ . '/includes/bootstrap.php';
$title = 'How it works';
require __DIR__ . '/includes/header.php';
?>
<main class="wrap page-space">
    <div class="page-heading">
        <p class="eyebrow">
            A BETTER WAY TO REFRESH YOUR WARDROBE
        </p>
        <h1>
            Fashion goes <em>around.</em>
        </h1>
        <p>
            Discover. Choose your way. Pass it on.
        </p>
    </div>
    <div class="three">
        <div class="way">
            <span>01 / DISCOVER</span>
            <h3>
                Find a piece.
            </h3>
            <p>
                Browse by category, size, price and listing type. Open the item to see its details and owner.
            </p>
            <a class="text-link" href="browse.php">Explore pieces ↗</a>
        </div>
        <div class="way">
            <span>02 / CHOOSE</span>
            <h3>
                Buy, rent or swap.
            </h3>
            <p>
                Sign in and send the owner a request. For exchanges, choose an approved exchange listing from your own wardrobe.
            </p>
            <a class="text-link" href="register.php">Join ReWear ↗</a>
        </div>
        <div class="way">
            <span>03 / PASS IT ON</span>
            <h3>
                Share your style.
            </h3>
            <p>
                Upload a photo and item details. Once approved, your listing becomes visible to the community.
            </p>
            <a class="text-link" href="sell.php">List a piece ↗</a>
        </div>
    </div>
    <section class="section panel faq">
        <p class="eyebrow">
            GOOD TO KNOW
        </p>
        <h2>
            Frequently asked questions.
        </h2>
        <?php foreach (['How do I pay?' => 'This university prototype does not process payments. Owners and requesters arrange payment and collection directly.', 'How does rental work?' => 'Rental prices are per day. Agree on dates with the owner through messages. When a rental is accepted the listing becomes unavailable until the owner makes it available again.', 'What happens when I exchange clothes?' => 'You offer an approved, available exchange item you own. If the other owner accepts, both items are marked sold out.', 'Why is my listing pending?' => 'An administrator reviews new or edited listings before they appear publicly. Check the status in your dashboard.', 'How do I report a problem?' => 'Sign in and use the report option on the relevant item page, or send the team a message using Contact.'] as $q => $a): ?>
            <details>
                <summary>
                    <?= e($q) ?>
                </summary>
                <p>
                    <?= e($a) ?>
                </p>
            </details>
        <?php endforeach; ?>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
