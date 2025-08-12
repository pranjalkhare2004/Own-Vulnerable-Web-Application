<?php
require_once '../includes/config.php';
$page_title = 'Command Injection Challenge';

$result = '';
$show_source = false;
$show_help = false;

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['show_source'])) {
        $show_source = true;
    } elseif (isset($_POST['show_help'])) {
        $show_help = true;
    } elseif (isset($_POST['hostname'])) {
        $hostname = $_POST['hostname'];
        
        // INTENTIONALLY VULNERABLE COMMAND INJECTION
        // This demonstrates a classic command injection vulnerability
        
        // VULNERABLE CODE: Direct command execution without input validation
        $command = "ping -n 3 " . $hostname; // Windows ping command
        
        $result .= "<h4>Ping Results:</h4>";
        $result .= "<p><strong>Executed Command:</strong> <span class='vulnerable-code'>" . htmlspecialchars($command) . "</span></p>";
        $result .= "<div style='background: #000; color: #0f0; padding: 15px; border-radius: 5px; font-family: monospace; white-space: pre-wrap;'>";
        
        // Execute the command and capture output
        try {
            // Suppress error output and capture both stdout and stderr
            $output = shell_exec($command . " 2>&1");
            
            if ($output === null) {
                $result .= "Command execution failed or returned no output.";
            } else {
                $result .= htmlspecialchars($output);
            }
        } catch (Exception $e) {
            $result .= "Error executing command: " . htmlspecialchars($e->getMessage());
        }
        
        $result .= "</div>";
        
        // Warning for dangerous payloads
        if (strpos($hostname, '&') !== false || strpos($hostname, '|') !== false || strpos($hostname, ';') !== false) {
            $result .= "<div class='alert alert-error'>";
            $result .= "<strong>Command Injection Detected!</strong> Your payload would execute additional commands in a real application.";
            $result .= "</div>";
        }
    }
}

require_once '../includes/header.php';
?>

<h2>Command Injection Challenge <span class="warning-badge">VULNERABLE</span></h2>

<div class="vulnerability-container">
    <div class="challenge-section">
        <h3>Network Ping Tool</h3>
        <p>Enter a hostname or IP address to ping:</p>
        
        <form method="POST" action="command_injection.php">
            <div class="form-group">
                <label for="hostname">Hostname/IP Address:</label>
                <input type="text" id="hostname" name="hostname" placeholder="Enter hostname (e.g., google.com)" value="<?php echo isset($_POST['hostname']) ? htmlspecialchars($_POST['hostname']) : ''; ?>">
            </div>
            <button type="submit" class="btn">Ping Host</button>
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
        <h3>Command Injection Testing</h3>
        <p>Try these payloads to test for command injection vulnerabilities:</p>
        
        <h4>Basic Tests:</h4>
        <ul>
            <li><code>google.com</code> - Normal ping</li>
            <li><code>google.com & echo "Injected Command"</code> - Command chaining</li>
            <li><code>google.com | echo "Piped Command"</code> - Command piping</li>
            <li><code>google.com; echo "Sequential Command"</code> - Command separation</li>
        </ul>
        
        <h4>Windows Command Injection:</h4>
        <ul>
            <li><code>google.com & dir</code> - List directory contents</li>
            <li><code>google.com & whoami</code> - Show current user</li>
            <li><code>google.com & type C:\Windows\System32\drivers\etc\hosts</code> - Read files</li>
            <li><code>google.com & net user</code> - List system users</li>
        </ul>
        
        <h4>Unix/Linux Command Injection:</h4>
        <ul>
            <li><code>google.com && ls -la</code> - List directory</li>
            <li><code>google.com && whoami</code> - Show current user</li>
            <li><code>google.com && cat /etc/passwd</code> - Read passwd file</li>
            <li><code>google.com && ps aux</code> - List running processes</li>
        </ul>
        
        <div class="alert alert-warning">
            <strong>Note:</strong> This tool is intentionally vulnerable to demonstrate command injection techniques. Commands are executed on the server system.
        </div>
    </div>
