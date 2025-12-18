<?php
$pageTitle = "DRIPVERSE - Beranda";
include 'header.php';
require_once '../backend/db.php'; // Include database connection

// Fetch featured products for the main section
$featured_products = [];
$stmt_featured = $conn->prepare("SELECT id, name, price, image_url FROM products LIMIT 4"); // Ambil 4 produk unggulan
$stmt_featured->execute();
$result_featured = $stmt_featured->get_result();
while ($row = $result_featured->fetch_assoc()) {
    $featured_products[] = $row;
}
$stmt_featured->close();

// Fetch more products for the 'Produk Unggulan' section
$unggulan_products = [];
$stmt_unggulan = $conn->prepare("SELECT id, name, price, image_url FROM products LIMIT 4 OFFSET 4"); // Ambil 4 produk lain
$stmt_unggulan->execute();
$result_unggulan = $stmt_unggulan->get_result();
while ($row = $result_unggulan->fetch_assoc()) {
    $unggulan_products[] = $row;
}
$stmt_unggulan->close();
$conn->close();

?>

        <section class="hero-section">
            <div class="hero-left">
                <img src="assets/images/products/New_Colection_Benner.png" alt="New Collection">
                <div class="hero-text">
                    <h2>NEW</h2>
                    <h2>COLLECTION</h2>
                    <h3>DISKON 50%</h3>
                </div>
            </div>
            <div class="hero-right" >
                <h1>DRIPVERSE</h1>
                <h2>FASHION TERKINI, GAYA UNIKMU</h2>
                <a href="produk.php" class="cta-button">BELANJA SEKARANG</a>
            </div>
        </section>

        <section class="featured-products">
            <?php if (!empty($featured_products)): ?>
                <?php foreach ($featured_products as $product): ?>
                    <div class="product-card">
                        <img src="<?php echo htmlspecialchars($product['image_url'] ? $product['image_url'] : 'https://via.placeholder.com/100x100?text=No+Image'); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        <div class="product-info">
                            <p><?php echo htmlspecialchars($product['name']); ?></p>
                            <p>Rp. <?php echo number_format($product['price'], 0, ',', '.'); ?></p>
                            <form action="product_detail.php" method="GET">
                                <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                                <button type="submit">Lihat</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Tidak ada produk unggulan yang ditemukan.</p>
            <?php endif; ?>
        </section>

        <section class="unggulan-products">
            <h2>Produk Unggulan</h2>
            <div class="product-grid">
                <?php if (!empty($unggulan_products)): ?>
                    <?php foreach ($unggulan_products as $product): ?>
                        <div class="product-item">
                            <img src="<?php echo htmlspecialchars($product['image_url'] ? $product['image_url'] : 'https://via.placeholder.com/200x200?text=No+Image'); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            <p><?php echo htmlspecialchars($product['name']); ?></p>
                            <p>Rp. <?php echo number_format($product['price'], 0, ',', '.'); ?></p>
                            <form action="product_detail.php" method="GET">
                                <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                                <button type="submit">Lihat</button>
                            </form>
                            <form action="../backend/add_to_cart.php" method="POST">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit">+ Tambah ke Keranjang</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Tidak ada produk lain yang ditemukan.</p>
                <?php endif; ?>
            </div>
        </section>

<?php
include 'footer.php';
?>
