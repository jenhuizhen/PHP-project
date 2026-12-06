<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weeb Academy - <?php echo $pageTitle ?? 'Forum'; ?></title>
    <link rel="stylesheet" href="<?php echo isset($is_in_subfolder) ? '../' : ''; ?>css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo-container">
                <img src="<?php echo isset($is_in_subfolder) ? '../' : ''; ?>img/gambar_logo_weeb_academy.png" 
                     alt="Weeb Academy Logo" 
                     class="logo-img">
                <a href="<?php echo isset($is_in_subfolder) ? '../index.php' : 'index.php'; ?>" class="logo-text">Weeb Academy</a>
            </div>
            
            <div class="nav-links">
                <a href="<?php echo isset($is_in_subfolder) ? '../index.php' : 'index.php'; ?>">Home</a>
                <a href="<?php echo isset($is_in_subfolder) ? 'categories.php' : 'posts/categories.php'; ?>">Categories</a>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="<?php echo isset($is_in_subfolder) ? 'create.php' : 'posts/create.php'; ?>">Create Post</a>
                    <span class="welcome">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
                    <a href="<?php echo isset($is_in_subfolder) ? '../logout.php' : 'logout.php'; ?>" class="btn-secondary">Logout</a>
                <?php else: ?>
                    <a href="<?php echo isset($is_in_subfolder) ? '../login.php' : 'login.php'; ?>" class="btn-secondary">Login</a>
                    <a href="<?php echo isset($is_in_subfolder) ? '../register.php' : 'register.php'; ?>" class="btn">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    <main class="container">
