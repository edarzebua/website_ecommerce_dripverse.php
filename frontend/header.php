<?php
session_start();
// Start session if needed
// session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : 'DRIPVERSE - Your Style, Your Custom Universe'; ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header>
        <div class="navbar">
            <div class="logo">
                <a href="index.php">
                    <img src="assets/images/logo/logo_dripverse.png" alt="Dripverse Logo">
                    <div class="logo-text-content">
                        <h1>DRIPVERSE</h1>
                        <p>Your Style, Your Custom Universe</p>
                    </div>
                </a>
            </div>
            <div class="search-bar">
                <form action="produk.php" method="GET" class="search-form">
                    <i class="fas fa-search"></i>
                    <input type="text" name="search_query" placeholder="Search by product, brand & more...">
                    <button type="submit" style="display: none;"></button> <!-- Hidden submit button to trigger form submission -->
                </form>
                <i class="fas fa-camera"></i>
            </div>
            <div class="header-right">
                <nav>
                    <ul>
                        <li><a href="index.php">HOME</a></li>
                        <li><a href="produk.php">PRODUK</a></li>
                        <li><a href="aboutus.php">ABOUT US</a></li>
                    </ul>
                </nav>
                <div class="user-actions">
                    <a href="cart.php"><i class="fas fa-shopping-cart"></i></a>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="profile.php"><i class="fas fa-user-circle"></i></a>
                        <a href="logout.php"><i class="dropdown-menu"></i></a>
                    <?php else: ?>
                        <a href="login.php"><i class="fas fa-user-circle"></i></a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>
    <main>
