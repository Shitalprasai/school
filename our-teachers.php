<?php
require_once 'admin/config/database.php';

// Get database connection
$db = getDBConnection();

// Fetch active teachers from database
$teachers = [];
$error_message = '';

try {
    $stmt = $db->prepare("SELECT * FROM teachers WHERE is_active = 1 ORDER BY display_order ASC, name ASC");
    $stmt->execute();
    $teachers = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error_message = 'Error loading teachers: ' . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Teachers - Mero Padhai English Secondary School</title>
    <meta name="description" content="Meet our dedicated and experienced faculty at Mero Padhai English Secondary School. Our teachers are committed to providing quality education.">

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
                <img src="https://ext.same-assets.com/2916286124/3238932372.png" alt="School Logo" class="me-3" height="50">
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
                        <a class="nav-link" href="events.php">Events</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="gallery.php">Gallery</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="our-teachers.php">Our Teachers</a>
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
                    <h1 class="display-4 fw-bold">Our Teachers</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php" class="text-white-50">Home</a></li>
                            <li class="breadcrumb-item active text-white">Our Teachers</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <!-- Teachers Introduction Section -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold text-primary">Our Esteemed Teachers</h2>
                <p class="lead">Meet the dedicated educators shaping our students' futures with passion, expertise, and commitment to excellence.</p>
            </div>
        </div>
    </section>

    <!-- Teachers Grid Section -->
    <section class="py-5 bg-light">
        <div class="container teacher-grid">
            <?php if ($error_message): ?>
                <div class="alert alert-danger" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>

            <div class="row g-4">
                <?php if (empty($teachers)): ?>
                    <div class="col-12">
                        <div class="text-center text-muted py-5">
                            <i class="fas fa-chalkboard-teacher fa-5x mb-4 opacity-25"></i>
                            <h4>No Teachers Found</h4>
                            <p class="lead">Our teaching staff information is currently being updated. Please check back soon!</p>
                        </div>
                    </div>
                <?php else: ?>
                    <?php foreach ($teachers as $teacher): ?>
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="card teacher-card h-100 shadow-sm">
                                <div class="teacher-image-container text-center p-4">
                                    <?php if (!empty($teacher['image_path']) && file_exists($teacher['image_path'])): ?>
                                        <img src="<?php echo htmlspecialchars($teacher['image_path']); ?>"
                                             alt="<?php echo htmlspecialchars($teacher['name']); ?>"
                                             class="teacher-img rounded-circle">
                                    <?php else: ?>
                                        <div class="teacher-placeholder rounded-circle d-flex align-items-center justify-content-center">
                                            <i class="fas fa-user fa-3x text-primary"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="card-body text-center">
                                    <h5 class="card-title fw-bold text-primary">
                                        <?php echo htmlspecialchars($teacher['name']); ?>
                                    </h5>
                                    <p class="card-text">
                                        <strong>Designation:</strong> <?php echo htmlspecialchars($teacher['position']); ?>
                                    </p>

                                    <?php if (!empty($teacher['department'])): ?>
                                        <p class="card-text">
                                            <strong>Department:</strong> <?php echo htmlspecialchars($teacher['department']); ?>
                                        </p>
                                    <?php endif; ?>

                                    <?php if (!empty($teacher['specialization'])): ?>
                                        <p class="card-text">
                                            <strong>Subject Expertise:</strong> <?php echo htmlspecialchars($teacher['specialization']); ?>
                                        </p>
                                    <?php endif; ?>

                                    <?php if (!empty($teacher['qualification'])): ?>
                                        <p class="card-text">
                                            <strong>Qualification:</strong> <?php echo htmlspecialchars($teacher['qualification']); ?>
                                        </p>
                                    <?php endif; ?>

                                    <?php if (!empty($teacher['experience_years']) && $teacher['experience_years'] > 0): ?>
                                        <p class="card-text">
                                            <strong>Experience:</strong> <?php echo $teacher['experience_years']; ?> years
                                        </p>
                                    <?php endif; ?>

                                    <?php if (!empty($teacher['bio'])): ?>
                                        <p class="card-text text-muted">
                                            <?php echo htmlspecialchars($teacher['bio']); ?>
                                        </p>
                                    <?php endif; ?>

                                    <?php if (!empty($teacher['email']) || !empty($teacher['phone'])): ?>
                                        <div class="contact-info mt-3">
                                            <?php if (!empty($teacher['email'])): ?>
                                                <small class="text-muted d-block">
                                                    <i class="fas fa-envelope me-1"></i>
                                                    <a href="mailto:<?php echo htmlspecialchars($teacher['email']); ?>" class="text-decoration-none">
                                                        <?php echo htmlspecialchars($teacher['email']); ?>
                                                    </a>
                                                </small>
                                            <?php endif; ?>
                                            <?php if (!empty($teacher['phone'])): ?>
                                                <small class="text-muted d-block">
                                                    <i class="fas fa-phone me-1"></i>
                                                    <a href="tel:<?php echo htmlspecialchars($teacher['phone']); ?>" class="text-decoration-none">
                                                        <?php echo htmlspecialchars($teacher['phone']); ?>
                                                    </a>
                                                </small>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Why Our Teachers Section -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold text-primary">Why Our Teachers Stand Out</h2>
                <p class="lead">Our faculty members bring years of experience and dedication to nurturing young minds</p>
            </div>

            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="text-center p-4">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-graduation-cap fa-3x text-primary"></i>
                        </div>
                        <h5 class="fw-bold">Qualified & Experienced</h5>
                        <p class="text-muted">All our teachers hold relevant degrees and have extensive teaching experience.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="text-center p-4">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-heart fa-3x text-primary"></i>
                        </div>
                        <h5 class="fw-bold">Passionate & Caring</h5>
                        <p class="text-muted">Our teachers genuinely care about each student's growth and development.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="text-center p-4">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-lightbulb fa-3x text-primary"></i>
                        </div>
                        <h5 class="fw-bold">Innovative Methods</h5>
                        <p class="text-muted">Using modern teaching techniques and technology to enhance learning.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="text-center p-4">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-users fa-3x text-primary"></i>
                        </div>
                        <h5 class="fw-bold">Student-Centered</h5>
                        <p class="text-muted">Focusing on individual student needs and learning styles.</p>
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
                    <h3 class="fw-bold mb-3">Join Our Teaching Excellence</h3>
                    <p class="lead mb-0">Interested in becoming part of our dedicated teaching faculty? We're always looking for passionate educators.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="contact.php" class="btn btn-light btn-lg">Contact Us</a>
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

    <style>
        .teacher-img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border: 5px solid var(--light-bg);
        }

        .teacher-placeholder {
            width: 150px;
            height: 150px;
            background-color: var(--light-bg);
            border: 5px solid var(--light-bg);
            margin: 0 auto;
        }

        .teacher-card {
            transition: var(--transition);
            border: none;
        }

        .teacher-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15) !important;
        }

        .feature-icon {
            transition: var(--transition);
        }

        .feature-icon:hover {
            transform: scale(1.1);
        }
    </style>
</body>
</html>