</div>

<?php if ($show_source): ?>
<div class="source-code">
<h4>Vulnerable PHP Code:</h4>
<pre>
// VULNERABLE CODE - DO NOT USE IN PRODUCTION
$hostname = $_POST['hostname'];
$command = "ping -n 3 " . $hostname;
$output = shell_exec($command);
echo $output;

// The vulnerability is in the direct concatenation of user input
// into a system command without proper validation or sanitization.
</pre>

<h4>Secure Alternative:</h4>
<pre>
// SECURE CODE - INPUT VALIDATION AND ESCAPING
$hostname = $_POST['hostname'];

// Validate input: only allow alphanumeric characters, dots, and hyphens
if (!preg_match('/^[a-zA-Z0-9.-]+$/', $hostname)) {
    die('Invalid hostname format');
}

// Use escapeshellarg() to properly escape the argument
$command = "ping -n 3 " . escapeshellarg($hostname);
$output = shell_exec($command);
echo htmlspecialchars($output);

// Even better: Use a whitelist of allowed hosts or avoid shell commands entirely
</pre>
</div>
<?php endif; ?>

<?php if ($show_help): ?>
<div class="help-content">
<h4>Understanding Command Injection</h4>
<p><strong>What is Command Injection?</strong></p>
<p>Command injection is a security vulnerability that allows an attacker to execute arbitrary operating system commands on the server hosting an application. This occurs when user input is passed to system shell commands without proper validation or sanitization.</p>

<h4>Common Command Separators:</h4>
<ul>
    <li><strong>&amp;</strong> - Execute both commands (Windows/Unix)</li>
    <li><strong>&amp;&amp;</strong> - Execute second command only if first succeeds (Unix)</li>
    <li><strong>|</strong> - Pipe output from first command to second</li>
    <li><strong>;</strong> - Execute commands sequentially (Unix)</li>
    <li><strong>||</strong> - Execute second command only if first fails (Unix)</li>
    <li><strong>`command`</strong> - Command substitution</li>
    <li><strong>$(command)</strong> - Command substitution</li>
</ul>

<h4>How to Exploit This Vulnerability:</h4>
<ol>
    <li><strong>Command Chaining:</strong> Use &amp; or &amp;&amp; to execute additional commands</li>
    <li><strong>Command Substitution:</strong> Use backticks or $() to inject command output</li>
    <li><strong>File Operations:</strong> Read sensitive files like /etc/passwd or C:\Windows\System32\config\SAM</li>
    <li><strong>System Enumeration:</strong> Gather information about the target system</li>
    <li><strong>Reverse Shells:</strong> Establish backdoor access to the server</li>
</ol>

<h4>Prevention Techniques:</h4>
<ul>
    <li><strong>Input Validation:</strong> Use strict whitelists for allowed characters</li>
    <li><strong>Parameterized Commands:</strong> Avoid shell execution when possible</li>
    <li><strong>Escape Functions:</strong> Use escapeshellarg() and escapeshellcmd()</li>
    <li><strong>Least Privilege:</strong> Run web applications with minimal system privileges</li>
    <li><strong>Sandboxing:</strong> Isolate command execution in restricted environments</li>
</ul>

<h4>Impact of Command Injection:</h4>
<ul>
    <li>Complete server compromise</li>
    <li>Sensitive data theft</li>
    <li>System configuration changes</li>
    <li>Installation of backdoors or malware</li>
    <li>Lateral movement within network</li>
    <li>Denial of service attacks</li>
</ul>

<h4>Real-World Example:</h4>
<p>An attacker could use this payload:</p>
<code>google.com & echo "Hacked!" > C:\inetpub\wwwroot\hacked.txt</code>
<p>This would ping google.com and then create a file indicating the system was compromised.</p>

<h4>Detection and Monitoring:</h4>
<ul>
    <li>Monitor system command execution logs</li>
    <li>Use application firewalls with command injection detection</li>
    <li>Implement file integrity monitoring</li>
    <li>Regular security scanning and penetration testing</li>
</ul>
</div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>
