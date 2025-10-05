<?php
require_once 'includes/auth.php';
require_once 'config/database.php';

// Check if user is logged in
checkAuth();

$pageTitle = "Site Settings";
$currentPage = "settings";

// Get database connection
$conn = getDBConnection();

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'update_settings':
                try {
                    $conn->beginTransaction();

                    foreach ($_POST['settings'] as $key => $value) {
                        $stmt = $conn->prepare("UPDATE site_settings SET setting_value = ?, updated_by = ? WHERE setting_key = ?");
                        $stmt->execute([$value, $_SESSION['admin_user_id'], $key]);
                    }

                    $conn->commit();
                    $success = "Settings updated successfully!";
                } catch (Exception $e) {
                    $conn->rollBack();
                    $error = "Error updating settings: " . $e->getMessage();
                }
                break;

            case 'add_setting':
                $key = trim($_POST['new_key']);
                $value = trim($_POST['new_value']);
                $type = $_POST['new_type'];
                $description = trim($_POST['new_description']);

                try {
                    $stmt = $conn->prepare("INSERT INTO site_settings (setting_key, setting_value, setting_type, description, updated_by) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([$key, $value, $type, $description, $_SESSION['admin_user_id']]);
                    $success = "New setting added successfully!";
                } catch (Exception $e) {
                    $error = "Error adding setting: " . $e->getMessage();
                }
                break;

            case 'delete_setting':
                $setting_id = (int)$_POST['setting_id'];
                try {
                    $stmt = $conn->prepare("DELETE FROM site_settings WHERE id = ?");
                    $stmt->execute([$setting_id]);
                    $success = "Setting deleted successfully!";
                } catch (Exception $e) {
                    $error = "Error deleting setting: " . $e->getMessage();
                }
                break;
        }
    }
}

