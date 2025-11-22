<?php
require_once 'config.php';

echo "<h2>Database Connection Test</h2>";

if ($pdo) {
    echo "✅ Database connection successful!<br>";
    
    // Test services
    $services = getServices();
    echo "✅ Services loaded: " . count($services) . "<br>";
    
    // Test products
    $products = getProducts();
    echo "✅ Products loaded: " . count($products) . "<br>";
    
    echo "<h3>Services:</h3>";
    foreach ($services as $service) {
        echo "- " . $service['name'] . " (P" . $service['price'] . ")<br>";
    }
    
    echo "<h3>Products:</h3>";
    foreach ($products as $product) {
        echo "- " . $product['name'] . " (P" . $product['price'] . ")<br>";
    }
    
} else {
    echo "❌ Database connection failed!";
}
?>