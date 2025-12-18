<?php
// Pengaturan ini membantu menampilkan error di browser saat dalam tahap pengembangan (debugging)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// =======================================================================
// PERBAIKAN UTAMA: Mengubah path untuk mencari 'db.php' satu tingkat ke atas (folder induk)
// Asumsi: register_process.php ada di 'dripverse/frontend/' dan db.php ada di 'dripverse/'
// =======================================================================
require_once 'db.php'; 

// Cek apakah koneksi berhasil sebelum melanjutkan
if (isset($conn) && $conn->connect_error) {
    // Pastikan variabel $conn didefinisikan di db.php
    die("Koneksi ke database gagal: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Sanitize input untuk keamanan tambahan dan memastikan data bersih
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // --- Validasi Input ---
    
    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        echo "Harap lengkapi semua kolom.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Format email tidak valid.";
    } elseif ($password !== $confirm_password) {
        echo "Konfirmasi password tidak cocok.";
    } elseif (strlen($password) < 6) { 
        // Tambahan: Pastikan password memiliki panjang minimum
        echo "Password minimal harus 6 karakter.";
    } else {
        
        // --- Cek Ketersediaan Username/Email ---
        
        // Pastikan variabel $conn tersedia dari file db.php
        if (!isset($conn)) {
            echo "Error internal: Objek koneksi database tidak ditemukan.";
            exit();
        }
        
        $checkStmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $checkStmt->bind_param("ss", $username, $email);
        $checkStmt->execute();
        $checkStmt->store_result();

        if ($checkStmt->num_rows > 0) {
            echo "Username atau email sudah terdaftar.";
        } else {
            
            // --- Proses Pendaftaran ---
            
            // Hash the password untuk keamanan
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert new user into the database
            $insertStmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $insertStmt->bind_param("sss", $username, $email, $hashed_password);

            if ($insertStmt->execute()) {
                
                // Pendaftaran berhasil
                echo "Pendaftaran berhasil. Silakan <a href=\"../frontend/login.php\">login</a>.";
                
                // Opsional: Langsung redirect ke halaman login
                // header("Location: ../frontend/login.php");
                // exit();
                
            } else {
                echo "Error saat menyimpan data: " . $insertStmt->error;
            }
            $insertStmt->close();
        }
        $checkStmt->close();
    }
    
    // Tutup koneksi di akhir proses POST
    $conn->close();
    
} else {
    echo "Akses tidak valid. Formulir harus disubmit dengan metode POST.";
}
?>
