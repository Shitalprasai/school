<?php
/**
 * Simple Database Setup - No Dependencies
 * This will create the database and admin user without loading other files
 */

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['setup_db'])) {
    try {
        // Connect to MySQL server (not specific database)
        $pdo = new PDO("mysql:host=localhost", 'root', '');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Create database
        $pdo->exec("CREATE DATABASE IF NOT EXISTS school_website");
        $pdo->exec("USE school_website");

        // Create admin_users table
        $sql = "
        CREATE TABLE IF NOT EXISTS admin_users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) UNIQUE NOT NULL,
            email VARCHAR(100) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            full_name VARCHAR(100) NOT NULL,
            role ENUM('super_admin', 'admin', 'editor') DEFAULT 'admin',
            is_active BOOLEAN DEFAULT TRUE,
            last_login TIMESTAMP NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )";
        $pdo->exec($sql);

        // Insert admin user with plain text password
        $pdo->exec("DELETE FROM admin_users WHERE username = 'admin'"); // Remove if exists
        $sql = "INSERT INTO admin_users (username, email, password, full_name, role) VALUES
                ('admin', 'admin@meropadhai.edu.np', 'admin123', 'System Administrator', 'super_admin')";
        $pdo->exec($sql);

        // Create other essential tables
        $tables = [
            "CREATE TABLE IF NOT EXISTS notices (
                id INT AUTO_INCREMENT PRIMARY KEY,
                title VARCHAR(200) NOT NULL,
                content TEXT NOT NULL,
                category ENUM('general', 'academic', 'exam', 'holiday', 'urgent') DEFAULT 'general',
                is_featured BOOLEAN DEFAULT FALSE,
                is_active BOOLEAN DEFAULT TRUE,
                publish_date DATE NOT NULL,
                expiry_date DATE NULL,
                created_by INT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )",

            "CREATE TABLE IF NOT EXISTS events (
                id INT AUTO_INCREMENT PRIMARY KEY,
                title VARCHAR(200) NOT NULL,
                description TEXT NOT NULL,
                event_date DATE NOT NULL,
                event_time TIME NULL,
                location VARCHAR(200) NULL,
                image_path VARCHAR(255) NULL,
                category ENUM('academic', 'sports', 'cultural', 'meeting', 'workshop') DEFAULT 'academic',
                is_featured BOOLEAN DEFAULT FALSE,
                is_active BOOLEAN DEFAULT TRUE,
                created_by INT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )",

            "CREATE TABLE IF NOT EXISTS activity_logs (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT,
                action VARCHAR(100) NOT NULL,
                table_name VARCHAR(50) NOT NULL,
                record_id INT NULL,
                old_values JSON NULL,
                new_values JSON NULL,
                ip_address VARCHAR(45) NULL,
                user_agent TEXT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )"
        ];

        foreach ($tables as $table_sql) {
            $pdo->exec($table_sql);
        }

        $success_message = 'Database setup completed successfully! You can now login with username "admin" and password "admin123".';

    } catch (PDOException $e) {
        $error_message = 'Database setup failed: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Database Setup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .setup-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            width: 100%;
        }
        .setup-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem;
            border-radius: 15px 15px 0 0;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="setup-container">
                    <div class="setup-header">
                        <h3><i class="fas fa-database me-2"></i>Simple Database Setup</h3>
                        <p class="mb-0">Create database and admin user</p>
                    </div>

                    <div class="p-4">
                        <?php if ($success_message): ?>
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle me-2"></i>
                                <?php echo htmlspecialchars($success_message); ?>
                                <br><br>
                                <a href="login.php" class="btn btn-primary">
                                    <i class="fas fa-sign-in-alt me-2"></i>Go to Login
                                </a>
                                <a href="../test_simple_login.php" class="btn btn-info ms-2">
                                    <i class="fas fa-vial me-2"></i>Test Login
                                </a>
                            </div>
                        <?php endif; ?>

                        <?php if ($error_message): ?>
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <?php echo htmlspecialchars($error_message); ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!$success_message): ?>
                            <div class="mb-4">
                                <h5>What this will do:</h5>
                                <ul>
                                    <li>Create database 'school_website'</li>
                                    <li>Create admin_users table</li>
                                    <li>Create admin user with plain text password</li>
                                    <li>Create other essential tables</li>
                                </ul>
                            </div>

                            <div class="mb-4">
                                <h6>Admin Credentials (Plain Text):</h6>
                                <ul>
                                    <li><strong>Username:</strong> admin</li>
                                    <li><strong>Password:</strong> admin123</li>
                                </ul>
                            </div>

                            <form method="POST">
                                <button type="submit" name="setup_db" class="btn btn-primary btn-lg w-100">
                                    <i class="fas fa-database me-2"></i>
                                    Create Database & Admin User
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
