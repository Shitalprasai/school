<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once '../admin/config/database.php';
require_once '../admin/includes/auth.php';

class ResultsAPI {
    private $conn;
    private $upload_dir = '../uploads/results/';

    public function __construct() {
        $this->conn = getDBConnection();

        // Create upload directory if it doesn't exist
        if (!file_exists($this->upload_dir)) {
            mkdir($this->upload_dir, 0755, true);
        }
    }

    public function handleRequest() {
        $method = $_SERVER['REQUEST_METHOD'];
        $request_uri = $_SERVER['REQUEST_URI'];
        $path_parts = explode('/', trim(parse_url($request_uri, PHP_URL_PATH), '/'));

        switch ($method) {
            case 'GET':
                if (isset($_GET['id'])) {
                    $this->getResult($_GET['id']);
                } else {
                    $this->getAllResults();
                }
                break;

            case 'POST':
                $this->createResult();
                break;

            case 'PUT':
                if (isset($_GET['id'])) {
                    $this->updateResult($_GET['id']);
                } else {
                    $this->sendError('ID is required for update', 400);
                }
                break;

            case 'DELETE':
                if (isset($_GET['id'])) {
                    $this->deleteResult($_GET['id']);
                } else {
                    $this->sendError('ID is required for delete', 400);
                }
                break;

            default:
                $this->sendError('Method not allowed', 405);
        }
    }

    private function getAllResults() {
        try {
            $query = "SELECT r.*, au.full_name as created_by_name
                     FROM results r
                     LEFT JOIN admin_users au ON r.created_by = au.id
                     WHERE r.is_active = 1
                     ORDER BY r.exam_year DESC, r.publish_date DESC";

            // Add filtering
            $conditions = [];
            $params = [];

            if (isset($_GET['exam_type']) && !empty($_GET['exam_type'])) {
                $conditions[] = "r.exam_type = ?";
                $params[] = $_GET['exam_type'];
            }

            if (isset($_GET['class_level']) && !empty($_GET['class_level'])) {
                $conditions[] = "r.class_level = ?";
                $params[] = $_GET['class_level'];
            }

            if (isset($_GET['exam_year']) && !empty($_GET['exam_year'])) {
                $conditions[] = "r.exam_year = ?";
                $params[] = $_GET['exam_year'];
            }

            if (isset($_GET['search']) && !empty($_GET['search'])) {
                $conditions[] = "(r.title LIKE ? OR r.class_level LIKE ?)";
                $search = '%' . $_GET['search'] . '%';
                $params[] = $search;
                $params[] = $search;
            }

            if (!empty($conditions)) {
                $query .= " AND " . implode(" AND ", $conditions);
            }

            // Add pagination
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
            $offset = ($page - 1) * $limit;

            // Get total count
            $count_query = str_replace("SELECT r.*, au.full_name as created_by_name", "SELECT COUNT(*)", $query);
            $count_stmt = $this->conn->prepare($count_query);
            $count_stmt->execute($params);
            $total = $count_stmt->fetchColumn();

            // Add limit and offset
            $query .= " LIMIT ? OFFSET ?";
            $params[] = $limit;
            $params[] = $offset;

            $stmt = $this->conn->prepare($query);
            $stmt->execute($params);
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $this->sendResponse([
                'success' => true,
                'data' => $results,
                'pagination' => [
                    'page' => $page,
                    'limit' => $limit,
                    'total' => $total,
                    'pages' => ceil($total / $limit)
                ]
            ]);

        } catch (Exception $e) {
            $this->sendError('Failed to fetch results: ' . $e->getMessage(), 500);
        }
    }

