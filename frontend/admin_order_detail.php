<?php
$pageTitle = "Detail Pesanan Admin - DRIPVERSE";
include 'header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

require_once '../backend/db.php';

$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$order_details = null;
$order_items = [];
$user_info = null;

if ($order_id > 0) {
    // Fetch order details
    $stmt_order = $conn->prepare("SELECT o.id, o.order_date, o.total_amount, o.status, u.username, u.email, u.full_name, u.address, u.city, u.postal_code, u.phone FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ?");
    $stmt_order->bind_param("i", $order_id);
    $stmt_order->execute();
    $result_order = $stmt_order->get_result();
    $order_details = $result_order->fetch_assoc();
    $stmt_order->close();

    if ($order_details) {
        // Fetch order items
        $stmt_items = $conn->prepare("SELECT p.name, p.image_url, oi.quantity, oi.price FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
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

if (!$order_details) {
    header("Location: admin_orders.php?error=Pesanan tidak ditemukan.");
    exit();
}

?>

<section class="page-title">
    <h2>Detail Pesanan Admin #<?php echo htmlspecialchars($order_details['id']); ?></h2>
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
            <h3>Informasi Pesanan</h3>
            <p><strong>ID Pesanan:</strong> <?php echo htmlspecialchars($order_details['id']); ?></p>
            <p><strong>Tanggal Pesanan:</strong> <?php echo date('d F Y H:i', strtotime($order_details['order_date'])); ?></p>
            <p><strong>Total Jumlah:</strong> Rp. <?php echo number_format($order_details['total_amount'], 0, ',', '.'); ?></p>
            <p><strong>Status:</strong> <span class="order-status-<?php echo htmlspecialchars($order_details['status']); ?>"><?php echo htmlspecialchars(ucfirst($order_details['status'])); ?></span></p>

            <h4>Informasi Pelanggan:</h4>
            <p><strong>Username:</strong> <?php echo htmlspecialchars($order_details['username']); ?></p>
            <p><strong>Nama Lengkap:</strong> <?php echo htmlspecialchars($order_details['full_name']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($order_details['email']); ?></p>
            <p><strong>Telepon:</strong> <?php echo htmlspecialchars($order_details['phone']); ?></p>
            <p><strong>Alamat Pengiriman:</strong> <?php echo htmlspecialchars($order_details['address']) . ', ' . htmlspecialchars($order_details['city']) . ', ' . htmlspecialchars($order_details['postal_code']); ?></p>

            <h4>Item Pesanan:</h4>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Gambar</th>
                        <th>Nama Produk</th>
                        <th>Jumlah</th>
                        <th>Harga Satuan</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($order_items as $item): ?>
                        <tr>
                            <td><img src="<?php echo htmlspecialchars($item['image_url'] ? $item['image_url'] : 'https://via.placeholder.com/50x50?text=No+Image'); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="product-thumbnail"></td>
                            <td><?php echo htmlspecialchars($item['name']); ?></td>
                            <td><?php echo htmlspecialchars($item['quantity']); ?></td>
                            <td>Rp. <?php echo number_format($item['price'], 0, ',', '.'); ?></td>
                            <td>Rp. <?php echo number_format($item['quantity'] * $item['price'], 0, ',', '.'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="order-actions">
                <h4>Ubah Status Pesanan:</h4>
                <form action="../backend/admin_update_order_status.php" method="POST" class="status-update-form">
                    <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($order_details['id']); ?>">
                    <select name="status">
                        <option value="pending" <?php echo ($order_details['status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                        <option value="completed" <?php echo ($order_details['status'] == 'completed') ? 'selected' : ''; ?>>Completed</option>
                        <option value="cancelled" <?php echo ($order_details['status'] == 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                    </select>
                    <button type="submit">Update Status</button>
                </form>
                <?php if (isset($_GET['success'])): ?>
                    <p class="success-message" style="margin-top: 10px;">Status berhasil diperbarui!</p>
                <?php endif; ?>
                <?php if (isset($_GET['error'])): ?>
                    <p class="error-message" style="margin-top: 10px;">Error: <?php echo htmlspecialchars($_GET['error']); ?></p>
                <?php endif; ?>
            </div>

            <a href="admin_orders.php" class="cancel-button">Kembali ke Daftar Pesanan</a>
        </div>
    </section>
</div>

<?php
include 'footer.php';
?>
