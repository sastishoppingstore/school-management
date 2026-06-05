<?php
$page_title = 'Students Management';
$active_menu = 'students';
require_once __DIR__ . '/includes/header.php';

$action = $_GET['action'] ?? 'list';
$id = intval($_GET['id'] ?? 0);

// Handle Delete
if ($action === 'delete' && $id > 0) {
    $pdo->prepare("UPDATE students SET status = 0 WHERE id = ?")->execute([$id]);
    setFlash('success', 'Student deleted successfully.');
    redirect(ADMIN_URL . 'students.php');
}

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'student_id' => $_POST['student_id'] ?? generateId('STU'),
        'name' => sanitize($_POST['name'] ?? ''),
        'father_name' => sanitize($_POST['father_name'] ?? ''),
        'mother_name' => sanitize($_POST['mother_name'] ?? ''),
        'email' => sanitize($_POST['email'] ?? ''),
        'phone' => sanitize($_POST['phone'] ?? ''),
        'dob' => $_POST['dob'] ?? null,
        'gender' => $_POST['gender'] ?? '',
        'address' => sanitize($_POST['address'] ?? ''),
        'class_id' => intval($_POST['class_id'] ?? 0),
        'section' => sanitize($_POST['section'] ?? 'A'),
        'roll_number' => sanitize($_POST['roll_number'] ?? ''),
        'blood_group' => $_POST['blood_group'] ?? '',
        'admission_date' => $_POST['admission_date'] ?? date('Y-m-d'),
    ];

    if ($id > 0) {
        // Update
        $stmt = $pdo->prepare("UPDATE students SET student_id=?, name=?, father_name=?, mother_name=?, email=?, phone=?, dob=?, gender=?, address=?, class_id=?, section=?, roll_number=?, blood_group=?, admission_date=? WHERE id=?");
        $stmt->execute([$data['student_id'], $data['name'], $data['father_name'], $data['mother_name'], $data['email'], $data['phone'], $data['dob'], $data['gender'], $data['address'], $data['class_id'], $data['section'], $data['roll_number'], $data['blood_group'], $data['admission_date'], $id]);
        setFlash('success', 'Student updated successfully.');
    } else {
        // Insert
        $stmt = $pdo->prepare("INSERT INTO students (student_id, name, father_name, mother_name, email, phone, dob, gender, address, class_id, section, roll_number, blood_group, admission_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$data['student_id'], $data['name'], $data['father_name'], $data['mother_name'], $data['email'], $data['phone'], $data['dob'], $data['gender'], $data['address'], $data['class_id'], $data['section'], $data['roll_number'], $data['blood_group'], $data['admission_date']]);
        $id = $pdo->lastInsertId();
        setFlash('success', 'Student added successfully.');
    }

    // Handle photo upload
    if (!empty($_FILES['photo']['name'])) {
        $photo_path = uploadFile($_FILES['photo'], 'uploads/students');
        if ($photo_path) {
            $pdo->prepare("UPDATE students SET photo = ? WHERE id = ?")->execute([$photo_path, $id]);
        }
    }

    redirect(ADMIN_URL . 'students.php');
}

$classes = getClasses();
$student = null;

if (($action === 'edit' || $action === 'view') && $id > 0) {
    $stmt = $pdo->prepare("SELECT s.*, c.class_name FROM students s LEFT JOIN classes c ON s.class_id = c.id WHERE s.id = ?");
    $stmt->execute([$id]);
    $student = $stmt->fetch();
}

// List students
$class_filter = intval($_GET['class'] ?? 0);
$search = sanitize($_GET['search'] ?? '');

$sql = "SELECT s.*, c.class_name FROM students s LEFT JOIN classes c ON s.class_id = c.id WHERE s.status = 1";
$params = [];

if ($class_filter > 0) {
    $sql .= " AND s.class_id = ?";
    $params[] = $class_filter;
}
if ($search) {
    $sql .= " AND (s.name LIKE ? OR s.student_id LIKE ? OR s.phone LIKE ?)";
    $params[] = "%{$search}%";
    $params[] = "%{$search}%";
    $params[] = "%{$search}%";
}

