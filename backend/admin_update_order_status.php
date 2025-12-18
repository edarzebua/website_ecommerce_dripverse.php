<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../frontend/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['order_id']) && isset($_POST['status'])) {
    $order_id = $_POST['order_id'];
    $new_status = $_POST['status'];

    // Validate status input
    $allowed_statuses = ['pending', 'completed', 'cancelled'];
    if (!in_array($new_status, $allowed_statuses)) {
        header("Location: ../frontend/admin_order_detail.php?id=$order_id&error=Status tidak valid.");
        exit();
    }

    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $new_status, $order_id);

    if ($stmt->execute()) {
        header("Location: ../frontend/admin_order_detail.php?id=$order_id&success=true");
    } else {
        header("Location: ../frontend/admin_order_detail.php?id=$order_id&error=Gagal memperbarui status: " . $stmt->error);
    }
    $stmt->close();
    $conn->close();
    exit();
}

header("Location: ../frontend/admin_orders.php?error=Akses tidak valid.");
exit();
?>

