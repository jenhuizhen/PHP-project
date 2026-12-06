<?php
// Set flag for subdirectory
$is_in_subfolder = true;
require_once '../includes/functions.php';
$pageTitle = 'Categories';
require_once '../includes/header.php';

$categories = getAllCategories($pdo);
?>

<div class="card">
    <h2>Forum Categories</h2>
    
    <div class="category-grid">
        <?php foreach ($categories as $category): 
            $stmt = $pdo->prepare("SELECT COUNT(*) as post_count FROM Posts WHERE CategoryID = ?");
            $stmt->execute([$category['CategoryID']]);
            $postCount = $stmt->fetch()['post_count'];
        ?>
            <div class="category-card">
                <h3><?php echo htmlspecialchars($category['CategoryName']); ?></h3>
                <p><?php echo $postCount; ?> posts</p>
                <a href="../index.php?category=<?php echo urlencode($category['CategoryID']); ?>" class="btn">Browse</a>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<style>
.category-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 1.5rem;
    margin-top: 2rem;
}

.category-card {
    background: #f8f9fa;
    padding: 2rem;
    border-radius: 10px;
    text-align: center;
    border: 2px solid #e9ecef;
    transition: all 0.3s;
}

.category-card:hover {
    border-color: #667eea;
    transform: translateY(-3px);
}

.category-card h3 {
    color: #333;
    margin-bottom: 0.5rem;
}

.category-card p {
    color: #666;
    margin-bottom: 1rem;
}
</style>

<?php require_once '../includes/footer.php'; ?>
