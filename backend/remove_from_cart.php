<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../frontend/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['cart_item_id'])) {
    $user_id = $_SESSION['user_id'];
    $cart_item_id = $_POST['cart_item_id'];

    $deleteStmt = $conn->prepare("DELETE FROM cart_items WHERE id = ? AND user_id = ?");
    $deleteStmt->bind_param("ii", $cart_item_id, $user_id);
    $deleteStmt->execute();
    $deleteStmt->close();

    $conn->close();
    header("Location: ../frontend/cart.php");
    exit();
}

header("Location: ../frontend/cart.php?error=Invalid request");
exit();
?>

