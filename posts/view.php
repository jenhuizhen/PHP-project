<?php
// Set flag for subdirectory
$is_in_subfolder = true;
require_once '../includes/functions.php';

if (!isset($_GET['id'])) {
    header("Location: ../index.php");
    exit();
}

$postId = $_GET['id'];
$post = getPostById($pdo, $postId);
$comments = getCommentsByPost($pdo, $postId);

if (!$post) {
    header("Location: ../index.php");
    exit();
}

$pageTitle = $post['Title'];
require_once '../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isLoggedIn()) {
    $commentText = trim($_POST['comment_text']);
    
    if (!empty($commentText)) {
        $commentId = generateID('CMT');
        
        $stmt = $pdo->prepare("
            INSERT INTO Comments (CommentID, UserID, PostID, CommentText) 
            VALUES (?, ?, ?, ?)
        ");
        
        if ($stmt->execute([$commentId, $_SESSION['user_id'], $postId, $commentText])) {
            $_SESSION['success'] = "Comment added successfully!";
            header("Location: view.php?id=" . $postId);
            exit();
        }
    }
}
?>

<div class="card">
    <article>
        <h1><?php echo htmlspecialchars($post['Title']); ?></h1>
        
        <div class="post-meta">
            <span>Posted by: <?php echo htmlspecialchars($post['Username']); ?></span>
            <span>Category: <?php echo htmlspecialchars($post['CategoryName']); ?></span>
            <span><?php echo date('F j, Y \a\t g:i A', strtotime($post['UploadDate'])); ?></span>
        </div>
        
        <p><?php echo nl2br(htmlspecialchars($post['Description'])); ?></p>
        
        <?php if (!empty($post['EmbedLink'])): ?>
            <div class="embed-container">
                <iframe src="<?php echo htmlspecialchars($post['EmbedLink']); ?>" 
                        frameborder="0" allowfullscreen></iframe>
            </div>
        <?php endif; ?>
    </article>
    
    <div class="comment-section">
        <h3>Comments (<?php echo count($comments); ?>)</h3>
        
        <?php if (isLoggedIn()): ?>
            <form method="POST" action="" class="comment-form">
                <div class="form-group">
                    <label for="comment_text">Add a comment:</label>
                    <textarea id="comment_text" name="comment_text" class="form-control" rows="3" required></textarea>
                </div>
                <button type="submit" class="btn">Post Comment</button>
            </form>
        <?php else: ?>
            <p><a href="../login.php">Login</a> to comment on this post.</p>
        <?php endif; ?>
        
        <?php foreach ($comments as $comment): ?>
            <div class="comment">
                <div class="comment-meta">
                    <span>By: <?php echo htmlspecialchars($comment['Username']); ?></span>
                    <span><?php echo date('M j, Y g:i A', strtotime($comment['CommentDate'])); ?></span>
                </div>
                <p><?php echo nl2br(htmlspecialchars($comment['CommentText'])); ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
