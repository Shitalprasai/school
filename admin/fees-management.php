<?php
require_once 'includes/auth.php';
require_once 'config/database.php';

// Check if user is logged in
checkAuth();

$pageTitle = "Fees Management";
$currentPage = "fees";

// Get database connection
$conn = getDBConnection();

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create_fee':
                $class_level = trim($_POST['class_level']);
                $fee_type = $_POST['fee_type'];
                $amount = (float)$_POST['amount'];
                $description = trim($_POST['description']);
                $academic_year = trim($_POST['academic_year']);

                try {
                    $stmt = $conn->prepare("INSERT INTO fees (class_level, fee_type, amount, description, academic_year, created_by) VALUES (?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$class_level, $fee_type, $amount, $description, $academic_year, $_SESSION['admin_user_id']]);
                    $success = "Fee structure created successfully!";
                } catch (Exception $e) {
                    $error = "Error creating fee structure: " . $e->getMessage();
                }
                break;

            case 'update_fee':
                $fee_id = (int)$_POST['fee_id'];
                $class_level = trim($_POST['class_level']);
                $fee_type = $_POST['fee_type'];
                $amount = (float)$_POST['amount'];
                $description = trim($_POST['description']);
                $academic_year = trim($_POST['academic_year']);
                $is_active = isset($_POST['is_active']) ? 1 : 0;

                try {
                    $stmt = $conn->prepare("UPDATE fees SET class_level = ?, fee_type = ?, amount = ?, description = ?, academic_year = ?, is_active = ? WHERE id = ?");
                    $stmt->execute([$class_level, $fee_type, $amount, $description, $academic_year, $is_active, $fee_id]);
                    $success = "Fee structure updated successfully!";
                } catch (Exception $e) {
                    $error = "Error updating fee structure: " . $e->getMessage();
                }
                break;

            case 'delete_fee':
                $fee_id = (int)$_POST['fee_id'];
                try {
                    $stmt = $conn->prepare("DELETE FROM fees WHERE id = ?");
                    $stmt->execute([$fee_id]);
                    $success = "Fee structure deleted successfully!";
                } catch (Exception $e) {
                    $error = "Error deleting fee structure: " . $e->getMessage();
                }
                break;

            case 'bulk_update':
                if (isset($_POST['selected_fees']) && is_array($_POST['selected_fees'])) {
                    $bulk_action = $_POST['bulk_action'];
                    $fee_ids = array_map('intval', $_POST['selected_fees']);

                    try {
                        if ($bulk_action === 'activate') {
                            $stmt = $conn->prepare("UPDATE fees SET is_active = 1 WHERE id IN (" . str_repeat('?,', count($fee_ids) - 1) . "?)");
                            $stmt->execute($fee_ids);
                            $success = count($fee_ids) . " fee structures activated successfully!";
                        } elseif ($bulk_action === 'deactivate') {
                            $stmt = $conn->prepare("UPDATE fees SET is_active = 0 WHERE id IN (" . str_repeat('?,', count($fee_ids) - 1) . "?)");
                            $stmt->execute($fee_ids);
                            $success = count($fee_ids) . " fee structures deactivated successfully!";
                        } elseif ($bulk_action === 'delete') {
                            $stmt = $conn->prepare("DELETE FROM fees WHERE id IN (" . str_repeat('?,', count($fee_ids) - 1) . "?)");
                            $stmt->execute($fee_ids);
                            $success = count($fee_ids) . " fee structures deleted successfully!";
                        }
                    } catch (Exception $e) {
                        $error = "Error performing bulk action: " . $e->getMessage();
                    }
                } else {
                    $error = "No fee structures selected for bulk action.";
                }
                break;
        }
    }
}

// Get filter parameters
$filter_class = $_GET['filter_class'] ?? '';
$filter_type = $_GET['filter_type'] ?? '';
$filter_year = $_GET['filter_year'] ?? '';
$filter_status = $_GET['filter_status'] ?? '';

// Build query with filters
$where_conditions = [];
$params = [];

