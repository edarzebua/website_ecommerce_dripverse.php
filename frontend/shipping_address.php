<?php
$pageTitle = "Alamat Pengiriman - DRIPVERSE";
include 'header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once '../backend/db.php';

$user_id = $_SESSION['user_id'];
$address = $city = $postal_code = $phone = "";

// Fetch existing address details
$stmt = $conn->prepare("SELECT address, city, postal_code, phone FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($address, $city, $postal_code, $phone);
$stmt->fetch();
$stmt->close();
$conn->close();

$profile_image = '/dripverse/frontend/assets/images/profile/profile.png';
?>

<section class="page-title">
    <h2>Alamat Pengiriman</h2>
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
                <li><a href="order_list.php"><i class="fas fa-star"></i> Daftar Pesanan</a></li>
                <li><a href="shipping_address.php" class="active"><i class="fas fa-map-marker-alt"></i> Alamat Pengiriman</a></li>
                <li><a href="logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </nav>
    </aside>

    <section class="profile-detail-content">
        <div class="detail-card">
            <h3>Kelola Alamat Pengiriman</h3>
            <form action="../backend/update_shipping_address.php" method="POST">
                <div class="input-group">
                    <label for="address">Alamat Lengkap:</label>
                    <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($address); ?>" placeholder="Jalan, Nomor Rumah, RT/RW, Kelurahan, Kecamatan" required>
                </div>
                <div class="input-group">
                    <label for="city">Kota/Kabupaten:</label>
                    <input type="text" id="city" name="city" value="<?php echo htmlspecialchars($city); ?>" required>
                </div>
                <div class="input-group">
                    <label for="postal_code">Kode Pos:</label>
                    <input type="text" id="postal_code" name="postal_code" value="<?php echo htmlspecialchars($postal_code); ?>" required>
                </div>
                <div class="input-group">
                    <label for="phone">Nomor Telepon:</label>
                    <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>" required>
                </div>
                <button type="submit" class="auth-button">Simpan Alamat</button>
            </form>
            <?php
            if (isset($_GET['success'])) {
                echo '<p class="success-message">Alamat berhasil diperbarui!</p>';
            }
            if (isset($_GET['error'])) {
                echo '<p class="error-message">' . htmlspecialchars($_GET['error']) . '</p>';
            }
            ?>
        </div>
    </section>
</div>

<?php
include 'footer.php';
?>

