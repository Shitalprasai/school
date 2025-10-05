<?php
require_once 'admin/config/database.php';

// Get database connection
$db = getDBConnection();

// Fetch upcoming events
$upcoming_events = [];
$recent_events = [];

try {
    // Get upcoming events (future dates)
    $stmt = $db->prepare("SELECT * FROM events WHERE is_active = 1 AND date(event_date) >= date('now') ORDER BY event_date ASC LIMIT 6");
    $stmt->execute();
    $upcoming_events = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Get recent events (past dates)
    $stmt = $db->prepare("SELECT * FROM events WHERE is_active = 1 AND date(event_date) < date('now') ORDER BY event_date DESC LIMIT 6");
    $stmt->execute();
    $recent_events = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // If database fails, continue with empty arrays
    $upcoming_events = [];
    $recent_events = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Events - Mero Padhai English Secondary School</title>
    <meta name="description" content="Stay updated with latest events at Mero Padhai English Secondary School. Academic events, cultural programs, sports competitions and more.">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Top Header -->
    <header class="header-top bg-primary text-white py-2">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="contact-info d-flex align-items-center">
                        <span class="me-3">
                            <i class="fas fa-phone-alt me-1"></i>
                            <a href="tel:+97714567890" class="text-white text-decoration-none">+977-1-4567890</a>
                        </span>
                        <span>
                            <i class="fas fa-envelope me-1"></i>
                            <a href="mailto:info@meropadhai.edu.np" class="text-white text-decoration-none">info@meropadhai.edu.np</a>
                        </span>
                    </div>
                </div>
                <div class="col-md-6 text-end">
                    <div class="social-links">
                        <a href="https://www.facebook.com/profile.php?id=100063888467073" target="_blank" class="text-white me-3" aria-label="Visit our Facebook page">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://twitter.com/meropadhai_school" target="_blank" class="text-white me-3" aria-label="Visit our Twitter page">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="https://instagram.com/meropadhai_school" target="_blank" class="text-white" aria-label="Visit our Instagram page">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top" aria-label="Main navigation">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="https://ext.same-assets.com/2916286124/3726917112.png" alt="School Logo" class="me-3" height="50">
                <div>
                    <h4 class="mb-0 text-primary fw-bold">Mero Padhai English</h4>
                    <small class="text-muted">Secondary School</small>
                </div>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.php">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="notices.php">Notices</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="results.php">Results</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="events.php">Events</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="gallery.php">Gallery</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="our-teachers.php">Our Teachers</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="admissionsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Admissions
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="admissionsDropdown">
                            <li><a class="dropdown-item" href="admission_form.php">Apply Now</a></li>
                            <li><a class="dropdown-item" href="admission_process.php">Admission Process</a></li>
                            <li><a class="dropdown-item" href="fees.php">Fees & Scholarships</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="page-header bg-primary text-white py-5">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h1 class="display-4 fw-bold">Events</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php" class="text-white-50">Home</a></li>
                            <li class="breadcrumb-item active text-white">Events</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <!-- Upcoming Events Section -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold text-primary">Upcoming Events</h2>
                <p class="lead">Don't miss out on these exciting upcoming events</p>
            </div>

            <?php if (empty($upcoming_events)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-calendar-alt text-muted mb-3" style="font-size: 3rem;"></i>
                    <h4 class="text-muted">No Upcoming Events</h4>
                    <p class="text-muted">Please check back later for new events.</p>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($upcoming_events as $event): ?>
                        <div class="col-lg-6 col-md-6">
                            <div class="event-card bg-white rounded shadow-sm overflow-hidden h-100">
                                <div class="card-body p-4">
                                    <div class="event-date mb-3">
                                        <div class="d-flex align-items-center">
                                            <div class="date-box bg-primary text-white rounded p-2 me-3 text-center" style="min-width: 60px;">
                                                <div class="fw-bold"><?php echo date('j', strtotime($event['event_date'])); ?></div>
                                                <small><?php echo date('M', strtotime($event['event_date'])); ?></small>
                                            </div>
                                            <div>
                                                <h5 class="fw-bold text-primary mb-1"><?php echo htmlspecialchars($event['title']); ?></h5>
                                                <?php if ($event['is_featured']): ?>
                                                    <span class="badge bg-warning text-dark">Featured</span>
                                                <?php endif; ?>
                                                <span class="badge bg-secondary"><?php echo ucfirst($event['category']); ?></span>
                                            </div>
                                        </div>
                                    </div>

                                    <p class="text-muted mb-3"><?php echo htmlspecialchars($event['description']); ?></p>

                                    <div class="event-details">
                                        <?php if ($event['event_time']): ?>
                                            <div class="mb-2">
                                                <i class="fas fa-clock text-primary me-2"></i>
                                                <small class="text-muted"><?php echo date('g:i A', strtotime($event['event_time'])); ?></small>
                                            </div>
                                        <?php endif; ?>
                                        <?php if ($event['location']): ?>
                                            <div class="mb-2">
                                                <i class="fas fa-map-marker-alt text-primary me-2"></i>
                                                <small class="text-muted"><?php echo htmlspecialchars($event['location']); ?></small>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Recent Events Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold text-primary">Recent Events</h2>
                <p class="lead">Take a look at our recent successful events</p>
            </div>

            <?php if (empty($recent_events)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-calendar-check text-muted mb-3" style="font-size: 3rem;"></i>
                    <h4 class="text-muted">No Recent Events</h4>
                    <p class="text-muted">Check back soon for updates on past events.</p>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($recent_events as $event): ?>
                        <div class="col-lg-4 col-md-6">
                            <div class="past-event-card bg-white rounded shadow-sm overflow-hidden h-100">
                                <div class="card-body p-3">
                                    <div class="event-date mb-2">
                                        <small class="text-muted">
                                            <i class="fas fa-calendar me-1"></i><?php echo date('M j, Y', strtotime($event['event_date'])); ?>
                                        </small>
                                        <?php if ($event['is_featured']): ?>
                                            <span class="badge bg-warning text-dark ms-2">Featured</span>
                                        <?php endif; ?>
                                    </div>
                                    <h6 class="fw-bold text-primary mb-2"><?php echo htmlspecialchars($event['title']); ?></h6>
                                    <p class="text-muted small mb-0"><?php echo htmlspecialchars(substr($event['description'], 0, 150)) . (strlen($event['description']) > 150 ? '...' : ''); ?></p>
                                    <?php if ($event['location']): ?>
                                        <div class="mt-2">
                                            <small class="text-muted">
                                                <i class="fas fa-map-marker-alt me-1"></i><?php echo htmlspecialchars($event['location']); ?>
                                            </small>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Event Categories Section -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold text-primary">Event Categories</h2>
                <p class="lead">We organize various types of events throughout the year</p>
            </div>

            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="category-card text-center p-4 bg-primary text-white rounded shadow h-100">
                        <i class="fas fa-book fa-3x mb-3"></i>
                        <h5 class="fw-bold mb-3">Academic Events</h5>
                        <p>Science exhibitions, quiz competitions, debate contests, and academic competitions</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="category-card text-center p-4 bg-success text-white rounded shadow h-100">
                        <i class="fas fa-theater-masks fa-3x mb-3"></i>
                        <h5 class="fw-bold mb-3">Cultural Programs</h5>
                        <p>Traditional festivals, cultural shows, music concerts, and dance performances</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="category-card text-center p-4 bg-info text-white rounded shadow h-100">
                        <i class="fas fa-running fa-3x mb-3"></i>
                        <h5 class="fw-bold mb-3">Sports Events</h5>
                        <p>Annual sports day, inter-house competitions, and various sporting tournaments</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="category-card text-center p-4 bg-warning text-white rounded shadow h-100">
                        <i class="fas fa-hands-helping fa-3x mb-3"></i>
                        <h5 class="fw-bold mb-3">Community Service</h5>
                        <p>Social awareness programs, charity drives, and community outreach activities</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-5 bg-primary text-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h3 class="fw-bold mb-3">Want to Stay Updated?</h3>
                    <p class="lead mb-0">Follow us on social media or contact us to get notifications about upcoming events</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="contact.php" class="btn btn-light btn-lg me-3">Contact Us</a>
                    <a href="https://www.facebook.com/profile.php?id=100063888467073" target="_blank" class="btn btn-outline-light btn-lg">
                        <i class="fab fa-facebook-f me-2"></i>Follow Us
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <!-- Back to Top Button -->
    <button class="btn btn-primary back-to-top" id="backToTop">
        <i class="fas fa-chevron-up"></i>
    </button>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="assets/js/script.js"></script>
</body>
</html>
