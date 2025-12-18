<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../frontend/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_id = $_POST['product_id'];
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $category = trim($_POST['category']);
    $image_url = ''; // Will be updated if a new image is uploaded

    // Fetch current image_url if no new image is uploaded
    $current_image_stmt = $conn->prepare("SELECT image_url FROM products WHERE id = ?");
    $current_image_stmt->bind_param("i", $product_id);
    $current_image_stmt->execute();
    $current_image_stmt->bind_result($existing_image_url);
    $current_image_stmt->fetch();
    $current_image_stmt->close();

    $image_url = $existing_image_url; // Default to existing image

    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../frontend/assets/images/products/";
        $file_name = basename($_FILES['image']['name']);
        // Sanitize file name
        $file_name_sanitized = preg_replace('/[^A-Za-z0-9_.-]/', '_', $file_name);
        $target_file = $target_dir . $file_name_sanitized;
        $new_image_url = "assets/images/products/" . $file_name_sanitized;
        $uploadOk = 1;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Check if image file is a actual image or fake image
        $check = getimagesize($_FILES['image']['tmp_name']);
        if($check !== false) {
            $uploadOk = 1;
        } else {
            header("Location: ../frontend/admin_edit_product.php?id=$product_id&error=File bukan gambar.");
            exit();
        }

        // Check file size
        if ($_FILES['image']['size'] > 500000) { // 500KB
            header("Location: ../frontend/admin_edit_product.php?id=$product_id&error=Ukuran file terlalu besar.");
            exit();
        }

        // Allow certain file formats
        if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
        && $imageFileType != "gif" ) {
            header("Location: ../frontend/admin_edit_product.php?id=$product_id&error=Hanya JPG, JPEG, PNG & GIF yang diizinkan.");
            exit();
        }

        if ($uploadOk == 0) {
            header("Location: ../frontend/admin_edit_product.php?id=$product_id&error=Gambar gagal diunggah.");
            exit();
        } else {
            if (!move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                header("Location: ../frontend/admin_edit_product.php?id=$product_id&error=Terjadi kesalahan saat mengunggah gambar.");
                exit();
            }
            $image_url = $new_image_url; // Update image_url to the new one
        }
    }

    // Basic validation
    if (empty($name) || empty($price) || empty($stock)) {
        header("Location: ../frontend/admin_edit_product.php?id=$product_id&error=Nama, harga, dan stok harus diisi.");
        exit();
    }

    $stmt = $conn->prepare("UPDATE products SET name = ?, description = ?, price = ?, stock = ?, category = ?, image_url = ? WHERE id = ?");
    $stmt->bind_param("ssdissi", $name, $description, $price, $stock, $category, $image_url, $product_id);

    if ($stmt->execute()) {
        header("Location: ../frontend/admin_products.php?success=diperbarui");
    } else {
        header("Location: ../frontend/admin_edit_product.php?id=$product_id&error=Gagal memperbarui produk: " . $stmt->error);
    }
    $stmt->close();
    $conn->close();
    exit();
}

header("Location: ../frontend/admin_products.php?error=Akses tidak valid.");
exit();
?>

