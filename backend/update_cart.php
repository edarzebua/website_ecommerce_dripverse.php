<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../frontend/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['cart_item_id']) && isset($_POST['quantity'])) {
    $user_id = $_SESSION['user_id'];
    $cart_item_id = $_POST['cart_item_id'];
    $quantity = $_POST['quantity'];

    if ($quantity <= 0) {
        // If quantity is 0 or less, remove the item
        $deleteStmt = $conn->prepare("DELETE FROM cart_items WHERE id = ? AND user_id = ?");
        $deleteStmt->bind_param("ii", $cart_item_id, $user_id);
        $deleteStmt->execute();
        $deleteStmt->close();
    } else {
        // Update quantity
        $updateStmt = $conn->prepare("UPDATE cart_items SET quantity = ? WHERE id = ? AND user_id = ?");
        $updateStmt->bind_param("iii", $quantity, $cart_item_id, $user_id);
        $updateStmt->execute();
        $updateStmt->close();
    }

    $conn->close();
    header("Location: ../frontend/cart.php");
    exit();
}

header("Location: ../frontend/cart.php?error=Invalid request");
exit();
?>

