<?php
require_once 'includes/auth.php';
require_once 'config/database.php';

// Require login
$auth->requireLogin();

$db = getDBConnection();
$current_user = $auth->getCurrentUser();

$message = '';
$error = '';

// Function to handle image upload
function handleImageUpload($file, $teacher_name) {
    $target_dir = "../uploads/teachers/";
    $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
    $max_size = 5 * 1024 * 1024; // 5MB

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'error' => 'File upload error.'];
    }

    if (!in_array($file['type'], $allowed_types)) {
        return ['success' => false, 'error' => 'Invalid file type. Only JPG, PNG, and GIF are allowed.'];
    }

    if ($file['size'] > $max_size) {
        return ['success' => false, 'error' => 'File too large. Maximum size is 5MB.'];
    }

    // Generate unique filename
    $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = 'teacher_' . time() . '_' . uniqid() . '.' . $file_extension;
    $target_file = $target_dir . $filename;

    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0755, true);
    }

    if (move_uploaded_file($file['tmp_name'], $target_file)) {
        return ['success' => true, 'path' => 'uploads/teachers/' . $filename];
    } else {
        return ['success' => false, 'error' => 'Failed to upload file.'];
    }
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    switch ($action) {
        case 'add':
            $name = trim($_POST['name'] ?? '');
            $position = trim($_POST['position'] ?? '');
            $department = trim($_POST['department'] ?? '');
            $qualification = trim($_POST['qualification'] ?? '');
            $experience_years = (int)($_POST['experience_years'] ?? 0);
            $email = trim($_POST['email'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $bio = trim($_POST['bio'] ?? '');
            $specialization = trim($_POST['specialization'] ?? '');
            $display_order = (int)($_POST['display_order'] ?? 0);
            $image_path = '';

            if (empty($name) || empty($position)) {
                $error = 'Name and position are required.';
            } else {
                // Handle image upload if provided
                if (!empty($_FILES['teacher_image']['name'])) {
                    $upload_result = handleImageUpload($_FILES['teacher_image'], $name);
                    if ($upload_result['success']) {
                        $image_path = $upload_result['path'];
                    } else {
                        $error = $upload_result['error'];
                    }
                }

                if (empty($error)) {
                    try {
                        $stmt = $db->prepare("INSERT INTO teachers (name, position, department, qualification, experience_years, email, phone, bio, specialization, display_order, image_path, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                        $stmt->execute([$name, $position, $department, $qualification, $experience_years, $email, $phone, $bio, $specialization, $display_order, $image_path, $current_user['id']]);
                        $message = 'Teacher added successfully!';
                    } catch (PDOException $e) {
                        $error = 'Error adding teacher: ' . $e->getMessage();
                    }
                }
            }
            break;

        case 'edit':
            $id = (int)($_POST['id'] ?? 0);
            $name = trim($_POST['name'] ?? '');
            $position = trim($_POST['position'] ?? '');
            $department = trim($_POST['department'] ?? '');
            $qualification = trim($_POST['qualification'] ?? '');
            $experience_years = (int)($_POST['experience_years'] ?? 0);
            $email = trim($_POST['email'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $bio = trim($_POST['bio'] ?? '');
            $specialization = trim($_POST['specialization'] ?? '');
            $display_order = (int)($_POST['display_order'] ?? 0);
            $remove_image = isset($_POST['remove_image']);

            if (empty($name) || empty($position)) {
                $error = 'Name and position are required.';
            } else {
                // Get current teacher data
                $stmt = $db->prepare("SELECT image_path FROM teachers WHERE id = ?");
                $stmt->execute([$id]);
                $current_teacher = $stmt->fetch(PDO::FETCH_ASSOC);
                $image_path = $current_teacher['image_path'] ?? '';

                // Handle image upload if provided
                if (!empty($_FILES['teacher_image']['name'])) {
                    $upload_result = handleImageUpload($_FILES['teacher_image'], $name);
                    if ($upload_result['success']) {
                        // Delete old image if exists
                        if (!empty($image_path) && file_exists('../' . $image_path)) {
                            unlink('../' . $image_path);
                        }
                        $image_path = $upload_result['path'];
                    } else {
                        $error = $upload_result['error'];
                    }
                }

                // Handle image removal
                if ($remove_image && !empty($image_path)) {
                    if (file_exists('../' . $image_path)) {
                        unlink('../' . $image_path);
                    }
                    $image_path = '';
                }

                if (empty($error)) {
                    try {
                        $stmt = $db->prepare("UPDATE teachers SET name = ?, position = ?, department = ?, qualification = ?, experience_years = ?, email = ?, phone = ?, bio = ?, specialization = ?, display_order = ?, image_path = ? WHERE id = ?");
                        $stmt->execute([$name, $position, $department, $qualification, $experience_years, $email, $phone, $bio, $specialization, $display_order, $image_path, $id]);
                        $message = 'Teacher updated successfully!';
                    } catch (PDOException $e) {
                        $error = 'Error updating teacher: ' . $e->getMessage();
                    }
                }
            }
            break;

        case 'delete':
            $id = (int)($_POST['id'] ?? 0);
            try {
                // Get image path before deleting
                $stmt = $db->prepare("SELECT image_path FROM teachers WHERE id = ?");
                $stmt->execute([$id]);
                $teacher = $stmt->fetch(PDO::FETCH_ASSOC);

                // Delete image file if exists
                if (!empty($teacher['image_path']) && file_exists('../' . $teacher['image_path'])) {
                    unlink('../' . $teacher['image_path']);
                }

                $stmt = $db->prepare("UPDATE teachers SET is_active = 0 WHERE id = ?");
                $stmt->execute([$id]);
                $message = 'Teacher removed successfully!';
            } catch (PDOException $e) {
                $error = 'Error removing teacher: ' . $e->getMessage();
            }
            break;
    }
}

// Get teachers
$teachers = [];
try {
    $stmt = $db->prepare("SELECT * FROM teachers WHERE is_active = 1 ORDER BY display_order ASC, name ASC");
    $stmt->execute();
    $teachers = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = 'Error fetching teachers: ' . $e->getMessage();
}

// Get single teacher for editing
$edit_teacher = null;
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    try {
        $stmt = $db->prepare("SELECT * FROM teachers WHERE id = ? AND is_active = 1");
        $stmt->execute([$edit_id]);
        $edit_teacher = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $error = 'Error fetching teacher for editing: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Teachers - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            transition: all 0.3s ease;
            border-radius: 10px;
            margin: 2px 0;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: white;
            background-color: rgba(255, 255, 255, 0.1);
            transform: translateX(5px);
        }
        .main-content {
            background-color: #f8f9fa;
            min-height: 100vh;
        }
        .content-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }
        .teacher-card {
            transition: transform 0.2s;
        }
        .teacher-card:hover {
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                <div class="position-sticky pt-3">
                    <div class="text-center mb-4">
                        <h5><i class="fas fa-graduation-cap me-2"></i>School Admin</h5>
                        <small>Mero Padhai English Secondary School</small>
                    </div>

                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.php">
                                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="notices.php">
                                <i class="fas fa-bullhorn me-2"></i>Notices
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="events.php">
                                <i class="fas fa-calendar-alt me-2"></i>Events
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="teachers.php">
                                <i class="fas fa-chalkboard-teacher me-2"></i>Teachers
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="manage-gallery.php">
                                <i class="fas fa-images me-2"></i>Gallery
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="manage-results.php">
                                <i class="fas fa-chart-line me-2"></i>Results
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="fees-management.php">
                                <i class="fas fa-money-bill-wave me-2"></i>Fees
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="site-settings.php">
                                <i class="fas fa-cogs me-2"></i>Settings
                            </a>
                        </li>
                        <li class="nav-item mt-3">
                            <a class="nav-link" href="logout.php">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
                    <h1 class="h2">Manage Teachers</h1>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#teacherModal">
                        <i class="fas fa-plus me-2"></i>Add New Teacher
                    </button>
                </div>

                <?php if ($message): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        <?php echo htmlspecialchars($message); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <?php echo htmlspecialchars($error); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Teachers List -->
                <div class="content-card p-4">
                    <h5 class="mb-3"><i class="fas fa-chalkboard-teacher me-2"></i>Teaching Staff</h5>

                    <?php if (empty($teachers)): ?>
                        <div class="text-center text-muted py-5">
                            <i class="fas fa-chalkboard-teacher fa-3x mb-3 opacity-25"></i>
                            <p>No teachers found. <a href="#" data-bs-toggle="modal" data-bs-target="#teacherModal">Add your first teacher</a>!</p>
                        </div>
                    <?php else: ?>
                        <div class="row g-4">
                            <?php foreach ($teachers as $teacher): ?>
                                <div class="col-lg-6 col-xl-4">
                                    <div class="card teacher-card h-100">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center mb-3">
                                                <?php if (!empty($teacher['image_path']) && file_exists('../' . $teacher['image_path'])): ?>
                                                    <img src="../<?php echo htmlspecialchars($teacher['image_path']); ?>"
                                                         alt="<?php echo htmlspecialchars($teacher['name']); ?>"
                                                         class="teacher-avatar rounded-circle me-3"
                                                         style="width: 50px; height: 50px; object-fit: cover;">
                                                <?php else: ?>
                                                    <div class="avatar-placeholder bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                                        <i class="fas fa-user fa-lg"></i>
                                                    </div>
                                                <?php endif; ?>
                                                <div>
                                                    <h6 class="card-title mb-0"><?php echo htmlspecialchars($teacher['name']); ?></h6>
                                                    <small class="text-primary"><?php echo htmlspecialchars($teacher['position']); ?></small>
                                                </div>
                                            </div>

                                            <div class="mb-2">
                                                <small class="text-muted"><i class="fas fa-building me-1"></i><?php echo htmlspecialchars($teacher['department'] ?: 'Not specified'); ?></small>
                                            </div>

                                            <div class="mb-2">
                                                <small class="text-muted"><i class="fas fa-graduation-cap me-1"></i><?php echo htmlspecialchars($teacher['qualification'] ?: 'Not specified'); ?></small>
                                            </div>

                                            <?php if ($teacher['experience_years']): ?>
                                                <div class="mb-2">
                                                    <small class="text-muted"><i class="fas fa-clock me-1"></i><?php echo $teacher['experience_years']; ?> years experience</small>
                                                </div>
                                            <?php endif; ?>

                                            <?php if ($teacher['email']): ?>
                                                <div class="mb-2">
                                                    <small class="text-muted"><i class="fas fa-envelope me-1"></i><?php echo htmlspecialchars($teacher['email']); ?></small>
                                                </div>
                                            <?php endif; ?>

                                            <?php if ($teacher['phone']): ?>
                                                <div class="mb-3">
                                                    <small class="text-muted"><i class="fas fa-phone me-1"></i><?php echo htmlspecialchars($teacher['phone']); ?></small>
                                                </div>
                                            <?php endif; ?>

                                            <?php if ($teacher['specialization']): ?>
                                                <div class="mb-3">
                                                    <span class="badge bg-info"><?php echo htmlspecialchars($teacher['specialization']); ?></span>
                                                </div>
                                            <?php endif; ?>

                                            <div class="d-flex justify-content-between">
                                                <a href="?edit=<?php echo $teacher['id']; ?>" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-edit me-1"></i>Edit
                                                </a>
                                                <button class="btn btn-sm btn-outline-danger"
                                                        onclick="deleteTeacher(<?php echo $teacher['id']; ?>, '<?php echo htmlspecialchars($teacher['name']); ?>')">
                                                    <i class="fas fa-trash me-1"></i>Remove
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </main>
        </div>
    </div>

    <!-- Teacher Modal -->
    <div class="modal fade" id="teacherModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-chalkboard-teacher me-2"></i>
                        <?php echo $edit_teacher ? 'Edit Teacher' : 'Add New Teacher'; ?>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="<?php echo $edit_teacher ? 'edit' : 'add'; ?>">
                        <?php if ($edit_teacher): ?>
                            <input type="hidden" name="id" value="<?php echo $edit_teacher['id']; ?>">
                        <?php endif; ?>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Full Name *</label>
                                    <input type="text" class="form-control" id="name" name="name"
                                           value="<?php echo htmlspecialchars($edit_teacher['name'] ?? ''); ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="position" class="form-label">Position *</label>
                                    <input type="text" class="form-control" id="position" name="position"
                                           value="<?php echo htmlspecialchars($edit_teacher['position'] ?? ''); ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="department" class="form-label">Department</label>
                                    <input type="text" class="form-control" id="department" name="department"
                                           value="<?php echo htmlspecialchars($edit_teacher['department'] ?? ''); ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="experience_years" class="form-label">Experience (Years)</label>
                                    <input type="number" class="form-control" id="experience_years" name="experience_years"
                                           value="<?php echo $edit_teacher['experience_years'] ?? 0; ?>" min="0">
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="qualification" class="form-label">Qualification</label>
                            <input type="text" class="form-control" id="qualification" name="qualification"
                                   value="<?php echo htmlspecialchars($edit_teacher['qualification'] ?? ''); ?>"
                                   placeholder="e.g., M.Sc Mathematics, B.Ed">
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email"
                                           value="<?php echo htmlspecialchars($edit_teacher['email'] ?? ''); ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="phone" class="form-label">Phone</label>
                                    <input type="text" class="form-control" id="phone" name="phone"
                                           value="<?php echo htmlspecialchars($edit_teacher['phone'] ?? ''); ?>">
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="specialization" class="form-label">Specialization</label>
                            <input type="text" class="form-control" id="specialization" name="specialization"
                                   value="<?php echo htmlspecialchars($edit_teacher['specialization'] ?? ''); ?>"
                                   placeholder="e.g., Advanced Mathematics, Physics">
                        </div>

                        <div class="mb-3">
                            <label for="bio" class="form-label">Biography</label>
                            <textarea class="form-control" id="bio" name="bio" rows="3"><?php echo htmlspecialchars($edit_teacher['bio'] ?? ''); ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="display_order" class="form-label">Display Order</label>
                            <input type="number" class="form-control" id="display_order" name="display_order"
                                   value="<?php echo $edit_teacher['display_order'] ?? 0; ?>" min="0">
                            <div class="form-text">Lower numbers appear first</div>
                        </div>

                        <div class="mb-3">
                            <label for="teacher_image" class="form-label">Teacher Image</label>

                            <?php if ($edit_teacher && !empty($edit_teacher['image_path'])): ?>
                                <div class="current-image-container mb-3">
                                    <div class="d-flex align-items-center">
                                        <img src="../<?php echo htmlspecialchars($edit_teacher['image_path']); ?>"
                                             alt="Current teacher image"
                                             class="current-teacher-image rounded me-3"
                                             style="width: 80px; height: 80px; object-fit: cover;">
                                        <div>
                                            <p class="mb-1"><strong>Current Image</strong></p>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="remove_image" name="remove_image">
                                                <label class="form-check-label text-danger" for="remove_image">
                                                    Remove current image
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <input type="file" class="form-control" id="teacher_image" name="teacher_image"
                                   accept="image/*" onchange="previewImage(this)">
                            <div class="form-text">Upload JPG, PNG, or GIF. Maximum size: 5MB</div>

                            <!-- Image preview -->
                            <div id="image-preview" class="mt-3" style="display: none;">
                                <img id="preview-img" src="" alt="Preview"
                                     class="rounded" style="width: 150px; height: 150px; object-fit: cover;">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            <?php echo $edit_teacher ? 'Update Teacher' : 'Add Teacher'; ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Remove</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to remove "<span id="deleteTeacherName"></span>" from the teaching staff?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" id="deleteTeacherId">
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash me-2"></i>Remove
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        <?php if ($edit_teacher): ?>
            // Auto-open modal if editing
            window.addEventListener('load', function() {
                new bootstrap.Modal(document.getElementById('teacherModal')).show();
            });
        <?php endif; ?>

        function deleteTeacher(id, name) {
            document.getElementById('deleteTeacherId').value = id;
            document.getElementById('deleteTeacherName').textContent = name;
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        }

        function previewImage(input) {
            const preview = document.getElementById('image-preview');
            const previewImg = document.getElementById('preview-img');

            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    preview.style.display = 'block';
                }

                reader.readAsDataURL(input.files[0]);
            } else {
                preview.style.display = 'none';
            }
        }

        // Clear preview when modal is closed
        document.getElementById('teacherModal').addEventListener('hidden.bs.modal', function () {
            const preview = document.getElementById('image-preview');
            const previewImg = document.getElementById('preview-img');
            const fileInput = document.getElementById('teacher_image');

            preview.style.display = 'none';
            previewImg.src = '';
            fileInput.value = '';
        });
    </script>
</body>
</html>
