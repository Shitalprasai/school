<?php
// Contact form processing
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $messageText = trim($_POST['message'] ?? '');

    // Basic validation
    if (empty($name) || empty($email) || empty($subject) || empty($messageText)) {
        $message = 'Please fill in all required fields.';
        $messageType = 'danger';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter a valid email address.';
        $messageType = 'danger';
    } else {
        // In a real application, you would send an email or save to database
        // For now, we'll just show a success message
        $message = 'Thank you for your message! We will get back to you soon.';
        $messageType = 'success';

        // Clear form data on success
        if ($messageType == 'success') {
            $name = $email = $phone = $subject = $messageText = '';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Mero Padhai English Secondary School</title>
    <meta name="description" content="Contact Mero Padhai English Secondary School, Rautahat, Nepal. Get in touch for admissions, inquiries, and more information about our quality education.">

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
                    <h1 class="display-4 fw-bold">Contact Us</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php" class="text-white-50">Home</a></li>
                            <li class="breadcrumb-item active text-white">Contact</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Info Section -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold text-primary mb-3">Get In Touch</h2>
                <p class="lead">We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>
            </div>

            <div class="row g-4 mb-5">
                <div class="col-lg-3 col-md-6">
                    <div class="contact-info-card">
                        <i class="fas fa-map-marker-alt"></i>
                        <h5 class="fw-bold text-primary mb-3">Address</h5>
                        <p class="mb-0">Mero Padhai English Secondary School<br>Rautahat, Nepal</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="contact-info-card">
                        <i class="fas fa-phone-alt"></i>
                        <h5 class="fw-bold text-primary mb-3">Phone</h5>
                        <p class="mb-1"><a href="tel:+97714567890" class="text-decoration-none">+977-1-4567890</a></p>
                        <p class="mb-0"><a href="tel:+97714567891" class="text-decoration-none">+977-1-4567891</a></p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="contact-info-card">
                        <i class="fas fa-envelope"></i>
                        <h5 class="fw-bold text-primary mb-3">Email</h5>
                        <p class="mb-1"><a href="mailto:info@meropadhai.edu.np" class="text-decoration-none">info@meropadhai.edu.np</a></p>
                        <p class="mb-0"><a href="mailto:admin@meropadhai.edu.np" class="text-decoration-none">admin@meropadhai.edu.np</a></p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="contact-info-card">
                        <i class="fas fa-clock"></i>
                        <h5 class="fw-bold text-primary mb-3">Office Hours</h5>
                        <p class="mb-1">Sun - Fri: 9:45 AM - 4:00 PM</p>
                        <p class="mb-0">Saturday: Closed</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Form Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="bg-white p-5 rounded shadow">
                        <h3 class="fw-bold text-primary text-center mb-4">Send us a Message</h3>

                        <?php if ($message): ?>
                            <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
                                <?php echo htmlspecialchars($message); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="" id="contactForm">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($name ?? ''); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($email ?? ''); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="phone" class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($phone ?? ''); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="subject" class="form-label">Subject <span class="text-danger">*</span></label>
                                    <select class="form-select" id="subject" name="subject" required>
                                        <option value="">Select a subject</option>
                                        <option value="Admission Inquiry" <?php echo ($subject ?? '') == 'Admission Inquiry' ? 'selected' : ''; ?>>Admission Inquiry</option>
                                        <option value="General Information" <?php echo ($subject ?? '') == 'General Information' ? 'selected' : ''; ?>>General Information</option>
                                        <option value="Academic Programs" <?php echo ($subject ?? '') == 'Academic Programs' ? 'selected' : ''; ?>>Academic Programs</option>
                                        <option value="Facilities" <?php echo ($subject ?? '') == 'Facilities' ? 'selected' : ''; ?>>Facilities</option>
                                        <option value="Events" <?php echo ($subject ?? '') == 'Events' ? 'selected' : ''; ?>>Events</option>
                                        <option value="Other" <?php echo ($subject ?? '') == 'Other' ? 'selected' : ''; ?>>Other</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label for="message" class="form-label">Message <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="message" name="message" rows="5" required><?php echo htmlspecialchars($messageText ?? ''); ?></textarea>
                                </div>
                                <div class="col-12 text-center">
                                    <button type="submit" class="btn btn-primary btn-lg">Send Message</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="row g-4">
                        <div class="col-12">
                            <div class="bg-white p-4 rounded shadow">
                                <h5 class="fw-bold text-primary mb-3">Quick Contact</h5>
                                <p class="mb-3">For immediate assistance, please call us during office hours.</p>
                                <p class="mb-1"><i class="fas fa-phone text-primary me-2"></i><a href="tel:+97714567890" class="text-decoration-none">+977-1-4567890</a></p>
                                <p class="mb-0"><i class="fas fa-envelope text-primary me-2"></i><a href="mailto:info@meropadhai.edu.np" class="text-decoration-none">info@meropadhai.edu.np</a></p>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="bg-white p-4 rounded shadow">
                                <h5 class="fw-bold text-primary mb-3">Admission Information</h5>
                                <p class="mb-3">Interested in enrolling your child? Here's what you need to know:</p>
                                <ul class="list-unstyled">
                                    <li class="mb-1"><i class="fas fa-check text-success me-2"></i>Admission forms available at office</li>
                                    <li class="mb-1"><i class="fas fa-check text-success me-2"></i>Entrance test for Grade 1 and above</li>
                                    <li class="mb-1"><i class="fas fa-check text-success me-2"></i>Document verification required</li>
                                    <li class="mb-3"><i class="fas fa-check text-success me-2"></i>Limited seats available</li>
                                </ul>
                                <a href="admission_form.php" class="btn btn-outline-primary">Download Admission Form</a>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="bg-white p-4 rounded shadow">
                                <h5 class="fw-bold text-primary mb-3">Follow Us</h5>
                                <p class="mb-3">Stay connected with us on social media for latest updates.</p>
                                <div class="social-links">
                                    <a href="https://www.facebook.com/profile.php?id=100063888467073" target="_blank" class="btn btn-outline-primary me-2 mb-2">
                                        <i class="fab fa-facebook-f me-1"></i>Facebook
                                    </a>
                                    <a href="https://twitter.com/meropadhai_school" target="_blank" class="btn btn-outline-primary me-2 mb-2">
                                        <i class="fab fa-twitter me-1"></i>Twitter
                                    </a>
                                    <a href="https://instagram.com/meropadhai_school" target="_blank" class="btn btn-outline-primary me-2 mb-2">
                                        <i class="fab fa-instagram me-1"></i>Instagram
                                    </a>
                                    <a href="#" target="_blank" class="btn btn-outline-primary me-2 mb-2">
                                        <i class="fab fa-youtube me-1"></i>YouTube
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-4">
                <h3 class="fw-bold text-primary mb-3">Find Us on Map</h3>
                <p class="lead">Visit us at our convenient location in Rautahat</p>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="map-container rounded shadow">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3533.0123456789!2d85.324!3d27.7172!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMjfCsDQzJzAyLjAiTiA4NcKwMTknMjcuNiJF!5e0!3m2!1sen!2snp!4v1234567890123!5m2!1sen!2snp"
                            width="100%"
                            height="400"
                            style="border:0; border-radius: 8px;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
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
                    <h3 class="fw-bold mb-3">Ready to Start Your Educational Journey?</h3>
                    <p class="lead mb-0">Join our school family and give your child the best foundation for their future. Contact us today for more information.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="admission_form.php" class="btn btn-light btn-lg me-3">Apply Now</a>
                    <a href="about.php" class="btn btn-outline-light btn-lg">Learn More</a>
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
