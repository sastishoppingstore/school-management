<?php
$page_title = 'Attendance Management';
$active_menu = 'attendance';
require_once __DIR__ . '/includes/header.php';

$class_id = intval($_GET['class'] ?? 0);
$date = $_GET['date'] ?? date('Y-m-d');
$classes = getClasses();

// Save attendance
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['attendance'])) {
    foreach ($_POST['attendance'] as $student_id => $status) {
        $remarks = sanitize($_POST['remarks'][$student_id] ?? '');
        
        // Upsert attendance
        $check = $pdo->prepare("SELECT id FROM attendance WHERE student_id = ? AND date = ?");
        $check->execute([$student_id, $date]);
        
        if ($check->fetch()) {
            $pdo->prepare("UPDATE attendance SET status = ?, remarks = ?, marked_by = ? WHERE student_id = ? AND date = ?")
                ->execute([$status, $remarks, $_SESSION['admin_id'] ?? 0, $student_id, $date]);
        } else {
            $pdo->prepare("INSERT INTO attendance (student_id, class_id, date, status, remarks, marked_by) VALUES (?, ?, ?, ?, ?, ?)")
                ->execute([$student_id, $class_id, $date, $status, $remarks, $_SESSION['admin_id'] ?? 0]);
        }
    }
    setFlash('success', 'Attendance saved successfully.');
    redirect(ADMIN_URL . "attendance.php?class={$class_id}&date={$date}");
}

$students = [];
$existing_attendance = [];

if ($class_id > 0) {
    $students = getStudentsByClass($class_id);
    
    // Get existing attendance
    $stmt = $pdo->prepare("SELECT * FROM attendance WHERE class_id = ? AND date = ?");
    $stmt->execute([$class_id, $date]);
    foreach ($stmt->fetchAll() as $att) {
        $existing_attendance[$att['student_id']] = $att;
    }
}

