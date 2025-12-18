<?php
$pageTitle = "Konfirmasi Pesanan - DRIPVERSE";
include 'header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once '../backend/db.php';

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
$order_details = null;
$order_items = [];

if ($order_id > 0) {
    // Fetch order details
    $stmt_order = $conn->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
    $stmt_order->bind_param("ii", $order_id, $_SESSION['user_id']);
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
    <h2>Konfirmasi Pesanan Anda</h2>
</section>

<section class="confirmation-content">
    <?php if ($order_details): ?>
        <div class="confirmation-card">
            <p class="success-message"><i class="fas fa-check-circle"></i> Pesanan Anda telah berhasil dibuat!</p>
            <h3>Detail Pesanan #<?php echo htmlspecialchars($order_details['id']); ?></h3>
            <p>Tanggal Pesanan: <?php echo date('d F Y H:i', strtotime($order_details['order_date'])); ?></p>
            <p>Total Pembayaran: Rp. <?php echo number_format($order_details['total_amount'], 0, ',', '.'); ?></p>
            <p>Metode Pembayaran: <?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $order_details['payment_method']))); ?></p>
            <p>Status: <span class="order-status-<?php echo htmlspecialchars($order_details['status']); ?>"><?php echo htmlspecialchars(ucfirst($order_details['status'])); ?></span></p>

            <h4>Item Pesanan:</h4>
            <ul>
                <?php foreach ($order_items as $item): ?>
                    <li><?php echo htmlspecialchars($item['name']); ?> (x<?php echo $item['quantity']; ?>) - Rp. <?php echo number_format($item['price'], 0, ',', '.'); ?></li>
                <?php endforeach; ?>
            </ul>

            <p>Terima kasih telah berbelanja di DRIPVERSE!</p>
            <a href="index.php" class="back-to-home-button">Kembali ke Beranda</a>
        </div>
    <?php else: ?>
        <div class="confirmation-card">
            <p class="error-message"><i class="fas fa-exclamation-circle"></i> Maaf, detail pesanan tidak ditemukan.</p>
            <a href="index.php" class="back-to-home-button">Kembali ke Beranda</a>
        </div>
    <?php endif; ?>
</section>

<?php
include 'footer.php';
?>

