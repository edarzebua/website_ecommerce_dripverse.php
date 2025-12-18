<?php
$pageTitle = "Laporan Pemesanan Admin - DRIPVERSE";
include 'header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

require_once '../backend/db.php';

$orders = [];
$stmt = $conn->prepare("SELECT o.id, u.username, o.order_date, o.total_amount, o.status FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.order_date DESC");
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
}
$stmt->close();
$conn->close();

?>

<section class="page-title">
    <h2>Laporan Pemesanan Admin</h2>
</section>

<div class="admin-container">
    <aside class="admin-sidebar">
        <h3>Admin Menu</h3>
        <ul>
            <li><a href="admin_dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="admin_products.php"><i class="fas fa-box"></i> Kelola Produk</a></li>
            <li><a href="admin_orders.php" class="active"><i class="fas fa-file-invoice"></i> Laporan Pemesanan</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </aside>

    <section class="admin-content-main">
        <div class="detail-card">
            <h3>Daftar Semua Pesanan</h3>

            <?php if (empty($orders)): ?>
                <p>Tidak ada pesanan yang ditemukan.</p>
            <?php else: ?>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID Pesanan</th>
                            <th>Pengguna</th>
                            <th>Tanggal Pesanan</th>
                            <th>Total Jumlah</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($order['id']); ?></td>
                                <td><?php echo htmlspecialchars($order['username']); ?></td>
                                <td><?php echo date('d F Y H:i', strtotime($order['order_date'])); ?></td>
                                <td>Rp. <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></td>
                                <td><span class="order-status-<?php echo htmlspecialchars($order['status']); ?>"><?php echo htmlspecialchars(ucfirst($order['status'])); ?></span></td>
                                <td>
                                    <a href="admin_order_detail.php?id=<?php echo $order['id']; ?>" class="view-order-button">Lihat Detail</a>
                                    <!-- Anda bisa menambahkan opsi untuk mengubah status pesanan di sini -->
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

