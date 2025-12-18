<?php
$pageTitle = "Tambah Produk Baru - DRIPVERSE";
include 'header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

?>

<section class="page-title">
    <h2>Tambah Produk Baru</h2>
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
            <h3>Form Tambah Produk</h3>
            <form action="../backend/admin_add_product.php" method="POST" enctype="multipart/form-data">
                <div class="input-group">
                    <label for="name">Nama Produk:</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="input-group">
                    <label for="description">Deskripsi:</label>
                    <textarea id="description" name="description" rows="5"></textarea>
                </div>
                <div class="input-group">
                    <label for="price">Harga:</label>
                    <input type="number" id="price" name="price" min="0" step="0.01" required>
                </div>
                <div class="input-group">
                    <label for="stock">Stok:</label>
                    <input type="number" id="stock" name="stock" min="0" required>
                </div>
                <div class="input-group">
                    <label for="category">Kategori:</label>
                    <input type="text" id="category" name="category">
                </div>
                <div class="input-group">
                    <label for="image">Gambar Produk:</label>
                    <input type="file" id="image" name="image" accept="image/*">
                </div>
                <button type="submit" class="auth-button">Tambah Produk</button>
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

