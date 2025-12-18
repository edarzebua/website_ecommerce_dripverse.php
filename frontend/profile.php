<?php
$pageTitle = "Profil Saya - DRIPVERSE";
include 'header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once '../backend/db.php';

$user_id = $_SESSION['user_id'];
$username = $full_name = $email = "";

$stmt = $conn->prepare("SELECT username, full_name, email FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($username, $full_name, $email);
$stmt->fetch();
$stmt->close();
$conn->close();

// Default profile image
$profile_image = '/dripverse/frontend/assets/images/profile/profile.png'; // Default profile image

?>
    
<section class="page-title">
    <h2>Profil Saya</h2>
</section>

<div class="profile-page-container">
    <aside class="profile-sidebar">
        <div class="profile-avatar">
            <img src="<?php echo htmlspecialchars($profile_image); ?>" alt="Profile Picture">
        </div>
        <p class="profile-email"><?php echo htmlspecialchars($email); ?></p>
        <nav class="profile-nav">
            <ul>
                <li><a href="profile.php" class="active"><i class="fas fa-user"></i> Informasi Akun</a></li>
                <li><a href="order_list.php"><i class="fas fa-star"></i> Daftar Pesanan</a></li>
                <li><a href="shipping_address.php"><i class="fas fa-map-marker-alt"></i> Alamat Pengiriman</a></li>
                <li><a href="logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </nav>
    </aside>

    <section class="profile-detail-content">
        <div class="detail-card">
            <h3>Detail Akun</h3>
            <form action="../backend/update_profile.php" method="POST">
                <div class="input-group">
                    <label for="full_name">Nama Lengkap</label>
                    <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($full_name); ?>" required>
                </div>
                <div class="input-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
                </div>
                <!-- Input username disembunyikan atau hanya ditampilkan sebagai teks jika tidak bisa diubah -->
                <input type="hidden" name="username" value="<?php echo htmlspecialchars($username); ?>">
                
                <button type="submit" class="auth-button">Ubah Profil</button>
            </form>
            <?php
            if (isset($_GET['success'])) {
                echo '<p class="success-message">Profil berhasil diperbarui!</p>';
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
