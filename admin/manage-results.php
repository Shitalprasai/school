<?php
require_once 'includes/auth.php';
require_once 'config/database.php';

// Check if user is logged in
checkAuth();

$pageTitle = "Manage Results";
$currentPage = "results";

// Get database connection
$conn = getDBConnection();

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create':
                $title = trim($_POST['title']);
                $exam_type = $_POST['exam_type'];
                $class_level = trim($_POST['class_level']);
                $exam_year = (int)$_POST['exam_year'];
                $publish_date = $_POST['publish_date'];

                // Handle file upload
                $file_path = null;
                if (isset($_FILES['result_file']) && $_FILES['result_file']['error'] === UPLOAD_ERR_OK) {
                    $upload_dir = '../uploads/results/';
                    if (!file_exists($upload_dir)) {
                        mkdir($upload_dir, 0755, true);
                    }

                    $extension = pathinfo($_FILES['result_file']['name'], PATHINFO_EXTENSION);
                    $filename = 'result_' . time() . '_' . uniqid() . '.' . $extension;
                    $file_path = $upload_dir . $filename;

                    if (move_uploaded_file($_FILES['result_file']['tmp_name'], $file_path)) {
                        $file_path = 'uploads/results/' . $filename;
                    } else {
                        $error = "Failed to upload file.";
                        break;
                    }
                }

                try {
                    $stmt = $conn->prepare("INSERT INTO results (title, exam_type, class_level, exam_year, file_path, publish_date, created_by) VALUES (?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$title, $exam_type, $class_level, $exam_year, $file_path, $publish_date, $_SESSION['admin_user_id']]);
                    $success = "Result created successfully!";
                } catch (Exception $e) {
                    $error = "Error creating result: " . $e->getMessage();
                }
                break;

            case 'update':
                $id = (int)$_POST['id'];
                $title = trim($_POST['title']);
                $exam_type = $_POST['exam_type'];
                $class_level = trim($_POST['class_level']);
                $exam_year = (int)$_POST['exam_year'];
                $publish_date = $_POST['publish_date'];

                // Get existing result
                $stmt = $conn->prepare("SELECT file_path FROM results WHERE id = ?");
                $stmt->execute([$id]);
                $existing = $stmt->fetch(PDO::FETCH_ASSOC);

                $file_path = $existing['file_path'];

                // Handle file upload
                if (isset($_FILES['result_file']) && $_FILES['result_file']['error'] === UPLOAD_ERR_OK) {
                    $upload_dir = '../uploads/results/';
                    $extension = pathinfo($_FILES['result_file']['name'], PATHINFO_EXTENSION);
                    $filename = 'result_' . time() . '_' . uniqid() . '.' . $extension;
                    $new_file_path = $upload_dir . $filename;

                    if (move_uploaded_file($_FILES['result_file']['tmp_name'], $new_file_path)) {
                        // Delete old file if exists
                        if ($file_path && file_exists('../' . $file_path)) {
                            unlink('../' . $file_path);
                        }
                        $file_path = 'uploads/results/' . $filename;
                    }
                }

                try {
                    $stmt = $conn->prepare("UPDATE results SET title = ?, exam_type = ?, class_level = ?, exam_year = ?, file_path = ?, publish_date = ? WHERE id = ?");
                    $stmt->execute([$title, $exam_type, $class_level, $exam_year, $file_path, $publish_date, $id]);
                    $success = "Result updated successfully!";
                } catch (Exception $e) {
                    $error = "Error updating result: " . $e->getMessage();
                }
                break;

            case 'delete':
                $id = (int)$_POST['id'];
                try {
                    $stmt = $conn->prepare("UPDATE results SET is_active = 0 WHERE id = ?");
                    $stmt->execute([$id]);
                    $success = "Result deleted successfully!";
                } catch (Exception $e) {
                    $error = "Error deleting result: " . $e->getMessage();
                }
                break;
        }
    }
}

