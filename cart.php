<?php
require_once "config.php";

if (isset($_GET["remove"])) {
    $removeId = (int) $_GET["remove"];
    unset($_SESSION["cart"][$removeId]);
    header("Location: cart.php");
    exit;
}

if (isset($_GET["clear"]) && $_GET["clear"] === "1") {
    $_SESSION["cart"] = [];
    header("Location: cart.php");
    exit;
}

$cart = $_SESSION["cart"];
$items = [];
$total = 0.0;

if (!empty($cart)) {
    $bookIds = array_keys($cart);
    $placeholders = implode(",", array_fill(0, count($bookIds), "?"));
    $types = str_repeat("i", count($bookIds));
    $query = "SELECT * FROM books WHERE id IN ($placeholders)";

    $stmt = $conn->prepare($query);
    $stmt->bind_param($types, ...$bookIds);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($book = $result->fetch_assoc()) {
        $qty = (int) ($cart[$book["id"]] ?? 0);
        if ($qty <= 0) {
            continue;
        }

        $subtotal = (float) $book["prix"] * $qty;
        $total += $subtotal;

        $items[] = [
            "id" => (int) $book["id"],
            "titre" => $book["titre"],
            "auteur" => $book["auteur"],
            "prix" => (float) $book["prix"],
            "qty" => $qty,
            "subtotal" => $subtotal
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart — Libra Bookstore</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="topbar">
        <div class="container topbar-content">
            <?php render_brand(); ?>
            <nav>
                <a href="index.php" class="nav-link">Home</a>
                <a href="cart.php" class="nav-link active">Cart <span class="cart-badge"><?php echo get_cart_count(); ?></span></a>
                <?php if (is_logged_in()): ?>
                    <a href="admin.php" class="nav-link">Dashboard</a>
                    <a href="logout.php" class="btn btn-outline">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn">Login</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main class="container cart-page">
        <section class="admin-card">
            <h2>Shopping Cart</h2>

            <?php if (empty($items)): ?>
                <p class="empty-message">Your cart is empty. Explore our collection and add your favorites.</p>
                <a href="index.php" class="btn">Browse Books</a>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Author</th>
                                <th>Unit Price</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $item): ?>
                                <tr>
                                    <td class="<?php echo is_arabic($item["titre"]) ? "arabic-text" : ""; ?>"><?php echo htmlspecialchars($item["titre"]); ?></td>
                                    <td class="<?php echo is_arabic($item["auteur"]) ? "arabic-text" : ""; ?>"><?php echo htmlspecialchars($item["auteur"]); ?></td>
                                    <td>$<?php echo number_format($item["prix"], 2); ?></td>
                                    <td><?php echo $item["qty"]; ?></td>
                                    <td>$<?php echo number_format($item["subtotal"], 2); ?></td>
                                    <td><a href="cart.php?remove=<?php echo $item["id"]; ?>" class="btn btn-danger btn-sm">Remove</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="cart-footer">
                    <h3>Order Total: $<?php echo number_format($total, 2); ?></h3>
                    <a href="cart.php?clear=1" class="btn btn-outline-dark">Clear Cart</a>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <?php render_footer(); ?>
    <script src="assets/js/main.js"></script>
</body>
</html>
