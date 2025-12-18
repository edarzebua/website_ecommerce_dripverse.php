<?php
$pageTitle = "Manajemen Produk Admin - DRIPVERSE";
include 'header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

require_once '../backend/db.php';

$products = [];
$stmt = $conn->prepare("SELECT id, name, price, stock, category, image_url FROM products ORDER BY id DESC");
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}
$stmt->close();
$conn->close();

?>

<section class="page-title">
    <h2>Manajemen Produk Admin</h2>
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
            <h3>Daftar Produk</h3>
            <button class="add-product-button" onclick="window.location.href='admin_add_product.php'">Tambah Produk Baru</button>

            <?php if (isset($_GET['success'])): ?>
                <p class="success-message">Produk berhasil <?php echo htmlspecialchars($_GET['success']); ?>.</p>
            <?php endif; ?>
            <?php if (isset($_GET['error'])): ?>
                <p class="error-message">Error: <?php echo htmlspecialchars($_GET['error']); ?></p>
            <?php endif; ?>

            <?php if (empty($products)): ?>
                <p>Tidak ada produk yang ditemukan.</p>
            <?php else: ?>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Gambar</th>
                            <th>Nama</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Kategori</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($product['id']); ?></td>
                                <td><img src="<?php echo htmlspecialchars($product['image_url'] ? $product['image_url'] : 'https://via.placeholder.com/50x50?text=No+Image'); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-thumbnail"></td>
                                <td><?php echo htmlspecialchars($product['name']); ?></td>
                                <td>Rp. <?php echo number_format($product['price'], 0, ',', '.'); ?></td>
                                <td><?php echo htmlspecialchars($product['stock']); ?></td>
                                <td><?php echo htmlspecialchars(ucfirst($product['category'])); ?></td>
                                <td>
                                    <a href="admin_edit_product.php?id=<?php echo $product['id']; ?>" class="edit-button">Edit</a>
                                    <form action="../backend/admin_delete_product.php" method="POST" style="display:inline-block;" onsubmit="return confirm('Anda yakin ingin menghapus produk ini?');">
                                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                        <button type="submit" class="delete-button">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </section>
</div>

<?php
include 'footer.php';
?>

