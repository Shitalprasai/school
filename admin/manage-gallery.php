<?php
require_once 'includes/auth.php';
require_once 'config/database.php';

// Check if user is logged in
checkAuth();

$pageTitle = "Manage Gallery";
$currentPage = "gallery";

// Get database connection
$conn = getDBConnection();

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create':
                $title = trim($_POST['title']);
                $description = trim($_POST['description']);
                $category = $_POST['category'];
                $is_featured = isset($_POST['is_featured']) ? 1 : 0;
                $display_order = (int)$_POST['display_order'];

                // Handle image upload (required for new items)
                if (!isset($_FILES['gallery_image']) || $_FILES['gallery_image']['error'] !== UPLOAD_ERR_OK) {
                    $error = "Image file is required.";
                    break;
                }

                $upload_dir = '../uploads/gallery/';
                if (!file_exists($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }

                $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                if (!in_array($_FILES['gallery_image']['type'], $allowed_types)) {
                    $error = "Invalid image type. Only JPEG, PNG, GIF, and WebP are allowed.";
                    break;
                }

                $extension = pathinfo($_FILES['gallery_image']['name'], PATHINFO_EXTENSION);
                $filename = 'gallery_' . time() . '_' . uniqid() . '.' . $extension;
                $file_path = $upload_dir . $filename;

                if (move_uploaded_file($_FILES['gallery_image']['tmp_name'], $file_path)) {
                    $image_path = 'uploads/gallery/' . $filename;

                    // Set display order if not provided
                    if ($display_order <= 0) {
                        $stmt = $conn->prepare("SELECT MAX(display_order) FROM gallery WHERE is_active = 1");
                        $stmt->execute();
                        $max_order = $stmt->fetchColumn();
                        $display_order = ($max_order ?? 0) + 1;
                    }

                    try {
                        $stmt = $conn->prepare("INSERT INTO gallery (title, description, image_path, category, is_featured, display_order, created_by) VALUES (?, ?, ?, ?, ?, ?, ?)");
                        $stmt->execute([$title, $description, $image_path, $category, $is_featured, $display_order, $_SESSION['admin_user_id']]);
                        $success = "Gallery item created successfully!";
                    } catch (Exception $e) {
                        $error = "Error creating gallery item: " . $e->getMessage();
                    }
                } else {
                    $error = "Failed to upload image.";
                }
                break;

            case 'update':
                $id = (int)$_POST['id'];
                $title = trim($_POST['title']);
                $description = trim($_POST['description']);
                $category = $_POST['category'];
                $is_featured = isset($_POST['is_featured']) ? 1 : 0;
                $display_order = (int)$_POST['display_order'];

                // Get existing gallery item
                $stmt = $conn->prepare("SELECT image_path, display_order FROM gallery WHERE id = ?");
                $stmt->execute([$id]);
                $existing = $stmt->fetch(PDO::FETCH_ASSOC);

                $image_path = $existing['image_path'];

                // Use existing display order if not provided
                if ($display_order <= 0) {
                    $display_order = $existing['display_order'];
                }

                // Handle image upload (optional for updates)
                if (isset($_FILES['gallery_image']) && $_FILES['gallery_image']['error'] === UPLOAD_ERR_OK) {
                    $upload_dir = '../uploads/gallery/';
                    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

                    if (in_array($_FILES['gallery_image']['type'], $allowed_types)) {
                        $extension = pathinfo($_FILES['gallery_image']['name'], PATHINFO_EXTENSION);
                        $filename = 'gallery_' . time() . '_' . uniqid() . '.' . $extension;
                        $new_file_path = $upload_dir . $filename;

                        if (move_uploaded_file($_FILES['gallery_image']['tmp_name'], $new_file_path)) {
                            // Delete old image if exists
                            if ($image_path && file_exists('../' . $image_path)) {
                                unlink('../' . $image_path);
                            }
                            $image_path = 'uploads/gallery/' . $filename;
                        }
                    }
                }

                try {
                    $stmt = $conn->prepare("UPDATE gallery SET title = ?, description = ?, image_path = ?, category = ?, is_featured = ?, display_order = ? WHERE id = ?");
                    $stmt->execute([$title, $description, $image_path, $category, $is_featured, $display_order, $id]);
                    $success = "Gallery item updated successfully!";
                } catch (Exception $e) {
                    $error = "Error updating gallery item: " . $e->getMessage();
                }
                break;

            case 'delete':
                $id = (int)$_POST['id'];
                try {
                    $stmt = $conn->prepare("UPDATE gallery SET is_active = 0 WHERE id = ?");
                    $stmt->execute([$id]);
                    $success = "Gallery item deleted successfully!";
                } catch (Exception $e) {
                    $error = "Error deleting gallery item: " . $e->getMessage();
                }
                break;

            case 'bulk_create':
                $category = $_POST['bulk_category'];
                $is_featured = isset($_POST['bulk_is_featured']) ? 1 : 0;
                $base_title = trim($_POST['bulk_base_title']) ?: 'Gallery Image';
                $base_description = trim($_POST['bulk_description']) ?: '';

                $upload_dir = '../uploads/gallery/';
                if (!file_exists($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }

                $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                $uploaded_count = 0;
                $failed_count = 0;
                $bulk_errors = [];

                // Get current max display order
                $stmt = $conn->prepare("SELECT MAX(display_order) FROM gallery WHERE is_active = 1");
                $stmt->execute();
                $max_order = $stmt->fetchColumn() ?? 0;

                // Handle multiple file uploads
                if (isset($_FILES['bulk_images']) && is_array($_FILES['bulk_images']['name'])) {
                    for ($i = 0; $i < count($_FILES['bulk_images']['name']) && $i < 5; $i++) {
                        if ($_FILES['bulk_images']['error'][$i] === UPLOAD_ERR_OK) {
                            $file_type = $_FILES['bulk_images']['type'][$i];
                            $file_name = $_FILES['bulk_images']['name'][$i];
                            $file_tmp = $_FILES['bulk_images']['tmp_name'][$i];

                            if (in_array($file_type, $allowed_types)) {
                                $extension = pathinfo($file_name, PATHINFO_EXTENSION);
                                $filename = 'gallery_' . time() . '_' . uniqid() . '.' . $extension;
                                $file_path = $upload_dir . $filename;

                                if (move_uploaded_file($file_tmp, $file_path)) {
                                    $image_path = 'uploads/gallery/' . $filename;
                                    $max_order++;

                                    // Create title with counter if multiple images
                                    $title = $base_title;
                                    if (count($_FILES['bulk_images']['name']) > 1) {
                                        $title .= ' ' . ($uploaded_count + 1);
                                    }

                                    try {
                                        $stmt = $conn->prepare("INSERT INTO gallery (title, description, image_path, category, is_featured, display_order, created_by) VALUES (?, ?, ?, ?, ?, ?, ?)");
                                        $stmt->execute([$title, $base_description, $image_path, $category, $is_featured, $max_order, $_SESSION['admin_user_id']]);
                                        $uploaded_count++;
                                    } catch (Exception $e) {
                                        $failed_count++;
                                        $bulk_errors[] = "Database error for '$file_name': " . $e->getMessage();
                                        unlink($file_path); // Clean up uploaded file on database error
                                    }
                                } else {
                                    $failed_count++;
                                    $bulk_errors[] = "Failed to upload file: $file_name";
                                }
                            } else {
                                $failed_count++;
                                $bulk_errors[] = "Invalid file type for: $file_name";
                            }
                        } else if ($_FILES['bulk_images']['error'][$i] !== UPLOAD_ERR_NO_FILE) {
                            $failed_count++;
                            $bulk_errors[] = "Upload error for: " . $_FILES['bulk_images']['name'][$i];
                        }
                    }
                }

                if ($uploaded_count > 0) {
                    $success = "Bulk upload complete! Successfully uploaded $uploaded_count image(s).";
                    if ($failed_count > 0) {
                        $success .= " $failed_count upload(s) failed.";
                    }
                } else {
                    $error = "No images were uploaded successfully.";
                }

                if (!empty($bulk_errors)) {
                    $error = (isset($error) ? $error . " " : "") . "Errors: " . implode(", ", array_slice($bulk_errors, 0, 3));
                    if (count($bulk_errors) > 3) {
                        $error .= " and " . (count($bulk_errors) - 3) . " more.";
                    }
                }
                break;
        }
    }
}

