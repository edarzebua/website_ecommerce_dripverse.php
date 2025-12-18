<?php
$pageTitle = "Keranjang Belanja - DRIPVERSE";
include 'header.php';

// Basic authentication check
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once '../backend/db.php';

$user_id = $_SESSION['user_id'];

$cart_items = [];
$total_price = 0;

$stmt = $conn->prepare("SELECT ci.id as cart_item_id, p.name, p.price, p.image_url, ci.quantity FROM cart_items ci JOIN products p ON ci.product_id = p.id WHERE ci.user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $cart_items[] = $row;
    $total_price += $row['price'] * $row['quantity'];
}
$stmt->close();
$conn->close();

?>

<section class="page-title">
    <h2>Keranjang Belanja Anda</h2>
</section>

<section class="cart-content">
    <?php if (empty($cart_items)): ?>
        <p>Keranjang Anda kosong. Yuk, <a href="index.php">mulai belanja</a>!</p>
    <?php else: ?>
        <div class="cart-items-list">
            <?php foreach ($cart_items as $item): ?>
                <div class="cart-item">
                    <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                    <div class="item-details">
                        <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                        <p>Harga: Rp. <?php echo number_format($item['price'], 0, ',', '.'); ?></p>
                        <div class="quantity-control">
                            <form action="../backend/update_cart.php" method="POST">
                                <input type="hidden" name="cart_item_id" value="<?php echo $item['cart_item_id']; ?>">
                                <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1">
                                <button type="submit" name="update_quantity">Update</button>
                            </form>
                            <form action="../backend/remove_from_cart.php" method="POST">
                                <input type="hidden" name="cart_item_id" value="<?php echo $item['cart_item_id']; ?>">
                                <button type="submit" name="remove_item">Hapus</button>
                            </form>
                        </div>
                        <p>Subtotal: Rp. <?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="cart-summary">
            <h3>Total Belanja: Rp. <?php echo number_format($total_price, 0, ',', '.'); ?></h3>
            <button class="checkout-button" onclick="window.location.href='checkout.php'">Lanjutkan ke Checkout</button>
        </div>
    <?php endif; ?>
</section>

<?php
include 'footer.php';
?>
