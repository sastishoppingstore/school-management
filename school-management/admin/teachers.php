<?php
$page_title = 'Teachers Management';
$active_menu = 'teachers';
require_once __DIR__ . '/includes/header.php';

$action = $_GET['action'] ?? 'list';
$id = intval($_GET['id'] ?? 0);

if ($action === 'delete' && $id > 0) {
    $pdo->prepare("UPDATE teachers SET status = 0 WHERE id = ?")->execute([$id]);
    setFlash('success', 'Teacher deleted successfully.');
    redirect(ADMIN_URL . 'teachers.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'teacher_id' => $_POST['teacher_id'] ?? generateId('TCH'),
        'name' => sanitize($_POST['name'] ?? ''),
        'email' => sanitize($_POST['email'] ?? ''),
        'phone' => sanitize($_POST['phone'] ?? ''),
        'qualification' => sanitize($_POST['qualification'] ?? ''),
        'experience' => sanitize($_POST['experience'] ?? ''),
        'subjects' => sanitize($_POST['subjects'] ?? ''),
        'address' => sanitize($_POST['address'] ?? ''),
        'salary' => floatval($_POST['salary'] ?? 0),
        'joining_date' => $_POST['joining_date'] ?? date('Y-m-d'),
    ];

    $password = $_POST['password'] ?? '';

    if ($id > 0) {
        $stmt = $pdo->prepare("UPDATE teachers SET teacher_id=?, name=?, email=?, phone=?, qualification=?, experience=?, subjects=?, address=?, salary=?, joining_date=? WHERE id=?");
        $stmt->execute([$data['teacher_id'], $data['name'], $data['email'], $data['phone'], $data['qualification'], $data['experience'], $data['subjects'], $data['address'], $data['salary'], $data['joining_date'], $id]);
        if ($password) {
            $pdo->prepare("UPDATE teachers SET password = ? WHERE id = ?")->execute([password_hash($password, PASSWORD_BCRYPT), $id]);
        }
        setFlash('success', 'Teacher updated successfully.');
    } else {
        $hashed = password_hash($password ?: 'teacher123', PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("INSERT INTO teachers (teacher_id, name, email, password, phone, qualification, experience, subjects, address, salary, joining_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$data['teacher_id'], $data['name'], $data['email'], $hashed, $data['phone'], $data['qualification'], $data['experience'], $data['subjects'], $data['address'], $data['salary'], $data['joining_date']]);
        $id = $pdo->lastInsertId();
        setFlash('success', 'Teacher added successfully. Default password: teacher123');
    }

    if (!empty($_FILES['photo']['name'])) {
        $photo_path = uploadFile($_FILES['photo'], 'uploads/teachers');
        if ($photo_path) {
            $pdo->prepare("UPDATE teachers SET photo = ? WHERE id = ?")->execute([$photo_path, $id]);
        }
    }

    redirect(ADMIN_URL . 'teachers.php');
}

$teacher = null;
if (($action === 'edit' || $action === 'view') && $id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM teachers WHERE id = ?");
    $stmt->execute([$id]);
    $teacher = $stmt->fetch();
}

$search = sanitize($_GET['search'] ?? '');
$sql = "SELECT * FROM teachers WHERE status = 1";
$params = [];
if ($search) {
    $sql .= " AND (name LIKE ? OR teacher_id LIKE ? OR subjects LIKE ?)";
    $params = ["%{$search}%", "%{$search}%", "%{$search}%"];
}
$sql .= " ORDER BY name";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$teachers = $stmt->fetchAll();
?>

<?php if ($action === 'add' || $action === 'edit'): ?>
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="table-card">
            <div class="card-header"><h5 class="mb-0"><?php echo $action === 'edit' ? 'Edit' : 'Add'; ?> Teacher</h5></div>
            <div class="card-body p-4">
                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Teacher ID</label>
                            <input type="text" name="teacher_id" class="form-control" value="<?php echo $teacher['teacher_id'] ?? generateId('TCH'); ?>" readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Full Name *</label>
                            <input type="text" name="name" class="form-control" value="<?php echo $teacher['name'] ?? ''; ?>" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email *</label>
                            <input type="email" name="email" class="form-control" value="<?php echo $teacher['email'] ?? ''; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Password <?php echo $action === 'edit' ? '(Leave blank to keep)' : '(Default: teacher123)'; ?></label>
                            <input type="password" name="password" class="form-control" <?php echo $action === 'add' ? '' : ''; ?>>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Phone</label>
                            <input type="tel" name="phone" class="form-control" value="<?php echo $teacher['phone'] ?? ''; ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Qualification</label>
                            <input type="text" name="qualification" class="form-control" value="<?php echo $teacher['qualification'] ?? ''; ?>" placeholder="M.A., B.Ed.">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Experience</label>
                            <input type="text" name="experience" class="form-control" value="<?php echo $teacher['experience'] ?? ''; ?>" placeholder="5 Years">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Subjects</label>
                            <input type="text" name="subjects" class="form-control" value="<?php echo $teacher['subjects'] ?? ''; ?>" placeholder="Mathematics, Science">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Monthly Salary</label>
                            <input type="number" name="salary" class="form-control" value="<?php echo $teacher['salary'] ?? ''; ?>" step="0.01">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Joining Date</label>
                            <input type="date" name="joining_date" class="form-control" value="<?php echo $teacher['joining_date'] ?? date('Y-m-d'); ?>">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-control" rows="3"><?php echo $teacher['address'] ?? ''; ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Photo</label>
                        <input type="file" name="photo" class="form-control" accept="image/*">
                        <?php if (!empty($teacher['photo'])): ?>
                        <img src="../<?php echo $teacher['photo']; ?>" class="mt-2" style="height:80px; border-radius:8px;">
                        <?php endif; ?>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Save</button>
                        <a href="teachers.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php elseif ($action === 'view' && $teacher): ?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="table-card">
            <div class="card-header d-flex justify-content-between">
                <h5 class="mb-0">Teacher Profile</h5>
                <a href="teachers.php" class="btn btn-sm btn-secondary">Back</a>
            </div>
            <div class="card-body p-4 text-center">
                <img src="../<?php echo $teacher['photo'] ?: 'assets/images/teacher-placeholder.jpg'; ?>" class="rounded-circle mb-3" style="width:120px;height:120px;object-fit:cover;border:3px solid #667eea;">
                <h4><?php echo $teacher['name']; ?></h4>
                <p class="text-muted"><?php echo $teacher['teacher_id']; ?> | <?php echo $teacher['subjects']; ?></p>
                <div class="row text-start mt-4">
                    <div class="col-md-6">
                        <p><strong>Email:</strong> <?php echo $teacher['email']; ?></p>
                        <p><strong>Phone:</strong> <?php echo $teacher['phone'] ?: '-'; ?></p>
                        <p><strong>Qualification:</strong> <?php echo $teacher['qualification'] ?: '-'; ?></p>
                        <p><strong>Experience:</strong> <?php echo $teacher['experience'] ?: '-'; ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Subjects:</strong> <?php echo $teacher['subjects'] ?: '-'; ?></p>
                        <p><strong>Salary:</strong> Rs. <?php echo number_format($teacher['salary'], 2); ?></p>
                        <p><strong>Joining:</strong> <?php echo formatDate($teacher['joining_date']); ?></p>
                    </div>
                </div>
                <p class="text-start"><strong>Address:</strong> <?php echo $teacher['address'] ?: '-'; ?></p>
            </div>
        </div>
    </div>
</div>

<?php else: ?>
<div class="table-card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h5 class="mb-0">All Teachers</h5>
        <div class="d-flex gap-2">
            <form method="GET" class="d-flex gap-2">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search..." value="<?php echo $search; ?>">
                <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search"></i></button>
            </form>
            <a href="teachers.php?action=add" class="btn btn-sm btn-success"><i class="bi bi-plus"></i> Add</a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>ID</th><th>Name</th><th>Subjects</th><th>Phone</th><th>Salary</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php foreach ($teachers as $t): ?>
                <tr>
                    <td><?php echo $t['teacher_id']; ?></td>
                    <td>
                        <img src="../<?php echo $t['photo'] ?: 'assets/images/teacher-placeholder.jpg'; ?>" class="rounded-circle me-2" style="width:35px;height:35px;object-fit:cover;">
                        <?php echo $t['name']; ?>
                    </td>
                    <td><?php echo $t['subjects'] ?: '-'; ?></td>
                    <td><?php echo $t['phone'] ?: '-'; ?></td>
                    <td>Rs. <?php echo number_format($t['salary'], 2); ?></td>
                    <td>
                        <a href="teachers.php?action=view&id=<?php echo $t['id']; ?>" class="btn btn-sm btn-info btn-action"><i class="bi bi-eye"></i></a>
                        <a href="teachers.php?action=edit&id=<?php echo $t['id']; ?>" class="btn btn-sm btn-warning btn-action"><i class="bi bi-pencil"></i></a>
                        <a href="teachers.php?action=delete&id=<?php echo $t['id']; ?>" class="btn btn-sm btn-danger btn-action" onclick="return confirm('Delete?')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($teachers)): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">No teachers found</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
