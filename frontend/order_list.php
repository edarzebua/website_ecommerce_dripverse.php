<?php
$pageTitle = "Daftar Pesanan - DRIPVERSE";
include 'header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once '../backend/db.php';

$user_id = $_SESSION['user_id'];
$orders = [];

$stmt = $conn->prepare("SELECT id, order_date, total_amount, status FROM orders WHERE user_id = ? ORDER BY order_date DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
}
$stmt->close();
$conn->close();

$profile_image = '/dripverse/frontend/assets/images/profile/profile.png';
?>

<section class="page-title">
    <h2>Daftar Pesanan Saya</h2>
</section>

<div class="profile-page-container">
    <aside class="profile-sidebar">
        <div class="profile-avatar">
            <img src="<?php echo htmlspecialchars($profile_image); ?>" alt="Profile Picture">
        </div>
        <p class="profile-email"><?php echo htmlspecialchars($_SESSION['email']); ?></p>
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
        <div class="detail-card">
            <h3>Daftar Pesanan</h3>
            <?php if (empty($orders)): ?>
                <p>Anda belum memiliki pesanan.</p>
            <?php else: ?>
                <div class="order-list-items">
                    <?php foreach ($orders as $order): ?>
                        <div class="order-item-card">
                            <p><strong>Pesanan ID:</strong> <?php echo htmlspecialchars($order['id']); ?></p>
                            <p><strong>Tanggal Pesanan:</strong> <?php echo date('d F Y H:i', strtotime($order['order_date'])); ?></p>
                            <p><strong>Total:</strong> Rp. <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></p>
                            <p><strong>Status:</strong> <span class="order-status-<?php echo htmlspecialchars($order['status']); ?>"><?php echo htmlspecialchars(ucfirst($order['status'])); ?></span></p>
                            <a href="order_detail.php?id=<?php echo $order['id']; ?>" class="view-order-button">Lihat Detail</a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
</div>

<?php
include 'footer.php';
?>

