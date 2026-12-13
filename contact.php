<?php
require __DIR__ . '/includes/bootstrap.php';
$title = 'Contact';
$u = user();
require __DIR__ . '/includes/header.php';
?>
<main class="wrap page-space">
    <div class="page-heading">
        <p class="eyebrow">
            REWEAR / SAY HELLO
        </p>
        <h1>
            Let's <em>talk.</em>
        </h1>
        <p>
            Questions, feedback or something we can help you with?
        </p>
    </div>
    <div class="form-layout">
        <form class="panel stack" method="post" action="action.php">
            <?= csrf() ?>
            <input type="hidden" name="action" value="contact">
            <label>
                Your name
                <input name="name" required maxlength="100" value="<?= e($u['full_name'] ?? '') ?>">
            </label>
            <label>
                Email
                <input type="email" name="email" required maxlength="150" value="<?= e($u['email'] ?? '') ?>">
            </label>
            <label>
                Subject
                <input name="subject" required maxlength="150">
            </label>
            <label>
                Message
                <textarea name="message" required maxlength="2000" rows="6">
                </textarea>
            </label>
            <button class="btn">
                Send message ↗
            </button>
        </form>
        <aside class="panel">
            <p class="eyebrow">
                WE ARE HERE TO HELP
            </p>
            <h2>
                Good style.<br>Good company.
            </h2>
            <p>
                Your message is saved in the admin inbox for the team to review.
            </p>
            <p>
                For a question about a specific listing, use the owner messaging link on its item page.
            </p>
            <a class="text-link" href="how.php">Read the FAQ ↗</a>
        </aside>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
