<?php
require_once 'admin/config/database.php';

// Get database connection
$db = getDBConnection();

// Fetch active gallery items from database
$gallery_items = [];
$error_message = '';

try {
    $stmt = $db->prepare("SELECT * FROM gallery WHERE is_active = 1 ORDER BY display_order ASC, created_at DESC");
    $stmt->execute();
    $gallery_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error_message = 'Error loading gallery: ' . $e->getMessage();
}

// Group items by category for filtering
$categories = [];
foreach ($gallery_items as $item) {
    $categories[$item['category']][] = $item;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery - Mero Padhai English Secondary School</title>
    <meta name="description" content="Explore the photo gallery of Mero Padhai English Secondary School, Rautahat, Nepal. View our facilities, events, activities, and school life moments.">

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
                        <a class="nav-link active" href="gallery.php">Gallery</a>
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
                    <h1 class="display-4 fw-bold">Gallery</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php" class="text-white-50">Home</a></li>
                            <li class="breadcrumb-item active text-white">Gallery</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold text-primary mb-3">School Gallery</h2>
                <p class="lead">Capturing moments of learning, growth, and achievement</p>
            </div>

            <?php if ($error_message): ?>
                <div class="alert alert-danger" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>

            <!-- Filter Buttons -->
            <div class="text-center mb-4">
                <div class="btn-group flex-wrap" role="group" aria-label="Gallery filters">
                    <button type="button" class="btn btn-outline-primary active" data-filter="all">All</button>
                    <?php
                    $available_categories = array_keys($categories);
                    $category_labels = [
                        'academic' => 'Academic',
                        'sports' => 'Sports',
                        'cultural' => 'Cultural',
                        'infrastructure' => 'Facilities',
                        'events' => 'Events'
                    ];
                    foreach ($available_categories as $cat):
                    ?>
                        <button type="button" class="btn btn-outline-primary" data-filter="<?php echo $cat; ?>">
                            <?php echo $category_labels[$cat] ?? ucfirst($cat); ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Gallery Grid -->
            <div class="row g-4" id="galleryGrid">
                <?php if (empty($gallery_items)): ?>
                    <div class="col-12">
                        <div class="text-center text-muted py-5">
                            <i class="fas fa-images fa-5x mb-4 opacity-25"></i>
                            <h4>No Images Found</h4>
                            <p class="lead">Our gallery is currently being updated. Please check back soon!</p>
                        </div>
                    </div>
                <?php else: ?>
                    <?php foreach ($gallery_items as $item): ?>
                        <div class="col-lg-4 col-md-6 gallery-grid-item" data-category="<?php echo htmlspecialchars($item['category']); ?>">
                            <div class="gallery-item position-relative">
                                <?php if ($item['is_featured']): ?>
                                    <div class="featured-badge position-absolute top-0 end-0 bg-warning text-dark px-2 py-1 m-2 rounded">
                                        <i class="fas fa-star me-1"></i>Featured
                                    </div>
                                <?php endif; ?>

                                <img src="<?php echo htmlspecialchars($item['image_path']); ?>"
                                     alt="<?php echo htmlspecialchars($item['title']); ?>"
                                     class="img-fluid gallery-image"
                                     data-bs-toggle="modal"
                                     data-bs-target="#imageModal"
                                     data-image="<?php echo htmlspecialchars($item['image_path']); ?>"
                                     data-title="<?php echo htmlspecialchars($item['title']); ?>"
                                     data-description="<?php echo htmlspecialchars($item['description']); ?>"
                                     style="cursor: pointer; height: 300px; object-fit: cover; width: 100%;">

                                <div class="gallery-overlay position-absolute bottom-0 start-0 w-100 p-3 text-white"
                                     style="background: linear-gradient(transparent, rgba(0,0,0,0.8));">
                                    <h6 class="text-white mb-1"><?php echo htmlspecialchars($item['title']); ?></h6>
                                    <?php if ($item['description']): ?>
                                        <p class="text-white-50 mb-0 small">
                                            <?php echo htmlspecialchars(substr($item['description'], 0, 80)); ?>
                                            <?php echo strlen($item['description']) > 80 ? '...' : ''; ?>
                                        </p>
                                    <?php endif; ?>
                                    <span class="badge bg-primary mt-2">
                                        <?php echo $category_labels[$item['category']] ?? ucfirst($item['category']); ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- Statistics -->
            <?php if (!empty($gallery_items)): ?>
                <div class="text-center mt-5">
                    <div class="row g-4">
                        <div class="col-md-3 col-6">
                            <div class="text-center">
                                <h3 class="text-primary fw-bold"><?php echo count($gallery_items); ?></h3>
                                <p class="text-muted mb-0">Total Images</p>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="text-center">
                                <h3 class="text-primary fw-bold"><?php echo count($categories); ?></h3>
                                <p class="text-muted mb-0">Categories</p>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="text-center">
                                <h3 class="text-primary fw-bold"><?php echo count(array_filter($gallery_items, function($item) { return $item['is_featured']; })); ?></h3>
                                <p class="text-muted mb-0">Featured</p>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="text-center">
                                <h3 class="text-primary fw-bold"><?php echo date('Y'); ?></h3>
                                <p class="text-muted mb-0">Current Year</p>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- School Life Categories -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h3 class="fw-bold text-primary mb-3">Explore Our School Life</h3>
                <p class="lead">Different aspects of our vibrant school community</p>
            </div>

            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="category-card text-center p-4 bg-primary text-white rounded shadow h-100">
                        <i class="fas fa-building" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                        <h5 class="fw-bold mb-3">School Facilities</h5>
                        <p>Modern classrooms, laboratories, library, sports facilities, and infrastructure</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="category-card text-center p-4 bg-success text-white rounded shadow h-100">
                        <i class="fas fa-calendar-alt" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                        <h5 class="fw-bold mb-3">School Events</h5>
                        <p>Annual functions, cultural programs, sports day, and special celebrations</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="category-card text-center p-4 bg-info text-white rounded shadow h-100">
                        <i class="fas fa-users" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                        <h5 class="fw-bold mb-3">Student Activities</h5>
                        <p>Classroom activities, group projects, presentations, and student interactions</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="category-card text-center p-4 bg-warning text-dark rounded shadow h-100">
                        <i class="fas fa-trophy" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                        <h5 class="fw-bold mb-3">Achievements</h5>
                        <p>Award ceremonies, competitions, recognitions, and milestone celebrations</p>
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
                    <h3 class="fw-bold mb-3">Want to Be Part of Our Story?</h3>
                    <p class="lead mb-0">Join our school community and create your own memorable moments. Apply now and become part of our family.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="admission_form.php" class="btn btn-light btn-lg me-3">Apply Now</a>
                    <a href="contact.php" class="btn btn-outline-light btn-lg">Contact Us</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Image Modal -->
    <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="imageModalLabel">Image Title</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img src="" alt="" class="img-fluid rounded" id="modalImage">
                    <p class="mt-3 text-muted" id="modalDescription"></p>
                </div>
            </div>
        </div>
    </div>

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

    <!-- Gallery Filter Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const filterBtns = document.querySelectorAll('[data-filter]');
            const galleryItems = document.querySelectorAll('.gallery-grid-item');
            const imageModal = document.getElementById('imageModal');

            // Filter functionality
            filterBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    const filter = this.getAttribute('data-filter');

                    // Update active button
                    filterBtns.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');

                    // Filter items
                    galleryItems.forEach(item => {
                        if (filter === 'all' || item.getAttribute('data-category') === filter) {
                            item.style.display = 'block';
                            setTimeout(() => {
                                item.style.opacity = '1';
                                item.style.transform = 'scale(1)';
                            }, 100);
                        } else {
                            item.style.opacity = '0';
                            item.style.transform = 'scale(0.8)';
                            setTimeout(() => {
                                item.style.display = 'none';
                            }, 300);
                        }
                    });
                });
            });

            // Image modal functionality
            if (imageModal) {
                imageModal.addEventListener('show.bs.modal', function (event) {
                    const button = event.relatedTarget;
                    const imageSrc = button.getAttribute('data-image');
                    const imageTitle = button.getAttribute('data-title');
                    const imageDescription = button.getAttribute('data-description');

                    const modalTitle = imageModal.querySelector('.modal-title');
                    const modalImage = imageModal.querySelector('#modalImage');
                    const modalDescription = imageModal.querySelector('#modalDescription');

                    modalTitle.textContent = imageTitle;
                    modalImage.src = imageSrc;
                    modalImage.alt = imageTitle;
                    modalDescription.textContent = imageDescription || 'No description available.';
                });
            }

            // Add transition effects to gallery items
            galleryItems.forEach(item => {
                item.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
            });
        });
    </script>

    <style>
        .gallery-item {
            position: relative;
            overflow: hidden;
            border-radius: 15px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .gallery-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        .gallery-image {
            transition: transform 0.3s ease;
        }

        .gallery-item:hover .gallery-image {
            transform: scale(1.05);
        }

        .gallery-overlay {
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .gallery-item:hover .gallery-overlay {
            opacity: 1;
        }

        .featured-badge {
            z-index: 10;
            font-size: 0.75rem;
        }
    </style>
</body>
</html>
