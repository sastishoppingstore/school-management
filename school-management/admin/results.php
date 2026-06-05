<?php
$page_title = 'Results Management';
$active_menu = 'results';
require_once __DIR__ . '/includes/header.php';

// Ensure results table exists
$pdo->exec("CREATE TABLE IF NOT EXISTS results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    exam_name VARCHAR(200) NOT NULL,
    class_name VARCHAR(50),
    session VARCHAR(20),
    student_name VARCHAR(100) NOT NULL,
    roll_number VARCHAR(30),
    total_marks INT,
    obtained_marks INT,
    percentage DECIMAL(5,2),
    position INT,
    grade VARCHAR(10),
    status TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB");

$action = $_GET['action'] ?? 'list';
$id = intval($_GET['id'] ?? 0);

// Delete
if ($action === 'delete' && $id > 0) {
    $pdo->prepare("DELETE FROM results WHERE id = ?")->execute([$id]);
    setFlash('success', 'Result deleted.');
    redirect(ADMIN_URL . 'results.php');
}

// Delete entire exam
if ($action === 'delete_exam' && !empty($_GET['exam'])) {
    $pdo->prepare("DELETE FROM results WHERE exam_name = ? AND session = ?")->execute([
        sanitize($_GET['exam']), sanitize($_GET['session'] ?? '')
    ]);
    setFlash('success', 'Exam results deleted.');
    redirect(ADMIN_URL . 'results.php');
}

// Add single result
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_result'])) {
    $exam_name    = sanitize($_POST['exam_name'] ?? '');
    $class_name   = sanitize($_POST['class_name'] ?? '');
    $session      = sanitize($_POST['session'] ?? date('Y'));
    $student_name = sanitize($_POST['student_name'] ?? '');
    $roll_number  = sanitize($_POST['roll_number'] ?? '');
    $total_marks  = intval($_POST['total_marks'] ?? 0);
    $obtained_marks = intval($_POST['obtained_marks'] ?? 0);
    $percentage   = $total_marks > 0 ? round(($obtained_marks / $total_marks) * 100, 2) : 0;
    $position     = intval($_POST['position'] ?? 0) ?: null;
    $grade        = sanitize($_POST['grade'] ?? '');

    if ($id > 0) {
        $pdo->prepare("UPDATE results SET exam_name=?,class_name=?,session=?,student_name=?,roll_number=?,total_marks=?,obtained_marks=?,percentage=?,position=?,grade=? WHERE id=?")
            ->execute([$exam_name,$class_name,$session,$student_name,$roll_number,$total_marks,$obtained_marks,$percentage,$position,$grade,$id]);
        setFlash('success', 'Result updated.');
    } else {
        $pdo->prepare("INSERT INTO results (exam_name,class_name,session,student_name,roll_number,total_marks,obtained_marks,percentage,position,grade) VALUES (?,?,?,?,?,?,?,?,?,?)")
            ->execute([$exam_name,$class_name,$session,$student_name,$roll_number,$total_marks,$obtained_marks,$percentage,$position,$grade]);
        setFlash('success', 'Result added.');
    }
    redirect(ADMIN_URL . 'results.php');
}

