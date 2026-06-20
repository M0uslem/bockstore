<?php
require_once "config.php";

$search = isset($_GET["search"]) ? trim($_GET["search"]) : "";
$page = isset($_GET["page"]) ? max(1, (int) $_GET["page"]) : 1;
$perPage = 6;
$offset = ($page - 1) * $perPage;

$countSql = "SELECT COUNT(*) AS total FROM books";
$booksSql = "SELECT * FROM books";
$params = [];
$types = "";

if ($search !== "") {
    $countSql .= " WHERE titre LIKE ? OR auteur LIKE ?";
    $booksSql .= " WHERE titre LIKE ? OR auteur LIKE ?";
    $searchPattern = "%" . $search . "%";
    $params = [$searchPattern, $searchPattern];
    $types = "ss";
}

$countStmt = $conn->prepare($countSql);
if (!empty($params)) {
    $countStmt->bind_param($types, ...$params);
}
$countStmt->execute();
$countResult = $countStmt->get_result()->fetch_assoc();
$totalBooks = (int) $countResult["total"];
$totalPages = max(1, (int) ceil($totalBooks / $perPage));

if ($page > $totalPages) {
    $page = $totalPages;
    $offset = ($page - 1) * $perPage;
}

$booksSql .= " ORDER BY id DESC LIMIT ? OFFSET ?";
$booksStmt = $conn->prepare($booksSql);

if (!empty($params)) {
    $booksStmt->bind_param($types . "ii", $params[0], $params[1], $perPage, $offset);
} else {
    $booksStmt->bind_param("ii", $perPage, $offset);
}

$booksStmt->execute();
$booksResult = $booksStmt->get_result();

$cartMessage = $_SESSION["cart_message"] ?? "";
unset($_SESSION["cart_message"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Libra Bookstore — Home</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="topbar">
        <div class="container topbar-content">
            <?php render_brand(); ?>
            <nav>
                <a href="index.php" class="nav-link active">Home</a>
                <a href="cart.php" class="nav-link">Cart <span class="cart-badge"><?php echo get_cart_count(); ?></span></a>
                <?php if (is_logged_in()): ?>
                    <a href="admin.php" class="nav-link">Dashboard</a>
                    <a href="logout.php" class="btn btn-outline">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn">Login</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <section class="hero">
        <div class="container hero-container">
            <div class="hero-text">
                <h2>Discover Your Next Great Read</h2>
                <p>A curated collection of self-development classics and historical Arabic literature — handpicked for thoughtful readers.</p>
                <div class="hero-stats">
                    <div class="hero-stat">
                        <strong><?php echo $totalBooks; ?></strong>
                        <span>Books Available</span>
                    </div>
                    <div class="hero-stat">
                        <strong>14+</strong>
                        <span>Arabic Titles</span>
                    </div>
                    <div class="hero-stat">
                        <strong>Free</strong>
                        <span>Shipping on Orders</span>
                    </div>
                </div>
            </div>
            <div class="hero-image">
                <img src="assets/images/hero_book.png" alt="Featured Bookstore Cover" class="hero-img">
            </div>
        </div>
    </section>

    <main class="container page-main">
        <section class="search-section">
            <?php if ($cartMessage !== ""): ?>
                <div class="alert success"><?php echo htmlspecialchars($cartMessage); ?></div>
            <?php endif; ?>
            <form method="GET" class="search-form" id="searchForm">
                <input
                    type="text"
                    name="search"
                    id="searchInput"
                    placeholder="Search by title or author..."
                    value="<?php echo htmlspecialchars($search); ?>"
                >
                <button type="submit" class="btn">Search</button>
                <?php if ($search !== ""): ?>
                    <a href="index.php" class="btn btn-outline-dark">Clear</a>
                <?php endif; ?>
            </form>
        </section>

        <p class="section-label">
            <?php echo $search !== "" ? "Search Results" : "Featured Collection"; ?>
            <?php if ($search !== ""): ?> — <?php echo $totalBooks; ?> found<?php endif; ?>
        </p>

        <section class="books-grid">
            <?php if ($booksResult->num_rows > 0): ?>
                <?php while ($book = $booksResult->fetch_assoc()): ?>
                    <?php
                    $titleClass = is_arabic($book["titre"]) ? "arabic-text" : "";
                    $authorClass = is_arabic($book["auteur"]) ? "arabic-text" : "";
                    $stockClass = (int) $book["stock"] <= 5 ? "stock low" : "stock";
                    ?>
                    <article class="book-card clickable-card" data-href="book_detail.php?id=<?php echo (int) $book["id"]; ?>" tabindex="0">
                        <img src="<?php echo htmlspecialchars($book["image"] ?: "https://via.placeholder.com/300x420?text=No+Image"); ?>" alt="<?php echo htmlspecialchars($book["titre"]); ?>" loading="lazy">
                        <div class="book-content">
                            <h3 class="<?php echo $titleClass; ?>"><?php echo htmlspecialchars($book["titre"]); ?></h3>
                            <p class="author <?php echo $authorClass; ?>"><?php echo htmlspecialchars($book["auteur"]); ?></p>
                            <p class="description <?php echo $titleClass; ?>"><?php echo htmlspecialchars($book["description"]); ?></p>
                            <div class="book-meta">
                                <span class="price">$<?php echo number_format((float) $book["prix"], 2); ?></span>
                                <span class="<?php echo $stockClass; ?>"><?php echo (int) $book["stock"]; ?> in stock</span>
                            </div>
                            <div class="book-actions">
                                <a href="book_detail.php?id=<?php echo (int) $book["id"]; ?>" class="btn btn-outline-light">View Details</a>
                                <form action="add_to_cart.php" method="POST" class="add-cart-form">
                                    <input type="hidden" name="book_id" value="<?php echo (int) $book["id"]; ?>">
                                    <input type="hidden" name="return_url" value="<?php echo htmlspecialchars($_SERVER["REQUEST_URI"]); ?>">
                                    <button type="submit" class="btn">Add to Cart</button>
                                </form>
                            </div>
                        </div>
                    </article>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="empty-message">No books found. Try a different search term.</p>
            <?php endif; ?>
        </section>

        <?php if ($totalPages > 1): ?>
            <section class="pagination">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a
                        href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>"
                        class="page-link <?php echo $i === $page ? "active" : ""; ?>"
                    >
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>
            </section>
        <?php endif; ?>
    </main>

    <?php render_footer(); ?>
    <script src="assets/js/main.js"></script>
</body>
</html>
