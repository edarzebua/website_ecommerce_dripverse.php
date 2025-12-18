<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../frontend/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['product_id'])) {
    $product_id = $_POST['product_id'];

    // Get image_url to delete file from server
    $stmt_img = $conn->prepare("SELECT image_url FROM products WHERE id = ?");
    $stmt_img->bind_param("i", $product_id);
    $stmt_img->execute();
    $stmt_img->bind_result($image_url);
    $stmt_img->fetch();
    $stmt_img->close();

    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);

    if ($stmt->execute()) {
        // Delete image file from server if it exists
        if (!empty($image_url) && file_exists("../frontend/" . $image_url)) {
            unlink("../frontend/" . $image_url);
        }
        header("Location: ../frontend/admin_products.php?success=dihapus");
    } else {
        header("Location: ../frontend/admin_products.php?error=Gagal menghapus produk: " . $stmt->error);
    }
    $stmt->close();
    $conn->close();
    exit();
}

header("Location: ../frontend/admin_products.php?error=Akses tidak valid.");
exit();
?>

