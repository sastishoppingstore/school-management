<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/functions.php';

$school_name = getSetting('school_name') ?: SITE_NAME;
$school_tagline = getSetting('school_tagline') ?: '';
$school_phone = getSetting('school_phone');
$school_email = getSetting('school_email');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title ?? $school_name); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($school_tagline); ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Top Bar -->
    <div class="top-bar bg-primary text-white py-2">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <small>
                        <i class="bi bi-telephone"></i> <?php echo htmlspecialchars($school_phone); ?>
                        <?php if ($school_email): ?>
                            | <i class="bi bi-envelope"></i> <?php echo htmlspecialchars($school_email); ?>
                        <?php endif; ?>
                    </small>
                </div>
                <div class="col-md-6 text-end">
                    <small>
                        <a href="<?php echo ADMIN_URL; ?>login.php" class="text-white text-decoration-none"><i class="bi bi-lock"></i> Admin</a>
                        <span class="mx-2">|</span>
                        <a href="<?php echo TEACHER_URL; ?>login.php" class="text-white text-decoration-none"><i class="bi bi-person-badge"></i> Teacher</a>
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="bi bi-mortarboard-fill text-primary"></i>
                <span class="text-primary"><?php echo $school_name; ?></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link <?php echo ($active_page ?? '') === 'home' ? 'active' : ''; ?>" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link <?php echo ($active_page ?? '') === 'about' ? 'active' : ''; ?>" href="about.php">About</a></li>
                    <li class="nav-item"><a class="nav-link <?php echo ($active_page ?? '') === 'classes' ? 'active' : ''; ?>" href="classes.php">Classes</a></li>
                    <li class="nav-item"><a class="nav-link <?php echo ($active_page ?? '') === 'admissions' ? 'active' : ''; ?>" href="admissions.php">Admissions</a></li>
                    <li class="nav-item"><a class="nav-link <?php echo ($active_page ?? '') === 'teachers' ? 'active' : ''; ?>" href="teachers.php">Teachers</a></li>
                    <li class="nav-item"><a class="nav-link <?php echo ($active_page ?? '') === 'notices' ? 'active' : ''; ?>" href="notices.php">Notices</a></li>
                    <li class="nav-item"><a class="nav-link <?php echo ($active_page ?? '') === 'results' ? 'active' : ''; ?>" href="results.php">Results</a></li>
                    <li class="nav-item"><a class="nav-link <?php echo ($active_page ?? '') === 'gallery' ? 'active' : ''; ?>" href="gallery.php">Gallery</a></li>
                    <li class="nav-item"><a class="nav-link <?php echo ($active_page ?? '') === 'contact' ? 'active' : ''; ?>" href="contact.php">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>
