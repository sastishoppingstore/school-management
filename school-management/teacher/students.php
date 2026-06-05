<?php
$page_title = 'My Students';
$active_menu = 'students';
require_once __DIR__ . '/includes/header.php';

$teacher_id = $_SESSION['teacher_id'];

// Get assigned classes
$stmt = $pdo->prepare("SELECT c.* FROM classes c WHERE c.teacher_id = ? ORDER BY c.class_name");
$stmt->execute([$teacher_id]);
$my_classes = $stmt->fetchAll();

// Show all students from assigned classes or all classes
$class_id = intval($_GET['class'] ?? 0);
$classes = getClasses();

$students = [];
if ($class_id > 0) {
    $stmt = $pdo->prepare("SELECT s.*, c.class_name FROM students s LEFT JOIN classes c ON s.class_id = c.id WHERE s.class_id = ? AND s.status = 1 ORDER BY s.roll_number, s.name");
    $stmt->execute([$class_id]);
    $students = $stmt->fetchAll();
}
?>

<div class="dashboard-card">
    <h5 class="mb-4"><i class="bi bi-people"></i> Student List</h5>
    
    <form method="GET" class="row g-3 mb-4">
        <div class="col-md-4">
            <label class="form-label">Select Class</label>
            <select name="class" class="form-select" onchange="this.form.submit()">
                <option value="">Choose Class</option>
                <?php foreach ($classes as $c): ?>
                <option value="<?php echo $c['id']; ?>" <?php echo $class_id == $c['id'] ? 'selected' : ''; ?>>
                    Class <?php echo $c['class_name']; ?> (Sec <?php echo $c['section']; ?>)
                </option>
                <?php endforeach; ?>
            </select>
        </div>
    </form>

    <?php if ($class_id > 0): ?>
        <?php if (count($students) > 0): ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Roll #</th>
                        <th>Photo</th>
                        <th>Name</th>
                        <th>Father</th>
                        <th>Phone</th>
                        <th>Gender</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $s): ?>
                    <tr>
                        <td><?php echo $s['roll_number'] ?: '-'; ?></td>
                        <td>
                            <img src="../<?php echo $s['photo'] ?: 'assets/images/student-placeholder.jpg'; ?>" class="rounded-circle" style="width:40px;height:40px;object-fit:cover;">
                        </td>
                        <td><?php echo $s['name']; ?></td>
                        <td><?php echo $s['father_name'] ?: '-'; ?></td>
                        <td><?php echo $s['phone'] ?: '-'; ?></td>
                        <td><?php echo $s['gender'] ?: '-'; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="alert alert-info">No students in this class.</div>
        <?php endif; ?>
    <?php else: ?>
        <div class="alert alert-info">Please select a class to view students.</div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
