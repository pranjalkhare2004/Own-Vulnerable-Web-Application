<?php
require_once '../includes/config.php';
$page_title = 'SQL Injection Challenge';

$result = '';
$show_source = false;
$show_help = false;

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['show_source'])) {
        $show_source = true;
    } elseif (isset($_POST['show_help'])) {
        $show_help = true;
    } elseif (isset($_POST['user_id'])) {
        $user_id = $_POST['user_id'];
        
        // INTENTIONALLY VULNERABLE SQL QUERY
        // This demonstrates a classic SQL injection vulnerability
        try {
            $pdo = getDbConnection();
            if ($pdo) {
                // VULNERABLE CODE: Direct string concatenation without parameterized queries
                $query = "SELECT id, username, email, role FROM users WHERE id = " . $user_id;
                
                $stmt = $pdo->query($query);
                $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                if ($results) {
                    $result .= "<h4>Query Results:</h4>";
                    $result .= "<p><strong>Executed Query:</strong> <span class='vulnerable-code'>" . htmlspecialchars($query) . "</span></p>";
                    $result .= "<table border='1' style='width:100%; border-collapse: collapse;'>";
                    $result .= "<tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th></tr>";
                    
                    foreach ($results as $row) {
                        $result .= "<tr>";
                        $result .= "<td>" . htmlspecialchars($row['id']) . "</td>";
                        $result .= "<td>" . htmlspecialchars($row['username']) . "</td>";
                        $result .= "<td>" . htmlspecialchars($row['email']) . "</td>";
                        $result .= "<td>" . htmlspecialchars($row['role']) . "</td>";
                        $result .= "</tr>";
                    }
                    $result .= "</table>";
                } else {
                    $result = "<p>No user found with ID: " . htmlspecialchars($user_id) . "</p>";
                    $result .= "<p><strong>Executed Query:</strong> <span class='vulnerable-code'>" . htmlspecialchars($query) . "</span></p>";
                }
            } else {
                $result = "Database connection failed. Please setup the database first.";
            }
        } catch (PDOException $e) {
            $result = "<div class='alert alert-error'>Database Error: " . htmlspecialchars($e->getMessage()) . "</div>";
            $result .= "<p><strong>Failed Query:</strong> <span class='vulnerable-code'>" . htmlspecialchars($query) . "</span></p>";
        }
    }
}

require_once '../includes/header.php';
?>

<h2>SQL Injection Challenge <span class="warning-badge">VULNERABLE</span></h2>

<div class="vulnerability-container">
    <div class="challenge-section">
        <h3>User Lookup Form</h3>
        <p>Enter a user ID to retrieve user information from the database:</p>
        
        <form method="POST" action="sqli.php">
            <div class="form-group">
                <label for="user_id">User ID:</label>
                <input type="text" id="user_id" name="user_id" placeholder="Enter user ID (e.g., 1)" value="<?php echo isset($_POST['user_id']) ? htmlspecialchars($_POST['user_id']) : ''; ?>">
            </div>
            <button type="submit" class="btn">Lookup User</button>
            <button type="submit" name="show_source" class="btn btn-secondary">View Source</button>
            <button type="submit" name="show_help" class="btn btn-secondary">Help</button>
        </form>
        
        <?php if ($result): ?>
            <div class="results">
                <?php echo $result; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="info-section">
        <h3>SQL Injection Testing</h3>
        <p>Try these payloads to test for SQL injection vulnerabilities:</p>
        
        <h4>Basic Tests:</h4>
        <ul>
            <li><code>1</code> - Normal lookup</li>
            <li><code>1'</code> - Syntax error test</li>
            <li><code>1 OR 1=1</code> - Always true condition</li>
            <li><code>1 UNION SELECT 1,2,3,4</code> - Union-based injection</li>
        </ul>
        
        <h4>Advanced Payloads:</h4>
        <ul>
            <li><code>1 UNION SELECT 1,username,password,4 FROM users</code> - Extract all users</li>
            <li><code>1 UNION SELECT 1,table_name,2,3 FROM information_schema.tables</code> - Database enumeration</li>
            <li><code>1; DROP TABLE users; --</code> - Destructive attack (commented out)</li>
        </ul>
        
        <div class="alert alert-warning">
            <strong>Note:</strong> This form is intentionally vulnerable to demonstrate SQL injection techniques in a safe environment.
        </div>
    </div>
</div>

<?php if ($show_source): ?>
<div class="source-code">
<h4>Vulnerable PHP Code:</h4>
<pre>
// VULNERABLE CODE - DO NOT USE IN PRODUCTION
$user_id = $_POST['user_id'];
$query = "SELECT id, username, email, role FROM users WHERE id = " . $user_id;
$stmt = $pdo->query($query);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

// The vulnerability is in the direct concatenation of user input
// into the SQL query without proper sanitization or parameterized queries.
</pre>

<h4>Secure Alternative:</h4>
<pre>
// SECURE CODE - USE PARAMETERIZED QUERIES
$user_id = $_POST['user_id'];
$query = "SELECT id, username, email, role FROM users WHERE id = ?";
$stmt = $pdo->prepare($query);
$stmt->execute([$user_id]);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
</pre>
</div>
<?php endif; ?>

<?php if ($show_help): ?>
<div class="help-content">
<h4>Understanding SQL Injection</h4>
<p><strong>What is SQL Injection?</strong></p>
<p>SQL injection is a web security vulnerability that allows an attacker to interfere with the queries that an application makes to its database. It occurs when user input is inserted directly into SQL queries without proper validation or sanitization.</p>

<h4>How to Exploit This Vulnerability:</h4>
<ol>
    <li><strong>Error-based Detection:</strong> Enter <code>1'</code> to cause a SQL syntax error</li>
    <li><strong>Boolean-based Testing:</strong> Use <code>1 OR 1=1</code> to bypass authentication logic</li>
    <li><strong>Union-based Extraction:</strong> Use UNION SELECT to extract data from other tables</li>
    <li><strong>Information Gathering:</strong> Query system tables to learn database structure</li>
</ol>

<h4>Prevention Techniques:</h4>
<ul>
    <li><strong>Parameterized Queries:</strong> Use prepared statements with bound parameters</li>
    <li><strong>Input Validation:</strong> Validate and sanitize all user input</li>
    <li><strong>Least Privilege:</strong> Database users should have minimal necessary permissions</li>
    <li><strong>WAF:</strong> Web Application Firewalls can help detect SQL injection attempts</li>
</ul>

<h4>Impact of SQL Injection:</h4>
<ul>
    <li>Unauthorized data access</li>
    <li>Data modification or deletion</li>
    <li>Authentication bypass</li>
    <li>Complete system compromise</li>
</ul>
</div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>
