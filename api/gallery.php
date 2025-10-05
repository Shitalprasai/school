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

class GalleryAPI {
    private $conn;
    private $upload_dir = '../uploads/gallery/';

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
                    $this->getGalleryItem($_GET['id']);
                } else {
                    $this->getAllGalleryItems();
                }
                break;

            case 'POST':
                $this->createGalleryItem();
                break;

            case 'PUT':
                if (isset($_GET['id'])) {
                    $this->updateGalleryItem($_GET['id']);
                } else {
                    $this->sendError('ID is required for update', 400);
                }
                break;

            case 'DELETE':
                if (isset($_GET['id'])) {
                    $this->deleteGalleryItem($_GET['id']);
                } else {
                    $this->sendError('ID is required for delete', 400);
                }
                break;

            default:
                $this->sendError('Method not allowed', 405);
        }
    }

    private function getAllGalleryItems() {
        try {
            $query = "SELECT g.*, au.full_name as created_by_name
                     FROM gallery g
                     LEFT JOIN admin_users au ON g.created_by = au.id
                     WHERE g.is_active = 1
                     ORDER BY g.display_order ASC, g.created_at DESC";

            // Add filtering
            $conditions = [];
            $params = [];

            if (isset($_GET['category']) && !empty($_GET['category'])) {
                $conditions[] = "g.category = ?";
                $params[] = $_GET['category'];
            }

            if (isset($_GET['featured']) && $_GET['featured'] !== '') {
                $conditions[] = "g.is_featured = ?";
                $params[] = (int)$_GET['featured'];
            }

            if (isset($_GET['search']) && !empty($_GET['search'])) {
                $conditions[] = "(g.title LIKE ? OR g.description LIKE ?)";
                $search = '%' . $_GET['search'] . '%';
                $params[] = $search;
                $params[] = $search;
            }

            if (!empty($conditions)) {
                $query .= " AND " . implode(" AND ", $conditions);
            }

            // Add pagination
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 12;
            $offset = ($page - 1) * $limit;

            // Get total count
            $count_query = str_replace("SELECT g.*, au.full_name as created_by_name", "SELECT COUNT(*)", $query);
            $count_stmt = $this->conn->prepare($count_query);
            $count_stmt->execute($params);
            $total = $count_stmt->fetchColumn();

            // Add limit and offset
            $query .= " LIMIT ? OFFSET ?";
            $params[] = $limit;
            $params[] = $offset;

            $stmt = $this->conn->prepare($query);
            $stmt->execute($params);
            $gallery_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $this->sendResponse([
                'success' => true,
                'data' => $gallery_items,
                'pagination' => [
                    'page' => $page,
                    'limit' => $limit,
                    'total' => $total,
                    'pages' => ceil($total / $limit)
                ]
            ]);

        } catch (Exception $e) {
            $this->sendError('Failed to fetch gallery items: ' . $e->getMessage(), 500);
        }
    }

    private function getGalleryItem($id) {
        try {
            $stmt = $this->conn->prepare("
                SELECT g.*, au.full_name as created_by_name
                FROM gallery g
                LEFT JOIN admin_users au ON g.created_by = au.id
                WHERE g.id = ? AND g.is_active = 1
            ");
            $stmt->execute([$id]);
            $gallery_item = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($gallery_item) {
                $this->sendResponse(['success' => true, 'data' => $gallery_item]);
            } else {
                $this->sendError('Gallery item not found', 404);
            }

        } catch (Exception $e) {
            $this->sendError('Failed to fetch gallery item: ' . $e->getMessage(), 500);
        }
    }

    private function createGalleryItem() {
        try {
            // Check authentication for admin operations
            session_start();
            if (!isset($_SESSION['admin_user_id'])) {
                $this->sendError('Authentication required', 401);
                return;
            }

            $input = $this->getInputData();
            $validation = $this->validateGalleryData($input);

            if (!$validation['valid']) {
                $this->sendError($validation['message'], 400);
                return;
            }

            // Handle image upload (required for new gallery items)
            if (!isset($_FILES['gallery_image']) || $_FILES['gallery_image']['error'] !== UPLOAD_ERR_OK) {
                $this->sendError('Image file is required', 400);
                return;
            }

            $image_upload = $this->handleImageUpload($_FILES['gallery_image']);
            if (!$image_upload['success']) {
                $this->sendError($image_upload['message'], 400);
                return;
            }

            // Set display order if not provided
            if (empty($input['display_order'])) {
                $stmt = $this->conn->prepare("SELECT MAX(display_order) FROM gallery WHERE is_active = 1");
                $stmt->execute();
                $max_order = $stmt->fetchColumn();
                $input['display_order'] = ($max_order ?? 0) + 1;
            }

            $stmt = $this->conn->prepare("
                INSERT INTO gallery (title, description, image_path, category, is_featured, display_order, created_by)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");

            $stmt->execute([
                $input['title'],
                $input['description'],
                $image_upload['path'],
                $input['category'],
                $input['is_featured'] ? 1 : 0,
                $input['display_order'],
                $_SESSION['admin_user_id']
            ]);

            $gallery_id = $this->conn->lastInsertId();

            // Log activity
            $this->logActivity('create', 'gallery', $gallery_id, null, $input);

            $this->sendResponse([
                'success' => true,
                'message' => 'Gallery item created successfully',
                'data' => ['id' => $gallery_id]
            ], 201);

        } catch (Exception $e) {
            $this->sendError('Failed to create gallery item: ' . $e->getMessage(), 500);
        }
    }

    private function updateGalleryItem($id) {
        try {
            session_start();
            if (!isset($_SESSION['admin_user_id'])) {
                $this->sendError('Authentication required', 401);
                return;
            }

            // Get existing gallery item
            $stmt = $this->conn->prepare("SELECT * FROM gallery WHERE id = ? AND is_active = 1");
            $stmt->execute([$id]);
            $existing = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$existing) {
                $this->sendError('Gallery item not found', 404);
                return;
            }

            $input = $this->getInputData();
            $validation = $this->validateGalleryData($input, $id);

            if (!$validation['valid']) {
                $this->sendError($validation['message'], 400);
                return;
            }

            // Handle image upload (optional for updates)
            $image_path = $existing['image_path'];
            if (isset($_FILES['gallery_image']) && $_FILES['gallery_image']['error'] === UPLOAD_ERR_OK) {
                $image_upload = $this->handleImageUpload($_FILES['gallery_image']);
                if ($image_upload['success']) {
                    // Delete old image if exists
                    if ($image_path && file_exists($this->upload_dir . basename($image_path))) {
                        unlink($this->upload_dir . basename($image_path));
                    }
                    $image_path = $image_upload['path'];
                } else {
                    $this->sendError($image_upload['message'], 400);
                    return;
                }
            }

            // Use existing display order if not provided
            $display_order = !empty($input['display_order']) ? $input['display_order'] : $existing['display_order'];

            $stmt = $this->conn->prepare("
                UPDATE gallery
                SET title = ?, description = ?, image_path = ?, category = ?, is_featured = ?, display_order = ?, updated_at = CURRENT_TIMESTAMP
                WHERE id = ?
            ");

            $stmt->execute([
                $input['title'],
                $input['description'],
                $image_path,
                $input['category'],
                $input['is_featured'] ? 1 : 0,
                $display_order,
                $id
            ]);

            // Log activity
            $this->logActivity('update', 'gallery', $id, $existing, $input);

            $this->sendResponse([
                'success' => true,
                'message' => 'Gallery item updated successfully'
            ]);

        } catch (Exception $e) {
            $this->sendError('Failed to update gallery item: ' . $e->getMessage(), 500);
        }
    }

    private function deleteGalleryItem($id) {
        try {
            session_start();
            if (!isset($_SESSION['admin_user_id'])) {
                $this->sendError('Authentication required', 401);
                return;
            }

            // Get existing gallery item
            $stmt = $this->conn->prepare("SELECT * FROM gallery WHERE id = ? AND is_active = 1");
            $stmt->execute([$id]);
            $existing = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$existing) {
                $this->sendError('Gallery item not found', 404);
                return;
            }

            // Soft delete
            $stmt = $this->conn->prepare("UPDATE gallery SET is_active = 0, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
            $stmt->execute([$id]);

            // Log activity
            $this->logActivity('delete', 'gallery', $id, $existing, null);

            $this->sendResponse([
                'success' => true,
                'message' => 'Gallery item deleted successfully'
            ]);

        } catch (Exception $e) {
            $this->sendError('Failed to delete gallery item: ' . $e->getMessage(), 500);
        }
    }

    private function handleImageUpload($file) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $max_size = 10 * 1024 * 1024; // 10MB

        if (!in_array($file['type'], $allowed_types)) {
            return ['success' => false, 'message' => 'Invalid file type. Only JPEG, PNG, GIF, and WebP images are allowed.'];
        }

        if ($file['size'] > $max_size) {
            return ['success' => false, 'message' => 'File size too large. Maximum 10MB allowed.'];
        }

        // Check if file is actually an image
        $image_info = getimagesize($file['tmp_name']);
        if ($image_info === false) {
            return ['success' => false, 'message' => 'File is not a valid image.'];
        }

        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'gallery_' . time() . '_' . uniqid() . '.' . $extension;
        $file_path = $this->upload_dir . $filename;

        if (move_uploaded_file($file['tmp_name'], $file_path)) {
            // Create thumbnail if needed
            $this->createThumbnail($file_path, $filename);

            return ['success' => true, 'path' => 'uploads/gallery/' . $filename];
        } else {
            return ['success' => false, 'message' => 'Failed to upload image.'];
        }
    }

    private function createThumbnail($source_path, $filename) {
        try {
            $thumb_dir = $this->upload_dir . 'thumbs/';
            if (!file_exists($thumb_dir)) {
                mkdir($thumb_dir, 0755, true);
            }

            $image_info = getimagesize($source_path);
            $mime_type = $image_info['mime'];

            // Create image resource based on type
            switch ($mime_type) {
                case 'image/jpeg':
                    $source = imagecreatefromjpeg($source_path);
                    break;
                case 'image/png':
                    $source = imagecreatefrompng($source_path);
                    break;
                case 'image/gif':
                    $source = imagecreatefromgif($source_path);
                    break;
                default:
                    return false;
            }

            if (!$source) return false;

            $original_width = imagesx($source);
            $original_height = imagesy($source);

            // Calculate thumbnail dimensions (300px max width/height)
            $thumb_width = 300;
            $thumb_height = 300;

            if ($original_width > $original_height) {
                $thumb_height = ($original_height / $original_width) * $thumb_width;
            } else {
                $thumb_width = ($original_width / $original_height) * $thumb_height;
            }

            // Create thumbnail
            $thumbnail = imagecreatetruecolor($thumb_width, $thumb_height);

            // Preserve transparency for PNG and GIF
            if ($mime_type == 'image/png' || $mime_type == 'image/gif') {
                imagealphablending($thumbnail, false);
                imagesavealpha($thumbnail, true);
                $transparent = imagecolorallocatealpha($thumbnail, 255, 255, 255, 127);
                imagefilledrectangle($thumbnail, 0, 0, $thumb_width, $thumb_height, $transparent);
            }

            imagecopyresampled($thumbnail, $source, 0, 0, 0, 0, $thumb_width, $thumb_height, $original_width, $original_height);

            // Save thumbnail
            $thumb_path = $thumb_dir . 'thumb_' . $filename;
            switch ($mime_type) {
                case 'image/jpeg':
                    imagejpeg($thumbnail, $thumb_path, 85);
                    break;
                case 'image/png':
                    imagepng($thumbnail, $thumb_path);
                    break;
                case 'image/gif':
                    imagegif($thumbnail, $thumb_path);
                    break;
            }

            imagedestroy($source);
            imagedestroy($thumbnail);

        } catch (Exception $e) {
            // Thumbnail creation failed, but don't fail the main upload
            error_log("Failed to create thumbnail: " . $e->getMessage());
        }
    }

    private function validateGalleryData($data, $id = null) {
        $required_fields = ['title', 'category'];
        $valid_categories = ['academic', 'sports', 'cultural', 'infrastructure', 'events'];

        foreach ($required_fields as $field) {
            if (!isset($data[$field]) || empty(trim($data[$field]))) {
                return ['valid' => false, 'message' => "Field '$field' is required"];
            }
        }

        if (!in_array($data['category'], $valid_categories)) {
            return ['valid' => false, 'message' => 'Invalid category'];
        }

        if (!empty($data['display_order']) && !is_numeric($data['display_order'])) {
            return ['valid' => false, 'message' => 'Display order must be a number'];
        }

        return ['valid' => true];
    }

    private function getInputData() {
        $input = [];
        $input['title'] = isset($_POST['title']) ? trim($_POST['title']) : '';
        $input['description'] = isset($_POST['description']) ? trim($_POST['description']) : '';
        $input['category'] = isset($_POST['category']) ? trim($_POST['category']) : '';
        $input['is_featured'] = isset($_POST['is_featured']) && $_POST['is_featured'] == '1';
        $input['display_order'] = isset($_POST['display_order']) ? (int)$_POST['display_order'] : 0;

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
$api = new GalleryAPI();
$api->handleRequest();
?>
