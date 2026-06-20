<?php
require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$bookId = isset($_POST["book_id"]) ? (int) $_POST["book_id"] : 0;
$returnUrl = trim($_POST["return_url"] ?? "index.php");

if ($bookId > 0) {
    $stmt = $conn->prepare("SELECT id, titre FROM books WHERE id = ?");
    $stmt->bind_param("i", $bookId);
    $stmt->execute();
    $book = $stmt->get_result()->fetch_assoc();

    if ($book) {
        if (!isset($_SESSION["cart"][$bookId])) {
            $_SESSION["cart"][$bookId] = 0;
        }
        $_SESSION["cart"][$bookId]++;
        $_SESSION["cart_message"] = "\"" . $book["titre"] . "\" added to cart.";
    }
}

if ($returnUrl === "") {
    $returnUrl = "index.php";
}

header("Location: " . $returnUrl);
exit;
?>
