<?php
$page_title = 'Reports';
$active_menu = 'reports';
require_once __DIR__ . '/includes/header.php';

$report_type = $_GET['type'] ?? 'attendance';
$month = intval($_GET['month'] ?? date('m'));
$year = intval($_GET['year'] ?? date('Y'));
$class_id = intval($_GET['class'] ?? 0);

$classes = getClasses();
$report_data = [];

if ($report_type === 'attendance') {
    // Attendance report
    $sql = "SELECT s.name, s.roll_number, c.class_name,
        COUNT(CASE WHEN a.status = 'Present' THEN 1 END) as present,
        COUNT(CASE WHEN a.status = 'Absent' THEN 1 END) as absent,
        COUNT(CASE WHEN a.status = 'Late' THEN 1 END) as late,
        COUNT(CASE WHEN a.status = 'Leave' THEN 1 END) as leave_count,
        COUNT(a.id) as total_days
        FROM students s
        LEFT JOIN classes c ON s.class_id = c.id
        LEFT JOIN attendance a ON s.id = a.student_id AND MONTH(a.date) = ? AND YEAR(a.date) = ?
        WHERE s.status = 1";
    
    $params = [$month, $year];
    if ($class_id > 0) {
        $sql .= " AND s.class_id = ?";
        $params[] = $class_id;
    }
    $sql .= " GROUP BY s.id ORDER BY c.class_name, s.roll_number";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $report_data = $stmt->fetchAll();
} elseif ($report_type === 'fees') {
    // Fee collection report
    $month_name = $_GET['month_name'] ?? date('F');
    $stmt = $pdo->prepare("SELECT p.*, s.name as student_name, s.student_id as sid, c.class_name 
        FROM payments p 
        JOIN students s ON p.student_id = s.id 
        LEFT JOIN classes c ON s.class_id = c.id
        WHERE p.payment_month = ? AND p.payment_year = ? AND p.status = 'Paid'
        ORDER BY p.created_at DESC");
    $stmt->execute([$month_name, $year]);
    $report_data = $stmt->fetchAll();
    
    $total_amount = array_sum(array_column($report_data, 'amount'));
} elseif ($report_type === 'salary') {
    // Salary report
    $month_name = $_GET['month_name'] ?? date('F');
    $stmt = $pdo->prepare("SELECT s.*, t.name as teacher_name, t.teacher_id 
        FROM salaries s 
        JOIN teachers t ON s.teacher_id = t.id 
        WHERE s.salary_month = ? AND s.salary_year = ?
        ORDER BY s.created_at DESC");
    $stmt->execute([$month_name, $year]);
    $report_data = $stmt->fetchAll();
    
    $total_amount = array_sum(array_column($report_data, 'net_salary'));
}
?>

<div class="row mb-4">
    <div class="col-12">
        <div class="dashboard-card">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Report Type</label>
                    <select name="type" class="form-select" onchange="this.form.submit()">
                        <option value="attendance" <?php echo $report_type === 'attendance' ? 'selected' : ''; ?>>Attendance Report</option>
                        <option value="fees" <?php echo $report_type === 'fees' ? 'selected' : ''; ?>>Fee Collection Report</option>
                        <option value="salary" <?php echo $report_type === 'salary' ? 'selected' : ''; ?>>Salary Report</option>
                    </select>
                </div>
                <?php if ($report_type === 'attendance'): ?>
                <div class="col-md-3">
                    <label class="form-label">Class</label>
                    <select name="class" class="form-select" onchange="this.form.submit()">
                        <option value="">All Classes</option>
                        <?php foreach ($classes as $c): ?>
                        <option value="<?php echo $c['id']; ?>" <?php echo $class_id == $c['id'] ? 'selected' : ''; ?>>Class <?php echo $c['class_name']; ?> (<?php echo $c['section']; ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Month</label>
                    <select name="month" class="form-select" onchange="this.form.submit()">
                        <?php for ($i = 1; $i <= 12; $i++): ?>
                        <option value="<?php echo $i; ?>" <?php echo $i == $month ? 'selected' : ''; ?>><?php echo date('F', mktime(0,0,0,$i,1)); ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <?php else: ?>
                <div class="col-md-3">
                    <label class="form-label">Month</label>
                    <select name="month_name" class="form-select" onchange="this.form.submit()">
                        <?php foreach (['January','February','March','April','May','June','July','August','September','October','November','December'] as $m): ?>
                        <option value="<?php echo $m; ?>" <?php echo $m === ($_GET['month_name'] ?? date('F')) ? 'selected' : ''; ?>><?php echo $m; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php endif; ?>
                <div class="col-md-2">
                    <label class="form-label">Year</label>
                    <input type="number" name="year" class="form-control" value="<?php echo $year; ?>" onchange="this.form.submit()">
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-outline-primary w-100" onclick="window.print()">
                        <i class="bi bi-printer"></i> Print
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="table-card">
    <div class="card-header d-flex justify-content-between">
        <h5 class="mb-0 text-capitalize"><?php echo $report_type; ?> Report - <?php echo $report_type === 'attendance' ? date('F Y', mktime(0,0,0,$month,1,$year)) : ($_GET['month_name'] ?? date('F')) . ' ' . $year; ?></h5>
        <?php if (isset($total_amount)): ?>
        <span class="badge bg-primary fs-6">Total: Rs. <?php echo number_format($total_amount, 2); ?></span>
        <?php endif; ?>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <?php if ($report_type === 'attendance'): ?>
                <tr>
                    <th>Roll #</th>
                    <th>Name</th>
                    <th>Class</th>
                    <th class="text-center">Present</th>
                    <th class="text-center">Absent</th>
                    <th class="text-center">Late</th>
                    <th class="text-center">Leave</th>
                    <th class="text-center">Attendance %</th>
                </tr>
                <?php elseif ($report_type === 'fees'): ?>
                <tr>
                    <th>Student ID</th>
                    <th>Name</th>
                    <th>Class</th>
                    <th>Amount</th>
                    <th>Method</th>
                    <th>Date</th>
                </tr>
                <?php else: ?>
                <tr>
                    <th>Teacher ID</th>
                    <th>Name</th>
                    <th>Basic Salary</th>
                    <th>Allowances</th>
                    <th>Deductions</th>
                    <th>Net Salary</th>
                    <th>Date</th>
                </tr>
                <?php endif; ?>
            </thead>
            <tbody>
                <?php if ($report_type === 'attendance'): ?>
                    <?php foreach ($report_data as $row): 
                        $total = $row['total_days'] ?: 1;
                        $percentage = round(($row['present'] / $total) * 100, 1);
                        $badge = $percentage >= 75 ? 'success' : ($percentage >= 50 ? 'warning' : 'danger');
                    ?>
                    <tr>
                        <td><?php echo $row['roll_number'] ?: '-'; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['class_name'] ?: '-'; ?></td>
                        <td class="text-center"><?php echo $row['present']; ?></td>
                        <td class="text-center"><?php echo $row['absent']; ?></td>
                        <td class="text-center"><?php echo $row['late']; ?></td>
                        <td class="text-center"><?php echo $row['leave_count']; ?></td>
                        <td class="text-center"><span class="badge bg-<?php echo $badge; ?>"><?php echo $percentage; ?>%</span></td>
                    </tr>
                    <?php endforeach; ?>
                <?php elseif ($report_type === 'fees'): ?>
                    <?php foreach ($report_data as $row): ?>
                    <tr>
                        <td><?php echo $row['sid']; ?></td>
                        <td><?php echo $row['student_name']; ?></td>
                        <td><?php echo $row['class_name'] ?: '-'; ?></td>
                        <td>Rs. <?php echo number_format($row['amount'], 2); ?></td>
                        <td><?php echo $row['payment_method']; ?></td>
                        <td><?php echo formatDate($row['payment_date']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <?php foreach ($report_data as $row): ?>
                    <tr>
                        <td><?php echo $row['teacher_id']; ?></td>
                        <td><?php echo $row['teacher_name']; ?></td>
                        <td>Rs. <?php echo number_format($row['basic_salary'], 2); ?></td>
                        <td>Rs. <?php echo number_format($row['allowances'], 2); ?></td>
                        <td>Rs. <?php echo number_format($row['deductions'], 2); ?></td>
                        <td class="fw-bold">Rs. <?php echo number_format($row['net_salary'], 2); ?></td>
                        <td><?php echo formatDate($row['payment_date']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                
                <?php if (empty($report_data)): ?>
                <tr><td colspan="10" class="text-center text-muted py-4">No data found for selected criteria</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
