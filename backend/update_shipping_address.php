<?php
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

    // Basic validation
    if (empty($address) || empty($city) || empty($postal_code) || empty($phone)) {
        header("Location: ../frontend/shipping_address.php?error=Harap lengkapi semua kolom alamat.");
        exit();
    }

    $stmt = $conn->prepare("UPDATE users SET address = ?, city = ?, postal_code = ?, phone = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $address, $city, $postal_code, $phone, $user_id);
    
    if ($stmt->execute()) {
        header("Location: ../frontend/shipping_address.php?success=true");
    } else {
        header("Location: ../frontend/shipping_address.php?error=Gagal memperbarui alamat: " . $stmt->error);
    }
    $stmt->close();
    $conn->close();
    exit();
}

header("Location: ../frontend/shipping_address.php?error=Invalid request");
exit();
?>

