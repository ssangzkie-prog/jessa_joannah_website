<?php
require_once 'config.php';

echo "<h2>Database Debug Information</h2>";

// Check if database connection works
if ($pdo) {
    echo "✅ Database connection successful<br>";
} else {
    echo "❌ Database connection failed<br>";
    exit;
}

// Check if tables exist
$tables = ['users', 'services', 'products', 'bookings', 'orders', 'order_items'];
foreach ($tables as $table) {
    try {
        $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
        if ($stmt->rowCount() > 0) {
            echo "✅ Table '$table' exists<br>";
            
            // Count rows in table
            $countStmt = $pdo->query("SELECT COUNT(*) as count FROM $table");
            $count = $countStmt->fetch()['count'];
            echo "&nbsp;&nbsp;&nbsp;&nbsp;Rows: $count<br>";
        } else {
            echo "❌ Table '$table' does NOT exist<br>";
        }
    } catch (PDOException $e) {
        echo "❌ Error checking table '$table': " . $e->getMessage() . "<br>";
    }
}

// Test registration function
echo "<h3>Testing Registration Function</h3>";
$test_email = "test_" . time() . "@example.com";
if (registerUser("Test User", $test_email, "1234567890", "password123")) {
    echo "✅ Registration function works!<br>";
} else {
    echo "❌ Registration function failed<br>";
}

// Show recent users
echo "<h3>Recent Users</h3>";
try {
    $users = $pdo->query("SELECT id, name, email, created_at FROM users ORDER BY created_at DESC LIMIT 5")->fetchAll();
    if (count($users) > 0) {
        foreach ($users as $user) {
            echo "User: {$user['name']} ({$user['email']}) - {$user['created_at']}<br>";
        }
    } else {
        echo "No users found in database<br>";
    }
} catch (PDOException $e) {
    echo "Error fetching users: " . $e->getMessage() . "<br>";
}
?>