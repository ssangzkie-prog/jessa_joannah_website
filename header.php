<?php
// Start session and include database connection
require_once 'auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jessa & Joannah - Professional Makeup Artistry</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <div class="header-top">
                <div class="logo">Jessa & <span>Joannah</span></div>
                <nav>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="index.php#services">Services</a></li>
                        <li><a href="products.php">Shop</a></li>
                        <li><a href="index.php#artists">Artists</a></li>
                        <li><a href="index.php#gallery">Gallery</a></li>
                        <li><a href="booking.php">Book Consultation</a></li>
                    </ul>
                </nav>
                <div class="nav-icons">
                    <?php if (isLoggedIn()): ?>
                        <a href="profile.php" id="user-icon" title="My Profile">
                            <i class="fas fa-user"></i>
                            <span class="user-name"><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                        </a>
                    <?php else: ?>
                        <a href="login.php" id="user-icon" title="Login">
                            <i class="fas fa-user"></i>
                        </a>
                    <?php endif; ?>
                    <a href="#" id="cart-icon">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="cart-count">0</span>
                    </a>
                </div>
            </div>
        </div>
    </header>