// Bulk CSV upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_csv'])) {
    $exam_name  = sanitize($_POST['bulk_exam_name'] ?? '');
    $class_name = sanitize($_POST['bulk_class_name'] ?? '');
    $session    = sanitize($_POST['bulk_session'] ?? date('Y'));

    if (!empty($_FILES['csv_file']['name']) && $_FILES['csv_file']['error'] === UPLOAD_ERR_OK) {
        $handle = fopen($_FILES['csv_file']['tmp_name'], 'r');
        $header = fgetcsv($handle); // skip header row
        $count = 0;
        $stmt = $pdo->prepare("INSERT INTO results (exam_name,class_name,session,student_name,roll_number,total_marks,obtained_marks,percentage,position,grade) VALUES (?,?,?,?,?,?,?,?,?,?)");
        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) < 4) continue;
            $sname   = trim($row[0] ?? '');
            $roll    = trim($row[1] ?? '');
            $total   = intval($row[2] ?? 0);
            $obtained = intval($row[3] ?? 0);
            $pct     = $total > 0 ? round(($obtained / $total) * 100, 2) : 0;
            $pos     = intval($row[4] ?? 0) ?: null;
            $grade   = trim($row[5] ?? '');
            if ($sname) {
                $stmt->execute([$exam_name,$class_name,$session,$sname,$roll,$total,$obtained,$pct,$pos,$grade]);
                $count++;
            }
        }
        fclose($handle);
        // Auto-assign positions by percentage if not provided
        $pdo->prepare("SET @pos := 0")->execute();
        $pdo->prepare("UPDATE results SET position = (@pos := @pos + 1) WHERE exam_name = ? AND session = ? AND (position IS NULL OR position = 0) ORDER BY percentage DESC")
            ->execute([$exam_name, $session]);
        setFlash('success', "Uploaded $count results successfully.");
    } else {
        setFlash('error', 'Please select a valid CSV file.');
    }
    redirect(ADMIN_URL . 'results.php');
}

$result_edit = null;
if ($action === 'edit' && $id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM results WHERE id = ?");
    $stmt->execute([$id]);
    $result_edit = $stmt->fetch();
}

// Filters
$filter_exam    = sanitize($_GET['exam'] ?? '');
$filter_session = sanitize($_GET['session'] ?? '');
$filter_class   = sanitize($_GET['class'] ?? '');

$sql = "SELECT * FROM results WHERE 1=1";
$params = [];
if ($filter_exam)    { $sql .= " AND exam_name = ?"; $params[] = $filter_exam; }
if ($filter_session) { $sql .= " AND session = ?";   $params[] = $filter_session; }
if ($filter_class)   { $sql .= " AND class_name = ?"; $params[] = $filter_class; }
$sql .= " ORDER BY session DESC, exam_name, position, percentage DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$results = $stmt->fetchAll();

// Distinct exams for filter
$exams    = $pdo->query("SELECT DISTINCT exam_name FROM results ORDER BY exam_name")->fetchAll(PDO::FETCH_COLUMN);
$sessions = $pdo->query("SELECT DISTINCT session FROM results ORDER BY session DESC")->fetchAll(PDO::FETCH_COLUMN);
$classes  = $pdo->query("SELECT DISTINCT class_name FROM results WHERE class_name != '' ORDER BY class_name")->fetchAll(PDO::FETCH_COLUMN);
?>

<?php if ($action === 'add' || $action === 'edit'): ?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="table-card">
            <div class="card-header"><h5 class="mb-0"><?php echo $action === 'edit' ? 'Edit' : 'Add'; ?> Result</h5></div>
            <div class="card-body p-4">
                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Exam Name *</label>
                            <input type="text" name="exam_name" class="form-control" value="<?php echo $result_edit['exam_name'] ?? ''; ?>" placeholder="Annual Exam 2025" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Class</label>
                            <input type="text" name="class_name" class="form-control" value="<?php echo $result_edit['class_name'] ?? ''; ?>" placeholder="10">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Session/Year</label>
                            <input type="text" name="session" class="form-control" value="<?php echo $result_edit['session'] ?? date('Y'); ?>">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Student Name *</label>
                            <input type="text" name="student_name" class="form-control" value="<?php echo $result_edit['student_name'] ?? ''; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Roll Number</label>
                            <input type="text" name="roll_number" class="form-control" value="<?php echo $result_edit['roll_number'] ?? ''; ?>">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Total Marks</label>
                            <input type="number" name="total_marks" class="form-control" value="<?php echo $result_edit['total_marks'] ?? ''; ?>">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Obtained Marks</label>
                            <input type="number" name="obtained_marks" class="form-control" value="<?php echo $result_edit['obtained_marks'] ?? ''; ?>">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Position</label>
                            <input type="number" name="position" class="form-control" value="<?php echo $result_edit['position'] ?? ''; ?>" placeholder="1">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Grade</label>
                            <input type="text" name="grade" class="form-control" value="<?php echo $result_edit['grade'] ?? ''; ?>" placeholder="A+">
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" name="save_result" class="btn btn-primary"><i class="bi bi-save"></i> Save</button>
                        <a href="results.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php else: ?>
