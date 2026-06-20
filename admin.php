<?php
require_once "config.php";
require_login();

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titre = trim($_POST["titre"] ?? "");
    $auteur = trim($_POST["auteur"] ?? "");
    $prix = (float) ($_POST["prix"] ?? 0);
    $description = trim($_POST["description"] ?? "");
    $image = trim($_POST["image"] ?? "");
    $stock = (int) ($_POST["stock"] ?? 0);

    if ($titre === "" || $auteur === "" || $prix <= 0) {
        $error = "Title, author, and a valid price are required.";
    } else {
        $stmt = $conn->prepare("INSERT INTO books (titre, auteur, prix, description, image, stock) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdssi", $titre, $auteur, $prix, $description, $image, $stock);

        if ($stmt->execute()) {
            $message = "Book added successfully.";
        } else {
            $error = "Failed to add book.";
        }
    }
}

$books = $conn->query("SELECT * FROM books ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard — Libra Bookstore</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="topbar">
        <div class="container topbar-content">
            <?php render_brand(); ?>
            <nav>
                <a href="index.php" class="nav-link">Storefront</a>
                <a href="logout.php" class="btn btn-outline">Logout</a>
            </nav>
        </div>
    </header>

    <main class="container admin-layout">
        <section class="admin-welcome">
            <h2>Welcome back, <?php echo htmlspecialchars($_SESSION["username"] ?? "Admin"); ?></h2>
            <p>Manage your catalog, add new titles, and keep inventory up to date.</p>
        </section>
        <section class="admin-card">
            <h2>Add New Book</h2>
            <?php if ($message !== ""): ?>
                <div class="alert success"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            <?php if ($error !== ""): ?>
                <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" class="book-form">
                <div class="grid-2">
                    <div>
                        <label for="titre">Title</label>
                        <input type="text" id="titre" name="titre" required>
                    </div>
                    <div>
                        <label for="auteur">Author</label>
                        <input type="text" id="auteur" name="auteur" required>
                    </div>
                    <div>
                        <label for="prix">Price</label>
                        <input type="number" id="prix" name="prix" step="0.01" min="0" required>
                    </div>
                    <div>
                        <label for="stock">Stock</label>
                        <input type="number" id="stock" name="stock" min="0" value="0">
                    </div>
                </div>

                <label for="image">Image URL</label>
                <input type="url" id="image" name="image" placeholder="https://example.com/book-cover.jpg">

                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4"></textarea>

                <button type="submit" class="btn">Add Book</button>
            </form>
        </section>

        <section class="admin-card">
            <h2>Manage Books</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($books && $books->num_rows > 0): ?>
                            <?php while ($book = $books->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo (int) $book["id"]; ?></td>
                                    <td><?php echo htmlspecialchars($book["titre"]); ?></td>
                                    <td><?php echo htmlspecialchars($book["auteur"]); ?></td>
                                    <td>$<?php echo number_format((float) $book["prix"], 2); ?></td>
                                    <td><?php echo (int) $book["stock"]; ?></td>
                                    <td>
                                        <a
                                            href="delete_book.php?id=<?php echo (int) $book["id"]; ?>"
                                            class="btn btn-danger btn-sm delete-btn"
                                            data-title="<?php echo htmlspecialchars($book["titre"]); ?>"
                                        >
                                            Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6">No books available.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <?php render_footer(); ?>
    <script src="assets/js/main.js"></script>
</body>
</html>
