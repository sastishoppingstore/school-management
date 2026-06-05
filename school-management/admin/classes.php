<?php
$page_title = 'Classes Management';
$active_menu = 'classes';
require_once __DIR__ . '/includes/header.php';

$action = $_GET['action'] ?? 'list';
$id = intval($_GET['id'] ?? 0);

if ($action === 'delete' && $id > 0) {
    $pdo->prepare("DELETE FROM classes WHERE id = ?")->execute([$id]);
    setFlash('success', 'Class deleted.');
    redirect(ADMIN_URL . 'classes.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $class_name = sanitize($_POST['class_name'] ?? '');
    $section = sanitize($_POST['section'] ?? 'A');
    $capacity = intval($_POST['capacity'] ?? 40);
    $teacher_id = intval($_POST['teacher_id'] ?? 0) ?: null;
    $description = sanitize($_POST['description'] ?? '');

    if ($id > 0) {
        $pdo->prepare("UPDATE classes SET class_name=?, section=?, capacity=?, teacher_id=?, description=? WHERE id=?")
            ->execute([$class_name, $section, $capacity, $teacher_id, $description, $id]);
        setFlash('success', 'Class updated.');
    } else {
        $pdo->prepare("INSERT INTO classes (class_name, section, capacity, teacher_id, description) VALUES (?, ?, ?, ?, ?)")
            ->execute([$class_name, $section, $capacity, $teacher_id, $description]);
        setFlash('success', 'Class added.');
    }
    redirect(ADMIN_URL . 'classes.php');
}

$classes = getClasses();
$teachers_list = $pdo->query("SELECT id, name FROM teachers WHERE status = 1 ORDER BY name")->fetchAll();

$class_edit = null;
if ($action === 'edit' && $id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM classes WHERE id = ?");
    $stmt->execute([$id]);
    $class_edit = $stmt->fetch();
}
?>

<?php if ($action === 'add' || $action === 'edit'): ?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="table-card">
            <div class="card-header"><h5 class="mb-0"><?php echo $action === 'edit' ? 'Edit' : 'Add'; ?> Class</h5></div>
            <div class="card-body p-4">
                <form method="POST">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Class Name *</label>
                            <select name="class_name" class="form-select" required>
                                <?php for ($i = 1; $i <= 12; $i++): ?>
                                <option value="<?php echo $i; ?>" <?php echo ($class_edit['class_name'] ?? '') == $i ? 'selected' : ''; ?>>Class <?php echo $i; ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Section</label>
                            <input type="text" name="section" class="form-control" value="<?php echo $class_edit['section'] ?? 'A'; ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Capacity</label>
                            <input type="number" name="capacity" class="form-control" value="<?php echo $class_edit['capacity'] ?? 40; ?>">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Class Teacher</label>
                            <select name="teacher_id" class="form-select">
                                <option value="">Select Teacher</option>
                                <?php foreach ($teachers_list as $t): ?>
                                <option value="<?php echo $t['id']; ?>" <?php echo ($class_edit['teacher_id'] ?? '') == $t['id'] ? 'selected' : ''; ?>><?php echo $t['name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Description</label>
                            <input type="text" name="description" class="form-control" value="<?php echo $class_edit['description'] ?? ''; ?>">
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Save</button>
                        <a href="classes.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php else: ?>
<div class="table-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">All Classes</h5>
        <a href="classes.php?action=add" class="btn btn-sm btn-success"><i class="bi bi-plus"></i> Add Class</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Class</th><th>Section</th><th>Teacher</th><th>Capacity</th><th>Students</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php foreach ($classes as $c): 
                    $student_count = getCount('students', 'class_id = ' . $c['id'] . ' AND status = 1');
                ?>
                <tr>
                    <td>Class <?php echo $c['class_name']; ?></td>
                    <td><?php echo $c['section']; ?></td>
                    <td><?php echo $c['teacher_name'] ?: '-'; ?></td>
                    <td><?php echo $c['capacity']; ?></td>
                    <td><?php echo $student_count; ?></td>
                    <td>
                        <a href="classes.php?action=edit&id=<?php echo $c['id']; ?>" class="btn btn-sm btn-warning btn-action"><i class="bi bi-pencil"></i></a>
                        <a href="classes.php?action=delete&id=<?php echo $c['id']; ?>" class="btn btn-sm btn-danger btn-action" onclick="return confirm('Delete?')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
