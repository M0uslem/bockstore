<?php
require_once "config.php";

$bookId = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

if ($bookId <= 0) {
    header("Location: index.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM books WHERE id = ?");
$stmt->bind_param("i", $bookId);
$stmt->execute();
$book = $stmt->get_result()->fetch_assoc();

if (!$book) {
    header("Location: index.php");
    exit;
}

$cartMessage = $_SESSION["cart_message"] ?? "";
unset($_SESSION["cart_message"]);

$titleClass = is_arabic($book["titre"]) ? "arabic-text" : "";
$authorClass = is_arabic($book["auteur"]) ? "arabic-text" : "";
$stockClass = (int) $book["stock"] <= 5 ? "stock low" : "stock";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($book["titre"]); ?> — Libra Bookstore</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="topbar">
        <div class="container topbar-content">
            <?php render_brand(); ?>
            <nav>
                <a href="index.php" class="nav-link">Home</a>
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

    <main class="container detail-page">
        <?php if ($cartMessage !== ""): ?>
            <div class="alert success"><?php echo htmlspecialchars($cartMessage); ?></div>
        <?php endif; ?>

        <article class="detail-card">
            <div class="detail-image-wrap">
                <img src="<?php echo htmlspecialchars($book["image"] ?: "https://via.placeholder.com/500x700?text=No+Image"); ?>" alt="<?php echo htmlspecialchars($book["titre"]); ?>">
            </div>
            <div class="detail-content">
                <h2 class="<?php echo $titleClass; ?>"><?php echo htmlspecialchars($book["titre"]); ?></h2>
                <p class="author <?php echo $authorClass; ?>"><?php echo htmlspecialchars($book["auteur"]); ?></p>
                <p class="detail-description <?php echo $titleClass; ?>"><?php echo nl2br(htmlspecialchars($book["description"])); ?></p>

                <div class="detail-meta">
                    <span class="price">$<?php echo number_format((float) $book["prix"], 2); ?></span>
                    <span class="<?php echo $stockClass; ?>"><?php echo (int) $book["stock"]; ?> in stock</span>
                </div>

                <div class="detail-actions">
                    <form action="add_to_cart.php" method="POST" class="add-cart-form">
                        <input type="hidden" name="book_id" value="<?php echo (int) $book["id"]; ?>">
                        <input type="hidden" name="return_url" value="<?php echo htmlspecialchars($_SERVER["REQUEST_URI"]); ?>">
                        <button type="submit" class="btn">Add to Cart</button>
                    </form>
                    <a href="index.php" class="btn btn-outline-dark">Browse More</a>
                    <a href="cart.php" class="btn btn-outline-dark">View Cart</a>
                </div>
            </div>
        </article>
    </main>

    <?php render_footer(); ?>
    <script src="assets/js/main.js"></script>
</body>
</html>
