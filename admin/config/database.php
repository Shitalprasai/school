<?php
class Database {
    // MySQL connection settings
    private $host = "127.0.0.1";
    private $db_name = "school_website";
    private $username = "root";
    private $password = "";
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            // Connect to MySQL
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->exec("set names utf8");

            // Initialize database if tables don't exist
            $this->initializeDatabase();
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }
        return $this->conn;
    }

    private function initializeDatabase() {
        try {
            // Check if tables exist (MySQL syntax)
            $stmt = $this->conn->query("SHOW TABLES LIKE 'admin_users'");
            if (!$stmt->fetch()) {
                $this->createTables();
                $this->insertSampleData();
            }
        } catch(PDOException $exception) {
            echo "Database initialization error: " . $exception->getMessage();
        }
    }

    private function createTables() {
        $sql = [
            // Admin users table
            "CREATE TABLE IF NOT EXISTS admin_users (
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
            )",

            // Teachers table
            "CREATE TABLE IF NOT EXISTS teachers (
                id INT AUTO_INCREMENT PRIMARY KEY,
                full_name VARCHAR(100) NOT NULL,
                position VARCHAR(100) NOT NULL,
                department VARCHAR(100) NULL,
                qualification VARCHAR(200) NULL,
                experience_years INT DEFAULT 0,
                email VARCHAR(100) NULL,
                phone VARCHAR(20) NULL,
                bio TEXT NULL,
                image_path VARCHAR(255) NULL,
                is_featured BOOLEAN DEFAULT FALSE,
                is_active BOOLEAN DEFAULT TRUE,
                created_by INT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (created_by) REFERENCES admin_users(id)
            )",
            

            // Gallery table
            "CREATE TABLE IF NOT EXISTS gallery (
                id INT AUTO_INCREMENT PRIMARY KEY,
                title VARCHAR(200) NOT NULL,
                description TEXT NULL,
                image_path VARCHAR(255) NOT NULL,
                category ENUM('academic', 'sports', 'cultural', 'infrastructure', 'events') DEFAULT 'academic',
                is_featured BOOLEAN DEFAULT FALSE,
                is_active BOOLEAN DEFAULT TRUE,
                display_order INT DEFAULT 0,
                upload_date DATE NOT NULL,
                created_by INT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (created_by) REFERENCES admin_users(id)
            )",

            // Activity logs table
            "CREATE TABLE IF NOT EXISTS activity_logs (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL,
                action ENUM('create', 'update', 'delete', 'login', 'logout') NOT NULL,
                table_name VARCHAR(50) NOT NULL,
                record_id INT NULL,
                old_values JSON NULL,
                new_values JSON NULL,
                ip_address VARCHAR(45) NULL,
                user_agent TEXT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES admin_users(id)
            )",

            // Events table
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
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (created_by) REFERENCES admin_users(id)
            )",

            // Notices table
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
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (created_by) REFERENCES admin_users(id)
            )",

            // Results table
            "CREATE TABLE IF NOT EXISTS results (
                id INT AUTO_INCREMENT PRIMARY KEY,
                title VARCHAR(200) NOT NULL,
                exam_type ENUM('annual', 'half_yearly', 'terminal', 'board') NOT NULL,
                class_level VARCHAR(50) NOT NULL,
                exam_year INT NOT NULL,
                file_path VARCHAR(255) NULL,
                publish_date DATE NOT NULL,
                is_active BOOLEAN DEFAULT TRUE,
                created_by INT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (created_by) REFERENCES admin_users(id)
            )",

            // Fees table
            "CREATE TABLE IF NOT EXISTS fees (
                id INT AUTO_INCREMENT PRIMARY KEY,
                class_level VARCHAR(50) NOT NULL,
                fee_type ENUM('admission', 'monthly', 'annual', 'exam', 'transport', 'library', 'lab') NOT NULL,
                amount DECIMAL(10,2) NOT NULL,
                currency VARCHAR(10) DEFAULT 'NPR',
                academic_year VARCHAR(20) NOT NULL,
                description TEXT NULL,
                is_active BOOLEAN DEFAULT TRUE,
                effective_date DATE NOT NULL,
                created_by INT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (created_by) REFERENCES admin_users(id)
            )"
        ];

        foreach ($sql as $query) {
            $this->conn->exec($query);
        }
    }

    private function insertSampleData() {
        // Insert default admin user (password: admin123)
        $stmt = $this->conn->prepare("INSERT IGNORE INTO admin_users (username, email, password, full_name, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute(['admin', 'admin@meropadhai.edu.np', password_hash('admin123', PASSWORD_DEFAULT), 'System Administrator', 'super_admin']);

        // Insert sample events
        $events = [
            [
                'Annual Science Exhibition 2025',
                'Join us for our spectacular science exhibition featuring innovative projects and experiments by students from Grade 6 to 10. Witness amazing demonstrations and scientific discoveries.',
                '2025-08-15',
                '10:00:00',
                'School Auditorium',
                'academic',
                1
            ],
            [
                'Cultural Day Celebration',
                'Celebrate the rich cultural heritage of Nepal with traditional dances, music performances, and art exhibitions by our talented students.',
                '2025-07-20',
                '14:00:00',
                'School Playground',
                'cultural',
                1
            ]
        ];

        $stmt = $this->conn->prepare("INSERT IGNORE INTO events (title, description, event_date, event_time, location, category, is_featured, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, 1)");
        foreach ($events as $event) {
            $stmt->execute($event);
        }

        // Insert sample notices
        $notices = [
            [
                'Summer Holiday Announcement',
                'We are pleased to announce that summer holidays will commence from June 25, 2025. Classes will resume on July 15, 2025. Students are advised to complete their holiday assignments.',
                'general',
                1,
                '2025-06-20'
            ],
            [
                'Admission Open for Academic Year 2025-26',
                'Admissions are now open for the academic year 2025-26. We welcome students from Pre-primary to Grade 12. For admission procedures and requirements, please contact the school office.',
                'academic',
                1,
                '2025-01-15'
            ]
        ];

        $stmt = $this->conn->prepare("INSERT IGNORE INTO notices (title, content, category, is_featured, publish_date, created_by) VALUES (?, ?, ?, ?, ?, 1)");
        foreach ($notices as $notice) {
            $stmt->execute($notice);
        }
    }
}

// Database connection function
function getDBConnection() {
    $database = new Database();
    return $database->getConnection();
}
?>
