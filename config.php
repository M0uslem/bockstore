<?php
session_start();

$host = "localhost";
$user = "root";
$pass = "";
$db = "library";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

function is_logged_in(): bool
{
    return isset($_SESSION["user_id"]);
}

function require_login(): void
{
    if (!is_logged_in()) {
        header("Location: login.php");
        exit;
    }
}

if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}

function get_cart_count(): int
{
    return array_sum($_SESSION["cart"]);
}

require_once __DIR__ . "/includes/brand.php";
?>
