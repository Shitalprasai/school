<?php
require_once 'includes/auth.php';
require_once 'config/database.php';

// Require login
$auth->requireLogin();

$db = getDBConnection();
$current_user = $auth->getCurrentUser();

$message = '';
$error = '';

// Handle bulk operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $selected_ids = $_POST['selected_notices'] ?? [];

    if (empty($selected_ids)) {
        $error = 'Please select at least one notice.';
    } else {
        $placeholders = str_repeat('?,', count($selected_ids) - 1) . '?';

        try {
            switch ($action) {
                case 'bulk_delete':
                    $stmt = $db->prepare("UPDATE notices SET is_active = 0 WHERE id IN ($placeholders)");
                    $stmt->execute($selected_ids);
                    $message = count($selected_ids) . ' notices deleted successfully!';
                    break;

                case 'bulk_feature':
                    $stmt = $db->prepare("UPDATE notices SET is_featured = 1 WHERE id IN ($placeholders)");
                    $stmt->execute($selected_ids);
                    $message = count($selected_ids) . ' notices marked as featured!';
                    break;

                case 'bulk_unfeature':
                    $stmt = $db->prepare("UPDATE notices SET is_featured = 0 WHERE id IN ($placeholders)");
                    $stmt->execute($selected_ids);
                    $message = count($selected_ids) . ' notices unmarked as featured!';
                    break;

                case 'bulk_category':
                    $new_category = $_POST['new_category'] ?? 'general';
                    $stmt = $db->prepare("UPDATE notices SET category = ? WHERE id IN ($placeholders)");
                    $stmt->execute(array_merge([$new_category], $selected_ids));
                    $message = count($selected_ids) . ' notices updated to category: ' . ucfirst($new_category);
                    break;

                case 'bulk_export':
                    // Export selected notices to CSV
                    $stmt = $db->prepare("SELECT * FROM notices WHERE id IN ($placeholders) ORDER BY created_at DESC");
                    $stmt->execute($selected_ids);
                    $notices = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    header('Content-Type: text/csv');
                    header('Content-Disposition: attachment; filename="notices_export_' . date('Y-m-d') . '.csv"');

                    $output = fopen('php://output', 'w');

                    // CSV headers
                    fputcsv($output, ['ID', 'Title', 'Content', 'Category', 'Featured', 'Active', 'Publish Date', 'Expiry Date', 'Created At']);

                    // CSV data
                    foreach ($notices as $notice) {
                        fputcsv($output, [
                            $notice['id'],
                            $notice['title'],
                            $notice['content'],
                            $notice['category'],
                            $notice['is_featured'] ? 'Yes' : 'No',
                            $notice['is_active'] ? 'Yes' : 'No',
                            $notice['publish_date'],
                            $notice['expiry_date'],
                            $notice['created_at']
                        ]);
                    }

                    fclose($output);
                    exit;

                default:
                    $error = 'Invalid action selected.';
            }
        } catch (PDOException $e) {
            $error = 'Error performing bulk operation: ' . $e->getMessage();
        }
    }
}

// Get all notices for display
$notices = [];
try {
    $stmt = $db->prepare("SELECT * FROM notices WHERE is_active = 1 ORDER BY created_at DESC");
    $stmt->execute();
    $notices = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = 'Error fetching notices: ' . $e->getMessage();
}

