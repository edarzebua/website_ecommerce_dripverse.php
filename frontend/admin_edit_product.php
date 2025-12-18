<?php
$pageTitle = "Edit Produk - DRIPVERSE";
include 'header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

require_once '../backend/db.php';

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = null;

if ($product_id > 0) {
    $stmt = $conn->prepare("SELECT id, name, description, price, stock, category, image_url FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    $stmt->close();
}
$conn->close();

if (!$product) {
    header("Location: admin_products.php?error=Produk tidak ditemukan.");
    exit();
}

?>

<section class="page-title">
    <h2>Edit Produk</h2>
</section>

<div class="admin-container">
    <aside class="admin-sidebar">
        <h3>Admin Menu</h3>
        <ul>
            <li><a href="admin_dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="admin_products.php" class="active"><i class="fas fa-box"></i> Kelola Produk</a></li>
            <li><a href="admin_orders.php"><i class="fas fa-file-invoice"></i> Laporan Pemesanan</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </aside>

    <section class="admin-content-main">
        <div class="detail-card">
            <h3>Form Edit Produk</h3>
            <form action="../backend/admin_edit_product.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($product['id']); ?>">
                
                <div class="input-group">
                    <label for="name">Nama Produk:</label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
                </div>
                <div class="input-group">
                    <label for="description">Deskripsi:</label>
                    <textarea id="description" name="description" rows="5"><?php echo htmlspecialchars($product['description']); ?></textarea>
                </div>
                <div class="input-group">
                    <label for="price">Harga:</label>
                    <input type="number" id="price" name="price" min="0" step="0.01" value="<?php echo htmlspecialchars($product['price']); ?>" required>
                </div>
                <div class="input-group">
                    <label for="stock">Stok:</label>
                    <input type="number" id="stock" name="stock" min="0" value="<?php echo htmlspecialchars($product['stock']); ?>" required>
                </div>
                <div class="input-group">
                    <label for="category">Kategori:</label>
                    <input type="text" id="category" name="category" value="<?php echo htmlspecialchars($product['category']); ?>">
                </div>
                <div class="input-group">
                    <label for="current_image">Gambar Saat Ini:</label>
                    <?php if ($product['image_url']): ?>
                        <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-thumbnail-edit">
                        <p><small>Jika Anda mengunggah gambar baru, gambar ini akan diganti.</small></p>
                    <?php else: ?>
                        <p>Tidak ada gambar saat ini.</p>
                    <?php endif; ?>
                    <input type="file" id="image" name="image" accept="image/*">
                </div>
                <button type="submit" class="auth-button">Perbarui Produk</button>
                <a href="admin_products.php" class="cancel-button">Batal</a>
            </form>
            <?php
            if (isset($_GET['error'])) {
                echo '<p class="error-message">' . htmlspecialchars($_GET['error']) . '</p>';
            }
            ?>
        </div>
    </section>
</div>

<?php
include 'footer.php';
?>

