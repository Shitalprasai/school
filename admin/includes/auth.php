<?php
session_start();
require_once dirname(__DIR__) . '/config/database.php';

class Auth {
    private $db;

    public function __construct() {
        $this->db = getDBConnection();
    }

    public function login($username, $password) {
        try {
            // FIXED: Using plain text password comparison instead of password_verify
            $stmt = $this->db->prepare("SELECT * FROM admin_users WHERE (username = ? OR email = ?) AND is_active = 1");
            $stmt->execute([$username, $username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // FIXED: Direct password comparison for plain text
            if ($user && $user['password'] === $password) {
                $_SESSION['admin_user_id'] = $user['id'];
                $_SESSION['admin_user'] = $user;
                $_SESSION['admin_full_name'] = $user['full_name'];
                $_SESSION['admin_role'] = $user['role'];

                // FIXED: MySQL datetime format instead of SQLite
                $stmt = $this->db->prepare("UPDATE admin_users SET last_login = NOW() WHERE id = ?");
                $stmt->execute([$user['id']]);

                return true;
            }
            return false;
        } catch (PDOException $e) {
            // Debug: You can uncomment this line to see the error
            // echo "Login error: " . $e->getMessage();
            return false;
        }
    }

    public function logout() {
        session_unset();
        session_destroy();
        return true;
    }

    public function isLoggedIn() {
        return isset($_SESSION['admin_user_id']) && !empty($_SESSION['admin_user_id']);
    }

    public function requireLogin() {
        if (!$this->isLoggedIn()) {
            header('Location: login.php');
            exit;
        }
    }

    public function getCurrentUser() {
        if ($this->isLoggedIn()) {
            return $_SESSION['admin_user'] ?? null;
        }
        return null;
    }

    public function hasRole($role) {
        $user = $this->getCurrentUser();
        return $user && $user['role'] === $role;
    }
}

// Global auth instance
$auth = new Auth();

// Global function for backward compatibility
function checkAuth() {
    global $auth;
    $auth->requireLogin();
}
?>