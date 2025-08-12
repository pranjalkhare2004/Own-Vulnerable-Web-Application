# Pranjal's Own Vulnerable Web App

⚠️ **WARNING: This application contains intentional security vulnerabilities and should NEVER be deployed in production or on any system connected to the internet!** ⚠️

## Overview

This is Pranjal's own vulnerable web application built with PHP and MySQL that contains intentional security vulnerabilities for learning and testing purposes. It's designed to help security professionals, students, and developers understand common web application security flaws in a safe, controlled environment.

## Features

- **Clean, intuitive interface** for easy navigation and learning
- **Multiple vulnerability types** with interactive challenges
- **Educational content** explaining each vulnerability and how to exploit it
- **Source code viewing** to understand the vulnerable implementations
- **Help sections** with detailed explanations and prevention techniques

## Vulnerabilities Included

1. **SQL Injection** - Vulnerable user lookup form demonstrating various SQLi techniques
2. **Cross-Site Scripting (XSS)** - Input reflection without proper encoding
3. **Command Injection** - Unsafe system command execution

## System Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache, Nginx, or PHP built-in server)
- Windows, Linux, or macOS

## Installation & Setup

### 1. Prerequisites
Ensure you have the following installed:
- **XAMPP**, **WAMP**, **MAMP**, or individual PHP/MySQL installation
- Web server with PHP support

### 2. Database Setup
1. Start your MySQL server
2. Create a MySQL user with appropriate permissions (or use root)
3. Update database credentials in `includes/config.php` if needed:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'vulnerable_app');
   ```

### 3. Application Setup
1. Clone or download this repository
2. Place files in your web server's document root (e.g., `htdocs`, `www`, or `public_html`)
3. Navigate to the application in your web browser
4. Click "Setup Database" to initialize the database with sample data
5. Login with default credentials: `admin` / `password123`

### 4. Alternative: PHP Built-in Server
For quick testing, you can use PHP's built-in server:
```bash
cd /path/to/vulnerable-app
php -S localhost:8080
```
Then visit `http://localhost:8080` in your browser.

## Usage Guide

### Getting Started
1. **Initialize Database**: Visit the "Setup Database" page to create tables and sample data
2. **Login**: Use credentials `admin` / `password123` to access vulnerability challenges
3. **Explore Vulnerabilities**: Each challenge page includes:
   - Interactive forms for testing exploits
   - "View Source" button to examine vulnerable code
   - "Help" section explaining the vulnerability and prevention
4. **Test Payloads**: Try various attack vectors in a safe environment

### Default Credentials
- **Username**: admin
- **Password**: password123

### Sample Data
The database includes:
- **Users table**: 5 sample users with various roles
- **Products table**: Sample product data for testing
- **Logs table**: Sample log entries for demonstrations

## Learning Objectives

### SQL Injection
- Understand how SQL injection vulnerabilities occur
- Learn various injection techniques (Union-based, Boolean-based, Error-based)
- Practice with parameterized queries for prevention

### Cross-Site Scripting (XSS)
- Explore reflected XSS vulnerabilities
- Test different XSS payloads and bypass techniques
- Understand proper output encoding and CSP implementation

### Command Injection
- Learn how command injection vulnerabilities work
- Practice with command separators and chaining
- Understand input validation and command escaping

## Security Best Practices (What NOT to do)

This application demonstrates these poor security practices:
- ❌ Direct SQL query construction without parameterized queries
- ❌ Unfiltered user input reflection in HTML output
- ❌ Direct system command execution with user input
- ❌ Default credentials with weak passwords
- ❌ No input validation or sanitization
- ❌ Plain text password storage

## Educational Value

### For Students
- Hands-on experience with real vulnerability exploitation
- Understanding of attack vectors and techniques
- Learning secure coding practices through negative examples

### For Developers
- Recognition of common coding mistakes that lead to vulnerabilities
- Understanding of proper input validation and output encoding
- Knowledge of secure alternatives to vulnerable code patterns

### For Security Professionals
- Practice environment for testing tools and techniques
- Understanding of how vulnerabilities manifest in real applications
- Training material for security awareness programs

## Disclaimer

This application is created solely for educational purposes. The vulnerabilities are intentionally included to demonstrate security concepts. 

**DO NOT:**
- Deploy this application on production servers
- Expose this application to the internet
- Use in environments with sensitive data
- Use the patterns shown here in real applications

**USE ONLY:**
- In isolated, educational environments
- For learning and training purposes
- As a reference for understanding vulnerabilities
- In controlled penetration testing scenarios

## Contributing

If you'd like to contribute additional vulnerabilities or improvements:
1. Fork the repository
2. Create a feature branch
3. Add new vulnerability with proper documentation
4. Include source code viewing and help sections
5. Submit a pull request

## License

This project is provided for educational purposes only. Use at your own risk and responsibility.

## Support

For educational questions or issues:
- Review the help sections in each vulnerability page
- Check the source code examples provided
- Consult web application security resources and documentation

Remember: The goal is to learn secure coding practices by understanding how NOT to implement security controls.
