<?php
// Use absolute path for database connection
require_once __DIR__ . '/../config/database.php';

// Ensure $pdo is available globally
global $pdo;

function generateID($prefix) {
    return $prefix . strtoupper(substr(uniqid(), 7, 5));
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function getUserRole() {
    return $_SESSION['user_role'] ?? 'user';
}

function getAllCategories($pdo) {
    $stmt = $pdo->query("SELECT * FROM Categories ORDER BY CategoryName");
    return $stmt->fetchAll();
}

function getRecentPosts($pdo, $limit = 10) {
    // Use direct integer casting for LIMIT
    $query = "
        SELECT p.*, u.Username, c.CategoryName 
        FROM Posts p 
        JOIN Users u ON p.UserID = u.UserID 
        JOIN Categories c ON p.CategoryID = c.CategoryID 
        ORDER BY p.UploadDate DESC 
        LIMIT " . (int)$limit;
    
    $stmt = $pdo->query($query);
    return $stmt->fetchAll();
}

function getPostById($pdo, $postId) {
    $stmt = $pdo->prepare("
        SELECT p.*, u.Username, c.CategoryName 
        FROM Posts p 
        JOIN Users u ON p.UserID = u.UserID 
        JOIN Categories c ON p.CategoryID = c.CategoryID 
        WHERE p.PostID = ?
    ");
    $stmt->execute([$postId]);
    return $stmt->fetch();
}

function getCommentsByPost($pdo, $postId) {
    $stmt = $pdo->prepare("
        SELECT c.*, u.Username 
        FROM Comments c 
        JOIN Users u ON c.UserID = u.UserID 
        WHERE c.PostID = ? 
        ORDER BY c.CommentDate ASC
    ");
    $stmt->execute([$postId]);
    return $stmt->fetchAll();
}

// Function to check if user exists
function userExists($pdo, $username, $email = null) {
    if ($email) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM Users WHERE Username = ? OR UserEmail = ?");
        $stmt->execute([$username, $email]);
    } else {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM Users WHERE Username = ?");
        $stmt->execute([$username]);
    }
    return $stmt->fetchColumn() > 0;
}
?>
