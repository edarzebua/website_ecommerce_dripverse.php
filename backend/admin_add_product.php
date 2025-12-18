<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../frontend/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $category = trim($_POST['category']);
    $image_url = '';

    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../frontend/assets/images/products/";
        $file_name = basename($_FILES['image']['name']);
        // Sanitize file name to remove spaces and special characters for URL safety
        $file_name_sanitized = preg_replace('/[^A-Za-z0-9_.-]/', '_', $file_name);
        $target_file = $target_dir . $file_name_sanitized;
        $image_url = "assets/images/products/" . $file_name_sanitized;
        $uploadOk = 1;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Check if image file is a actual image or fake image
        $check = getimagesize($_FILES['image']['tmp_name']);
        if($check !== false) {
            $uploadOk = 1;
        } else {
            header("Location: ../frontend/admin_add_product.php?error=File bukan gambar.");
            exit();
        }

        // Check file size
        if ($_FILES['image']['size'] > 500000) { // 500KB
            header("Location: ../frontend/admin_add_product.php?error=Ukuran file terlalu besar.");
            exit();
        }

        // Allow certain file formats
        if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
        && $imageFileType != "gif" ) {
            header("Location: ../frontend/admin_add_product.php?error=Hanya JPG, JPEG, PNG & GIF yang diizinkan.");
            exit();
        }

        // Check if $uploadOk is set to 0 by an error
        if ($uploadOk == 0) {
            header("Location: ../frontend/admin_add_product.php?error=Gambar gagal diunggah.");
            exit();
        } else {
            if (!move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                header("Location: ../frontend/admin_add_product.php?error=Terjadi kesalahan saat mengunggah gambar.");
                exit();
            }
        }
    }

    // Basic validation
    if (empty($name) || empty($price) || empty($stock)) {
        header("Location: ../frontend/admin_add_product.php?error=Nama, harga, dan stok harus diisi.");
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO products (name, description, price, stock, category, image_url) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdiss", $name, $description, $price, $stock, $category, $image_url);

    if ($stmt->execute()) {
        header("Location: ../frontend/admin_products.php?success=ditambahkan");
    } else {
        header("Location: ../frontend/admin_add_product.php?error=Gagal menambah produk: " . $stmt->error);
    }
    $stmt->close();
    $conn->close();
    exit();
}

header("Location: ../frontend/admin_add_product.php?error=Akses tidak valid.");
exit();
?>

