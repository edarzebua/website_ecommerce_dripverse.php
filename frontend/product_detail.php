<?php
$pageTitle = "Detail Produk - DRIPVERSE";
include 'header.php';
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
    echo '<section class="page-title"><h2>Produk tidak ditemukan.</h2></section>';
    include 'footer.php';
    exit();
}

?>

<section class="page-title">
    <h2>Detail Produk: <?php echo htmlspecialchars($product['name']); ?></h2>
</section>

<div class="product-detail-container">
    <div class="product-detail-image">
        <img src="<?php echo htmlspecialchars($product['image_url'] ? $product['image_url'] : 'https://via.placeholder.com/400x400?text=No+Image'); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
    </div>
    <div class="product-detail-info">
        <h1><?php echo htmlspecialchars($product['name']); ?></h1>
        <p class="product-price">Rp. <?php echo number_format($product['price'], 0, ',', '.'); ?></p>
        <p class="product-category">Kategori: <?php echo htmlspecialchars(ucfirst($product['category'])); ?></p>
        <p class="product-description"><strong>Deskripsi:</strong><br><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
        <p class="product-stock">Stok: <?php echo htmlspecialchars($product['stock']); ?></p>
        
        <?php if ($product['stock'] > 0): ?>
            <form action="../backend/add_to_cart.php" method="POST">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                <div class="quantity-selector">
                    <label for="quantity">Jumlah:</label>
                    <input type="number" id="quantity" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>">
                </div>
                <button type="submit" class="add-to-cart-button">+ Tambah ke Keranjang</button>
            </form>
        <?php else: ?>
            <p class="out-of-stock">Stok Habis</p>
        <?php endif; ?>
        <a href="produk.php" class="back-to-products">Kembali ke Semua Produk</a>
    </div>
</div>

<?php
include 'footer.php';
?>

