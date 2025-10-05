<?php
// Get dynamic notices from admin panel
$admin_panel_working = false;
$dynamic_notices = [];

try {
    require_once 'admin/config/database.php';
    $db = getDBConnection();

    // Check if notices table exists first (MySQL syntax)
    $stmt = $db->query("SHOW TABLES LIKE 'notices'");
    if ($stmt->fetch()) {
        $admin_panel_working = true;
        $stmt = $db->prepare("SELECT * FROM notices WHERE is_active = 1 AND (expiry_date IS NULL OR expiry_date >= CURDATE()) ORDER BY is_featured DESC, created_at DESC");
        $stmt->execute();
        $dynamic_notices = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (Exception $e) {
    // If admin panel not set up yet, admin_panel_working remains false
    $admin_panel_working = false;
}

// Helper function to get badge class based on notice
function getBadgeClass($notice, $index) {
    if ($notice['is_featured']) return 'bg-warning';
    if ($index === 0) return 'bg-success';
    if ($notice['category'] === 'urgent') return 'bg-danger';
    if ($notice['category'] === 'academic') return 'bg-primary';
    if ($notice['category'] === 'exam') return 'bg-info';
    return 'bg-secondary';
}

function getBadgeText($notice, $index) {
    if ($notice['is_featured']) return 'Featured';
    if ($index === 0) return 'New';
    if ($notice['category'] === 'urgent') return 'Urgent';
    if ($notice['category'] === 'academic') return 'Important';
    return ucfirst($notice['category']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notices - Mero Padhai English Secondary School</title>
    <meta name="description" content="Stay updated with the latest notices and announcements from Mero Padhai English Secondary School, Rautahat, Nepal. Important information for students and parents.">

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
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="assets/images/logo.png" alt="Mero Padhai Logo" height="50" class="me-2">
                <div>
                    <h5 class="mb-0 text-primary fw-bold">Mero Padhai</h5>
                    <small class="text-muted">English Secondary School</small>
                </div>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.php">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="notices.php">Notices</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="events.php">Events</a>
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
                    <h1 class="display-4 fw-bold">Notices</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php" class="text-white-50">Home</a></li>
                            <li class="breadcrumb-item active text-white">Notices</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <!-- Notices Section -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold text-primary mb-3">School Notices</h2>
                <p class="lead">Stay updated with the latest announcements and important information</p>
            </div>

            <div class="row">
                <div class="col-lg-8">
                    <?php if (!$admin_panel_working): ?>
                        <!-- Fallback: Original hardcoded notices if admin panel not set up -->

                        <!-- Notice 1 -->
                        <div class="notice-item mb-4" id="notice-6">
                            <div class="notice-header d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h4 class="fw-bold text-primary mb-2">Summer Holiday</h4>
                                    <div class="notice-meta text-muted">
                                        <i class="fas fa-calendar me-2"></i>June 19, 2025
                                        <span class="mx-2">•</span>
                                        <i class="fas fa-clock me-2"></i>Published on June 19, 2025
                                    </div>
                                </div>
                                <span class="badge bg-success">New</span>
                            </div>
                            <div class="notice-content">
                                <p class="mb-3">We are announcing holiday for some days. The school will remain closed from June 20, 2025, to June 30, 2025, for summer holidays. All classes will resume on July 1, 2025.</p>
                                <p class="mb-3">Students are advised to:</p>
                                <ul class="mb-3">
                                    <li>Complete their holiday homework assignments</li>
                                    <li>Read books and stay engaged in learning activities</li>
                                    <li>Stay safe and healthy during the break</li>
                                    <li>Prepare for the upcoming academic session</li>
                                </ul>
                                <p class="mb-4">We wish all our students and their families a wonderful summer break!</p>
                            </div>
                            <div class="notice-footer d-flex justify-content-between align-items-center">
                                <div class="share-buttons">
                                    <span class="me-2">Share:</span>
                                    <a href="#" class="btn btn-sm btn-outline-primary me-2"><i class="fab fa-facebook-f"></i></a>
                                    <a href="#" class="btn btn-sm btn-outline-info me-2"><i class="fab fa-twitter"></i></a>
                                    <a href="#" class="btn btn-sm btn-outline-success"><i class="fab fa-whatsapp"></i></a>
                                </div>
                                <button class="btn btn-sm btn-outline-secondary" onclick="window.print()">
                                    <i class="fas fa-print me-1"></i>Print
                                </button>
                            </div>
                        </div>

                        <!-- Notice 2 -->
                        <div class="notice-item mb-4" id="notice-1">
                            <div class="notice-header d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h4 class="fw-bold text-primary mb-2">Admission Open for Academic Year 2024-25</h4>
                                    <div class="notice-meta text-muted">
                                        <i class="fas fa-calendar me-2"></i>January 15, 2024
                                        <span class="mx-2">•</span>
                                        <i class="fas fa-clock me-2"></i>Published on June 18, 2025
                                    </div>
                                </div>
                                <span class="badge bg-primary">Important</span>
                            </div>
                            <div class="notice-content">
                                <p class="mb-3">We are pleased to announce that admissions are now open for the academic year 2024-25. Students can apply for Pre-primary to Grade 12. For more information, please contact the school office.</p>
                                <div class="alert alert-info">
                                    <h6 class="alert-heading">Admission Details:</h6>
                                    <ul class="mb-0">
                                        <li><strong>Application Period:</strong> January 15 - March 31, 2025</li>
                                        <li><strong>Entrance Test:</strong> April 15, 2025</li>
                                        <li><strong>Result Publication:</strong> April 30, 2025</li>
                                        <li><strong>Session Starts:</strong> May 15, 2025</li>
                                    </ul>
                                </div>
                                <p class="mb-3">Required documents include birth certificate, transfer certificate (if applicable), and passport-size photographs.</p>
                            </div>
                            <div class="notice-footer d-flex justify-content-between align-items-center">
                                <div class="share-buttons">
                                    <span class="me-2">Share:</span>
                                    <a href="#" class="btn btn-sm btn-outline-primary me-2"><i class="fab fa-facebook-f"></i></a>
                                    <a href="#" class="btn btn-sm btn-outline-info me-2"><i class="fab fa-twitter"></i></a>
                                    <a href="#" class="btn btn-sm btn-outline-success"><i class="fab fa-whatsapp"></i></a>
                                </div>
                                <div>
                                    <a href="admission_form.php" class="btn btn-sm btn-primary me-2">Apply Now</a>
                                    <button class="btn btn-sm btn-outline-secondary" onclick="window.print()">
                                        <i class="fas fa-print me-1"></i>Print
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Notice 3 -->
                        <div class="notice-item mb-4" id="notice-2">
                            <div class="notice-header d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h4 class="fw-bold text-primary mb-2">Annual Sports Day 2025</h4>
                                    <div class="notice-meta text-muted">
                                        <i class="fas fa-calendar me-2"></i>January 10, 2024
                                        <span class="mx-2">•</span>
                                        <i class="fas fa-clock me-2"></i>Published on June 18, 2025
                                    </div>
                                </div>
                                <span class="badge bg-info">Sports</span>
                            </div>
                            <div class="notice-content">
                                <p class="mb-3">Get ready for our Annual Sports Day 2025! This exciting event will showcase the athletic talents of our students across various sports and activities.</p>
                                <div class="alert alert-success">
                                    <h6 class="alert-heading">Event Details:</h6>
                                    <ul class="mb-0">
                                        <li><strong>Date:</strong> February 15, 2025</li>
                                        <li><strong>Time:</strong> 8:00 AM - 4:00 PM</li>
                                        <li><strong>Venue:</strong> School Sports Ground</li>
                                        <li><strong>Events:</strong> Track & Field, Team Sports, Cultural Programs</li>
                                    </ul>
                                </div>
                                <p class="mb-3">Parents and guardians are cordially invited to attend and cheer for our young athletes. Refreshments will be available throughout the day.</p>
                            </div>
                            <div class="notice-footer d-flex justify-content-between align-items-center">
                                <div class="share-buttons">
                                    <span class="me-2">Share:</span>
                                    <a href="#" class="btn btn-sm btn-outline-primary me-2"><i class="fab fa-facebook-f"></i></a>
                                    <a href="#" class="btn btn-sm btn-outline-info me-2"><i class="fab fa-twitter"></i></a>
                                    <a href="#" class="btn btn-sm btn-outline-success"><i class="fab fa-whatsapp"></i></a>
                                </div>
                                <button class="btn btn-sm btn-outline-secondary" onclick="window.print()">
                                    <i class="fas fa-print me-1"></i>Print
                                </button>
                            </div>
                        </div>

                    <?php elseif (empty($dynamic_notices)): ?>
                        <!-- No notices found when admin panel is working -->
                        <div class="text-center py-5">
                            <div class="mb-4">
                                <i class="fas fa-bullhorn fa-3x text-muted"></i>
                            </div>
                            <h4 class="text-muted mb-3">No Notices Found</h4>
                            <p class="text-muted mb-4">There are currently no active notices to display.</p>
                            <p class="text-muted">Check back later for updates and announcements.</p>
                            <div class="mt-4">
                                <a href="index.php" class="btn btn-primary me-2">
                                    <i class="fas fa-home me-1"></i>Go to Homepage
                                </a>
                                <a href="events.php" class="btn btn-outline-primary">
                                    <i class="fas fa-calendar-alt me-1"></i>View Events
                                </a>
                            </div>
                        </div>

                    <?php else: ?>
                        <!-- Dynamic notices from admin panel - SAME EXACT STYLING -->
                        <?php foreach ($dynamic_notices as $index => $notice): ?>
                            <div class="notice-item mb-4" id="notice-<?php echo $notice['id']; ?>">
                                <div class="notice-header d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <h4 class="fw-bold text-primary mb-2"><?php echo htmlspecialchars($notice['title']); ?></h4>
                                        <div class="notice-meta text-muted">
                                            <i class="fas fa-calendar me-2"></i><?php echo date('F j, Y', strtotime($notice['publish_date'])); ?>
                                            <span class="mx-2">•</span>
                                            <i class="fas fa-clock me-2"></i>Published on <?php echo date('F j, Y', strtotime($notice['created_at'])); ?>
                                        </div>
                                    </div>
                                    <span class="badge <?php echo getBadgeClass($notice, $index); ?>"><?php echo getBadgeText($notice, $index); ?></span>
                                </div>
                                <div class="notice-content">
                                    <?php echo nl2br(htmlspecialchars($notice['content'])); ?>
                                </div>
                                <div class="notice-footer d-flex justify-content-between align-items-center">
                                    <div class="share-buttons">
                                        <span class="me-2">Share:</span>
                                        <a href="#" class="btn btn-sm btn-outline-primary me-2"><i class="fab fa-facebook-f"></i></a>
                                        <a href="#" class="btn btn-sm btn-outline-info me-2"><i class="fab fa-twitter"></i></a>
                                        <a href="#" class="btn btn-sm btn-outline-success"><i class="fab fa-whatsapp"></i></a>
                                    </div>
                                    <button class="btn btn-sm btn-outline-secondary" onclick="window.print()">
                                        <i class="fas fa-print me-1"></i>Print
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <div class="sidebar">
                        <!-- Quick Links -->
                        <div class="sidebar-widget mb-4">
                            <h5 class="widget-title text-primary fw-bold mb-3">Quick Links</h5>
                            <div class="list-group">
                                <a href="admission_form.php" class="list-group-item list-group-item-action">
                                    <i class="fas fa-user-plus me-2"></i>Apply for Admission
                                </a>
                                <a href="results.php" class="list-group-item list-group-item-action">
                                    <i class="fas fa-chart-line me-2"></i>Exam Results
                                </a>
                                <a href="fees.php" class="list-group-item list-group-item-action">
                                    <i class="fas fa-money-bill-wave me-2"></i>Fee Structure
                                </a>
                                <a href="events.php" class="list-group-item list-group-item-action">
                                    <i class="fas fa-calendar-alt me-2"></i>Upcoming Events
                                </a>
                                <a href="gallery.php" class="list-group-item list-group-item-action">
                                    <i class="fas fa-images me-2"></i>Photo Gallery
                                </a>
                            </div>
                        </div>

                        <!-- Contact Info -->
                        <div class="sidebar-widget mb-4">
                            <h5 class="widget-title text-primary fw-bold mb-3">Contact Information</h5>
                            <div class="contact-info">
                                <div class="contact-item mb-3">
                                    <i class="fas fa-map-marker-alt text-primary me-2"></i>
                                    <span>Rautahat, Nepal</span>
                                </div>
                                <div class="contact-item mb-3">
                                    <i class="fas fa-phone text-primary me-2"></i>
                                    <a href="tel:+97714567890" class="text-decoration-none">+977-1-4567890</a>
                                </div>
                                <div class="contact-item mb-3">
                                    <i class="fas fa-envelope text-primary me-2"></i>
                                    <a href="mailto:info@meropadhai.edu.np" class="text-decoration-none">info@meropadhai.edu.np</a>
                                </div>
                                <div class="contact-item">
                                    <i class="fas fa-globe text-primary me-2"></i>
                                    <span>www.meropadhai.edu.np</span>
                                </div>
                            </div>
                        </div>

                        <!-- Notice Categories -->
                        <div class="sidebar-widget">
                            <h5 class="widget-title text-primary fw-bold mb-3">Notice Categories</h5>
                            <div class="category-list">
                                <?php if ($admin_panel_working): ?>
                                    <?php
                                    // Count notices by category if admin panel is working
                                    $categories = ['academic' => 0, 'exam' => 0, 'general' => 0, 'urgent' => 0];
                                    foreach ($dynamic_notices as $notice) {
                                        if (isset($categories[$notice['category']])) {
                                            $categories[$notice['category']]++;
                                        }
                                    }
                                    ?>
                                    <a href="#" class="d-flex justify-content-between align-items-center text-decoration-none mb-2 p-2 rounded bg-light">
                                        <span>Academic Notices</span>
                                        <span class="badge bg-primary"><?php echo $categories['academic']; ?></span>
                                    </a>
                                    <a href="#" class="d-flex justify-content-between align-items-center text-decoration-none mb-2 p-2 rounded bg-light">
                                        <span>Exam Notices</span>
                                        <span class="badge bg-info"><?php echo $categories['exam']; ?></span>
                                    </a>
                                    <a href="#" class="d-flex justify-content-between align-items-center text-decoration-none mb-2 p-2 rounded bg-light">
                                        <span>General Notices</span>
                                        <span class="badge bg-secondary"><?php echo $categories['general']; ?></span>
                                    </a>
                                    <a href="#" class="d-flex justify-content-between align-items-center text-decoration-none mb-2 p-2 rounded bg-light">
                                        <span>Urgent Notices</span>
                                        <span class="badge bg-danger"><?php echo $categories['urgent']; ?></span>
                                    </a>
                                <?php else: ?>
                                    <!-- Static counts for fallback mode -->
                                    <a href="#" class="d-flex justify-content-between align-items-center text-decoration-none mb-2 p-2 rounded bg-light">
                                        <span>Academic Notices</span>
                                        <span class="badge bg-primary">12</span>
                                    </a>
                                    <a href="#" class="d-flex justify-content-between align-items-center text-decoration-none mb-2 p-2 rounded bg-light">
                                        <span>Exam Notices</span>
                                        <span class="badge bg-info">8</span>
                                    </a>
                                    <a href="#" class="d-flex justify-content-between align-items-center text-decoration-none mb-2 p-2 rounded bg-light">
                                        <span>Holiday Notices</span>
                                        <span class="badge bg-success">5</span>
                                    </a>
                                    <a href="#" class="d-flex justify-content-between align-items-center text-decoration-none mb-2 p-2 rounded bg-light">
                                        <span>General Notices</span>
                                        <span class="badge bg-secondary">15</span>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-5 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5 class="text-primary mb-3">Mero Padhai English Secondary School</h5>
                    <p class="mb-3">Providing quality education since 2045. We are committed to nurturing young minds and building future leaders.</p>
                    <div class="social-links">
                        <a href="https://www.facebook.com/profile.php?id=100063888467073" target="_blank" class="text-white me-3">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="text-white me-3"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>

                <div class="col-lg-2 mb-4">
                    <h6 class="text-primary mb-3">Quick Links</h6>
                    <ul class="list-unstyled">
                        <li><a href="index.php" class="text-light text-decoration-none">Home</a></li>
                        <li><a href="about.php" class="text-light text-decoration-none">About</a></li>
                        <li><a href="notices.php" class="text-light text-decoration-none">Notices</a></li>
                        <li><a href="events.php" class="text-light text-decoration-none">Events</a></li>
                        <li><a href="gallery.php" class="text-light text-decoration-none">Gallery</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 mb-4">
                    <h6 class="text-primary mb-3">Academic Levels</h6>
                    <ul class="list-unstyled">
                        <li>Pre-Primary (Nursery - UKG)</li>
                        <li>Primary Level (Class 1-5)</li>
                        <li>Lower Secondary (Class 6-8)</li>
                        <li>Secondary Level (Class 9-10)</li>
                    </ul>
                </div>

                <div class="col-lg-3 mb-4">
                    <h6 class="text-primary mb-3">Contact Info</h6>
                    <div class="contact-info">
                        <p><i class="fas fa-map-marker-alt me-2"></i>Rautahat, Nepal</p>
                        <p><i class="fas fa-phone me-2"></i>+977-1-4567890</p>
                        <p><i class="fas fa-envelope me-2"></i>info@meropadhai.edu.np</p>
                    </div>
                </div>
            </div>

            <hr class="my-4">

            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0">&copy; 2025 Mero Padhai English Secondary School. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-0">Designed with <i class="fas fa-heart text-danger"></i> for Education</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom JavaScript -->
    <script>
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Add animation on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe notice items
        document.querySelectorAll('.notice-item').forEach(item => {
            item.style.opacity = '0';
            item.style.transform = 'translateY(20px)';
            item.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(item);
        });
    </script>
</body>
</html>
