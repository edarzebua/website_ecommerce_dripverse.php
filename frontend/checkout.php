<?php
$pageTitle = "Checkout - DRIPVERSE";
include 'header.php';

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

if (empty($cart_items)) {
    echo '<section class="page-title"><h2>Keranjang Anda kosong.</h2><p>Tidak ada item untuk checkout.</p></section>';
    include 'footer.php';
    exit();
}

// Fetch user address/info for pre-filling form (optional, could be added to users table)
// For now, simple text inputs

?>

<section class="page-title">
    <h2>Checkout Pesanan</h2>
</section>

<section class="checkout-content">
    <div class="order-summary">
        <h3>Ringkasan Pesanan</h3>
        <?php foreach ($cart_items as $item): ?>
            <div class="summary-item">
                <p><?php echo htmlspecialchars($item['name']); ?> x <?php echo $item['quantity']; ?></p>
                <p>Rp. <?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?></p>
            </div>
        <?php endforeach; ?>
        <div class="summary-total">
            <p>Total:</p>
            <p>Rp. <?php echo number_format($total_price, 0, ',', '.'); ?></p>
        </div>
    </div>

    <div class="shipping-payment-form">
        <h3>Informasi Pengiriman dan Pembayaran</h3>
        <form action="../backend/process_checkout.php" method="POST">
            <div class="input-group">
                <label for="address">Alamat Lengkap:</label>
                <input type="text" id="address" name="address" placeholder="Jalan, Nomor Rumah, RT/RW, Kelurahan, Kecamatan" required>
            </div>
            <div class="input-group">
                <label for="city">Kota/Kabupaten:</label>
                <input type="text" id="city" name="city" required>
            </div>
            <div class="input-group">
                <label for="postal_code">Kode Pos:</label>
                <input type="text" id="postal_code" name="postal_code" required>
            </div>
            <div class="input-group">
                <label for="phone">Nomor Telepon:</label>
                <input type="text" id="phone" name="phone" required>
            </div>

            <h4>Metode Pembayaran:</h4>
            <div class="input-group">
                <input type="radio" id="bank_transfer" name="payment_method" value="bank_transfer" checked onchange="toggleBankDetails()">
                <label for="bank_transfer">Transfer Bank (BRI)</label><br>
                <input type="radio" id="e_wallet" name="payment_method" value="e_wallet" onchange="toggleBankDetails()">
                <label for="e_wallet">E-wallet</label><br>
                <input type="radio" id="cod" name="payment_method" value="cod" onchange="toggleBankDetails()">
                <label for="cod">Cash On Delivery (COD)</label>
            </div>

            <div id="bank-details-section" class="payment-details-section">
                <div class="bank-info-card">
                    <p class="bank-name">BRI (Dicek Otomatis)</p>
                    <p class="account-number">No Rekening</p>
                    <p class="account-value" id="bri-account-number">5276 2432457 534</p>
                    <p class="account-name">An : Dripverse</p>
                    <button type="button" class="copy-button" onclick="copyToClipboard('bri-account-number')">Salin</button>
                </div>
                <div class="bank-transfer-instructions">
                    <h3>Transfer Bank</h3>
                    <ul>
                        <li>Klik buka aplikasi Brimo dan log in ke akun Brimo</li>
                        <li>Masuk ke halaman transfer virtual account untuk memeriksa account number <span id="bri-account-number-instructions">5276 2432457 534</span></li>
                        <li>Pastikan jumlah pembayaran sudah benar dan klik selanjutnya</li>
                        <li>Periksa semua informasi yang ada di layar sudah benar kemudian klik konfirmasi dan masukkan PIN</li>
                        <li>Transaksi akan di proses di aplikasi Brimo. Setelah transaksi berhasil klik selesai</li>
                    </ul>
                </div>
            </div>

            <button type="submit" class="checkout-button">Konfirmasi Pesanan</button>
        </form>
        <?php
        if (isset($_GET['error'])) {
            echo '<p class="error-message">' . htmlspecialchars($_GET['error']) . '</p>';
        }
        ?>
    </div>
</section>

<script>
function toggleBankDetails() {
    const bankTransferRadio = document.getElementById('bank_transfer');
    const bankDetailsSection = document.getElementById('bank-details-section');
    if (bankTransferRadio.checked) {
        bankDetailsSection.style.display = 'block';
    } else {
        bankDetailsSection.style.display = 'none';
    }
}

function copyToClipboard(elementId) {
    const element = document.getElementById(elementId);
    const textToCopy = element.textContent || element.innerText;

    // Use the modern Clipboard API if available
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(textToCopy).then(() => {
            alert('Nomor rekening berhasil disalin!');
        }).catch(err => {
            console.error('Gagal menyalin: ', err);
            fallbackCopyToClipboard(textToCopy);
        });
    } else {
        // Fallback for older browsers
        fallbackCopyToClipboard(textToCopy);
    }
}

function fallbackCopyToClipboard(textToCopy) {
    const textarea = document.createElement('textarea');
    textarea.value = textToCopy;
    textarea.style.position = 'fixed'; // Prevent scrolling to bottom of page
    document.body.appendChild(textarea);
    textarea.focus();
    textarea.select();
    try {
        document.execCommand('copy');
        alert('Nomor rekening berhasil disalin!');
    } catch (err) {
        console.error('Gagal menyalin (fallback): ', err);
    }
    document.body.removeChild(textarea);
}

// Initialize display on page load
document.addEventListener('DOMContentLoaded', toggleBankDetails);
</script>

<?php
$conn->close();
include 'footer.php';
?>

