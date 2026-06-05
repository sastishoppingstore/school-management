<?php
$page_title = 'Admissions - Wafa Schools System';
$active_page = 'admissions';
require_once 'includes/header.php';

$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $student_name = sanitize($_POST['student_name'] ?? '');
        $father_name = sanitize($_POST['father_name'] ?? '');
        $mother_name = sanitize($_POST['mother_name'] ?? '');
        $dob = $_POST['dob'] ?? null;
        $gender = $_POST['gender'] ?? '';
        $phone = sanitize($_POST['phone'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $address = sanitize($_POST['address'] ?? '');
        $applying_for_class = $_POST['applying_for_class'] ?? '';
        $previous_school = sanitize($_POST['previous_school'] ?? '');

        if (empty($student_name) || empty($phone) || empty($applying_for_class)) {
            $error = 'Please fill in all required fields.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO admissions (student_name, father_name, mother_name, dob, gender, phone, email, address, applying_for_class, previous_school, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending')");
            $stmt->execute([$student_name, $father_name, $mother_name, $dob, $gender, $phone, $email, $address, $applying_for_class, $previous_school]);
            $success = true;
        }
    } catch (Exception $e) {
        $error = 'Error submitting application. Please try again.';
    }
}
?>

<section class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <h1 class="fw-bold">Admission Inquiry</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item active">Admissions</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <h5><i class="bi bi-check-circle"></i> Application Submitted Successfully!</h5>
            <p>Thank you for your interest. Our admission team will contact you soon.</p>
            <a href="index.php" class="btn btn-primary mt-2">Back to Home</a>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php else: ?>
        <div class="row g-5">
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-journal-plus"></i> Online Admission Form</h5>
                    </div>
                    <div class="card-body p-4">
                        <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <form method="POST" action="" class="needs-validation" novalidate>
                            <h6 class="text-primary mb-3">Student Information</h6>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Student Name *</label>
                                    <input type="text" name="student_name" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Date of Birth</label>
                                    <input type="date" name="dob" class="form-control">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Gender</label>
                                    <select name="gender" class="form-select">
                                        <option value="">Select</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Applying For Class *</label>
                                    <select name="applying_for_class" class="form-select" required>
                                        <option value="">Select Class</option>
                                        <?php for ($i = 1; $i <= 12; $i++): ?>
                                        <option value="<?php echo $i; ?>">Class <?php echo $i; ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                            </div>

                            <h6 class="text-primary mb-3 mt-3">Parent Information</h6>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Father's Name</label>
                                    <input type="text" name="father_name" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Mother's Name</label>
                                    <input type="text" name="mother_name" class="form-control">
                                </div>
                            </div>

                            <h6 class="text-primary mb-3 mt-3">Contact Information</h6>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Phone Number *</label>
                                    <input type="tel" name="phone" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email Address</label>
                                    <input type="email" name="email" class="form-control">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Address</label>
                                <textarea name="address" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Previous School (if any)</label>
                                <input type="text" name="previous_school" class="form-control">
                            </div>

                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-send"></i> Submit Application
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="bi bi-info-circle"></i> Admission Information</h5>
                    </div>
                    <div class="card-body">
                        <h6>Session: <?php echo date('Y') . '-' . (date('Y') + 1); ?></h6>
                        <hr>
                        <p><strong>Required Documents:</strong></p>
                        <ul>
                            <li>Birth Certificate</li>
                            <li>Previous School TC</li>
                            <li>Report Card</li>
                            <li>Passport Size Photos (4)</li>
                            <li>Aadhar Card Copy</li>
                            <li>Address Proof</li>
                        </ul>
                    </div>
                </div>

                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0"><i class="bi bi-calendar"></i> Important Dates</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2"><i class="bi bi-check2 text-success"></i> Form Submission: Open</li>
                            <li class="mb-2"><i class="bi bi-check2 text-success"></i> Entrance Test: March</li>
                            <li class="mb-2"><i class="bi bi-check2 text-success"></i> Results: April</li>
                            <li><i class="bi bi-check2 text-success"></i> Admission: April-May</li>
                        </ul>
                    </div>
                </div>

                <div class="alert alert-info">
                    <h6><i class="bi bi-telephone"></i> Need Help?</h6>
                    <p class="mb-1">Call us at: <?php echo getSetting('school_phone'); ?></p>
                    <p class="mb-0">Email: <?php echo getSetting('school_email'); ?></p>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
