<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Events - Admin Panel</title>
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
                    <a class="nav-link" href="dashboard.html">
                        <i class="fas fa-tachometer-alt"></i>
                        Dashboard
                    </a>
                    <a class="nav-link" href="notices.html">
                        <i class="fas fa-bullhorn"></i>
                        Notices
                    </a>
                    <a class="nav-link active" href="events.html">
                        <i class="fas fa-calendar-alt"></i>
                        Events
                    </a>
                    <a class="nav-link" href="teachers.html">
                        <i class="fas fa-chalkboard-teacher"></i>
                        Teachers
                    </a>
                    <a class="nav-link" href="gallery.html">
                        <i class="fas fa-images"></i>
                        Gallery
                    </a>
                    <a class="nav-link" href="results.html">
                        <i class="fas fa-graduation-cap"></i>
                        Results
                    </a>
                    <a class="nav-link" href="fees.html">
                        <i class="fas fa-money-bill-wave"></i>
                        Fees Management
                    </a>
                    <a class="nav-link" href="users.html">
                        <i class="fas fa-users"></i>
                        User Management
                    </a>

                    <hr class="nav-divider">

                    <a class="nav-link" href="../index.html" target="_blank">
                        <i class="fas fa-external-link-alt"></i>
                        View Site
                    </a>
                    <a class="nav-link" href="logout.html">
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
                        <i class="fas fa-calendar-alt me-2"></i>
                        Manage Events
                    </h1>
                    <button class="btn-admin-primary" data-bs-toggle="modal" data-bs-target="#eventModal">
                        <i class="fas fa-plus"></i>
                        Add New Event
                    </button>
                </div>

                <!-- Success Alert (hidden by default) -->
                <div class="admin-alert alert-success" id="successAlert" style="display: none;">
                    <i class="fas fa-check-circle"></i>
                    <span id="successMessage">Event added successfully!</span>
                    <button type="button" class="btn-close" onclick="hideAlert('successAlert')"></button>
                </div>

                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-md-3 mb-3">
                        <div class="stats-card stats-primary">
                            <div class="card-body text-center">
                                <div class="stats-icon">
                                    <i class="fas fa-calendar-alt"></i>
                                </div>
                                <h3 class="stats-number">12</h3>
                                <p class="stats-label">Total Events</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 mb-3">
                        <div class="stats-card stats-success">
                            <div class="card-body text-center">
                                <div class="stats-icon">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <h3 class="stats-number">5</h3>
                                <p class="stats-label">Upcoming</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 mb-3">
                        <div class="stats-card stats-info">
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
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <h3 class="stats-number">7</h3>
                                <p class="stats-label">Completed</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Event Categories Filter -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="admin-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0">
                                        <i class="fas fa-filter me-2"></i>Filter Events
                                    </h6>
                                    <div class="d-flex gap-2">
                                        <button class="admin-badge badge-primary" onclick="filterEvents('all')">All</button>
                                        <button class="admin-badge badge-success" onclick="filterEvents('academic')">Academic</button>
                                        <button class="admin-badge badge-info" onclick="filterEvents('sports')">Sports</button>
                                        <button class="admin-badge badge-warning" onclick="filterEvents('cultural')">Cultural</button>
                                        <button class="admin-badge badge-secondary" onclick="filterEvents('meeting')">Meetings</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Events Grid -->
                <div class="row" id="eventsGrid">
                    <!-- Event Card 1 -->
                    <div class="col-lg-6 col-xl-4 mb-4" data-category="academic">
                        <div class="admin-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <h6 class="card-title mb-1">Annual Examination</h6>
                                        <span class="admin-badge badge-warning">Featured</span>
                                    </div>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="dropdown">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="#" onclick="editEvent(1)">
                                                <i class="fas fa-edit me-2"></i>Edit
                                            </a></li>
                                            <li><a class="dropdown-item" href="#" onclick="deleteEvent(1)">
                                                <i class="fas fa-trash me-2"></i>Delete
                                            </a></li>
                                        </ul>
                                    </div>
                                </div>

                                <p class="text-muted small mb-3">
                                    The annual examination will be conducted from March 15, 2024. All students must be present...
                                </p>

                                <div class="row text-center mb-3">
                                    <div class="col-6">
                                        <small class="text-muted d-block">Date</small>
                                        <strong>Mar 15, 2024</strong>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted d-block">Time</small>
                                        <strong>9:00 AM</strong>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="admin-badge badge-success">Academic</span>
                                    <small class="text-muted">
                                        <i class="fas fa-map-marker-alt me-1"></i>School Auditorium
                                    </small>
                                </div>

                                <div class="mt-3">
                                    <span class="admin-badge badge-success">Upcoming</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Event Card 2 -->
                    <div class="col-lg-6 col-xl-4 mb-4" data-category="sports">
                        <div class="admin-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <h6 class="card-title mb-1">Inter-House Sports Competition</h6>
                                    </div>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="dropdown">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="#" onclick="editEvent(2)">
                                                <i class="fas fa-edit me-2"></i>Edit
                                            </a></li>
                                            <li><a class="dropdown-item" href="#" onclick="deleteEvent(2)">
                                                <i class="fas fa-trash me-2"></i>Delete
                                            </a></li>
                                        </ul>
                                    </div>
                                </div>

                                <p class="text-muted small mb-3">
                                    Annual sports competition between different houses. All students are encouraged to participate...
                                </p>

                                <div class="row text-center mb-3">
                                    <div class="col-6">
                                        <small class="text-muted d-block">Date</small>
                                        <strong>Mar 20, 2024</strong>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted d-block">Time</small>
                                        <strong>8:00 AM</strong>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="admin-badge badge-info">Sports</span>
                                    <small class="text-muted">
                                        <i class="fas fa-map-marker-alt me-1"></i>Sports Ground
                                    </small>
                                </div>

                                <div class="mt-3">
                                    <span class="admin-badge badge-success">Upcoming</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Event Card 3 -->
                    <div class="col-lg-6 col-xl-4 mb-4" data-category="cultural">
                        <div class="admin-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <h6 class="card-title mb-1">Cultural Festival 2024</h6>
                                        <span class="admin-badge badge-warning">Featured</span>
                                    </div>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="dropdown">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="#" onclick="editEvent(3)">
                                                <i class="fas fa-edit me-2"></i>Edit
                                            </a></li>
                                            <li><a class="dropdown-item" href="#" onclick="deleteEvent(3)">
                                                <i class="fas fa-trash me-2"></i>Delete
                                            </a></li>
                                        </ul>
                                    </div>
                                </div>

                                <p class="text-muted small mb-3">
                                    Celebrate our diverse culture with music, dance, and traditional performances...
                                </p>

                                <div class="row text-center mb-3">
                                    <div class="col-6">
                                        <small class="text-muted d-block">Date</small>
                                        <strong>Apr 5, 2024</strong>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted d-block">Time</small>
                                        <strong>6:00 PM</strong>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="admin-badge badge-warning">Cultural</span>
                                    <small class="text-muted">
                                        <i class="fas fa-map-marker-alt me-1"></i>Main Hall
                                    </small>
                                </div>

                                <div class="mt-3">
                                    <span class="admin-badge badge-success">Upcoming</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Event Card 4 -->
                    <div class="col-lg-6 col-xl-4 mb-4" data-category="meeting">
                        <div class="admin-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <h6 class="card-title mb-1">Parent-Teacher Meeting</h6>
                                    </div>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="dropdown">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="#" onclick="editEvent(4)">
                                                <i class="fas fa-edit me-2"></i>Edit
                                            </a></li>
                                            <li><a class="dropdown-item" href="#" onclick="deleteEvent(4)">
                                                <i class="fas fa-trash me-2"></i>Delete
                                            </a></li>
                                        </ul>
                                    </div>
                                </div>

                                <p class="text-muted small mb-3">
                                    All parents are cordially invited to discuss their child's academic progress...
                                </p>

                                <div class="row text-center mb-3">
                                    <div class="col-6">
                                        <small class="text-muted d-block">Date</small>
                                        <strong>Mar 10, 2024</strong>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted d-block">Time</small>
                                        <strong>2:00 PM</strong>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="admin-badge badge-secondary">Meeting</span>
                                    <small class="text-muted">
                                        <i class="fas fa-map-marker-alt me-1"></i>Classrooms
                                    </small>
                                </div>

                                <div class="mt-3">
                                    <span class="admin-badge badge-warning">Completed</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Event Card 5 -->
                    <div class="col-lg-6 col-xl-4 mb-4" data-category="academic">
                        <div class="admin-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <h6 class="card-title mb-1">Science Fair 2024</h6>
                                        <span class="admin-badge badge-warning">Featured</span>
                                    </div>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="dropdown">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="#" onclick="editEvent(5)">
                                                <i class="fas fa-edit me-2"></i>Edit
                                            </a></li>
                                            <li><a class="dropdown-item" href="#" onclick="deleteEvent(5)">
                                                <i class="fas fa-trash me-2"></i>Delete
                                            </a></li>
                                        </ul>
                                    </div>
                                </div>

                                <p class="text-muted small mb-3">
                                    Students will showcase their innovative science projects and experiments...
                                </p>

                                <div class="row text-center mb-3">
                                    <div class="col-6">
                                        <small class="text-muted d-block">Date</small>
                                        <strong>Apr 12, 2024</strong>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted d-block">Time</small>
                                        <strong>10:00 AM</strong>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="admin-badge badge-success">Academic</span>
                                    <small class="text-muted">
                                        <i class="fas fa-map-marker-alt me-1"></i>Science Lab
                                    </small>
                                </div>

                                <div class="mt-3">
                                    <span class="admin-badge badge-success">Upcoming</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Event Card 6 -->
                    <div class="col-lg-6 col-xl-4 mb-4" data-category="academic">
                        <div class="admin-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <h6 class="card-title mb-1">Graduation Ceremony</h6>
                                    </div>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="dropdown">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="#" onclick="editEvent(6)">
                                                <i class="fas fa-edit me-2"></i>Edit
                                            </a></li>
                                            <li><a class="dropdown-item" href="#" onclick="deleteEvent(6)">
                                                <i class="fas fa-trash me-2"></i>Delete
                                            </a></li>
                                        </ul>
                                    </div>
                                </div>

                                <p class="text-muted small mb-3">
                                    Celebrating the academic achievements of our graduating class of 2024...
                                </p>

                                <div class="row text-center mb-3">
                                    <div class="col-6">
                                        <small class="text-muted d-block">Date</small>
                                        <strong>May 15, 2024</strong>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted d-block">Time</small>
                                        <strong>4:00 PM</strong>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="admin-badge badge-success">Academic</span>
                                    <small class="text-muted">
                                        <i class="fas fa-map-marker-alt me-1"></i>School Auditorium
                                    </small>
                                </div>

                                <div class="mt-3">
                                    <span class="admin-badge badge-success">Upcoming</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Empty State (hidden by default) -->
                <div class="empty-state" id="emptyState" style="display: none;">
                    <div class="icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <h5>No events found</h5>
                    <p>Try adjusting your filters or add a new event to get started.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Event Modal -->
    <div class="modal fade admin-modal" id="eventModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-calendar-alt"></i>
                        Add New Event
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form class="admin-form">
                        <div class="mb-3">
                            <label for="eventTitle" class="form-label">Event Title *</label>
                            <input type="text" class="form-control" id="eventTitle" required>
                        </div>

                        <div class="mb-3">
                            <label for="eventDescription" class="form-label">Description *</label>
                            <textarea class="form-control" id="eventDescription" rows="4" required></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="eventDate" class="form-label">Event Date *</label>
                                <input type="date" class="form-control" id="eventDate" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="eventTime" class="form-label">Event Time</label>
                                <input type="time" class="form-control" id="eventTime">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="eventLocation" class="form-label">Location</label>
                                <input type="text" class="form-control" id="eventLocation" placeholder="e.g., School Auditorium">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="eventCategory" class="form-label">Category</label>
                                <select class="form-select" id="eventCategory">
                                    <option value="academic">Academic</option>
                                    <option value="sports">Sports</option>
                                    <option value="cultural">Cultural</option>
                                    <option value="meeting">Meeting</option>
                                    <option value="workshop">Workshop</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="isFeaturedEvent">
                            <label class="form-check-label" for="isFeaturedEvent">
                                Featured Event
                            </label>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-admin-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-admin-primary" onclick="saveEvent()">
                        <i class="fas fa-save"></i>
                        Add Event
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
                    <p>Are you sure you want to delete this event? This action cannot be undone.</p>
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

        // Set default event date to today
        document.getElementById('eventDate').value = new Date().toISOString().split('T')[0];

        function filterEvents(category) {
            const eventCards = document.querySelectorAll('[data-category]');
            const emptyState = document.getElementById('emptyState');
            let visibleCount = 0;

            eventCards.forEach(card => {
                if (category === 'all' || card.getAttribute('data-category') === category) {
                    card.style.display = 'block';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            // Show empty state if no events visible
            emptyState.style.display = visibleCount === 0 ? 'block' : 'none';

            // Update filter button states
            document.querySelectorAll('.admin-badge').forEach(btn => {
                btn.classList.remove('badge-primary');
                btn.classList.add('badge-secondary');
            });
            event.target.classList.remove('badge-secondary');
            event.target.classList.add('badge-primary');
        }

        function editEvent(id) {
            console.log('Edit event:', id);
            // Implementation for editing event
        }

        function deleteEvent(id) {
            // Show delete confirmation modal
            const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
            modal.show();
            // Store the ID for deletion
            window.deleteEventId = id;
        }

        function confirmDelete() {
            console.log('Delete event:', window.deleteEventId);
            // Hide modal and show success message
            bootstrap.Modal.getInstance(document.getElementById('deleteModal')).hide();
            showAlert('successAlert', 'Event deleted successfully!');
        }

        function saveEvent() {
            const title = document.getElementById('eventTitle').value;
            if (title.trim() === '') {
                alert('Please enter an event title');
                return;
            }

            // Hide modal and show success message
            bootstrap.Modal.getInstance(document.getElementById('eventModal')).hide();
            showAlert('successAlert', 'Event added successfully!');

            // Reset form
            document.querySelector('#eventModal form').reset();
            document.getElementById('eventDate').value = new Date().toISOString().split('T')[0];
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
