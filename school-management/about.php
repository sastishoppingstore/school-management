<?php
$page_title = 'About Us - Wafa Schools System';
$active_page = 'about';
require_once 'includes/header.php';
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <h1 class="fw-bold">About Our School</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item active">About Us</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                <h2 class="section-title">Welcome to <?php echo getSetting('school_name'); ?></h2>
                <p class="lead"><?php echo getSetting('school_tagline'); ?></p>
                <p><?php echo getSetting('home_about_text'); ?></p>
                
                <h4 class="mt-4 mb-3">Our Vision</h4>
                <p>To be a leading educational institution that nurtures young minds to become responsible global citizens with strong character, academic excellence, and a passion for lifelong learning.</p>
                
                <h4 class="mt-4 mb-3">Our Mission</h4>
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i> Provide quality education that meets international standards</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i> Foster holistic development through academics, sports, and arts</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i> Create a safe and inclusive learning environment</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i> Develop critical thinking and problem-solving skills</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i> Instill moral values and social responsibility</li>
                </ul>

                <h4 class="mt-4 mb-3">Our Facilities</h4>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="feature-card">
                            <div class="feature-icon bg-primary bg-opacity-10 text-primary">
                                <i class="bi bi-book"></i>
                            </div>
                            <h5>Library</h5>
                            <p class="mb-0">Well-stocked library with 10,000+ books, journals, and digital resources.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="feature-card">
                            <div class="feature-icon bg-success bg-opacity-10 text-success">
                                <i class="bi bi-laptop"></i>
                            </div>
                            <h5>Computer Lab</h5>
                            <p class="mb-0">Modern computer lab with high-speed internet and latest software.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="feature-card">
                            <div class="feature-icon bg-warning bg-opacity-10 text-warning">
                                <i class="bi bi-flask"></i>
                            </div>
                            <h5>Science Labs</h5>
                            <p class="mb-0">Physics, Chemistry, and Biology labs with modern equipment.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="feature-card">
                            <div class="feature-icon bg-info bg-opacity-10 text-info">
                                <i class="bi bi-trophy"></i>
                            </div>
                            <h5>Sports Complex</h5>
                            <p class="mb-0">Indoor and outdoor sports facilities for all-round development.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-info-circle"></i> School Information</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled mb-0">
                            <li class="mb-3">
                                <strong><i class="bi bi-building text-primary me-2"></i> School Name</strong><br>
                                <?php echo getSetting('school_name'); ?>
                            </li>
                            <li class="mb-3">
                                <strong><i class="bi bi-geo-alt text-primary me-2"></i> Address</strong><br>
                                <?php echo getSetting('school_address'); ?>
                            </li>
                            <li class="mb-3">
                                <strong><i class="bi bi-telephone text-primary me-2"></i> Phone</strong><br>
                                <?php echo getSetting('school_phone'); ?>
                            </li>
                            <li class="mb-3">
                                <strong><i class="bi bi-envelope text-primary me-2"></i> Email</strong><br>
                                <?php echo getSetting('school_email'); ?>
                            </li>
                            <li class="mb-3">
                                <strong><i class="bi bi-globe text-primary me-2"></i> Website</strong><br>
                                <?php echo getSetting('school_website'); ?>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="card shadow-sm">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="bi bi-clock"></i> School Timings</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2"><strong>Summer:</strong> 7:30 AM - 1:30 PM</li>
                            <li class="mb-2"><strong>Winter:</strong> 8:30 AM - 2:30 PM</li>
                            <li><strong>Office:</strong> 9:00 AM - 4:00 PM</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