if ($filter_class) {
    $where_conditions[] = "class_level LIKE ?";
    $params[] = "%$filter_class%";
}
if ($filter_type) {
    $where_conditions[] = "fee_type = ?";
    $params[] = $filter_type;
}
if ($filter_year) {
    $where_conditions[] = "academic_year = ?";
    $params[] = $filter_year;
}
if ($filter_status !== '') {
    $where_conditions[] = "is_active = ?";
    $params[] = (int)$filter_status;
}

$where_clause = $where_conditions ? "WHERE " . implode(" AND ", $where_conditions) : "";

// Get fees with pagination
$page = (int)($_GET['page'] ?? 1);
$per_page = 10;
$offset = ($page - 1) * $per_page;

try {
    // Get total count
    $count_query = "SELECT COUNT(*) FROM fees $where_clause";
    $stmt = $conn->prepare($count_query);
    $stmt->execute($params);
    $total_fees = $stmt->fetchColumn();
    $total_pages = ceil($total_fees / $per_page);

    // Get fees for current page
    $query = "SELECT f.*, au.full_name as created_by_name
              FROM fees f
              LEFT JOIN admin_users au ON f.created_by = au.id
              $where_clause
              ORDER BY f.academic_year DESC, f.class_level, f.fee_type
              LIMIT $per_page OFFSET $offset";
    $stmt = $conn->prepare($query);
    $stmt->execute($params);
    $fees = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Get distinct values for filters
    $classes_stmt = $conn->query("SELECT DISTINCT class_level FROM fees ORDER BY class_level");
    $classes = $classes_stmt->fetchAll(PDO::FETCH_COLUMN);

    $years_stmt = $conn->query("SELECT DISTINCT academic_year FROM fees ORDER BY academic_year DESC");
    $years = $years_stmt->fetchAll(PDO::FETCH_COLUMN);

    // Get fee statistics
    $stats_stmt = $conn->query("
        SELECT
            COUNT(*) as total_structures,
            COUNT(CASE WHEN is_active = 1 THEN 1 END) as active_structures,
            SUM(CASE WHEN is_active = 1 THEN amount ELSE 0 END) as total_active_amount
        FROM fees
    ");
    $stats = $stats_stmt->fetch(PDO::FETCH_ASSOC);

} catch (Exception $e) {
    $error = "Error fetching fees: " . $e->getMessage();
    $fees = [];
    $total_pages = 0;
    $stats = ['total_structures' => 0, 'active_structures' => 0, 'total_active_amount' => 0];
}

// Get fee for editing if specified
$edit_fee = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    try {
        $stmt = $conn->prepare("SELECT * FROM fees WHERE id = ?");
        $stmt->execute([(int)$_GET['edit']]);
        $edit_fee = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        $error = "Error fetching fee for editing: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fees Management - Mero Padhai School</title>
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
        .stats-card {
            border-radius: 15px;
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
        }
        .stats-card:hover {
            transform: translateY(-2px);
        }
        .fees-card {
            border-radius: 15px;
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .fee-type-badge {
            font-size: 0.75rem;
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
                    <a class="nav-link active" href="fees-management.php">
                        <i class="fas fa-money-bill-wave me-2"></i>Fees Management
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
                    <h2><i class="fas fa-money-bill-wave me-2"></i>Fees Management</h2>
                    <p class="mb-0">Manage fee structures, payments, and financial reports</p>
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

                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card stats-card bg-primary text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h3 class="mb-0"><?php echo $stats['total_structures']; ?></h3>
                                        <small>Total Fee Structures</small>
                                    </div>
                                    <i class="fas fa-list fa-2x opacity-75"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card stats-card bg-success text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h3 class="mb-0"><?php echo $stats['active_structures']; ?></h3>
                                        <small>Active Structures</small>
                                    </div>
                                    <i class="fas fa-check-circle fa-2x opacity-75"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card stats-card bg-info text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h3 class="mb-0">₹<?php echo number_format($stats['total_active_amount'], 2); ?></h3>
                                        <small>Total Active Fees</small>
                                    </div>
                                    <i class="fas fa-rupee-sign fa-2x opacity-75"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Fee Form -->
                    <div class="col-lg-4">
                        <div class="card fees-card">
                            <div class="card-header bg-<?php echo $edit_fee ? 'warning' : 'success'; ?> text-white">
                                <h5 class="mb-0">
                                    <i class="fas fa-<?php echo $edit_fee ? 'edit' : 'plus'; ?> me-2"></i>
                                    <?php echo $edit_fee ? 'Edit Fee Structure' : 'Add Fee Structure'; ?>
                                </h5>
                            </div>
                            <div class="card-body">
                                <form method="POST">
                                    <input type="hidden" name="action" value="<?php echo $edit_fee ? 'update_fee' : 'create_fee'; ?>">
                                    <?php if ($edit_fee): ?>
                                        <input type="hidden" name="fee_id" value="<?php echo $edit_fee['id']; ?>">
                                    <?php endif; ?>

                                    <div class="mb-3">
                                        <label for="class_level" class="form-label">Class Level</label>
                                        <input type="text" class="form-control" id="class_level" name="class_level"
                                               value="<?php echo htmlspecialchars($edit_fee['class_level'] ?? ''); ?>"
                                               placeholder="e.g., Grade 1, Grade 10, +2 Science" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="fee_type" class="form-label">Fee Type</label>
                                        <select class="form-select" id="fee_type" name="fee_type" required>
                                            <option value="">Select Fee Type</option>
                                            <option value="admission" <?php echo ($edit_fee['fee_type'] ?? '') === 'admission' ? 'selected' : ''; ?>>Admission</option>
                                            <option value="monthly" <?php echo ($edit_fee['fee_type'] ?? '') === 'monthly' ? 'selected' : ''; ?>>Monthly</option>
                                            <option value="annual" <?php echo ($edit_fee['fee_type'] ?? '') === 'annual' ? 'selected' : ''; ?>>Annual</option>
                                            <option value="exam" <?php echo ($edit_fee['fee_type'] ?? '') === 'exam' ? 'selected' : ''; ?>>Exam</option>
                                            <option value="library" <?php echo ($edit_fee['fee_type'] ?? '') === 'library' ? 'selected' : ''; ?>>Library</option>
                                            <option value="transport" <?php echo ($edit_fee['fee_type'] ?? '') === 'transport' ? 'selected' : ''; ?>>Transport</option>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label for="amount" class="form-label">Amount (₹)</label>
                                        <input type="number" class="form-control" id="amount" name="amount" step="0.01" min="0"
                                               value="<?php echo htmlspecialchars($edit_fee['amount'] ?? ''); ?>" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="academic_year" class="form-label">Academic Year</label>
                                        <input type="text" class="form-control" id="academic_year" name="academic_year"
                                               value="<?php echo htmlspecialchars($edit_fee['academic_year'] ?? date('Y') . '-' . (date('Y') + 1)); ?>"
                                               placeholder="e.g., 2024-2025" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea class="form-control" id="description" name="description" rows="3"
                                                  placeholder="Optional description or notes"><?php echo htmlspecialchars($edit_fee['description'] ?? ''); ?></textarea>
                                    </div>

                                    <?php if ($edit_fee): ?>
                                    <div class="mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active"
                                                   <?php echo ($edit_fee['is_active'] ?? 1) ? 'checked' : ''; ?>>
                                            <label class="form-check-label" for="is_active">
                                                Active
                                            </label>
                                        </div>
                                    </div>
                                    <?php endif; ?>

                                    <div class="d-grid gap-2">
                                        <button type="submit" class="btn btn-<?php echo $edit_fee ? 'warning' : 'success'; ?>">
                                            <i class="fas fa-<?php echo $edit_fee ? 'save' : 'plus'; ?> me-2"></i>
                                            <?php echo $edit_fee ? 'Update Fee' : 'Add Fee'; ?>
                                        </button>
                                        <?php if ($edit_fee): ?>
                                            <a href="fees-management.php" class="btn btn-secondary">Cancel</a>
                                        <?php endif; ?>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Fees List -->
                    <div class="col-lg-8">
                        <div class="card fees-card">
                            <div class="card-header">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <h5 class="mb-0"><i class="fas fa-list me-2"></i>Fee Structures</h5>
                                    </div>
                                    <div class="col-auto">
                                        <button class="btn btn-outline-primary btn-sm" data-bs-toggle="collapse"
                                                data-bs-target="#filtersCollapse">
                                            <i class="fas fa-filter me-1"></i>Filters
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Filters -->
                            <div class="collapse" id="filtersCollapse">
                                <div class="card-body border-bottom">
                                    <form method="GET">
                                        <div class="row g-3">
                                            <div class="col-md-3">
                                                <input type="text" class="form-control form-control-sm" name="filter_class"
                                                       placeholder="Class Level" value="<?php echo htmlspecialchars($filter_class); ?>">
                                            </div>
                                            <div class="col-md-3">
                                                <select class="form-select form-select-sm" name="filter_type">
                                                    <option value="">All Types</option>
                                                    <option value="admission" <?php echo $filter_type === 'admission' ? 'selected' : ''; ?>>Admission</option>
                                                    <option value="monthly" <?php echo $filter_type === 'monthly' ? 'selected' : ''; ?>>Monthly</option>
                                                    <option value="annual" <?php echo $filter_type === 'annual' ? 'selected' : ''; ?>>Annual</option>
                                                    <option value="exam" <?php echo $filter_type === 'exam' ? 'selected' : ''; ?>>Exam</option>
                                                    <option value="library" <?php echo $filter_type === 'library' ? 'selected' : ''; ?>>Library</option>
                                                    <option value="transport" <?php echo $filter_type === 'transport' ? 'selected' : ''; ?>>Transport</option>
                                                </select>
                                            </div>
                                            <div class="col-md-3">
                                                <select class="form-select form-select-sm" name="filter_year">
                                                    <option value="">All Years</option>
                                                    <?php foreach ($years as $year): ?>
                                                        <option value="<?php echo htmlspecialchars($year); ?>"
                                                                <?php echo $filter_year === $year ? 'selected' : ''; ?>>
                                                            <?php echo htmlspecialchars($year); ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="input-group">
                                                    <select class="form-select form-select-sm" name="filter_status">
                                                        <option value="">All Status</option>
                                                        <option value="1" <?php echo $filter_status === '1' ? 'selected' : ''; ?>>Active</option>
                                                        <option value="0" <?php echo $filter_status === '0' ? 'selected' : ''; ?>>Inactive</option>
                                                    </select>
                                                    <button class="btn btn-outline-secondary btn-sm" type="submit">
                                                        <i class="fas fa-search"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <div class="card-body">
                                <!-- Bulk Actions -->
                                <?php if (!empty($fees)): ?>
                                <form method="POST" id="bulkForm">
                                    <input type="hidden" name="action" value="bulk_update">
                                    <div class="row mb-3">
                                        <div class="col">
                                            <div class="input-group">
                                                <select class="form-select" name="bulk_action" id="bulkAction">
                                                    <option value="">Bulk Actions</option>
                                                    <option value="activate">Activate Selected</option>
                                                    <option value="deactivate">Deactivate Selected</option>
                                                    <option value="delete">Delete Selected</option>
                                                </select>
                                                <button type="submit" class="btn btn-outline-primary" onclick="return confirmBulkAction()">
                                                    Apply
                                                </button>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="toggleSelectAll()">
                                                <i class="fas fa-check-double me-1"></i>Select All
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Fees Table -->
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead class="table-light">
                                                <tr>
                                                    <th width="40">
                                                        <input type="checkbox" id="selectAll" onchange="toggleSelectAll()">
                                                    </th>
                                                    <th>Class</th>
                                                    <th>Fee Type</th>
                                                    <th>Amount</th>
                                                    <th>Academic Year</th>
                                                    <th>Status</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($fees as $fee): ?>
                                                <tr>
                                                    <td>
                                                        <input type="checkbox" name="selected_fees[]" value="<?php echo $fee['id']; ?>" class="fee-checkbox">
                                                    </td>
                                                    <td>
                                                        <strong><?php echo htmlspecialchars($fee['class_level']); ?></strong>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-<?php
                                                            echo match($fee['fee_type']) {
                                                                'admission' => 'primary',
                                                                'monthly' => 'success',
                                                                'annual' => 'warning',
                                                                'exam' => 'info',
                                                                'library' => 'secondary',
                                                                'transport' => 'dark',
                                                                default => 'light'
                                                            };
                                                        ?> fee-type-badge">
                                                            <?php echo ucfirst($fee['fee_type']); ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <strong>₹<?php echo number_format($fee['amount'], 2); ?></strong>
                                                    </td>
                                                    <td><?php echo htmlspecialchars($fee['academic_year']); ?></td>
                                                    <td>
                                                        <?php if ($fee['is_active']): ?>
                                                            <span class="badge bg-success">Active</span>
                                                        <?php else: ?>
                                                            <span class="badge bg-danger">Inactive</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <div class="btn-group btn-group-sm">
                                                            <a href="?edit=<?php echo $fee['id']; ?>" class="btn btn-outline-warning">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                            <button type="button" class="btn btn-outline-danger"
                                                                    onclick="deleteFee(<?php echo $fee['id']; ?>, '<?php echo htmlspecialchars($fee['class_level'] . ' - ' . ucfirst($fee['fee_type'])); ?>')">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </form>

                                <!-- Pagination -->
                                <?php if ($total_pages > 1): ?>
                                <nav>
                                    <ul class="pagination justify-content-center">
                                        <?php if ($page > 1): ?>
                                            <li class="page-item">
                                                <a class="page-link" href="?page=<?php echo $page - 1; ?>&<?php echo http_build_query($_GET); ?>">Previous</a>
                                            </li>
                                        <?php endif; ?>

                                        <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                                            <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                                                <a class="page-link" href="?page=<?php echo $i; ?>&<?php echo http_build_query($_GET); ?>"><?php echo $i; ?></a>
                                            </li>
                                        <?php endfor; ?>

                                        <?php if ($page < $total_pages): ?>
                                            <li class="page-item">
                                                <a class="page-link" href="?page=<?php echo $page + 1; ?>&<?php echo http_build_query($_GET); ?>">Next</a>
                                            </li>
                                        <?php endif; ?>
                                    </ul>
                                </nav>
                                <?php endif; ?>

                                <?php else: ?>
                                    <div class="text-center py-5">
                                        <i class="fas fa-money-bill-wave fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">No fee structures found</h5>
                                        <p class="text-muted">Create your first fee structure using the form on the left.</p>
                                    </div>
                                <?php endif; ?>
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
                    <p>Are you sure you want to delete the fee structure "<span id="feeName"></span>"?</p>
                    <p class="text-danger"><strong>This action cannot be undone!</strong></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="action" value="delete_fee">
                        <input type="hidden" name="fee_id" id="deleteFeeId">
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function deleteFee(id, name) {
            document.getElementById('deleteFeeId').value = id;
            document.getElementById('feeName').textContent = name;
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        }

        function toggleSelectAll() {
            const selectAll = document.getElementById('selectAll');
            const checkboxes = document.querySelectorAll('.fee-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = selectAll.checked;
            });
        }

        function confirmBulkAction() {
            const action = document.getElementById('bulkAction').value;
            const selectedBoxes = document.querySelectorAll('.fee-checkbox:checked');

            if (!action) {
                alert('Please select a bulk action.');
                return false;
            }

            if (selectedBoxes.length === 0) {
                alert('Please select at least one fee structure.');
                return false;
            }

            const actionText = action === 'delete' ? 'delete' : action;
            return confirm(`Are you sure you want to ${actionText} ${selectedBoxes.length} selected fee structure(s)?`);
        }
    </script>
</body>
</html>
