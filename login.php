<?php
require_once 'includes/config.php';
$page_title = 'Login';

$error = '';
$success = '';

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Simple authentication (intentionally basic for educational purposes)
    if ($username === DEFAULT_USERNAME && $password === DEFAULT_PASSWORD) {
        $_SESSION['user_id'] = 1;
        $_SESSION['username'] = $username;
        $_SESSION['login_time'] = time();
        
        header('Location: index.php');
        exit();
    } else {
        $error = 'Invalid username or password!';
    }
}

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: index.php');
    exit();
}

require_once 'includes/header.php';
?>

<div class="form-container">
    <h2>Login to Access Vulnerability Challenges</h2>
    
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>
    
    <form method="POST" action="login.php">
        <div class="form-group">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>
        </div>
        
        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
        </div>
        
        <button type="submit" class="btn">Login</button>
    </form>
    
    <div class="alert alert-info" style="margin-top: 30px;">
        <h4>Default Credentials:</h4>
        <p><strong>Username:</strong> admin</p>
        <p><strong>Password:</strong> password123</p>
        <p><em>Note: This is intentionally insecure for educational purposes.</em></p>
    </div>
</div>

<div class="info-section" style="margin-top: 30px;">
    <h3>About This Login System</h3>
    <p>This login system demonstrates several poor security practices:</p>
    <ul>
        <li><strong>Default Credentials:</strong> Uses well-known default username/password</li>
        <li><strong>No Password Hashing:</strong> Passwords are compared in plain text</li>
        <li><strong>No Rate Limiting:</strong> No protection against brute force attacks</li>
        <li><strong>Basic Session Management:</strong> Minimal session security measures</li>
    </ul>
    
    <div class="alert alert-warning">
        <strong>Learning Opportunity:</strong> In a real application, implement proper password hashing, secure session management, account lockout policies, and multi-factor authentication.
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
