<?php
function render_brand(string $href = "index.php"): void
{
    ?>
    <a href="<?php echo htmlspecialchars($href); ?>" class="brand">
        <div class="brand-icon">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M18 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2zM6 4h5v8l-2.5-1.5L6 12V4z"/></svg>
        </div>
        <div class="brand-text">
            <h1>Libra Bookstore</h1>
            <span>Curated Reading</span>
        </div>
    </a>
    <?php
}

function render_footer(): void
{
    ?>
    <footer class="site-footer">
        <div class="container footer-content">
            <span class="footer-brand">Libra Bookstore</span>
            <p>&copy; <?php echo date("Y"); ?> All rights reserved.</p>
        </div>
    </footer>
    <?php
}

function is_arabic(string $text): bool
{
    return (bool) preg_match('/[\x{0600}-\x{06FF}]/u', $text);
}
