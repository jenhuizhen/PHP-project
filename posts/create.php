<?php
// Set flag for subdirectory
$is_in_subfolder = true;
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    header("Location: ../login.php");
    exit();
}

$pageTitle = 'Create Post';
require_once '../includes/header.php';

$categories = getAllCategories($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $categoryId = $_POST['category_id'];
    $embedLink = trim($_POST['embed_link']);
    
    $errors = [];
    
    if (empty($title)) {
        $errors[] = "Title is required";
    }
    
    if (empty($categoryId)) {
        $errors[] = "Category is required";
    }
    
    if (empty($errors)) {
        $postId = generateID('PST');
        
        $stmt = $pdo->prepare("
            INSERT INTO Posts (PostID, UserID, CategoryID, Title, Description, EmbedLink) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        
        if ($stmt->execute([$postId, $_SESSION['user_id'], $categoryId, $title, $description, $embedLink])) {
            $_SESSION['success'] = "Post created successfully!";
            header("Location: view.php?id=" . $postId);
            exit();
        } else {
            $errors[] = "Failed to create post";
        }
    }
}
?>

<div class="card">
    <h2>Create New Post</h2>
    
    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $error): ?>
                <p><?php echo $error; ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <form method="POST" action="">
        <div class="form-group">
            <label for="title">Title:</label>
            <input type="text" id="title" name="title" class="form-control" required>
        </div>
        
        <div class="form-group">
            <label for="category_id">Category:</label>
            <select id="category_id" name="category_id" class="form-control" required>
                <option value="">Select a category</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?php echo $category['CategoryID']; ?>">
                        <?php echo htmlspecialchars($category['CategoryName']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label for="description">Description:</label>
            <textarea id="description" name="description" class="form-control" rows="5" required></textarea>
        </div>
        
        <div class="form-group">
            <label for="embed_link">Embed Link (optional):</label>
            <input type="url" id="embed_link" name="embed_link" class="form-control" 
                   placeholder="https://www.youtube.com/embed/...">
        </div>
        
        <button type="submit" class="btn">Create Post</button>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>
