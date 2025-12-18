<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../frontend/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $username = $_POST['username']; // Keep username from hidden input
    $full_name = $_POST['full_name']; // New: full_name
    $email = $_POST['email'];

    // Basic validation
    if (empty($username) || empty($full_name) || empty($email)) {
        header("Location: ../frontend/profile.php?error=Username, Nama Lengkap, dan email tidak boleh kosong.");
        exit();
    }

    // Update username, full_name, and email
    $stmt = $conn->prepare("UPDATE users SET username = ?, full_name = ?, email = ? WHERE id = ?");
    $stmt->bind_param("sssi", $username, $full_name, $email, $user_id);
    
    if ($stmt->execute()) {
        $_SESSION['username'] = $username; // Update session username
        header("Location: ../frontend/profile.php?success=true");
    } else {
        header("Location: ../frontend/profile.php?error=Gagal memperbarui profil: " . $stmt->error);
    }
    $stmt->close();
    $conn->close();
    exit();
}

header("Location: ../frontend/profile.php?error=Invalid request");
exit();
?>