$sql .= " ORDER BY s.name";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$students = $stmt->fetchAll();
?>

<?php if ($action === 'add' || $action === 'edit'): ?>
<!-- Add/Edit Form -->
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="table-card">
            <div class="card-header">
                <h5 class="mb-0"><?php echo $action === 'edit' ? 'Edit' : 'Add'; ?> Student</h5>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Student ID</label>
                            <input type="text" name="student_id" class="form-control" value="<?php echo $student['student_id'] ?? generateId('STU'); ?>" readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Full Name *</label>
                            <input type="text" name="name" class="form-control" value="<?php echo $student['name'] ?? ''; ?>" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Father's Name</label>
                            <input type="text" name="father_name" class="form-control" value="<?php echo $student['father_name'] ?? ''; ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Mother's Name</label>
                            <input type="text" name="mother_name" class="form-control" value="<?php echo $student['mother_name'] ?? ''; ?>">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="<?php echo $student['email'] ?? ''; ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Phone</label>
                            <input type="tel" name="phone" class="form-control" value="<?php echo $student['phone'] ?? ''; ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Date of Birth</label>
                            <input type="date" name="dob" class="form-control" value="<?php echo $student['dob'] ?? ''; ?>">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Gender</label>
                            <select name="gender" class="form-select">
                                <option value="">Select</option>
                                <option value="Male" <?php echo ($student['gender'] ?? '') === 'Male' ? 'selected' : ''; ?>>Male</option>
                                <option value="Female" <?php echo ($student['gender'] ?? '') === 'Female' ? 'selected' : ''; ?>>Female</option>
                                <option value="Other" <?php echo ($student['gender'] ?? '') === 'Other' ? 'selected' : ''; ?>>Other</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Blood Group</label>
                            <select name="blood_group" class="form-select">
                                <option value="">Select</option>
                                <option value="A+" <?php echo ($student['blood_group'] ?? '') === 'A+' ? 'selected' : ''; ?>>A+</option>
                                <option value="A-" <?php echo ($student['blood_group'] ?? '') === 'A-' ? 'selected' : ''; ?>>A-</option>
                                <option value="B+" <?php echo ($student['blood_group'] ?? '') === 'B+' ? 'selected' : ''; ?>>B+</option>
                                <option value="B-" <?php echo ($student['blood_group'] ?? '') === 'B-' ? 'selected' : ''; ?>>B-</option>
                                <option value="AB+" <?php echo ($student['blood_group'] ?? '') === 'AB+' ? 'selected' : ''; ?>>AB+</option>
                                <option value="AB-" <?php echo ($student['blood_group'] ?? '') === 'AB-' ? 'selected' : ''; ?>>AB-</option>
                                <option value="O+" <?php echo ($student['blood_group'] ?? '') === 'O+' ? 'selected' : ''; ?>>O+</option>
                                <option value="O-" <?php echo ($student['blood_group'] ?? '') === 'O-' ? 'selected' : ''; ?>>O-</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Admission Date</label>
                            <input type="date" name="admission_date" class="form-control" value="<?php echo $student['admission_date'] ?? date('Y-m-d'); ?>">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Class *</label>
                            <select name="class_id" class="form-select" required>
                                <option value="">Select Class</option>
                                <?php foreach ($classes as $cls): ?>
                                <option value="<?php echo $cls['id']; ?>" <?php echo ($student['class_id'] ?? '') == $cls['id'] ? 'selected' : ''; ?>>Class <?php echo $cls['class_name']; ?> (Sec <?php echo $cls['section']; ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Section</label>
                            <input type="text" name="section" class="form-control" value="<?php echo $student['section'] ?? 'A'; ?>">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Roll Number</label>
                            <input type="text" name="roll_number" class="form-control" value="<?php echo $student['roll_number'] ?? ''; ?>">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-control" rows="3"><?php echo $student['address'] ?? ''; ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Photo</label>
                        <input type="file" name="photo" class="form-control" accept="image/*">
                        <?php if (!empty($student['photo'])): ?>
                        <img src="../<?php echo $student['photo']; ?>" class="mt-2" style="height:80px; border-radius:8px;">
                        <?php endif; ?>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Save</button>
                        <a href="students.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php elseif ($action === 'view' && $student): ?>
<!-- View Student -->
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="table-card">
            <div class="card-header d-flex justify-content-between">
                <h5 class="mb-0">Student Profile</h5>
                <a href="students.php" class="btn btn-sm btn-secondary">Back</a>
            </div>
            <div class="card-body p-4 text-center">
                <img src="../<?php echo $student['photo'] ?: 'assets/images/student-placeholder.jpg'; ?>" class="rounded-circle mb-3" style="width:120px;height:120px;object-fit:cover;border:3px solid #667eea;">
                <h4><?php echo $student['name']; ?></h4>
                <p class="text-muted"><?php echo $student['student_id']; ?> | Class <?php echo $student['class_name']; ?> (Sec <?php echo $student['section']; ?>)</p>
                <div class="row text-start mt-4">
                    <div class="col-md-6">
                        <p><strong>Father:</strong> <?php echo $student['father_name'] ?: '-'; ?></p>
                        <p><strong>Mother:</strong> <?php echo $student['mother_name'] ?: '-'; ?></p>
                        <p><strong>Phone:</strong> <?php echo $student['phone'] ?: '-'; ?></p>
                        <p><strong>Email:</strong> <?php echo $student['email'] ?: '-'; ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>DOB:</strong> <?php echo formatDate($student['dob']); ?></p>
                        <p><strong>Gender:</strong> <?php echo $student['gender']; ?></p>
                        <p><strong>Blood Group:</strong> <?php echo $student['blood_group'] ?: '-'; ?></p>
                        <p><strong>Admission:</strong> <?php echo formatDate($student['admission_date']); ?></p>
                    </div>
                </div>
                <p class="text-start"><strong>Address:</strong> <?php echo $student['address'] ?: '-'; ?></p>
            </div>
        </div>
    </div>
</div>

<?php else: ?>
<!-- List Students -->
<div class="table-card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h5 class="mb-0">All Students</h5>
        <div class="d-flex gap-2">
            <form method="GET" class="d-flex gap-2">
                <select name="class" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Classes</option>
                    <?php foreach ($classes as $cls): ?>
                    <option value="<?php echo $cls['id']; ?>" <?php echo $class_filter == $cls['id'] ? 'selected' : ''; ?>>Class <?php echo $cls['class_name']; ?> (<?php echo $cls['section']; ?>)</option>
                    <?php endforeach; ?>
                </select>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search..." value="<?php echo $search; ?>">
                <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search"></i></button>
            </form>
            <a href="students.php?action=add" class="btn btn-sm btn-success"><i class="bi bi-plus"></i> Add Student</a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Class</th>
                    <th>Phone</th>
                    <th>Admission</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $s): ?>
                <tr>
                    <td><?php echo $s['student_id']; ?></td>
                    <td>
                        <img src="../<?php echo $s['photo'] ?: 'assets/images/student-placeholder.jpg'; ?>" class="rounded-circle me-2" style="width:35px;height:35px;object-fit:cover;">
                        <?php echo $s['name']; ?>
                    </td>
                    <td>Class <?php echo $s['class_name']; ?> (<?php echo $s['section']; ?>)</td>
                    <td><?php echo $s['phone'] ?: '-'; ?></td>
                    <td><?php echo formatDate($s['admission_date']); ?></td>
                    <td>
                        <a href="students.php?action=view&id=<?php echo $s['id']; ?>" class="btn btn-sm btn-info btn-action"><i class="bi bi-eye"></i></a>
                        <a href="students.php?action=edit&id=<?php echo $s['id']; ?>" class="btn btn-sm btn-warning btn-action"><i class="bi bi-pencil"></i></a>
                        <a href="students.php?action=delete&id=<?php echo $s['id']; ?>" class="btn btn-sm btn-danger btn-action" onclick="return confirm('Delete this student?')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($students)): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">No students found</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
