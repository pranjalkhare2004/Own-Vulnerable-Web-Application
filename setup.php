<?php
require_once 'includes/config.php';
$page_title = 'Database Setup';

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Connect to MySQL server (without specifying database)
        $pdo = new PDO("mysql:host=" . DB_HOST, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Create database if it doesn't exist
        $pdo->exec("CREATE DATABASE IF NOT EXISTS " . DB_NAME);
        $pdo->exec("USE " . DB_NAME);
        
        // Drop existing tables if they exist
        $pdo->exec("DROP TABLE IF EXISTS users");
        $pdo->exec("DROP TABLE IF EXISTS products");
        $pdo->exec("DROP TABLE IF EXISTS logs");
        
        // Create users table
        $sql = "CREATE TABLE users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL,
            password VARCHAR(255) NOT NULL,
            email VARCHAR(100),
            role VARCHAR(20) DEFAULT 'user',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        $pdo->exec($sql);
        
        // Create products table (for additional SQL injection examples)
        $sql = "CREATE TABLE products (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            description TEXT,
            price DECIMAL(10,2),
            category VARCHAR(50)
        )";
        $pdo->exec($sql);
        
        // Create logs table (for command injection examples)
        $sql = "CREATE TABLE logs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            message TEXT,
            level VARCHAR(20),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        $pdo->exec($sql);
        
        // Insert sample data
        $users = [
            ['admin', 'admin123', 'admin@example.com', 'admin'],
            ['john_doe', 'password', 'john@example.com', 'user'],
            ['jane_smith', 'qwerty123', 'jane@example.com', 'user'],
            ['bob_wilson', 'letmein', 'bob@example.com', 'user'],
            ['alice_brown', '123456', 'alice@example.com', 'user']
        ];
        
        $stmt = $pdo->prepare("INSERT INTO users (username, password, email, role) VALUES (?, ?, ?, ?)");
        foreach ($users as $user) {
            $stmt->execute($user);
        }
        
        $products = [
            ['Laptop', 'High-performance laptop for professionals', 999.99, 'Electronics'],
            ['Smartphone', 'Latest smartphone with advanced features', 699.99, 'Electronics'],
            ['Coffee Maker', 'Automatic coffee maker with timer', 89.99, 'Appliances'],
            ['Book: Security Testing', 'Comprehensive guide to web security', 39.99, 'Books'],
            ['Wireless Mouse', 'Ergonomic wireless mouse', 29.99, 'Accessories']
        ];
        
        $stmt = $pdo->prepare("INSERT INTO products (name, description, price, category) VALUES (?, ?, ?, ?)");
        foreach ($products as $product) {
            $stmt->execute($product);
        }
        
        $logs = [
            ['Application started successfully', 'INFO'],
            ['User login attempt failed', 'WARNING'],
            ['Database connection established', 'INFO'],
            ['Suspicious activity detected', 'ERROR'],
            ['Backup completed successfully', 'INFO']
        ];
        
        $stmt = $pdo->prepare("INSERT INTO logs (message, level) VALUES (?, ?)");
        foreach ($logs as $log) {
            $stmt->execute($log);
        }
        
        $message = 'Database setup completed successfully! Sample data has been inserted.';
        $message_type = 'success';
        
    } catch (PDOException $e) {
        $message = 'Database setup failed: ' . $e->getMessage();
        $message_type = 'error';
    }
}

require_once 'includes/header.php';
?>

<div class="form-container">
    <h2>Database Setup & Initialization</h2>
    
    <?php if ($message): ?>
        <div class="alert alert-<?php echo $message_type; ?>"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>
    
    <div class="alert alert-warning">
        <strong>⚠️ Warning:</strong> This will create/reset the database and remove all existing data!
    </div>
    
    <form method="POST" action="setup.php">
        <p>Click the button below to initialize the database with sample data for testing vulnerabilities.</p>
        
        <h4>This will create:</h4>
        <ul>
            <li><strong>Database:</strong> <?php echo DB_NAME; ?></li>
            <li><strong>Users table:</strong> Sample user accounts for testing</li>
            <li><strong>Products table:</strong> Sample products for SQL injection demos</li>
            <li><strong>Logs table:</strong> Sample log entries for command injection demos</li>
        </ul>
        
        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure? This will reset all data!')">Initialize Database</button>
    </form>
</div>

<div class="info-section" style="margin-top: 30px;">
    <h3>Database Configuration</h3>
    <div class="source-code">
Host: <?php echo DB_HOST; ?>
Database: <?php echo DB_NAME; ?>
Username: <?php echo DB_USER; ?>
Password: <?php echo DB_PASS ? '[SET]' : '[EMPTY]'; ?>
    </div>
    
    <h4>Sample Data Included:</h4>
    <div class="vulnerability-container">
        <div>
            <h5>Users Table:</h5>
            <ul>
                <li>admin / admin123 (admin role)</li>
                <li>john_doe / password</li>
                <li>jane_smith / qwerty123</li>
                <li>bob_wilson / letmein</li>
                <li>alice_brown / 123456</li>
            </ul>
        </div>
        <div>
            <h5>Products Table:</h5>
            <ul>
                <li>Electronics (Laptop, Smartphone)</li>
                <li>Appliances (Coffee Maker)</li>
                <li>Books (Security Testing Guide)</li>
                <li>Accessories (Wireless Mouse)</li>
            </ul>
        </div>
    </div>
    
    <div class="alert alert-info">
        <strong>Note:</strong> All passwords are stored in plain text for educational purposes. In production systems, always use proper password hashing (bcrypt, Argon2, etc.).
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
