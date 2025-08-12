<?php
require_once 'includes/config.php';
$page_title = 'Home';
require_once 'includes/header.php';
?>

<div class="welcome-section">
    <h2>Welcome to Pranjal's Own Vulnerable Web Application</h2>
    
    <?php if (!isLoggedIn()): ?>
        <div class="alert alert-warning">
            <strong>Please login to access vulnerability challenges.</strong>
            <p>Default credentials: <strong>admin</strong> / <strong>password123</strong></p>
        </div>
    <?php endif; ?>

    <div class="vulnerability-container">
        <div class="challenge-section">
            <h3>Available Security Challenges</h3>
            <p>This application contains intentional security vulnerabilities for educational purposes:</p>
            <ul>
                <li><strong>SQL Injection:</strong> Learn how to exploit database queries</li>
                <li><strong>Cross-Site Scripting (XSS):</strong> Understand client-side injection attacks</li>
                <li><strong>Command Injection:</strong> Explore server-side command execution flaws</li>
            </ul>
            
            <?php if (isLoggedIn()): ?>
                <p><a href="vulnerabilities/sqli.php" class="btn">Start SQL Injection Challenge</a></p>
                <p><a href="vulnerabilities/xss.php" class="btn">Start XSS Challenge</a></p>
                <p><a href="vulnerabilities/command_injection.php" class="btn">Start Command Injection Challenge</a></p>
            <?php else: ?>
                <p><a href="login.php" class="btn">Login to Access Challenges</a></p>
            <?php endif; ?>
        </div>

        <div class="info-section">
            <h3>Getting Started</h3>
            <ol>
                <li><strong>Setup Database:</strong> Initialize the application database with sample data</li>
                <li><strong>Login:</strong> Use the default credentials to access vulnerability challenges</li>
                <li><strong>Explore:</strong> Each vulnerability page includes:
                    <ul>
                        <li>Interactive forms to test exploits</li>
                        <li>"View Source" button to see vulnerable code</li>
                        <li>"Help" section explaining the vulnerability</li>
                    </ul>
                </li>
                <li><strong>Learn:</strong> Try various attack payloads and observe the results</li>
            </ol>
            
            <div class="alert alert-info">
                <strong>Pranjal's Purpose:</strong> This application is designed to help security professionals and students understand common web vulnerabilities in a safe, controlled environment.
            </div>
        </div>
    </div>

    <div class="info-section" style="margin-top: 30px;">
        <h3>Important Security Notice</h3>
        <div class="alert alert-error">
            <strong>⚠️ WARNING:</strong> This application contains intentional security vulnerabilities and should NEVER be deployed on a production server or any system connected to the internet. Use only in isolated, educational environments.
        </div>
        
        <h4>System Requirements:</h4>
        <ul>
            <li>PHP 7.4 or higher</li>
            <li>MySQL 5.7 or higher</li>
            <li>Web server (Apache, Nginx, or PHP built-in server)</li>
        </ul>
        
        <h4>Setup Instructions:</h4>
        <ol>
            <li>Ensure MySQL is running</li>
            <li>Click "Setup Database" to initialize the application</li>
            <li>Login with default credentials</li>
            <li>Begin exploring the vulnerability challenges</li>
        </ol>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
