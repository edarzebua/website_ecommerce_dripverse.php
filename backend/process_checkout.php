<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../frontend/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $postal_code = $_POST['postal_code'];
    $phone = $_POST['phone'];
    $payment_method = $_POST['payment_method'];

    // Validate input (basic example)
    if (empty($address) || empty($city) || empty($postal_code) || empty($phone) || empty($payment_method)) {
        header("Location: ../frontend/checkout.php?error=Harap lengkapi semua kolom pengiriman.");
        exit();
    }

    // Get cart items and calculate total
    $cart_items = [];
    $total_amount = 0;
    $stmt_cart = $conn->prepare("SELECT p.id as product_id, p.price, ci.quantity FROM cart_items ci JOIN products p ON ci.product_id = p.id WHERE ci.user_id = ?");
    $stmt_cart->bind_param("i", $user_id);
    $stmt_cart->execute();
    $result_cart = $stmt_cart->get_result();

    while ($row = $result_cart->fetch_assoc()) {
        $cart_items[] = $row;
        $total_amount += $row['price'] * $row['quantity'];
    }
    $stmt_cart->close();

    if (empty($cart_items)) {
        header("Location: ../frontend/cart.php?error=Keranjang Anda kosong.");
        exit();
    }

    // Start transaction
    $conn->begin_transaction();

    try {
        // Insert into orders table
        $stmt_order = $conn->prepare("INSERT INTO orders (user_id, total_amount, payment_method, status) VALUES (?, ?, ?, 'pending')");
        $stmt_order->bind_param("ids", $user_id, $total_amount, $payment_method);
        $stmt_order->execute();
        $order_id = $conn->insert_id;
        $stmt_order->close();

        // Insert into order_items table
        $stmt_order_item = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        foreach ($cart_items as $item) {
            $product_id = $item['product_id'];
            $quantity = $item['quantity'];
            $price = $item['price'];
            $stmt_order_item->bind_param("iiid", $order_id, $product_id, $quantity, $price);
            $stmt_order_item->execute();
        }
        $stmt_order_item->close();

        // Clear the user's cart
        $stmt_clear_cart = $conn->prepare("DELETE FROM cart_items WHERE user_id = ?");
        $stmt_clear_cart->bind_param("i", $user_id);
        $stmt_clear_cart->execute();
        $stmt_clear_cart->close();

        $conn->commit();
        header("Location: ../frontend/order_confirmation.php?order_id=" . $order_id);
        exit();

    } catch (Exception $e) {
        $conn->rollback();
        header("Location: ../frontend/checkout.php?error=Proses checkout gagal: " . $e->getMessage());
        exit();
    }

    $conn->close();
}

header("Location: ../frontend/checkout.php?error=Invalid request");
exit();
?>
