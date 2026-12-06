<?php
// This script helps initialize the database with sample data
require_once 'config/database.php';

try {
    // Insert sample categories if they don't exist
    $categories = [
        ['ANIM', 'Anime'],
        ['MANGA', 'Manga'],
        ['GAME', 'Games'],
        ['MERCH', 'Merchandise'],
        ['NEWS', 'News'],
        ['DISC', 'General Discussion']
    ];
    
    foreach ($categories as $category) {
        $stmt = $pdo->prepare("INSERT IGNORE INTO Categories (CategoryID, CategoryName) VALUES (?, ?)");
        $stmt->execute($category);
    }
    
    echo "Database initialized successfully!<br>";
    echo "Categories added: " . count($categories) . "<br>";
    
    // Check for admin user
    $stmt = $pdo->query("SELECT COUNT(*) FROM Users WHERE UserRole = 'admin'");
    $adminCount = $stmt->fetchColumn();
    
    if ($adminCount == 0) {
        echo "No admin user found. Please register a user and manually update their role to 'admin' in the database.<br>";
    }
    
    echo "<a href='index.php'>Go to Home Page</a>";
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>