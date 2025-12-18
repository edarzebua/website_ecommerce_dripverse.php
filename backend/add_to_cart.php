<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../frontend/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['product_id']) && isset($_POST['quantity'])) {
    $user_id = $_SESSION['user_id'];
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];

    if ($quantity <= 0) {
        header("Location: ../frontend/index.php?error=Quantity must be at least 1");
        exit();
    }

    // Check if item already exists in cart
    $stmt = $conn->prepare("SELECT quantity FROM cart_items WHERE user_id = ? AND product_id = ?");
    $stmt->bind_param("ii", $user_id, $product_id);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($existing_quantity);
    $stmt->fetch();

    if ($stmt->num_rows > 0) {
        // Update quantity
        $new_quantity = $existing_quantity + $quantity;
        $updateStmt = $conn->prepare("UPDATE cart_items SET quantity = ? WHERE user_id = ? AND product_id = ?");
        $updateStmt->bind_param("iii", $new_quantity, $user_id, $product_id);
        $updateStmt->execute();
        $updateStmt->close();
    } else {
        // Add new item to cart
        $insertStmt = $conn->prepare("INSERT INTO cart_items (user_id, product_id, quantity) VALUES (?, ?, ?)");
        $insertStmt->bind_param("iii", $user_id, $product_id, $quantity);
        $insertStmt->execute();
        $insertStmt->close();
    }

    $stmt->close();
    $conn->close();

    header("Location: ../frontend/cart.php");
    exit();
}

header("Location: ../frontend/index.php?error=Invalid request");
exit();
?>