// Get all settings
try {
    $stmt = $conn->query("SELECT * FROM site_settings ORDER BY setting_key");
    $settings = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $error = "Error fetching settings: " . $e->getMessage();
    $settings = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Site Settings - Mero Padhai School</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .sidebar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: white;
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 0.75rem 1rem;
            border-radius: 0.375rem;
            margin-bottom: 0.25rem;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
        }
        .main-content {
            min-height: 100vh;
        }
        .header-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
        }
        .settings-card {
            border-radius: 15px;
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar p-3">
                <div class="text-center mb-4">
                    <i class="fas fa-graduation-cap fa-3x mb-2"></i>
                    <h5>Mero Padhai School</h5>
                    <small>Admin Panel</small>
                </div>

                <nav class="nav flex-column">
                    <a class="nav-link" href="dashboard.php">
                        <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                    </a>
                    <a class="nav-link" href="notices.php">
                        <i class="fas fa-bullhorn me-2"></i>Notices
                    </a>
                    <a class="nav-link" href="events.php">
                        <i class="fas fa-calendar-alt me-2"></i>Events
                    </a>
                    <a class="nav-link" href="manage-results.php">
                        <i class="fas fa-graduation-cap me-2"></i>Results
                    </a>
                    <a class="nav-link" href="manage-gallery.php">
                        <i class="fas fa-images me-2"></i>Gallery
                    </a>
                    <a class="nav-link" href="teachers.php">
                        <i class="fas fa-chalkboard-teacher me-2"></i>Teachers
                    </a>
                    <a class="nav-link" href="fees-management.php">
                        <i class="fas fa-money-bill-wave me-2"></i>Fees Management
                    </a>
                    <a class="nav-link active" href="site-settings.php">
                        <i class="fas fa-cogs me-2"></i>Site Settings
                    </a>
                    <a class="nav-link" href="user-management.php">
                        <i class="fas fa-users me-2"></i>User Management
                    </a>
                    <hr class="my-3">
                    <a class="nav-link" href="../index.php" target="_blank">
                        <i class="fas fa-external-link-alt me-2"></i>View Site
                    </a>
                    <a class="nav-link" href="logout.php">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </a>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 main-content p-4">
                <div class="header-gradient">
                    <h2><i class="fas fa-cogs me-2"></i>Site Settings</h2>
                    <p class="mb-0">Manage your website configuration and settings</p>
                </div>

                <?php if (isset($success)): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i><?php echo htmlspecialchars($success); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (isset($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i><?php echo htmlspecialchars($error); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="row">
                    <!-- Update Settings Form -->
                    <div class="col-lg-8">
                        <div class="card settings-card">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Update Settings</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST">
                                    <input type="hidden" name="action" value="update_settings">

                                    <?php foreach ($settings as $setting): ?>
                                    <div class="row mb-3">
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">
                                                <?php echo ucwords(str_replace('_', ' ', htmlspecialchars($setting['setting_key']))); ?>
                                            </label>
                                            <?php if ($setting['description']): ?>
                                                <small class="text-muted d-block"><?php echo htmlspecialchars($setting['description']); ?></small>
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-md-6">
                                            <?php if ($setting['setting_type'] === 'textarea'): ?>
                                                <textarea name="settings[<?php echo htmlspecialchars($setting['setting_key']); ?>]"
                                                          class="form-control" rows="3"><?php echo htmlspecialchars($setting['setting_value']); ?></textarea>
                                            <?php elseif ($setting['setting_type'] === 'boolean'): ?>
                                                <select name="settings[<?php echo htmlspecialchars($setting['setting_key']); ?>]" class="form-select">
                                                    <option value="1" <?php echo $setting['setting_value'] == '1' ? 'selected' : ''; ?>>Yes</option>
                                                    <option value="0" <?php echo $setting['setting_value'] == '0' ? 'selected' : ''; ?>>No</option>
                                                </select>
                                            <?php elseif ($setting['setting_type'] === 'number'): ?>
                                                <input type="number" name="settings[<?php echo htmlspecialchars($setting['setting_key']); ?>]"
                                                       class="form-control" value="<?php echo htmlspecialchars($setting['setting_value']); ?>">
                                            <?php else: ?>
                                                <input type="text" name="settings[<?php echo htmlspecialchars($setting['setting_key']); ?>]"
                                                       class="form-control" value="<?php echo htmlspecialchars($setting['setting_value']); ?>">
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-md-2">
                                            <button type="button" class="btn btn-outline-danger btn-sm"
                                                    onclick="deleteSetting(<?php echo $setting['id']; ?>, '<?php echo htmlspecialchars($setting['setting_key']); ?>')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <hr>
                                    <?php endforeach; ?>

                                    <div class="text-end">
                                        <button type="submit" class="btn btn-primary btn-lg">
                                            <i class="fas fa-save me-2"></i>Update Settings
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Add New Setting -->
                    <div class="col-lg-4">
                        <div class="card settings-card">
                            <div class="card-header bg-success text-white">
                                <h5 class="mb-0"><i class="fas fa-plus me-2"></i>Add New Setting</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST">
                                    <input type="hidden" name="action" value="add_setting">

                                    <div class="mb-3">
                                        <label for="new_key" class="form-label">Setting Key</label>
                                        <input type="text" class="form-control" id="new_key" name="new_key" required
                                               placeholder="e.g., school_logo">
                                    </div>

                                    <div class="mb-3">
                                        <label for="new_value" class="form-label">Setting Value</label>
                                        <input type="text" class="form-control" id="new_value" name="new_value" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="new_type" class="form-label">Setting Type</label>
                                        <select class="form-select" id="new_type" name="new_type" required>
                                            <option value="text">Text</option>
                                            <option value="textarea">Textarea</option>
                                            <option value="number">Number</option>
                                            <option value="boolean">Boolean</option>
                                            <option value="image">Image</option>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label for="new_description" class="form-label">Description</label>
                                        <textarea class="form-control" id="new_description" name="new_description" rows="2"
                                                  placeholder="Brief description of this setting"></textarea>
                                    </div>

                                    <button type="submit" class="btn btn-success w-100">
                                        <i class="fas fa-plus me-2"></i>Add Setting
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete the setting "<span id="settingName"></span>"?</p>
                    <p class="text-danger"><strong>This action cannot be undone!</strong></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="action" value="delete_setting">
                        <input type="hidden" name="setting_id" id="deleteSettingId">
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function deleteSetting(id, name) {
            document.getElementById('deleteSettingId').value = id;
            document.getElementById('settingName').textContent = name;
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        }
    </script>
</body>
</html>
