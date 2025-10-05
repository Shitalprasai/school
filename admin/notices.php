<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Notices - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="stylesheet" href="admin-styles.css">
</head>
<body>
    <!-- Mobile Sidebar Toggle -->
    <button class="sidebar-toggle" id="sidebarToggle">
        <i class="fas fa-bars"></i>
    </button>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 admin-sidebar" id="sidebar">
                <div class="sidebar-header">
                    <h5>
                        <i class="fas fa-graduation-cap"></i>
                        Mero Padhai School
                    </h5>
                    <small>Admin Panel</small>
                </div>

                <nav class="nav flex-column">
                    <a class="nav-link" href="dashboard.php">
                        <i class="fas fa-tachometer-alt"></i>
                        Dashboard
                    </a>
                    <a class="nav-link active" href="notices.php">
                        <i class="fas fa-bullhorn"></i>
                        Notices
                    </a>
                    <a class="nav-link" href="events.php">
                        <i class="fas fa-calendar-alt"></i>
                        Events
                    </a>
                    <a class="nav-link" href="teachers.php">
                        <i class="fas fa-chalkboard-teacher"></i>
                        Teachers
                    </a>
                    <a class="nav-link" href="gallery.php">
                        <i class="fas fa-images"></i>
                        Gallery
                    </a>
                    <a class="nav-link" href="results.php">
                        <i class="fas fa-graduation-cap"></i>
                        Results
                    </a>
                    <a class="nav-link" href="fees.php">
                        <i class="fas fa-money-bill-wave"></i>
                        Fees Management
                    </a>
                    <a class="nav-link" href="users.php">
                        <i class="fas fa-users"></i>
                        User Management
                    </a>

                    <hr class="nav-divider">

                    <a class="nav-link" href="../index.php" target="_blank">
                        <i class="fas fa-external-link-alt"></i>
                        View Site
                    </a>
                    <a class="nav-link" href="logout.php">
                        <i class="fas fa-sign-out-alt"></i>
                        Logout
                    </a>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 admin-content">
                <!-- Page Title -->
                <div class="page-title">
                    <h1>
                        <i class="fas fa-bullhorn me-2"></i>
                        Manage Notices
                    </h1>
                    <button class="btn-admin-primary" data-bs-toggle="modal" data-bs-target="#noticeModal">
                        <i class="fas fa-plus"></i>
                        Add New Notice
                    </button>
                </div>

                <!-- Success Alert (hidden by default) -->
                <div class="admin-alert alert-success" id="successAlert" style="display: none;">
                    <i class="fas fa-check-circle"></i>
                    <span id="successMessage">Notice added successfully!</span>
                    <button type="button" class="btn-close" onclick="hideAlert('successAlert')"></button>
                </div>

                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-md-3 mb-3">
                        <div class="stats-card stats-primary">
                            <div class="card-body text-center">
                                <div class="stats-icon">
                                    <i class="fas fa-bullhorn"></i>
                                </div>
                                <h3 class="stats-number">15</h3>
                                <p class="stats-label">Total Notices</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 mb-3">
                        <div class="stats-card stats-success">
                            <div class="card-body text-center">
                                <div class="stats-icon">
                                    <i class="fas fa-star"></i>
                                </div>
                                <h3 class="stats-number">3</h3>
                                <p class="stats-label">Featured</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 mb-3">
                        <div class="stats-card stats-warning">
                            <div class="card-body text-center">
                                <div class="stats-icon">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <h3 class="stats-number">8</h3>
                                <p class="stats-label">Recent (30 days)</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 mb-3">
                        <div class="stats-card stats-info">
                            <div class="card-body text-center">
                                <div class="stats-icon">
                                    <i class="fas fa-exclamation"></i>
                                </div>
                                <h3 class="stats-number">2</h3>
                                <p class="stats-label">Urgent</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Notices Table -->
                <div class="admin-table-container">
                    <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
                        <h5 class="mb-0">
                            <i class="fas fa-list me-2"></i>All Notices
                        </h5>
                        <div class="d-flex gap-2">
                            <input type="text" class="form-control" placeholder="Search notices..." style="width: 200px;">
                            <select class="form-select" style="width: 150px;">
                                <option value="">All Categories</option>
                                <option value="general">General</option>
                                <option value="academic">Academic</option>
                                <option value="exam">Exam</option>
                                <option value="holiday">Holiday</option>
                                <option value="urgent">Urgent</option>
                            </select>
                        </div>
                    </div>

                    <table class="table admin-table">
                        <thead>
                            <tr>
                                <th>Notice</th>
                                <th>Category</th>
                                <th>Publish Date</th>
                                <th>Expiry</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div>
                                        <strong>Annual Examination Schedule 2024</strong>
                                        <span class="admin-badge badge-warning ms-2">Featured</span>
                                        <br>
                                        <small class="text-muted">The annual examination will be conducted from March 15, 2024. Students are requested to...</small>
                                    </div>
                                </td>
                                <td>
                                    <span class="admin-badge badge-info">Exam</span>
                                </td>
                                <td>Mar 1, 2024</td>
                                <td>
                                    <span class="text-muted">No expiry</span>
                                </td>
                                <td>
                                    <span class="admin-badge badge-success">Active</span>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <button class="btn btn-sm btn-outline-primary" onclick="editNotice(1)">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger" onclick="deleteNotice(1)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <div>
                                        <strong>School Holiday Announcement</strong>
                                        <br>
                                        <small class="text-muted">School will remain closed on March 8, 2024 due to Holi festival. Classes will resume...</small>
                                    </div>
                                </td>
                                <td>
                                    <span class="admin-badge badge-warning">Holiday</span>
                                </td>
                                <td>Mar 5, 2024</td>
                                <td>Mar 10, 2024</td>
                                <td>
                                    <span class="admin-badge badge-success">Active</span>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <button class="btn btn-sm btn-outline-primary" onclick="editNotice(2)">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger" onclick="deleteNotice(2)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <div>
                                        <strong>Parent-Teacher Meeting</strong>
                                        <span class="admin-badge badge-danger ms-2">Urgent</span>
                                        <br>
                                        <small class="text-muted">All parents are cordially invited to attend the parent-teacher meeting scheduled...</small>
                                    </div>
                                </td>
                                <td>
                                    <span class="admin-badge badge-primary">General</span>
                                </td>
                                <td>Mar 3, 2024</td>
                                <td>Mar 12, 2024</td>
                                <td>
                                    <span class="admin-badge badge-success">Active</span>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <button class="btn btn-sm btn-outline-primary" onclick="editNotice(3)">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger" onclick="deleteNotice(3)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <div>
                                        <strong>New Academic Session 2024-25</strong>
                                        <br>
                                        <small class="text-muted">The new academic session will commence from April 15, 2024. Admission process...</small>
                                    </div>
                                </td>
                                <td>
                                    <span class="admin-badge badge-success">Academic</span>
                                </td>
                                <td>Feb 28, 2024</td>
                                <td>Apr 30, 2024</td>
                                <td>
                                    <span class="admin-badge badge-success">Active</span>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <button class="btn btn-sm btn-outline-primary" onclick="editNotice(4)">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger" onclick="deleteNotice(4)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-between align-items-center p-3 border-top">
                        <div>
                            <small class="text-muted">Showing 1 to 4 of 15 entries</small>
                        </div>
                        <nav>
                            <ul class="pagination pagination-sm mb-0">
                                <li class="page-item disabled">
                                    <span class="page-link">Previous</span>
                                </li>
                                <li class="page-item active">
                                    <span class="page-link">1</span>
                                </li>
                                <li class="page-item">
                                    <a class="page-link" href="#">2</a>
                                </li>
                                <li class="page-item">
                                    <a class="page-link" href="#">3</a>
                                </li>
                                <li class="page-item">
                                    <a class="page-link" href="#">Next</a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Notice Modal -->
    <div class="modal fade admin-modal" id="noticeModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-bullhorn"></i>
                        Add New Notice
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form class="admin-form">
                        <div class="mb-3">
                            <label for="noticeTitle" class="form-label">Notice Title *</label>
                            <input type="text" class="form-control" id="noticeTitle" required>
                        </div>

                        <div class="mb-3">
                            <label for="noticeContent" class="form-label">Content *</label>
                            <textarea class="form-control" id="noticeContent" rows="6" required></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="noticeCategory" class="form-label">Category</label>
                                <select class="form-select" id="noticeCategory">
                                    <option value="general">General</option>
                                    <option value="academic">Academic</option>
                                    <option value="exam">Exam</option>
                                    <option value="holiday">Holiday</option>
                                    <option value="urgent">Urgent</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="publishDate" class="form-label">Publish Date *</label>
                                <input type="date" class="form-control" id="publishDate" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="expiryDate" class="form-label">Expiry Date (Optional)</label>
                            <input type="date" class="form-control" id="expiryDate">
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="isFeatured">
                            <label class="form-check-label" for="isFeatured">
                                Featured Notice
                            </label>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-admin-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-admin-primary" onclick="saveNotice()">
                        <i class="fas fa-save"></i>
                        Add Notice
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade admin-modal" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-trash"></i>
                        Confirm Delete
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete this notice? This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-admin-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" onclick="confirmDelete()">
                        <i class="fas fa-trash"></i>
                        Delete
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Mobile sidebar toggle
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');

        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('show');
        });

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            if (window.innerWidth <= 768) {
                if (!sidebar.contains(event.target) && !sidebarToggle.contains(event.target)) {
                    sidebar.classList.remove('show');
                }
            }
        });

        // Set default publish date to today
        document.getElementById('publishDate').value = new Date().toISOString().split('T')[0];

        function editNotice(id) {
            // Implementation for editing notice
            console.log('Edit notice:', id);
            // You would typically load the notice data and populate the modal
        }

        function deleteNotice(id) {
            // Show delete confirmation modal
            const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
            modal.show();
            // Store the ID for deletion
            window.deleteNoticeId = id;
        }

        function confirmDelete() {
            // Implementation for deleting notice
            console.log('Delete notice:', window.deleteNoticeId);
            // Hide modal and show success message
            bootstrap.Modal.getInstance(document.getElementById('deleteModal')).hide();
            showAlert('successAlert', 'Notice deleted successfully!');
        }

        function saveNotice() {
            // Implementation for saving notice
            const title = document.getElementById('noticeTitle').value;
            if (title.trim() === '') {
                alert('Please enter a notice title');
                return;
            }

            // Hide modal and show success message
            bootstrap.Modal.getInstance(document.getElementById('noticeModal')).hide();
            showAlert('successAlert', 'Notice added successfully!');

            // Reset form
            document.querySelector('#noticeModal form').reset();
            document.getElementById('publishDate').value = new Date().toISOString().split('T')[0];
        }

        function showAlert(alertId, message) {
            const alert = document.getElementById(alertId);
            const messageElement = document.getElementById(alertId === 'successAlert' ? 'successMessage' : 'errorMessage');
            if (messageElement) {
                messageElement.textContent = message;
            }
            alert.style.display = 'flex';
        }

        function hideAlert(alertId) {
            document.getElementById(alertId).style.display = 'none';
        }
    </script>
</body>
</html>
