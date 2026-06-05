<?php
$page_title = 'Our Teachers - Wafa Schools System';
$active_page = 'teachers';
require_once 'includes/header.php';

$stmt = $pdo->query("SELECT * FROM teachers WHERE status = 1 ORDER BY name");
$teachers = $stmt->fetchAll();
?>

<section class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <h1 class="fw-bold">Our Teachers</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item active">Teachers</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Meet Our Expert Faculty</h2>
            <p class="text-muted">Dedicated professionals committed to student success</p>
        </div>

        <?php if (count($teachers) > 0): ?>
        <div class="row g-4">
            <?php foreach ($teachers as $teacher): ?>
            <div class="col-md-6 col-lg-3">
                <div class="teacher-card h-100">
                    <img src="<?php echo $teacher['photo'] ?: 'assets/images/teacher-placeholder.jpg'; ?>" alt="<?php echo $teacher['name']; ?>" class="teacher-img" onerror="this.src='assets/images/teacher-placeholder.jpg'">
                    <div class="p-3">
                        <h5 class="mb-1"><?php echo $teacher['name']; ?></h5>
                        <p class="text-primary mb-2"><?php echo $teacher['subjects']; ?></p>
                        <p class="text-muted small mb-2"><i class="bi bi-mortarboard"></i> <?php echo $teacher['qualification']; ?></p>
                        <?php if ($teacher['experience']): ?>
                        <p class="text-muted small mb-0"><i class="bi bi-briefcase"></i> <?php echo $teacher['experience']; ?> Experience</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-5">
            <i class="bi bi-person-badge display-1 text-muted"></i>
            <h4 class="mt-3 text-muted">No teachers listed yet</h4>
            <p>Check back later for updates.</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<section class="py-5 bg-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2 class="section-title">Why Our Teachers Stand Out</h2>
                <div class="mt-4">
                    <div class="d-flex mb-4">
                        <div class="flex-shrink-0">
                            <div class="feature-icon bg-primary bg-opacity-10 text-primary">
                                <i class="bi bi-award"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5>Highly Qualified</h5>
                            <p class="mb-0">All teachers hold advanced degrees and specialized certifications in their subjects.</p>
                        </div>
                    </div>
                    <div class="d-flex mb-4">
                        <div class="flex-shrink-0">
                            <div class="feature-icon bg-success bg-opacity-10 text-success">
                                <i class="bi bi-heart"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5>Passionate Educators</h5>
                            <p class="mb-0">Our teachers genuinely care about each student's growth and development.</p>
                        </div>
                    </div>
                    <div class="d-flex">
                        <div class="flex-shrink-0">
                            <div class="feature-icon bg-warning bg-opacity-10 text-warning">
                                <i class="bi bi-lightbulb"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5>Innovative Methods</h5>
                            <p class="mb-0">Using modern teaching techniques and technology for better learning outcomes.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-body p-4 text-center">
                        <h4 class="mb-4">Join Our Team</h4>
                        <p>We are always looking for passionate educators to join our growing team.</p>
                        <div class="row g-3 mt-2">
                            <div class="col-6">
                                <div class="p-3 bg-primary bg-opacity-10 rounded">
                                    <h3 class="text-primary mb-0"><?php echo count($teachers); ?>+</h3>
                                    <small>Teachers</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 bg-success bg-opacity-10 rounded">
                                    <h3 class="text-success mb-0">12+</h3>
                                    <small>Subjects</small>
                                </div>
                            </div>
                        </div>
                        <a href="contact.php" class="btn btn-primary mt-4">Contact for Career Opportunities</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
