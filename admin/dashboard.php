<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Mero Padhai School</title>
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
                    <a class="nav-link active" href="dashboard.php">
                        <i class="fas fa-tachometer-alt"></i>
                        Dashboard
                    </a>
                    <a class="nav-link" href="notices.php">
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
                <!-- Header -->
                <div class="content-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2>
                                <i class="fas fa-tachometer-alt"></i>
                                Welcome back, Administrator!
                            </h2>
                            <p>Manage your school website from here</p>
                        </div>
                        <div class="text-end">
                            <small>Role: Super Admin</small><br>
                            <small id="currentDate"></small>
                        </div>
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-md-6 col-lg-3 mb-3">
                        <div class="stats-card stats-primary">
                            <div class="card-body">
                                <div class="stats-icon">
                                    <i class="fas fa-bullhorn"></i>
                                </div>
                                <h3 class="stats-number">15</h3>
                                <p class="stats-label">Active Notices</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3 mb-3">
                        <div class="stats-card stats-success">
                            <div class="card-body">
                                <div class="stats-icon">
                                    <i class="fas fa-calendar-alt"></i>
                                </div>
                                <h3 class="stats-number">8</h3>
                                <p class="stats-label">Upcoming Events</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3 mb-3">
                        <div class="stats-card stats-info">
                            <div class="card-body">
                                <div class="stats-icon">
                                    <i class="fas fa-chalkboard-teacher"></i>
                                </div>
                                <h3 class="stats-number">25</h3>
                                <p class="stats-label">Teaching Staff</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3 mb-3">
                        <div class="stats-card stats-warning">
                            <div class="card-body">
                                <div class="stats-icon">
                                    <i class="fas fa-images"></i>
                                </div>
                                <h3 class="stats-number">120</h3>
                                <p class="stats-label">Gallery Items</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions and Recent Activity -->
                <div class="row">
                    <!-- Quick Actions -->
                    <div class="col-lg-6 mb-4">
                        <div class="admin-card">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-bolt me-2"></i>Quick Actions
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-6">
                                        <a href="notices.php" class="quick-action-card">
                                            <div class="icon">
                                                <i class="fas fa-plus"></i>
                                            </div>
                                            <h6>Add Notice</h6>
                                        </a>
                                    </div>
                                    <div class="col-6">
                                        <a href="events.php" class="quick-action-card">
                                            <div class="icon">
                                                <i class="fas fa-calendar-plus"></i>
                                            </div>
                                            <h6>Add Event</h6>
                                        </a>
                                    </div>
                                    <div class="col-6">
                                        <a href="results.php" class="quick-action-card">
                                            <div class="icon">
                                                <i class="fas fa-graduation-cap"></i>
                                            </div>
                                            <h6>Manage Results</h6>
                                        </a>
                                    </div>
                                    <div class="col-6">
                                        <a href="gallery.php" class="quick-action-card">
                                            <div class="icon">
                                                <i class="fas fa-images"></i>
                                            </div>
                                            <h6>Manage Gallery</h6>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Activity -->
                    <div class="col-lg-6 mb-4">
                        <div class="admin-card">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-clock me-2"></i>Recent Activity
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="activity-item mb-3 pb-3 border-bottom">
                                    <div class="d-flex align-items-center">
                                        <div class="admin-avatar me-3">
                                            <i class="fas fa-bullhorn"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-1">Notice Added</h6>
                                            <small class="text-muted">Exam Schedule Published</small><br>
                                            <small class="text-muted">2 hours ago</small>
                                        </div>
                                    </div>
                                </div>

                                <div class="activity-item mb-3 pb-3 border-bottom">
                                    <div class="d-flex align-items-center">
                                        <div class="admin-avatar me-3">
                                            <i class="fas fa-calendar"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-1">Event Created</h6>
                                            <small class="text-muted">Annual Sports Day</small><br>
                                            <small class="text-muted">5 hours ago</small>
                                        </div>
                                    </div>
                                </div>

                                <div class="activity-item mb-3 pb-3 border-bottom">
                                    <div class="d-flex align-items-center">
                                        <div class="admin-avatar me-3">
                                            <i class="fas fa-user-plus"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-1">Teacher Added</h6>
                                            <small class="text-muted">John Doe - Mathematics</small><br>
                                            <small class="text-muted">1 day ago</small>
                                        </div>
                                    </div>
                                </div>

                                <div class="activity-item">
                                    <div class="d-flex align-items-center">
                                        <div class="admin-avatar me-3">
                                            <i class="fas fa-images"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-1">Gallery Updated</h6>
                                            <small class="text-muted">5 new photos added</small><br>
                                            <small class="text-muted">2 days ago</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- System Information -->
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="admin-card">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-info-circle me-2"></i>System Information
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-6">
                                        <p><strong>Login Status:</strong></p>
                                        <span class="admin-badge badge-success">Active</span>
                                    </div>
                                    <div class="col-6">
                                        <p><strong>Database:</strong></p>
                                        <span class="admin-badge badge-success">Connected</span>
                                    </div>
                                </div>
                                <hr>
                                <p><strong>Last Login:</strong> Today at 9:30 AM</p>
                                <p><strong>User Role:</strong> Super Administrator</p>
                                <p><strong>System Version:</strong> v2.1.0</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="admin-card">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-chart-line me-2"></i>Website Analytics
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-4">
                                        <h4 class="text-gradient">1,234</h4>
                                        <small class="text-muted">Page Views</small>
                                    </div>
                                    <div class="col-4">
                                        <h4 class="text-gradient">567</h4>
                                        <small class="text-muted">Visitors</small>
                                    </div>
                                    <div class="col-4">
                                        <h4 class="text-gradient">89</h4>
                                        <small class="text-muted">Downloads</small>
                                    </div>
                                </div>
                                <hr>
                                <small class="text-muted">Last 30 days performance</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="text-center text-muted mt-4">
                    <p>&copy; <span id="currentYear"></span> Mero Padhai English Secondary School. All rights reserved.</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Set current date and year
        document.getElementById('currentDate').textContent = new Date().toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
        document.getElementById('currentYear').textContent = new Date().getFullYear();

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

        // Handle window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                sidebar.classList.remove('show');
            }
        });
    </script>
</body>
</html>