// Get statistics
$stats = [];
try {
    $stmt = $db->query("SELECT COUNT(*) as total FROM notices WHERE is_active = 1");
    $stats['total'] = $stmt->fetchColumn();

    $stmt = $db->query("SELECT COUNT(*) as featured FROM notices WHERE is_active = 1 AND is_featured = 1");
    $stats['featured'] = $stmt->fetchColumn();

    $stmt = $db->query("SELECT category, COUNT(*) as count FROM notices WHERE is_active = 1 GROUP BY category");
    $stats['by_category'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = 'Error fetching statistics: ' . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bulk Operations - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="stylesheet" href="admin-styles.css">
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
                            <a class="nav-link active" href="bulk-operations.php">
                                <i class="fas fa-tasks me-2"></i>Bulk Operations
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="events.php">
                                <i class="fas fa-calendar-alt me-2"></i>Events
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="teachers.php">
                                <i class="fas fa-chalkboard-teacher me-2"></i>Teachers
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="user-management.php">
                                <i class="fas fa-users me-2"></i>Users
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
                    <h1 class="h2">Bulk Operations</h1>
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

                <!-- Statistics -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="stat-card">
                            <h3><?php echo $stats['total'] ?? 0; ?></h3>
                            <p class="mb-0">Total Notices</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <h3><?php echo $stats['featured'] ?? 0; ?></h3>
                            <p class="mb-0">Featured Notices</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="content-card p-3">
                            <h6>By Category</h6>
                            <?php if (!empty($stats['by_category'])): ?>
                                <?php foreach ($stats['by_category'] as $cat): ?>
                                    <span class="badge bg-secondary me-2 mb-1">
                                        <?php echo ucfirst($cat['category']); ?>: <?php echo $cat['count']; ?>
                                    </span>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Bulk Operations Form -->
                <div class="content-card p-4 mb-4">
                    <h5 class="mb-3"><i class="fas fa-tasks me-2"></i>Bulk Operations</h5>

                    <form method="POST" id="bulkForm">
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <select class="form-select" name="action" id="bulkAction" required>
                                    <option value="">Select Action</option>
                                    <option value="bulk_delete">Delete Selected</option>
                                    <option value="bulk_feature">Mark as Featured</option>
                                    <option value="bulk_unfeature">Remove Featured</option>
                                    <option value="bulk_category">Change Category</option>
                                    <option value="bulk_export">Export to CSV</option>
                                </select>
                            </div>
                            <div class="col-md-4" id="categoryDiv" style="display: none;">
                                <select class="form-select" name="new_category">
                                    <option value="general">General</option>
                                    <option value="academic">Academic</option>
                                    <option value="exam">Exam</option>
                                    <option value="holiday">Holiday</option>
                                    <option value="urgent">Urgent</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary" id="executeBtn" disabled>
                                    <i class="fas fa-play me-2"></i>Execute
                                </button>
                                <button type="button" class="btn btn-secondary" onclick="selectAll()">
                                    <i class="fas fa-check-double me-2"></i>Select All
                                </button>
                                <button type="button" class="btn btn-outline-secondary" onclick="deselectAll()">
                                    <i class="fas fa-times me-2"></i>Clear All
                                </button>
                            </div>
                        </div>

                        <!-- Notices Table -->
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th width="50">
                                            <input type="checkbox" id="selectAllCheckbox" onchange="toggleSelectAll()">
                                        </th>
                                        <th>Notice</th>
                                        <th>Category</th>
                                        <th>Status</th>
                                        <th>Publish Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($notices as $notice): ?>
                                        <tr>
                                            <td>
                                                <input type="checkbox" name="selected_notices[]" value="<?php echo $notice['id']; ?>"
                                                       class="notice-checkbox" onchange="updateExecuteButton()">
                                            </td>
                                            <td>
                                                <strong><?php echo htmlspecialchars($notice['title']); ?></strong>
                                                <?php if ($notice['is_featured']): ?>
                                                    <span class="badge bg-warning ms-2">Featured</span>
                                                <?php endif; ?>
                                                <br>
                                                <small class="text-muted">
                                                    <?php echo htmlspecialchars(substr($notice['content'], 0, 100)); ?>...
                                                </small>
                                            </td>
                                            <td>
                                                <span class="badge bg-secondary"><?php echo ucfirst($notice['category']); ?></span>
                                            </td>
                                            <td>
                                                <?php if ($notice['expiry_date'] && strtotime($notice['expiry_date']) < time()): ?>
                                                    <span class="badge bg-secondary">Expired</span>
                                                <?php else: ?>
                                                    <span class="badge bg-success">Active</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo date('M j, Y', strtotime($notice['publish_date'])); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </form>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Show category dropdown when category action is selected
        document.getElementById('bulkAction').addEventListener('change', function() {
            const categoryDiv = document.getElementById('categoryDiv');
            if (this.value === 'bulk_category') {
                categoryDiv.style.display = 'block';
            } else {
                categoryDiv.style.display = 'none';
            }
            updateExecuteButton();
        });

        function selectAll() {
            const checkboxes = document.querySelectorAll('.notice-checkbox');
            checkboxes.forEach(cb => cb.checked = true);
            document.getElementById('selectAllCheckbox').checked = true;
            updateExecuteButton();
        }

        function deselectAll() {
            const checkboxes = document.querySelectorAll('.notice-checkbox');
            checkboxes.forEach(cb => cb.checked = false);
            document.getElementById('selectAllCheckbox').checked = false;
            updateExecuteButton();
        }

        function toggleSelectAll() {
            const selectAll = document.getElementById('selectAllCheckbox');
            const checkboxes = document.querySelectorAll('.notice-checkbox');
            checkboxes.forEach(cb => cb.checked = selectAll.checked);
            updateExecuteButton();
        }

        function updateExecuteButton() {
            const action = document.getElementById('bulkAction').value;
            const selected = document.querySelectorAll('.notice-checkbox:checked').length;
            const executeBtn = document.getElementById('executeBtn');

            executeBtn.disabled = !action || selected === 0;

            if (selected > 0) {
                executeBtn.innerHTML = `<i class="fas fa-play me-2"></i>Execute (${selected} selected)`;
            } else {
                executeBtn.innerHTML = '<i class="fas fa-play me-2"></i>Execute';
            }
        }

        // Confirm dangerous operations
        document.getElementById('bulkForm').addEventListener('submit', function(e) {
            const action = document.getElementById('bulkAction').value;
            const selected = document.querySelectorAll('.notice-checkbox:checked').length;

            if (action === 'bulk_delete') {
                if (!confirm(`Are you sure you want to delete ${selected} notices? This action cannot be undone.`)) {
                    e.preventDefault();
                }
            }
        });
    </script>
</body>
</html>
