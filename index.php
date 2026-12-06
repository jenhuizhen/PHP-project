<?php
require_once 'includes/functions.php';
$pageTitle = 'Home';
require_once 'includes/header.php';

// Check if category filter is applied
if (isset($_GET['category']) && !empty($_GET['category'])) {
    // Get posts by category
    $query = "
        SELECT p.*, u.Username, c.CategoryName 
        FROM Posts p 
        JOIN Users u ON p.UserID = u.UserID 
        JOIN Categories c ON p.CategoryID = c.CategoryID 
        WHERE p.CategoryID = ? 
        ORDER BY p.UploadDate DESC 
        LIMIT 10";
    
    $stmt = $pdo->prepare($query);
    $stmt->execute([$_GET['category']]);
    $posts = $stmt->fetchAll();
} else {
    $posts = getRecentPosts($pdo);
}
?>

<div class="hero">
    <h1>Welcome to Weeb Academy</h1>
    <p>Your ultimate study discussions forum</p>
    <?php if (!isLoggedIn()): ?>
        <div style="margin-top: 2rem;">
            <a href="register.php" class="btn" style="margin-right: 1rem;">Join Our Community</a>
        </div>
    <?php endif; ?>
</div>

<div class="card">
    <h2><?php echo isset($_GET['category']) ? 'Category Posts' : 'Recent Discussions'; ?></h2>
    
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-error"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>
    
    <?php if (isset($_GET['category'])): ?>
        <p><a href="index.php" class="btn-secondary">← Back to all posts</a></p>
    <?php endif; ?>
    
    <div class="post-grid">
        <?php
        if ($posts && count($posts) > 0):
            foreach ($posts as $post):
        ?>
            <div class="post-card">
                <div class="post-content">
                    <h3><a href="posts/view.php?id=<?php echo $post['PostID']; ?>"><?php echo htmlspecialchars($post['Title']); ?></a></h3>
                    <p><?php echo htmlspecialchars(substr($post['Description'] ?? '', 0, 100)); ?>...</p>
                    <div class="post-meta">
                        <span>By: <?php echo htmlspecialchars($post['Username']); ?></span>
                        <span>Category: <?php echo htmlspecialchars($post['CategoryName']); ?></span>
                        <span><?php echo date('M d, Y', strtotime($post['UploadDate'])); ?></span>
                    </div>
                </div>
            </div>
        <?php
            endforeach;
        else:
        ?>
            <div style="text-align: center; padding: 3rem;">
                <h3 style="color: var(--primary-color); margin-bottom: 1rem;">No Posts Yet</h3>
                <p>Be the first to start a discussion!</p>
                <?php if (isLoggedIn()): ?>
                    <a href="posts/create.php" class="btn" style="margin-top: 1rem;">Create Your First Post</a>
                <?php else: ?>
                    <p><a href="login.php">Login</a> to create your first post.</p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>