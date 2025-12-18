<?php
$pageTitle = "Detail Pesanan - DRIPVERSE";
include 'header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once '../backend/db.php';

$user_id = $_SESSION['user_id'];
$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$order_details = null;
$order_items = [];
$email = $_SESSION['email']; // Ambil email dari sesi

// Jalur gambar profil (jalur absolut)
$profile_image = '/dripverse/frontend/assets/images/profile/profile.png';

if ($order_id > 0) {
    // Fetch order details
    $stmt_order = $conn->prepare("SELECT id, order_date, total_amount, payment_method, status FROM orders WHERE id = ? AND user_id = ?");
    $stmt_order->bind_param("ii", $order_id, $user_id);
    $stmt_order->execute();
    $result_order = $stmt_order->get_result();
    $order_details = $result_order->fetch_assoc();
    $stmt_order->close();

    if ($order_details) {
        // Fetch order items
        $stmt_items = $conn->prepare("SELECT p.name, oi.quantity, oi.price FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
        $stmt_items->bind_param("i", $order_id);
        $stmt_items->execute();
        $result_items = $stmt_items->get_result();
        while ($row = $result_items->fetch_assoc()) {
            $order_items[] = $row;
        }
        $stmt_items->close();
    }
}
$conn->close();

?>

<section class="page-title">
    <h2>Detail Pesanan</h2>
</section>

<div class="profile-page-container">
    <aside class="profile-sidebar">
        <div class="profile-avatar">
            <img src="<?php echo htmlspecialchars($profile_image); ?>" alt="Profile Picture">
        </div>
        <p class="profile-email"><?php echo htmlspecialchars($email); ?></p>
        <nav class="profile-nav">
            <ul>
                <li><a href="profile.php"><i class="fas fa-user"></i> Informasi Akun</a></li>
                <li><a href="order_list.php" class="active"><i class="fas fa-star"></i> Daftar Pesanan</a></li>
                <li><a href="shipping_address.php"><i class="fas fa-map-marker-alt"></i> Alamat Pengiriman</a></li>
                <li><a href="logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </nav>
    </aside>

    <section class="profile-detail-content">
        <div class="detail-card order-details-card">
            <?php if ($order_details): ?>
                <h3>Detail Pesanan #<?php echo htmlspecialchars($order_details['id']); ?></h3>
                <p><strong>Tanggal Pesanan:</strong> <?php echo date('d F Y H:i', strtotime($order_details['order_date'])); ?></p>
                <p><strong>Total Pembayaran:</strong> Rp. <?php echo number_format($order_details['total_amount'], 0, ',', '.'); ?></p>
                <p><strong>Metode Pembayaran:</strong> <?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $order_details['payment_method']))); ?></p>
                <p><strong>Status:</strong> <span class="order-status-<?php echo htmlspecialchars($order_details['status']); ?>"><?php echo htmlspecialchars(ucfirst($order_details['status'])); ?></span></p>

                <h4>Item Pesanan:</h4>
                <ul>
                    <?php if (empty($order_items)): ?>
                        <li>Tidak ada item dalam pesanan ini.</li>
                    <?php else: ?>
                        <?php foreach ($order_items as $item): ?>
                            <li><?php echo htmlspecialchars($item['name']); ?> (x<?php echo $item['quantity']; ?>) - Rp. <?php echo number_format($item['price'], 0, ',', '.'); ?></li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </ul>

                <a href="order_list.php" class="back-to-home-button">Kembali ke Daftar Pesanan</a>
            <?php else: ?>
                <p class="error-message">Maaf, detail pesanan tidak ditemukan atau Anda tidak memiliki akses.</p>
                <a href="order_list.php" class="back-to-home-button">Kembali ke Daftar Pesanan</a>
            <?php endif; ?>
        </div>
    </section>
</div>

<?php
include 'footer.php';
?>
