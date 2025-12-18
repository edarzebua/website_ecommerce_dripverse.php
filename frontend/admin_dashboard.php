<?php
$pageTitle = "Admin Dashboard - DRIPVERSE";
include 'header.php';

// Basic authentication check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

?>

<section class="page-title">
    <h2>Selamat Datang, Admin <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
</section>

<section class="admin-content">
    <p>Ini adalah halaman dashboard admin. Di sini Anda bisa mengelola produk dan pesanan.</p>
    <nav class="admin-nav">
        <h3>Admin Menu</h3>
        <ul>
            <li><a href="admin_dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="admin_products.php"><i class="fas fa-box"></i> Kelola Produk</a></li>
            <li><a href="admin_orders.php"><i class="fas fa-file-invoice"></i> Laporan Pemesanan</a></li>
        </ul>
    </nav>
    <p><a href="logout.php" class="admin-logout-link"><i class="fas fa-sign-out-alt"></i> Logout</a></p>
</section>

<?php
include 'footer.php';
?>
