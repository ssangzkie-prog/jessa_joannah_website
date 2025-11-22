<?php
// config.php - Database Configuration File

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'jessa_joannah_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1); // Set to 0 for production

// Start session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Create database connection
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    // If database doesn't exist, try to create it
    if ($e->getCode() == 1049) {
        try {
            $pdo = new PDO("mysql:host=" . DB_HOST . ";charset=utf8", DB_USER, DB_PASS);
            $pdo->exec("CREATE DATABASE IF NOT EXISTS " . DB_NAME);
            $pdo->exec("USE " . DB_NAME);
            initializeDatabase($pdo);
        } catch(PDOException $e2) {
            die("Database connection error: " . $e2->getMessage());
        }
    } else {
        die("Database connection error: " . $e->getMessage());
    }
}

// Initialize database tables
function initializeDatabase($pdo) {
    $sql = "
    -- Users table
    CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        phone VARCHAR(20),
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );

    -- Services table
    CREATE TABLE IF NOT EXISTS services (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        price DECIMAL(10,2) NOT NULL,
        duration VARCHAR(50),
        description TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );

    -- Products table
    CREATE TABLE IF NOT EXISTS products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        category VARCHAR(50),
        price DECIMAL(10,2) NOT NULL,
        description TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );

    -- Bookings table
    CREATE TABLE IF NOT EXISTS bookings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT,
        service_id INT,
        booking_date DATE,
        booking_time TIME,
        location TEXT,
        notes TEXT,
        status ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id),
        FOREIGN KEY (service_id) REFERENCES services(id)
    );

    -- Orders table (for product purchases)
    CREATE TABLE IF NOT EXISTS orders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        order_id VARCHAR(50) UNIQUE NOT NULL,
        user_id INT,
        full_name VARCHAR(100),
        email VARCHAR(100),
        phone VARCHAR(20),
        address TEXT,
        city VARCHAR(100),
        province VARCHAR(100),
        zip_code VARCHAR(20),
        total_amount DECIMAL(10,2),
        payment_method VARCHAR(50),
        status ENUM('pending', 'confirmed', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id)
    );

    -- Order items table
    CREATE TABLE IF NOT EXISTS order_items (
        id INT AUTO_INCREMENT PRIMARY KEY,
        order_id INT,
        product_id INT,
        product_name VARCHAR(100),
        quantity INT,
        price DECIMAL(10,2),
        FOREIGN KEY (order_id) REFERENCES orders(id)
    );

    -- Insert sample services
    INSERT IGNORE INTO services (name, price, duration, description) VALUES
    ('Bridal Makeup', 2500.00, '2-3 hours', 'Full face makeup with false eyelashes and touch-up kit'),
    ('Graduation Makeup', 500.00, '1 hour', 'Natural, camera-ready makeup perfect for graduation ceremonies'),
    ('Debut Makeup', 1000.00, '1.5-2 hours', 'Glamorous evening makeup look for debut celebrations'),
    ('Event Makeup', 800.00, '1.5 hours', 'Professional makeup for special events and occasions');

    -- Insert sample products
    INSERT IGNORE INTO products (name, category, price, description) VALUES
    ('Matte Foundation', 'Face', 190.00, 'Long-lasting matte foundation'),
    ('Liquid Lipstick', 'Lips', 150.00, 'Smudge-proof liquid lipstick'),
    ('Eyeshadow Palette', 'Eyes', 400.00, 'Professional eyeshadow palette with multiple shades'),
    ('Blush & Highlighter', 'Face', 350.00, 'Dual blush and highlighter compact'),
    ('Makeup Brushes Set', 'Tools', 460.00, 'Complete set of professional makeup brushes'),
    ('Setting Spray', 'Face', 180.00, 'Long-lasting makeup setting spray'),
    ('Mascara', 'Eyes', 170.00, 'Volumizing mascara'),
    ('Concealer', 'Face', 320.00, 'Full coverage concealer');
    ";

    // Execute each statement separately
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    foreach ($statements as $statement) {
        if (!empty($statement)) {
            try {
                $pdo->exec($statement);
            } catch (PDOException $e) {
                // Ignore duplicate key errors for INSERT IGNORE
                if (strpos($e->getMessage(), 'Duplicate entry') === false) {
                    error_log("SQL Error: " . $e->getMessage());
                }
            }
        }
    }
}

// Check and initialize tables if they don't exist
function checkDatabaseTables($pdo) {
    try {
        $stmt = $pdo->query("SHOW TABLES LIKE 'users'");
        if ($stmt->rowCount() == 0) {
            initializeDatabase($pdo);
        }
    } catch(PDOException $e) {
        error_log("Database table check failed: " . $e->getMessage());
    }
}

// Initialize tables
checkDatabaseTables($pdo);

// =============================================================================
// AUTHENTICATION FUNCTIONS (from your auth.php)
// =============================================================================

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Get user data by ID
 */
function getUser($id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    } catch(PDOException $e) {
        error_log("Error getting user: " . $e->getMessage());
        return false;
    }
}

/**
 * Login user with email and password
 */