<div class="row g-4 mb-4">
    <!-- Bulk CSV Upload -->
    <div class="col-lg-5">
        <div class="table-card h-100">
            <div class="card-header"><h5 class="mb-0"><i class="bi bi-upload"></i> Bulk Upload via CSV</h5></div>
            <div class="card-body p-4">
                <p class="text-muted small">CSV columns: <code>Student Name, Roll No, Total Marks, Obtained Marks, Position (optional), Grade (optional)</code></p>
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Exam Name *</label>
                        <input type="text" name="bulk_exam_name" class="form-control" placeholder="Annual Exam 2025" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Class</label>
                            <input type="text" name="bulk_class_name" class="form-control" placeholder="10">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Session/Year</label>
                            <input type="text" name="bulk_session" class="form-control" value="<?php echo date('Y'); ?>">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">CSV File *</label>
                        <input type="file" name="csv_file" class="form-control" accept=".csv" required>
                    </div>
                    <button type="submit" name="upload_csv" class="btn btn-success w-100"><i class="bi bi-cloud-upload"></i> Upload Results</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Add Single Result -->
    <div class="col-lg-7">
        <div class="table-card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-list-check"></i> All Results</h5>
                <a href="results.php?action=add" class="btn btn-sm btn-success"><i class="bi bi-plus"></i> Add Single</a>
            </div>
            <div class="card-body p-3">
                <form method="GET" class="row g-2 mb-3">
                    <div class="col-md-4">
                        <select name="exam" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">All Exams</option>
                            <?php foreach ($exams as $e): ?>
                            <option value="<?php echo htmlspecialchars($e); ?>" <?php echo $filter_exam === $e ? 'selected' : ''; ?>><?php echo $e; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <select name="session" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">All Sessions</option>
                            <?php foreach ($sessions as $s): ?>
                            <option value="<?php echo htmlspecialchars($s); ?>" <?php echo $filter_session === $s ? 'selected' : ''; ?>><?php echo $s; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <select name="class" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">All Classes</option>
                            <?php foreach ($classes as $c): ?>
                            <option value="<?php echo htmlspecialchars($c); ?>" <?php echo $filter_class === $c ? 'selected' : ''; ?>>Class <?php echo $c; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </form>
                <div class="table-responsive" style="max-height:350px;overflow-y:auto;">
                    <table class="table table-sm table-hover mb-0">
                        <thead class="table-light sticky-top">
                            <tr><th>Pos</th><th>Name</th><th>Exam</th><th>%</th><th>Grade</th><th></th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($results as $r): 
                                $pos_badge = 'light text-dark';
                                if ((int) $r['position'] === 1) {
                                    $pos_badge = 'warning';
                                } elseif ((int) $r['position'] === 2) {
                                    $pos_badge = 'secondary';
                                } elseif ((int) $r['position'] === 3) {
                                    $pos_badge = 'danger';
                                }
                            ?>
                            <tr>
                                <td><?php echo $r['position'] ? '<span class="badge bg-' . $pos_badge . '">' . $r['position'] . '</span>' : '-'; ?></td>
                                <td><?php echo $r['student_name']; ?></td>
                                <td><small><?php echo $r['exam_name']; ?> (<?php echo $r['session']; ?>)</small></td>
                                <td><?php echo $r['percentage']; ?>%</td>
                                <td><?php echo $r['grade'] ?: '-'; ?></td>
                                <td>
                                    <a href="results.php?action=edit&id=<?php echo $r['id']; ?>" class="btn btn-xs btn-warning" style="padding:2px 6px;font-size:11px;"><i class="bi bi-pencil"></i></a>
                                    <a href="results.php?action=delete&id=<?php echo $r['id']; ?>" class="btn btn-xs btn-danger" style="padding:2px 6px;font-size:11px;" onclick="return confirm('Delete?')"><i class="bi bi-trash"></i></a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($results)): ?>
                            <tr><td colspan="6" class="text-center text-muted py-3">No results found</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
