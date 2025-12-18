<?php
$pageTitle = "Register - DRIPVERSE";
// No header.php include here as it's a distinct auth layout
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : 'DRIPVERSE'; ?></title>
    <link rel="stylesheet" href="auth.css"> <!-- Custom CSS for auth pages -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-logo">
            <img src="../frontend/assets/images/logo/logo_dripverse.png" alt="Dripverse Logo">
            </div>
            <h2>DAFTAR AKUN BARU</h2>
            <form action="../backend/register_process.php" method="POST">
                <div class="input-group">
                    <input type="text" name="username" placeholder="User name" required>
                </div>
                <div class="input-group">
                    <input type="email" name="email" placeholder="Email" required>
                </div>
                <div class="input-group">
                    <input type="password" name="password" placeholder="Password" required>
                </div>
                <div class="input-group">
                    <input type="password" name="confirm_password" placeholder="Confirm Password" required>
                </div>
                <button type="submit" class="auth-button">DAFTAR</button>
            </form>
            <div class="auth-footer">
                <p>Sudah punya akun? <a href="login.php">Masuk disini</a></p>
            </div>
        </div>
    </div>
</body>
</html>