// Monthly summary
$month = $_GET['month'] ?? date('m');
$year = $_GET['year'] ?? date('Y');
$summary = [];
if ($class_id > 0) {
    $stmt = $pdo->prepare("SELECT 
        s.name, s.roll_number,
        COUNT(CASE WHEN a.status = 'Present' THEN 1 END) as present,
        COUNT(CASE WHEN a.status = 'Absent' THEN 1 END) as absent,
        COUNT(CASE WHEN a.status = 'Late' THEN 1 END) as late,
        COUNT(CASE WHEN a.status = 'Leave' THEN 1 END) as leave_count
        FROM students s
        LEFT JOIN attendance a ON s.id = a.student_id AND MONTH(a.date) = ? AND YEAR(a.date) = ?
        WHERE s.class_id = ? AND s.status = 1
        GROUP BY s.id ORDER BY s.roll_number");
    $stmt->execute([$month, $year, $class_id]);
    $summary = $stmt->fetchAll();
}
?>

<div class="row g-4">
    <!-- Mark Attendance -->
    <div class="col-12">
        <div class="table-card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-calendar-check"></i> Mark Attendance</h5>
            </div>
            <div class="card-body p-4">
                <form method="GET" class="row g-3 mb-4">
                    <input type="hidden" name="month" value="<?php echo $month; ?>">
                    <input type="hidden" name="year" value="<?php echo $year; ?>">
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
                    <div class="col-md-3">
                        <label class="form-label">Date</label>
                        <input type="date" name="date" class="form-control" value="<?php echo $date; ?>" onchange="this.form.submit()">
                    </div>
                </form>

                <?php if ($class_id > 0 && count($students) > 0): ?>
                <form method="POST" action="">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Roll #</th>
                                    <th>Student Name</th>
                                    <th>Status</th>
                                    <th>Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($students as $s): 
                                    $att = $existing_attendance[$s['id']] ?? null;
                                    $current_status = $att['status'] ?? 'Present';
                                ?>
                                <tr>
                                    <td><?php echo $s['roll_number'] ?: '-'; ?></td>
                                    <td>
                                        <img src="../<?php echo $s['photo'] ?: 'assets/images/student-placeholder.jpg'; ?>" class="rounded-circle me-2" style="width:30px;height:30px;object-fit:cover;">
                                        <?php echo $s['name']; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <input type="radio" class="btn-check" name="attendance[<?php echo $s['id']; ?>]" id="p<?php echo $s['id']; ?>" value="Present" <?php echo $current_status === 'Present' ? 'checked' : ''; ?>>
                                            <label class="btn btn-outline-success btn-sm" for="p<?php echo $s['id']; ?>">Present</label>
                                            
                                            <input type="radio" class="btn-check" name="attendance[<?php echo $s['id']; ?>]" id="a<?php echo $s['id']; ?>" value="Absent" <?php echo $current_status === 'Absent' ? 'checked' : ''; ?>>
                                            <label class="btn btn-outline-danger btn-sm" for="a<?php echo $s['id']; ?>">Absent</label>
                                            
                                            <input type="radio" class="btn-check" name="attendance[<?php echo $s['id']; ?>]" id="l<?php echo $s['id']; ?>" value="Late" <?php echo $current_status === 'Late' ? 'checked' : ''; ?>>
                                            <label class="btn btn-outline-warning btn-sm" for="l<?php echo $s['id']; ?>">Late</label>
                                            
                                            <input type="radio" class="btn-check" name="attendance[<?php echo $s['id']; ?>]" id="lv<?php echo $s['id']; ?>" value="Leave" <?php echo $current_status === 'Leave' ? 'checked' : ''; ?>>
                                            <label class="btn btn-outline-info btn-sm" for="lv<?php echo $s['id']; ?>">Leave</label>
                                        </div>
                                    </td>
                                    <td>
                                        <input type="text" name="remarks[<?php echo $s['id']; ?>]" class="form-control form-control-sm" value="<?php echo $att['remarks'] ?? ''; ?>" placeholder="Optional">
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex gap-2 mt-3">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Save Attendance</button>
                        <button type="button" class="btn btn-outline-success" onclick="markAll('Present')"><i class="bi bi-check-all"></i> All Present</button>
                    </div>
                </form>
                <?php elseif ($class_id > 0): ?>
                <div class="alert alert-info">No students found in this class.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Monthly Summary -->
    <?php if ($class_id > 0 && count($summary) > 0): ?>
    <div class="col-12">
        <div class="table-card">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h5 class="mb-0"><i class="bi bi-graph-up"></i> Monthly Summary (<?php echo date('F Y', mktime(0,0,0,$month,1,$year)); ?>)</h5>
                <form method="GET" class="d-flex gap-2">
                    <input type="hidden" name="class" value="<?php echo $class_id; ?>">
                    <input type="hidden" name="date" value="<?php echo $date; ?>">
                    <select name="month" class="form-select form-select-sm" style="width:120px;" onchange="this.form.submit()">
                        <?php for ($m = 1; $m <= 12; $m++): ?>
                        <option value="<?php echo $m; ?>" <?php echo $m == $month ? 'selected' : ''; ?>><?php echo date('F', mktime(0,0,0,$m,1)); ?></option>
                        <?php endfor; ?>
                    </select>
                    <input type="number" name="year" class="form-control form-control-sm" style="width:90px;" value="<?php echo $year; ?>" onchange="this.form.submit()">
                </form>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Roll #</th>
                                <th>Name</th>
                                <th class="text-center"><span class="badge badge-present">Present</span></th>
                                <th class="text-center"><span class="badge badge-absent">Absent</span></th>
                                <th class="text-center"><span class="badge badge-late">Late</span></th>
                                <th class="text-center"><span class="badge badge-leave">Leave</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($summary as $row): ?>
                            <tr>
                                <td><?php echo $row['roll_number'] ?: '-'; ?></td>
                                <td><?php echo $row['name']; ?></td>
                                <td class="text-center"><?php echo $row['present']; ?></td>
                                <td class="text-center"><?php echo $row['absent']; ?></td>
                                <td class="text-center"><?php echo $row['late']; ?></td>
                                <td class="text-center"><?php echo $row['leave_count']; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
function markAll(status) {
    document.querySelectorAll('input[type="radio"]').forEach(radio => {
        if (radio.value === status) radio.checked = true;
    });
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