// Get all gallery items
$stmt = $conn->prepare("
    SELECT g.*, au.full_name as created_by_name
    FROM gallery g
    LEFT JOIN admin_users au ON g.created_by = au.id
    WHERE g.is_active = 1
    ORDER BY g.display_order ASC, g.created_at DESC
");
$stmt->execute();
$gallery_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <style>
        .admin-sidebar {
            background: rgb(62, 131, 200);
            min-height: 100vh;
        }
        .admin-sidebar .nav-link {
            color: #ecf0f1;
            padding: 15px 20px;
            border-bottom: 1px solid #34495e;
        }
        .admin-sidebar .nav-link:hover,
        .admin-sidebar .nav-link.active {
            background: #34495e;
            color: #3498db;
        }
        .admin-content {
            background: #ecf0f1;
            min-height: 100vh;
        }
        .content-header {
            background: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .gallery-grid {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 20px;
        }
        .gallery-item {
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }
        .gallery-item:hover {
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .gallery-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .gallery-info {
            padding: 15px;
        }
        .featured-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: #ff6b6b;
            color: white;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 12px;
        }
        .image-preview {
            max-width: 200px;
            max-height: 150px;
            object-fit: cover;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 admin-sidebar p-0">
                <div class="p-3">
                    <h4 class="text-white">Admin Panel</h4>
                    <small class="text-muted">Welcome, <?php echo htmlspecialchars($_SESSION['admin_full_name']); ?></small>
                </div>
                <nav class="nav flex-column">
                    <a class="nav-link" href="dashboard.php">
                        <i class="fas fa-dashboard me-2"></i> Dashboard
                    </a>
                    <a class="nav-link" href="notices.php">
                        <i class="fas fa-bullhorn me-2"></i> Notices
                    </a>
                    <a class="nav-link" href="events.php">
                        <i class="fas fa-calendar me-2"></i> Events
                    </a>
                    <a class="nav-link" href="manage-results.php">
                        <i class="fas fa-graduation-cap me-2"></i> Results
                    </a>
                    <a class="nav-link active" href="manage-gallery.php">
                        <i class="fas fa-images me-2"></i> Gallery
                    </a>
                    <a class="nav-link" href="teachers.php">
                        <i class="fas fa-chalkboard-teacher me-2"></i> Teachers
                    </a>
                    <a class="nav-link" href="user-management.php">
                        <i class="fas fa-users me-2"></i> User Management
                    </a>
                    <a class="nav-link text-danger" href="logout.php">
                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                    </a>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 admin-content p-4">
                <div class="content-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="mb-0"><?php echo $pageTitle; ?></h2>
                            <p class="text-muted mb-0">Manage school gallery images and photos</p>
                        </div>
                        <div class="btn-group">
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addGalleryModal">
                                <i class="fas fa-plus me-2"></i> Add Single Image
                            </button>
                            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#bulkUploadModal">
                                <i class="fas fa-upload me-2"></i> Bulk Upload (Up to 10)
                            </button>
                    
                        </div>
                    </div>
                </div>

                <?php if (isset($success)): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo $success; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (isset($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Gallery Grid -->
                <div class="gallery-grid">
                    <div class="row">
                        <?php foreach ($gallery_items as $item): ?>
                            <div class="col-md-6 col-lg-4">
                                <div class="gallery-item position-relative">
                                    <?php if ($item['is_featured']): ?>
                                        <div class="featured-badge">Featured</div>
                                    <?php endif; ?>

                                    <img src="../<?php echo $item['image_path']; ?>"
                                         alt="<?php echo htmlspecialchars($item['title']); ?>"
                                         class="gallery-image">

                                    <div class="gallery-info">
                                        <h6 class="mb-2"><?php echo htmlspecialchars($item['title']); ?></h6>
                                        <p class="text-muted small mb-2">
                                            <?php echo $item['description'] ? htmlspecialchars(substr($item['description'], 0, 80)) . '...' : 'No description'; ?>
                                        </p>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="badge bg-info"><?php echo ucfirst($item['category']); ?></span>
                                            <small class="text-muted">Order: <?php echo $item['display_order']; ?></small>
                                        </div>
                                        <div class="mt-3 d-flex gap-2">
                                            <button class="btn btn-sm btn-warning" onclick="editGalleryItem(<?php echo htmlspecialchars(json_encode($item)); ?>)">
                                                <i class="fas fa-edit"></i> Edit
                                            </button>
                                            <button class="btn btn-sm btn-danger" onclick="deleteGalleryItem(<?php echo $item['id']; ?>)">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>

                        <?php if (empty($gallery_items)): ?>
                            <div class="col-12">
                                <div class="text-center py-5">
                                    <i class="fas fa-images fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">No gallery items found</h5>
                                    <p class="text-muted">Click "Add New Image" to get started.</p>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Gallery Modal -->
    <div class="modal fade" id="addGalleryModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form method="POST" enctype="multipart/form-data">
                    <div class="modal-header">
                        <h5 class="modal-title">Add New Gallery Image</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="action" value="create">

                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="title" class="form-label">Title *</label>
                                <input type="text" class="form-control" name="title" required>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" name="description" rows="3"></textarea>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="category" class="form-label">Category *</label>
                                <select class="form-select" name="category" required>
                                    <option value="">Select category</option>
                                    <option value="academic">Academic</option>
                                    <option value="sports">Sports</option>
                                    <option value="cultural">Cultural</option>
                                    <option value="infrastructure">Infrastructure</option>
                                    <option value="events">Events</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="display_order" class="form-label">Display Order</label>
                                <input type="number" class="form-control" name="display_order" min="0" placeholder="Auto-assign if empty">
                            </div>

                            <div class="col-md-12 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured">
                                    <label class="form-check-label" for="is_featured">
                                        Featured Image
                                    </label>
                                </div>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label for="gallery_image" class="form-label">Image *</label>
                                <input type="file" class="form-control" name="gallery_image" accept="image/*" required>
                                <div class="form-text">Supported formats: JPEG, PNG, GIF, WebP (Max: 10MB)</div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add Image</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Gallery Modal -->
    <div class="modal fade" id="editGalleryModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form method="POST" enctype="multipart/form-data">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Gallery Image</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="action" value="update">
                        <input type="hidden" name="id" id="edit_id">

                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="edit_title" class="form-label">Title *</label>
                                <input type="text" class="form-control" name="title" id="edit_title" required>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label for="edit_description" class="form-label">Description</label>
                                <textarea class="form-control" name="description" id="edit_description" rows="3"></textarea>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="edit_category" class="form-label">Category *</label>
                                <select class="form-select" name="category" id="edit_category" required>
                                    <option value="academic">Academic</option>
                                    <option value="sports">Sports</option>
                                    <option value="cultural">Cultural</option>
                                    <option value="infrastructure">Infrastructure</option>
                                    <option value="events">Events</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="edit_display_order" class="form-label">Display Order</label>
                                <input type="number" class="form-control" name="display_order" id="edit_display_order" min="0">
                            </div>

                            <div class="col-md-12 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="is_featured" id="edit_is_featured">
                                    <label class="form-check-label" for="edit_is_featured">
                                        Featured Image
                                    </label>
                                </div>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label for="edit_gallery_image" class="form-label">Image</label>
                                <input type="file" class="form-control" name="gallery_image" accept="image/*">
                                <div class="form-text">Leave empty to keep current image. Supported formats: JPEG, PNG, GIF, WebP (Max: 10MB)</div>
                                <div id="current_image_preview" class="mt-2"></div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Image</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteGalleryModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title">Confirm Delete</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" id="delete_id">
                        <p>Are you sure you want to delete this gallery image? This action cannot be undone.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bulk Upload Modal -->
    <div class="modal fade" id="bulkUploadModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form method="POST" enctype="multipart/form-data">
                    <div class="modal-header">
                        <h5 class="modal-title">Bulk Upload Images (Up to 10)</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="action" value="bulk_create">

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Bulk Upload:</strong> Select up to 10 images to upload at once. All images will share the same category and settings.
                        </div>

                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="bulk_images" class="form-label">Select Images (Max 10) *</label>
                                <input type="file" class="form-control" name="bulk_images[]" id="bulk_images"
                                       accept="image/*" multiple required onchange="previewBulkImages(this)">
                                <div class="form-text">Hold Ctrl/Cmd to select multiple images. Supported formats: JPEG, PNG, GIF, WebP (Max: 10MB each)</div>
                            </div>

                            <div class="col-md-12 mb-3">
                                <div id="bulk-image-previews" class="row g-2"></div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="bulk_base_title" class="form-label">Base Title</label>
                                <input type="text" class="form-control" name="bulk_base_title" id="bulk_base_title"
                                       placeholder="e.g., 'School Event'" value="Gallery Image">
                                <div class="form-text">Numbers will be added automatically for multiple images</div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="bulk_category" class="form-label">Category *</label>
                                <select class="form-select" name="bulk_category" id="bulk_category" required>
                                    <option value="">Select category</option>
                                    <option value="academic">Academic</option>
                                    <option value="sports">Sports</option>
                                    <option value="cultural">Cultural</option>
                                    <option value="infrastructure">Infrastructure</option>
                                    <option value="events">Events</option>
                                </select>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label for="bulk_description" class="form-label">Description</label>
                                <textarea class="form-control" name="bulk_description" id="bulk_description" rows="3"
                                          placeholder="Description will be applied to all uploaded images"></textarea>
                            </div>

                            <div class="col-md-12 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="bulk_is_featured" id="bulk_is_featured">
                                    <label class="form-check-label" for="bulk_is_featured">
                                        Mark all as Featured Images
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success" id="bulkUploadBtn">
                            <i class="fas fa-upload me-2"></i>Upload Images
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function editGalleryItem(item) {
            document.getElementById('edit_id').value = item.id;
            document.getElementById('edit_title').value = item.title;
            document.getElementById('edit_description').value = item.description || '';
            document.getElementById('edit_category').value = item.category;
            document.getElementById('edit_display_order').value = item.display_order;
            document.getElementById('edit_is_featured').checked = item.is_featured == 1;

            const currentImagePreview = document.getElementById('current_image_preview');
            currentImagePreview.innerHTML = `
                <small class="text-muted d-block">Current image:</small>
                <img src="../${item.image_path}" alt="${item.title}" class="image-preview mt-1">
            `;

            new bootstrap.Modal(document.getElementById('editGalleryModal')).show();
        }

        function deleteGalleryItem(id) {
            document.getElementById('delete_id').value = id;
            new bootstrap.Modal(document.getElementById('deleteGalleryModal')).show();
        }

        function previewBulkImages(input) {
            const previewContainer = document.getElementById('bulk-image-previews');
            const uploadBtn = document.getElementById('bulkUploadBtn');

            previewContainer.innerHTML = '';

            if (input.files) {
                const fileCount = Math.min(input.files.length, 10);

                // Update upload button text with count
                uploadBtn.innerHTML = `<i class="fas fa-upload me-2"></i>Upload ${fileCount} Image(s)`;

                if (input.files.length > 10) {
                    previewContainer.innerHTML = `
                        <div class="col-12">
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                Only the first 10 images will be uploaded. Please select 10 or fewer images.
                            </div>
                        </div>
                    `;
                }

                for (let i = 0; i < fileCount; i++) {
                    const file = input.files[i];
                    const reader = new FileReader();

                    reader.onload = function(e) {
                        const previewDiv = document.createElement('div');
                        previewDiv.className = 'col-md-4 col-sm-6';
                        previewDiv.innerHTML = `
                            <div class="card">
                                <img src="${e.target.result}" class="card-img-top"
                                     style="height: 120px; object-fit: cover;" alt="Preview ${i + 1}">
                                <div class="card-body p-2">
                                    <small class="text-muted">${file.name}</small><br>
                                    <small class="text-success">${(file.size / 1024 / 1024).toFixed(2)} MB</small>
                                </div>
                            </div>
                        `;
                        previewContainer.appendChild(previewDiv);
                    };

                    reader.readAsDataURL(file);
                }
            }
        }

        // Clear bulk preview when modal is closed
        document.getElementById('bulkUploadModal').addEventListener('hidden.bs.modal', function () {
            document.getElementById('bulk-image-previews').innerHTML = '';
            document.getElementById('bulk_images').value = '';
            document.getElementById('bulkUploadBtn').innerHTML = '<i class="fas fa-upload me-2"></i>Upload Images';
        });
    </script>
</body>
</html>
