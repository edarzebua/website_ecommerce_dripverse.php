<?php
$pageTitle = "Produk - DRIPVERSE";
include 'header.php';
require_once '../backend/db.php';

$selectedCategories = isset($_GET['category']) ? (array)$_GET['category'] : [];
$searchQuery = isset($_GET['search_query']) ? trim($_GET['search_query']) : '';

$sql_products = "SELECT id, name, price, image_url, category FROM products";
$conditions = [];
$params = [];
$paramTypes = "";

if (!empty($selectedCategories)) {
    $placeholders = implode(',', array_fill(0, count($selectedCategories), '?'));
    $conditions[] = "category IN ($placeholders)";
    $params = array_merge($params, $selectedCategories);
    $paramTypes .= str_repeat("s", count($selectedCategories));
}

if (!empty($searchQuery)) {
    $conditions[] = "name LIKE ?";
    $params[] = "%" . $searchQuery . "%";
    $paramTypes .= "s";
}

if (!empty($conditions)) {
    $sql_products .= " WHERE " . implode(" AND ", $conditions);
}

$stmt_products = $conn->prepare($sql_products);
if (!empty($params)) {
    $stmt_products->bind_param($paramTypes, ...$params);
}
$stmt_products->execute();
$result_products = $stmt_products->get_result();
$products = $result_products->fetch_all(MYSQLI_ASSOC);
$stmt_products->close();

// Fetch distinct categories for the filter
$sql_categories = "SELECT DISTINCT category FROM products WHERE category IS NOT NULL AND category != ''";
$result_categories = $conn->query($sql_categories);
$categories = [];
while ($row = $result_categories->fetch_assoc()) {
    $categories[] = $row['category'];
}

$conn->close();

?>

<section class="page-title">
    <h2>Semua Produk</h2>
</section>

<div class="product-page-container">
    <aside class="filter-sidebar">
        <h3>FILTER</h3>
        <form action="produk.php" method="GET">
            <div class="filter-group">
                <?php foreach ($categories as $category): ?>
                    <label>
                        <input type="checkbox" name="category[]" value="<?php echo htmlspecialchars($category); ?>"
                            <?php echo in_array($category, $selectedCategories) ? 'checked' : ''; ?>>
                        <?php echo htmlspecialchars(ucfirst($category)); ?>
                    </label><br>
                <?php endforeach; ?>
            </div>
            <button type="submit" class="filter-button">Terapkan Filter</button>
            <button type="button" class="clear-filter-button" onclick="window.location.href='produk.php'">Hapus Filter</button>
        </form>
    </aside>

    <section class="product-listing-main">
        <div class="product-grid">
            <?php if (!empty($products)): ?>
                <?php foreach ($products as $product): ?>
                    <div class="product-item">
                        <img src="<?php echo htmlspecialchars($product['image_url'] ? $product['image_url'] : 'https://via.placeholder.com/200x200?text=No+Image'); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        <p><?php echo htmlspecialchars($product['name']); ?></p>
                        <p>Rp. <?php echo number_format($product['price'], 0, ',', '.'); ?></p>
                        <form action="product_detail.php" method="GET">
                            <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                            <button type="submit">Lihat Detail</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Tidak ada produk yang ditemukan.</p>
            <?php endif; ?>
        </div>
    </section>
</div>

<?php
include 'footer.php';
?>
