<?php
$page_title = 'Contact Us - Wafa Schools System';
$active_page = 'contact';
require_once 'includes/header.php';

$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $subject = sanitize($_POST['subject'] ?? '');
    $message = sanitize($_POST['message'] ?? '');
    
    if (empty($name) || empty($email) || empty($message)) {
        $error = 'Please fill in all required fields.';
    } else {
        // Store in database as a notice or send email
        setFlash('success', 'Thank you for contacting us. We will get back to you soon!');
        $success = true;
    }
}
?>

<section class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <h1 class="fw-bold">Contact Us</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item active">Contact</li>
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
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-envelope"></i> Send us a Message</h5>
                    </div>
                    <div class="card-body p-4">
                        <?php if ($success): ?>
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle"></i> Thank you for contacting us! We will respond shortly.
                        </div>
                        <?php else: ?>
                        <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        <form method="POST" action="" class="needs-validation" novalidate>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Your Name *</label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email Address *</label>
                                    <input type="email" name="email" class="form-control" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Phone Number</label>
                                    <input type="tel" name="phone" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Subject</label>
                                    <input type="text" name="subject" class="form-control">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Message *</label>
                                <textarea name="message" class="form-control" rows="5" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-send"></i> Send Message
                            </button>
                        </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="bi bi-geo-alt"></i> School Address</h5>
                    </div>
                    <div class="card-body">
                        <p><i class="bi bi-building text-primary me-2"></i> <?php echo getSetting('school_name'); ?></p>
                        <p><i class="bi bi-geo-alt text-primary me-2"></i> <?php echo getSetting('school_address'); ?></p>
                        <p><i class="bi bi-telephone text-primary me-2"></i> <?php echo getSetting('school_phone'); ?></p>
                        <p><i class="bi bi-envelope text-primary me-2"></i> <?php echo getSetting('school_email'); ?></p>
                        <p><i class="bi bi-globe text-primary me-2"></i> <?php echo getSetting('school_website'); ?></p>
                    </div>
                </div>

                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0"><i class="bi bi-clock"></i> Office Hours</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled mb-0">
                            <li class="d-flex justify-content-between mb-2">
                                <span>Monday - Friday</span>
                                <strong>9:00 AM - 4:00 PM</strong>
                            </li>
                            <li class="d-flex justify-content-between mb-2">
                                <span>Saturday</span>
                                <strong>9:00 AM - 1:00 PM</strong>
                            </li>
                            <li class="d-flex justify-content-between">
                                <span>Sunday</span>
                                <strong class="text-danger">Closed</strong>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="card shadow-sm">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="bi bi-share"></i> Connect</h5>
                    </div>
                    <div class="card-body text-center">
                        <div class="d-flex justify-content-center gap-3">
                            <a href="#" class="btn btn-primary btn-sm rounded-circle"><i class="bi bi-facebook"></i></a>
                            <a href="#" class="btn btn-info btn-sm rounded-circle text-white"><i class="bi bi-twitter"></i></a>
                            <a href="#" class="btn btn-danger btn-sm rounded-circle"><i class="bi bi-instagram"></i></a>
                            <a href="#" class="btn btn-success btn-sm rounded-circle"><i class="bi bi-whatsapp"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