function loginUser($email, $password) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_phone'] = $user['phone'];
            return true;
        }
        return false;
    } catch(PDOException $e) {
        error_log("Login error: " . $e->getMessage());
        return false;
    }
}

/**
 * Register new user
 */
function registerUser($name, $email, $phone, $password) {
    global $pdo;
    
    try {
        // Check if user already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->rowCount() > 0) {
            return false; // User already exists
        }
        
        // Hash password and insert new user
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)");
        
        if ($stmt->execute([$name, $email, $phone, $hashedPassword])) {
            // Auto login after registration
            return loginUser($email, $password);
        }
        
        return false;
    } catch(PDOException $e) {
        error_log("Registration error: " . $e->getMessage());
        return false;
    }
}

/**
 * Get all services from database
 */
function getServices() {
    global $pdo;
    try {
        $stmt = $pdo->query("SELECT * FROM services ORDER BY id");
        return $stmt->fetchAll();
    } catch(PDOException $e) {
        error_log("Error getting services: " . $e->getMessage());
        return [];
    }
}

/**
 * Get all products from database
 */
function getProducts($limit = null) {
    global $pdo;
    try {
        $sql = "SELECT * FROM products ORDER BY id";
        if ($limit) {
            $sql .= " LIMIT " . (int)$limit;
        }
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll();
    } catch(PDOException $e) {
        error_log("Error getting products: " . $e->getMessage());
        return [];
    }
}

/**
 * Get product by ID
 */
function getProduct($id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    } catch(PDOException $e) {
        error_log("Error getting product: " . $e->getMessage());
        return false;
    }
}

/**
 * Create a new booking
 */
function createBooking($user_id, $service_id, $booking_date, $booking_time, $location, $notes) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("INSERT INTO bookings (user_id, service_id, booking_date, booking_time, location, notes) VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$user_id, $service_id, $booking_date, $booking_time, $location, $notes]);
    } catch(PDOException $e) {
        error_log("Error creating booking: " . $e->getMessage());
        return false;
    }
}

/**
 * Get user bookings
 */
function getUserBookings($user_id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            SELECT b.*, s.name as service_name, s.price as service_price 
            FROM bookings b 
            JOIN services s ON b.service_id = s.id 
            WHERE b.user_id = ? 
            ORDER BY b.created_at DESC
        ");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    } catch(PDOException $e) {
        error_log("Error getting user bookings: " . $e->getMessage());
        return [];
    }
}

// =============================================================================
// HELPER FUNCTIONS
// =============================================================================

/**
 * Helper function to redirect if not logged in
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

/**
 * Helper function to get current user data
 */
function getCurrentUser() {
    if (isset($_SESSION['user_id'])) {
        return getUser($_SESSION['user_id']);
    }
    return false;
}

/**
 * Place an order
 */
function placeOrder($orderData) {
    global $pdo;
    
    try {
        $pdo->beginTransaction();
        
        // Generate order ID
        $order_id = 'JJ' . date('YmdHis') . rand(100, 999);
        
        // Insert into orders table
        $stmt = $pdo->prepare("INSERT INTO orders (order_id, full_name, email, phone, address, city, province, zip_code, total_amount, payment_method) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $stmt->execute([
            $order_id,
            $orderData['full_name'],
            $orderData['email'],
            $orderData['phone'],
            $orderData['address'],
            $orderData['city'],
            $orderData['province'],
            $orderData['zip'],
            $orderData['total'],
            $orderData['payment_method']
        ]);
        
        $order_db_id = $pdo->lastInsertId();
        
        // Insert order items
        $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, product_name, quantity, price) VALUES (?, ?, ?, ?, ?)");
        
        foreach ($orderData['items'] as $item) {
            $stmt->execute([
                $order_db_id,
                $item['id'],
                $item['name'],
                $item['quantity'],
                $item['price']
            ]);
        }
        
        $pdo->commit();
        return ['success' => true, 'order_id' => $order_id];
        
    } catch (Exception $e) {
        $pdo->rollBack();
        error_log("Order error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Error processing order: ' . $e->getMessage()];
    }
}

// CSRF protection function
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Sanitize input function
function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}
// ADD THIS FUNCTION TO YOUR EXISTING config.php - DON'T REPLACE THE WHOLE FILE

function saveBooking($user_id, $service, $booking_date, $booking_time, $location, $notes) {
    global $mysqli;
    
    // Map service names to IDs
    $service_id = 1; // Default to Bridal Makeup
    if ($service === "Graduation Makeup") $service_id = 2;
    if ($service === "Debut Makeup") $service_id = 3;
    if ($service === "Event Makeup") $service_id = 4;
    
    // Insert booking
    $stmt = $mysqli->prepare("INSERT INTO bookings (user_id, service_id, booking_date, booking_time, location, notes, status, created_at) 
                             VALUES (?, ?, ?, ?, ?, ?, 'pending', NOW())");
    $stmt->bind_param("isssss", $user_id, $service_id, $booking_date, $booking_time, $location, $notes);
    
    if ($stmt->execute()) {
        return $mysqli->insert_id;
    } else {
        error_log("Booking error: " . $stmt->error);
        return false;
    }
}
?>