    private function getResult($id) {
        try {
            $stmt = $this->conn->prepare("
                SELECT r.*, au.full_name as created_by_name
                FROM results r
                LEFT JOIN admin_users au ON r.created_by = au.id
                WHERE r.id = ? AND r.is_active = 1
            ");
            $stmt->execute([$id]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($result) {
                $this->sendResponse(['success' => true, 'data' => $result]);
            } else {
                $this->sendError('Result not found', 404);
            }

        } catch (Exception $e) {
            $this->sendError('Failed to fetch result: ' . $e->getMessage(), 500);
        }
    }

    private function createResult() {
        try {
            // Check authentication for admin operations
            session_start();
            if (!isset($_SESSION['admin_user_id'])) {
                $this->sendError('Authentication required', 401);
                return;
            }

            $input = $this->getInputData();
            $validation = $this->validateResultData($input);

            if (!$validation['valid']) {
                $this->sendError($validation['message'], 400);
                return;
            }

            // Handle file upload
            $file_path = null;
            if (isset($_FILES['result_file']) && $_FILES['result_file']['error'] === UPLOAD_ERR_OK) {
                $file_upload = $this->handleFileUpload($_FILES['result_file']);
                if ($file_upload['success']) {
                    $file_path = $file_upload['path'];
                } else {
                    $this->sendError($file_upload['message'], 400);
                    return;
                }
            }

            $stmt = $this->conn->prepare("
                INSERT INTO results (title, exam_type, class_level, exam_year, file_path, publish_date, created_by)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");

            $stmt->execute([
                $input['title'],
                $input['exam_type'],
                $input['class_level'],
                $input['exam_year'],
                $file_path,
                $input['publish_date'],
                $_SESSION['admin_user_id']
            ]);

            $result_id = $this->conn->lastInsertId();

            // Log activity
            $this->logActivity('create', 'results', $result_id, null, $input);

            $this->sendResponse([
                'success' => true,
                'message' => 'Result created successfully',
                'data' => ['id' => $result_id]
            ], 201);

        } catch (Exception $e) {
            $this->sendError('Failed to create result: ' . $e->getMessage(), 500);
        }
    }

    private function updateResult($id) {
        try {
            session_start();
            if (!isset($_SESSION['admin_user_id'])) {
                $this->sendError('Authentication required', 401);
                return;
            }

            // Get existing result
            $stmt = $this->conn->prepare("SELECT * FROM results WHERE id = ? AND is_active = 1");
            $stmt->execute([$id]);
            $existing = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$existing) {
                $this->sendError('Result not found', 404);
                return;
            }

            $input = $this->getInputData();
            $validation = $this->validateResultData($input, $id);

            if (!$validation['valid']) {
                $this->sendError($validation['message'], 400);
                return;
            }

            // Handle file upload
            $file_path = $existing['file_path'];
            if (isset($_FILES['result_file']) && $_FILES['result_file']['error'] === UPLOAD_ERR_OK) {
                $file_upload = $this->handleFileUpload($_FILES['result_file']);
                if ($file_upload['success']) {
                    // Delete old file if exists
                    if ($file_path && file_exists($this->upload_dir . basename($file_path))) {
                        unlink($this->upload_dir . basename($file_path));
                    }
                    $file_path = $file_upload['path'];
                } else {
                    $this->sendError($file_upload['message'], 400);
                    return;
                }
            }

            $stmt = $this->conn->prepare("
                UPDATE results
                SET title = ?, exam_type = ?, class_level = ?, exam_year = ?, file_path = ?, publish_date = ?, updated_at = CURRENT_TIMESTAMP
                WHERE id = ?
            ");

            $stmt->execute([
                $input['title'],
                $input['exam_type'],
                $input['class_level'],
                $input['exam_year'],
                $file_path,
                $input['publish_date'],
                $id
            ]);

            // Log activity
            $this->logActivity('update', 'results', $id, $existing, $input);

            $this->sendResponse([
                'success' => true,
                'message' => 'Result updated successfully'
            ]);

        } catch (Exception $e) {
            $this->sendError('Failed to update result: ' . $e->getMessage(), 500);
        }
    }

    private function deleteResult($id) {
        try {
            session_start();
            if (!isset($_SESSION['admin_user_id'])) {
                $this->sendError('Authentication required', 401);
                return;
            }

            // Get existing result
            $stmt = $this->conn->prepare("SELECT * FROM results WHERE id = ? AND is_active = 1");
            $stmt->execute([$id]);
            $existing = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$existing) {
                $this->sendError('Result not found', 404);
                return;
            }

            // Soft delete
            $stmt = $this->conn->prepare("UPDATE results SET is_active = 0, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
            $stmt->execute([$id]);

            // Log activity
            $this->logActivity('delete', 'results', $id, $existing, null);

            $this->sendResponse([
                'success' => true,
                'message' => 'Result deleted successfully'
            ]);

        } catch (Exception $e) {
            $this->sendError('Failed to delete result: ' . $e->getMessage(), 500);
        }
    }

    private function handleFileUpload($file) {
        $allowed_types = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'image/jpeg', 'image/png', 'image/gif'];
        $max_size = 5 * 1024 * 1024; // 5MB

        if (!in_array($file['type'], $allowed_types)) {
            return ['success' => false, 'message' => 'Invalid file type. Only PDF, DOC, DOCX, and images are allowed.'];
        }

        if ($file['size'] > $max_size) {
            return ['success' => false, 'message' => 'File size too large. Maximum 5MB allowed.'];
        }

        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'result_' . time() . '_' . uniqid() . '.' . $extension;
        $file_path = $this->upload_dir . $filename;

        if (move_uploaded_file($file['tmp_name'], $file_path)) {
            return ['success' => true, 'path' => 'uploads/results/' . $filename];
        } else {
            return ['success' => false, 'message' => 'Failed to upload file.'];
        }
    }

    private function validateResultData($data, $id = null) {
        $required_fields = ['title', 'exam_type', 'class_level', 'exam_year', 'publish_date'];
        $valid_exam_types = ['annual', 'half_yearly', 'terminal', 'board'];

        foreach ($required_fields as $field) {
            if (!isset($data[$field]) || empty(trim($data[$field]))) {
                return ['valid' => false, 'message' => "Field '$field' is required"];
            }
        }

        if (!in_array($data['exam_type'], $valid_exam_types)) {
            return ['valid' => false, 'message' => 'Invalid exam type'];
        }

        if (!is_numeric($data['exam_year']) || $data['exam_year'] < 2000 || $data['exam_year'] > (date('Y') + 1)) {
            return ['valid' => false, 'message' => 'Invalid exam year'];
        }

        if (!strtotime($data['publish_date'])) {
            return ['valid' => false, 'message' => 'Invalid publish date'];
        }

        return ['valid' => true];
    }

    private function getInputData() {
        $input = [];
        foreach (['title', 'exam_type', 'class_level', 'exam_year', 'publish_date'] as $field) {
            $input[$field] = isset($_POST[$field]) ? trim($_POST[$field]) : '';
        }
        return $input;
    }

    private function logActivity($action, $table, $record_id, $old_values, $new_values) {
        try {
            $stmt = $this->conn->prepare("
                INSERT INTO activity_logs (user_id, action, table_name, record_id, old_values, new_values, ip_address, user_agent)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");

            $stmt->execute([
                $_SESSION['admin_user_id'],
                $action,
                $table,
                $record_id,
                $old_values ? json_encode($old_values) : null,
                $new_values ? json_encode($new_values) : null,
                $_SERVER['REMOTE_ADDR'] ?? null,
                $_SERVER['HTTP_USER_AGENT'] ?? null
            ]);
        } catch (Exception $e) {
            // Log error but don't fail the main operation
            error_log("Failed to log activity: " . $e->getMessage());
        }
    }

    private function sendResponse($data, $status_code = 200) {
        http_response_code($status_code);
        echo json_encode($data);
        exit();
    }

    private function sendError($message, $status_code = 400) {
        http_response_code($status_code);
        echo json_encode(['success' => false, 'error' => $message]);
        exit();
    }
}

// Initialize and handle the request
$api = new ResultsAPI();
$api->handleRequest();
?>