// Get all results
$stmt = $conn->prepare("
    SELECT r.*, au.full_name as created_by_name
    FROM results r
    LEFT JOIN admin_users au ON r.created_by = au.id
    WHERE r.is_active = 1
    ORDER BY r.exam_year DESC, r.publish_date DESC
");
$stmt->execute();
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
            background:rgb(49, 144, 239);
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
        .table-responsive {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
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
                    <a class="nav-link active" href="manage-results.php">
                        <i class="fas fa-graduation-cap me-2"></i> Results
                    </a>
                    <a class="nav-link" href="manage-gallery.php">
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
                            <p class="text-muted mb-0">Manage academic results and exam documents</p>
                        </div>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addResultModal">
                            <i class="fas fa-plus me-2"></i> Add New Result
                        </button>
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

                <!-- Results Table -->
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Exam Type</th>
                                <th>Class</th>
                                <th>Year</th>
                                <th>Publish Date</th>
                                <th>File</th>
                                <th>Created By</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($results as $result): ?>
                            <tr>
                                <td><?php echo $result['id']; ?></td>
                                <td><?php echo htmlspecialchars($result['title']); ?></td>
                                <td>
                                    <span class="badge bg-secondary">
                                        <?php echo ucfirst(str_replace('_', ' ', $result['exam_type'])); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($result['class_level']); ?></td>
                                <td><?php echo $result['exam_year']; ?></td>
                                <td><?php echo date('M j, Y', strtotime($result['publish_date'])); ?></td>
                                <td>
                                    <?php if ($result['file_path']): ?>
                                        <a href="../<?php echo $result['file_path']; ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-download"></i> View
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted">No file</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($result['created_by_name'] ?? 'Unknown'); ?></td>
                                <td>
                                    <button class="btn btn-sm btn-warning" onclick="editResult(<?php echo htmlspecialchars(json_encode($result)); ?>)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" onclick="deleteResult(<?php echo $result['id']; ?>)">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Result Modal -->
    <div class="modal fade" id="addResultModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form method="POST" enctype="multipart/form-data">
                    <div class="modal-header">
                        <h5 class="modal-title">Add New Result</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="action" value="create">

                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="title" class="form-label">Title *</label>
                                <input type="text" class="form-control" name="title" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="exam_type" class="form-label">Exam Type *</label>
                                <select class="form-select" name="exam_type" required>
                                    <option value="">Select exam type</option>
                                    <option value="annual">Annual</option>
                                    <option value="half_yearly">Half Yearly</option>
                                    <option value="terminal">Terminal</option>
                                    <option value="board">Board</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="class_level" class="form-label">Class *</label>
                                <input type="text" class="form-control" name="class_level" placeholder="e.g., Grade 10, Class XII" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="exam_year" class="form-label">Exam Year *</label>
                                <select class="form-select" name="exam_year" required>
                                    <option value="">Select year</option>
                                    <?php for ($year = date('Y') + 1; $year >= 2020; $year--): ?>
                                        <option value="<?php echo $year; ?>"><?php echo $year; ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="publish_date" class="form-label">Publish Date *</label>
                                <input type="date" class="form-control" name="publish_date" value="<?php echo date('Y-m-d'); ?>" required>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label for="result_file" class="form-label">Result File</label>
                                <input type="file" class="form-control" name="result_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.gif">
                                <div class="form-text">Supported formats: PDF, DOC, DOCX, Images (Max: 5MB)</div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Create Result</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Result Modal -->
    <div class="modal fade" id="editResultModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form method="POST" enctype="multipart/form-data">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Result</h5>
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

                            <div class="col-md-6 mb-3">
                                <label for="edit_exam_type" class="form-label">Exam Type *</label>
                                <select class="form-select" name="exam_type" id="edit_exam_type" required>
                                    <option value="annual">Annual</option>
                                    <option value="half_yearly">Half Yearly</option>
                                    <option value="terminal">Terminal</option>
                                    <option value="board">Board</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="edit_class_level" class="form-label">Class *</label>
                                <input type="text" class="form-control" name="class_level" id="edit_class_level" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="edit_exam_year" class="form-label">Exam Year *</label>
                                <select class="form-select" name="exam_year" id="edit_exam_year" required>
                                    <?php for ($year = date('Y') + 1; $year >= 2020; $year--): ?>
                                        <option value="<?php echo $year; ?>"><?php echo $year; ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="edit_publish_date" class="form-label">Publish Date *</label>
                                <input type="date" class="form-control" name="publish_date" id="edit_publish_date" required>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label for="edit_result_file" class="form-label">Result File</label>
                                <input type="file" class="form-control" name="result_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.gif">
                                <div class="form-text">Leave empty to keep existing file. Supported formats: PDF, DOC, DOCX, Images (Max: 5MB)</div>
                                <div id="current_file_info" class="mt-2"></div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Result</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteResultModal" tabindex="-1">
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
                        <p>Are you sure you want to delete this result? This action cannot be undone.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function editResult(result) {
            document.getElementById('edit_id').value = result.id;
            document.getElementById('edit_title').value = result.title;
            document.getElementById('edit_exam_type').value = result.exam_type;
            document.getElementById('edit_class_level').value = result.class_level;
            document.getElementById('edit_exam_year').value = result.exam_year;
            document.getElementById('edit_publish_date').value = result.publish_date;

            const currentFileInfo = document.getElementById('current_file_info');
            if (result.file_path) {
                currentFileInfo.innerHTML = `<small class="text-muted">Current file: <a href="../${result.file_path}" target="_blank">View File</a></small>`;
            } else {
                currentFileInfo.innerHTML = '<small class="text-muted">No file uploaded</small>';
            }

            new bootstrap.Modal(document.getElementById('editResultModal')).show();
        }

        function deleteResult(id) {
            document.getElementById('delete_id').value = id;
            new bootstrap.Modal(document.getElementById('deleteResultModal')).show();
        }
    </script>
</body>
</html>
