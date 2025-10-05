<?php
// Admission form processing
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Student Information
    $student_name = trim($_POST['student_name'] ?? '');
    $dob = trim($_POST['dob'] ?? '');
    $gender = trim($_POST['gender'] ?? '');
    $birth_certificate_no = trim($_POST['birth_certificate_no'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $contact_no = trim($_POST['contact_no'] ?? '');
    $email = trim($_POST['email'] ?? '');

    // Academic Information
    $grade_applied = trim($_POST['grade_applied'] ?? '');
    $previous_school = trim($_POST['previous_school'] ?? '');

    // Parent Information
    $father_name = trim($_POST['father_name'] ?? '');
    $mother_name = trim($_POST['mother_name'] ?? '');
    $parent_contact = trim($_POST['parent_contact'] ?? '');
    $parent_occupation = trim($_POST['parent_occupation'] ?? '');

    // Declaration
    $declaration = isset($_POST['declaration']);

    // Basic validation
    $required_fields = [
        $student_name, $dob, $gender, $birth_certificate_no, $address,
        $contact_no, $email, $grade_applied, $father_name, $mother_name, $parent_contact
    ];

    if (in_array('', $required_fields)) {
        $message = 'Please fill in all required fields.';
        $messageType = 'danger';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter a valid email address.';
        $messageType = 'danger';
    } elseif (!$declaration) {
        $message = 'Please accept the declaration to proceed.';
        $messageType = 'danger';
    } else {
        // Handle file uploads (in a real application, you would validate and move files)
        $upload_success = true;

        if (isset($_FILES['documents']) && $_FILES['documents']['error'] == UPLOAD_ERR_OK) {
            // Validate file type and size
            $allowed_types = ['image/jpeg', 'image/png', 'application/pdf'];
            $max_size = 2 * 1024 * 1024; // 2MB

            if (!in_array($_FILES['documents']['type'], $allowed_types)) {
                $message = 'Please upload only JPEG, PNG, or PDF files.';
                $messageType = 'danger';
                $upload_success = false;
            } elseif ($_FILES['documents']['size'] > $max_size) {
                $message = 'File size should not exceed 2MB.';
                $messageType = 'danger';
                $upload_success = false;
            }
        }

        if ($upload_success) {
            // In a real application, you would:
            // 1. Save form data to database
            // 2. Move uploaded files to proper directory
            // 3. Send confirmation email
            // 4. Generate application ID

            $message = 'Application submitted successfully! Your application ID is APP-' . date('Y') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT) . '. We will contact you soon.';
            $messageType = 'success';

            // Clear form data on success
            if ($messageType == 'success') {
                $student_name = $dob = $gender = $birth_certificate_no = $address = '';
                $contact_no = $email = $grade_applied = $previous_school = '';
                $father_name = $mother_name = $parent_contact = $parent_occupation = '';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admission Form - Mero Padhai English Secondary School</title>
    <meta name="description" content="Apply for admission to Mero Padhai English Secondary School, Rautahat, Nepal. Complete online application form for academic year 2025-26.">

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
                        <a class="nav-link dropdown-toggle active" href="#" id="admissionsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Admissions
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="admissionsDropdown">
                            <li><a class="dropdown-item active" href="admission_form.php">Apply Now</a></li>
                            <li><a class="dropdown-item" href="admission_process.php">Admission Process</a></li>
                            <li><a class="dropdown-item" href="fees.php">Fees & Scholarships</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Admission Form Section -->
    <section class="admission-form py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold text-primary">Admission Form 2025-26</h2>
                <p class="lead">Mero Padhai English Secondary School, Rautahat, Nepal (Nursery to Class 10)</p>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
                    <?php echo htmlspecialchars($message); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form action="" method="POST" enctype="multipart/form-data" class="bg-white p-4 rounded shadow-sm">
                <!-- Student Information -->
                <h4 class="mb-4 text-primary">Student Information</h4>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="student_name" class="form-label">Full Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="student_name" name="student_name" value="<?php echo htmlspecialchars($student_name ?? ''); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label for="dob" class="form-label">Date of Birth <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="dob" name="dob" value="<?php echo htmlspecialchars($dob ?? ''); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label for="gender" class="form-label">Gender <span class="text-danger">*</span></label>
                        <select class="form-select" id="gender" name="gender" required>
                            <option value="">Select Gender</option>
                            <option value="Male" <?php echo ($gender ?? '') == 'Male' ? 'selected' : ''; ?>>Male</option>
                            <option value="Female" <?php echo ($gender ?? '') == 'Female' ? 'selected' : ''; ?>>Female</option>
                            <option value="Other" <?php echo ($gender ?? '') == 'Other' ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="birth_certificate_no" class="form-label">Birth Certificate Number <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="birth_certificate_no" name="birth_certificate_no" value="<?php echo htmlspecialchars($birth_certificate_no ?? ''); ?>" required>
                    </div>
                    <div class="col-md-12">
                        <label for="address" class="form-label">Permanent Address <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="address" name="address" rows="2" required><?php echo htmlspecialchars($address ?? ''); ?></textarea>
                    </div>
                    <div class="col-md-6">
                        <label for="contact_no" class="form-label">Contact Number <span class="text-danger">*</span></label>
                        <input type="tel" class="form-control" id="contact_no" name="contact_no" value="<?php echo htmlspecialchars($contact_no ?? ''); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($email ?? ''); ?>" required>
                    </div>
                </div>

                <!-- Academic Information -->
                <h4 class="mt-5 mb-4 text-primary">Academic Information</h4>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="grade_applied" class="form-label">Grade Applied For <span class="text-danger">*</span></label>
                        <select class="form-select" id="grade_applied" name="grade_applied" required>
                            <option value="">Select Grade</option>
                            <option value="Nursery" <?php echo ($grade_applied ?? '') == 'Nursery' ? 'selected' : ''; ?>>Nursery</option>
                            <option value="LKG" <?php echo ($grade_applied ?? '') == 'LKG' ? 'selected' : ''; ?>>LKG</option>
                            <option value="UKG" <?php echo ($grade_applied ?? '') == 'UKG' ? 'selected' : ''; ?>>UKG</option>
                            <?php for ($i = 1; $i <= 10; $i++): ?>
                            <option value="Class <?php echo $i; ?>" <?php echo ($grade_applied ?? '') == "Class $i" ? 'selected' : ''; ?>>Class <?php echo $i; ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="previous_school" class="form-label">Previous School Name (if any)</label>
                        <input type="text" class="form-control" id="previous_school" name="previous_school" value="<?php echo htmlspecialchars($previous_school ?? ''); ?>">
                    </div>
                    <div class="col-md-12">
                        <label for="documents" class="form-label">Upload Documents (Birth Certificate Image: JPEG/PNG; Transfer Certificate: PDF) <span class="text-danger">*</span></label>
                        <input type="file" class="form-control" id="documents" name="documents" accept=".jpg,.jpeg,.png,.pdf" required>
                        <small class="form-text text-muted">Maximum file size: 2MB each. Birth certificate image is mandatory.</small>
                    </div>
                </div>

                <!-- Parent/Guardian Information -->
                <h4 class="mt-5 mb-4 text-primary">Parent/Guardian Information</h4>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="father_name" class="form-label">Father's Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="father_name" name="father_name" value="<?php echo htmlspecialchars($father_name ?? ''); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label for="mother_name" class="form-label">Mother's Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="mother_name" name="mother_name" value="<?php echo htmlspecialchars($mother_name ?? ''); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label for="parent_contact" class="form-label">Parent's Contact Number <span class="text-danger">*</span></label>
                        <input type="tel" class="form-control" id="parent_contact" name="parent_contact" value="<?php echo htmlspecialchars($parent_contact ?? ''); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label for="parent_occupation" class="form-label">Parent's Occupation</label>
                        <input type="text" class="form-control" id="parent_occupation" name="parent_occupation" value="<?php echo htmlspecialchars($parent_occupation ?? ''); ?>">
                    </div>
                </div>

                <!-- Declaration -->
                <div class="mt-4 form-check">
                    <input class="form-check-input" type="checkbox" id="declaration" name="declaration" required>
                    <label class="form-check-label" for="declaration">
                        I declare that the information provided is true and accurate. I understand that admission is subject to verification of documents and entrance test (if applicable).
                    </label>
                </div>

                <!-- Submit Button -->
                <div class="text-center mt-5">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-paper-plane me-2"></i>Submit Application
                    </button>
                </div>
            </form>
        </div>
    </section>

    <!-- Information Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="info-card h-100 bg-white p-4 rounded shadow text-center">
                        <i class="fas fa-file-alt text-primary mb-3" style="font-size: 3rem;"></i>
                        <h5 class="fw-bold text-primary mb-3">Required Documents</h5>
                        <ul class="list-unstyled text-start">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Birth Certificate (Original & Copy)</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Transfer Certificate (if applicable)</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Passport Size Photos (4 copies)</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Previous Academic Records</li>
                            <li class="mb-0"><i class="fas fa-check text-success me-2"></i>Parent's ID Copy</li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="info-card h-100 bg-white p-4 rounded shadow text-center">
                        <i class="fas fa-calendar-check text-primary mb-3" style="font-size: 3rem;"></i>
                        <h5 class="fw-bold text-primary mb-3">Important Dates</h5>
                        <ul class="list-unstyled text-start">
                            <li class="mb-2"><i class="fas fa-calendar text-info me-2"></i>Application Start: January 1, 2025</li>
                            <li class="mb-2"><i class="fas fa-calendar text-warning me-2"></i>Application Deadline: March 31, 2025</li>
                            <li class="mb-2"><i class="fas fa-calendar text-danger me-2"></i>Entrance Test: April 15, 2025</li>
                            <li class="mb-2"><i class="fas fa-calendar text-success me-2"></i>Result Publication: April 30, 2025</li>
                            <li class="mb-0"><i class="fas fa-calendar text-primary me-2"></i>Session Starts: May 15, 2025</li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="info-card h-100 bg-white p-4 rounded shadow text-center">
                        <i class="fas fa-info-circle text-primary mb-3" style="font-size: 3rem;"></i>
                        <h5 class="fw-bold text-primary mb-3">Application Process</h5>
                        <ul class="list-unstyled text-start">
                            <li class="mb-2"><i class="fas fa-arrow-right text-primary me-2"></i>Fill online application form</li>
                            <li class="mb-2"><i class="fas fa-arrow-right text-primary me-2"></i>Upload required documents</li>
                            <li class="mb-2"><i class="fas fa-arrow-right text-primary me-2"></i>Pay application fee</li>
                            <li class="mb-2"><i class="fas fa-arrow-right text-primary me-2"></i>Attend entrance test</li>
                            <li class="mb-0"><i class="fas fa-arrow-right text-primary me-2"></i>Await result notification</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-5 bg-primary text-white">
        <div class="container">
            <div class="text-center">
                <h3 class="fw-bold mb-3">Need Help with Your Application?</h3>
                <p class="lead mb-4">Our admission team is here to assist you with any questions or concerns.</p>
                <div class="row g-3 justify-content-center">
                    <div class="col-md-4">
                        <p class="mb-1"><i class="fas fa-phone me-2"></i>Call Us</p>
                        <h5><a href="tel:+97714567890" class="text-white text-decoration-none">+977-1-4567890</a></h5>
                    </div>
                    <div class="col-md-4">
                        <p class="mb-1"><i class="fas fa-envelope me-2"></i>Email Us</p>
                        <h5><a href="mailto:admissions@meropadhai.edu.np" class="text-white text-decoration-none">admissions@meropadhai.edu.np</a></h5>
                    </div>
                    <div class="col-md-4">
                        <p class="mb-1"><i class="fas fa-clock me-2"></i>Office Hours</p>
                        <h5>Sun-Fri: 9:45 AM - 4:00 PM</h5>
                    </div>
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
