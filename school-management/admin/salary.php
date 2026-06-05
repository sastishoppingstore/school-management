<?php
$page_title = 'Salary Management';
$active_menu = 'salary';
require_once __DIR__ . '/includes/header.php';

$tab = $_GET['tab'] ?? 'pay';

// Pay Salary
if ($tab === 'pay' && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pay_salary'])) {
    $teacher_id = intval($_POST['teacher_id'] ?? 0);
    $basic_salary = floatval($_POST['basic_salary'] ?? 0);
    $allowances = floatval($_POST['allowances'] ?? 0);
    $deductions = floatval($_POST['deductions'] ?? 0);
    $net_salary = $basic_salary + $allowances - $deductions;
    $salary_month = sanitize($_POST['salary_month'] ?? date('F'));
    $salary_year = intval($_POST['salary_year'] ?? date('Y'));
    $remarks = sanitize($_POST['remarks'] ?? '');

    $pdo->prepare("INSERT INTO salaries (teacher_id, basic_salary, allowances, deductions, net_salary, salary_month, salary_year, payment_date, status, remarks, paid_by) VALUES (?, ?, ?, ?, ?, ?, ?, CURDATE(), 'Paid', ?, ?)")
        ->execute([$teacher_id, $basic_salary, $allowances, $deductions, $net_salary, $salary_month, $salary_year, $remarks, $_SESSION['admin_id'] ?? 0]);
    
    setFlash('success', 'Salary paid successfully.');
    redirect(ADMIN_URL . 'salary.php');
}

// Delete salary
if (isset($_GET['delete_salary'])) {
    $pdo->prepare("DELETE FROM salaries WHERE id = ?")->execute([intval($_GET['delete_salary'])]);
    setFlash('success', 'Salary record deleted.');
    redirect(ADMIN_URL . 'salary.php');
}

$teachers = $pdo->query("SELECT * FROM teachers WHERE status = 1 ORDER BY name")->fetchAll();

// Get salaries
$filter_month = $_GET['month'] ?? date('F');
$filter_year = intval($_GET['year'] ?? date('Y'));

$stmt = $pdo->prepare("SELECT s.*, t.name as teacher_name, t.teacher_id 
    FROM salaries s 
    JOIN teachers t ON s.teacher_id = t.id 
    WHERE s.salary_month = ? AND s.salary_year = ? 
    ORDER BY s.created_at DESC");
$stmt->execute([$filter_month, $filter_year]);
$salaries = $stmt->fetchAll();

$total_paid = array_sum(array_column($salaries, 'net_salary'));
?>

<ul class="nav nav-tabs mb-4">
    <li class="nav-item">
        <a class="nav-link <?php echo $tab === 'pay' ? 'active' : ''; ?>" href="salary.php?tab=pay">Pay Salary</a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo $tab === 'history' ? 'active' : ''; ?>" href="salary.php?tab=history">Payment History</a>
    </li>
</ul>

<?php if ($tab === 'pay'): ?>
<div class="row">
    <div class="col-lg-5">
        <div class="table-card">
            <div class="card-header"><h5 class="mb-0">Pay Salary</h5></div>
            <div class="card-body p-4">
                <form method="POST" id="salaryForm">
                    <div class="mb-3">
                        <label class="form-label">Teacher *</label>
                        <select name="teacher_id" class="form-select" required onchange="loadTeacherSalary(this.value)">
                            <option value="">Select Teacher</option>
                            <?php foreach ($teachers as $t): ?>
                            <option value="<?php echo $t['id']; ?>" data-salary="<?php echo $t['salary']; ?>"><?php echo $t['name']; ?> (<?php echo $t['teacher_id']; ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Basic Salary *</label>
                            <input type="number" name="basic_salary" id="basic_salary" class="form-control" step="0.01" required onchange="calculateNet()">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Allowances</label>
                            <input type="number" name="allowances" id="allowances" class="form-control" step="0.01" value="0" onchange="calculateNet()">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Deductions</label>
                            <input type="number" name="deductions" id="deductions" class="form-control" step="0.01" value="0" onchange="calculateNet()">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Net Salary</label>
                            <input type="text" id="net_salary" class="form-control fw-bold" readonly>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Month</label>
                            <select name="salary_month" class="form-select">
                                <?php foreach (['January','February','March','April','May','June','July','August','September','October','November','December'] as $m): ?>
                                <option value="<?php echo $m; ?>" <?php echo $m === date('F') ? 'selected' : ''; ?>><?php echo $m; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Year</label>
                            <input type="number" name="salary_year" class="form-control" value="<?php echo date('Y'); ?>">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Remarks</label>
                        <textarea name="remarks" class="form-control" rows="2"></textarea>
                    </div>
                    <button type="submit" name="pay_salary" class="btn btn-success w-100"><i class="bi bi-cash"></i> Pay Salary</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="table-card">
            <div class="card-header d-flex justify-content-between">
                <h5 class="mb-0">This Month's Payments</h5>
                <span class="badge bg-success">Total: Rs. <?php echo number_format($total_paid, 2); ?></span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr><th>Teacher</th><th>Basic</th><th>Net</th><th>Date</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($salaries as $s): ?>
                        <tr>
                            <td><?php echo $s['teacher_name']; ?></td>
                            <td>Rs. <?php echo number_format($s['basic_salary'], 2); ?></td>
                            <td class="fw-bold">Rs. <?php echo number_format($s['net_salary'], 2); ?></td>
                            <td><?php echo formatDate($s['payment_date']); ?></td>
                            <td>
                                <a href="salary.php?delete_salary=<?php echo $s['id']; ?>" class="btn btn-sm btn-danger btn-action" onclick="return confirm('Delete?')"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($salaries)): ?>
                        <tr><td colspan="5" class="text-center text-muted py-4">No salary payments this month</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function loadTeacherSalary(teacherId) {
    const select = document.querySelector('select[name="teacher_id"]');
    const option = select.options[select.selectedIndex];
    const salary = option.getAttribute('data-salary');
    if (salary) {
        document.getElementById('basic_salary').value = salary;
        calculateNet();
    }
}

function calculateNet() {
    const basic = parseFloat(document.getElementById('basic_salary').value) || 0;
    const allowances = parseFloat(document.getElementById('allowances').value) || 0;
    const deductions = parseFloat(document.getElementById('deductions').value) || 0;
    const net = basic + allowances - deductions;
    document.getElementById('net_salary').value = 'Rs. ' + net.toFixed(2);
}
</script>

<?php else: ?>
<!-- Payment History -->
<div class="table-card">
    <div class="card-header">
        <form method="GET" class="d-flex gap-2">
            <input type="hidden" name="tab" value="history">
            <select name="month" class="form-select form-select-sm" style="width:150px;" onchange="this.form.submit()">
                <?php foreach (['January','February','March','April','May','June','July','August','September','October','November','December'] as $m): ?>
                <option value="<?php echo $m; ?>" <?php echo $m === $filter_month ? 'selected' : ''; ?>><?php echo $m; ?></option>
                <?php endforeach; ?>
            </select>
            <input type="number" name="year" class="form-control form-select-sm" style="width:100px;" value="<?php echo $filter_year; ?>" onchange="this.form.submit()">
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Teacher</th><th>Basic</th><th>Allowances</th><th>Deductions</th><th>Net</th><th>Month</th><th>Date</th><th>Status</th></tr>
            </thead>
            <tbody>
                <?php foreach ($salaries as $s): ?>
                <tr>
                    <td><?php echo $s['teacher_name']; ?> (<?php echo $s['teacher_id']; ?>)</td>
                    <td>Rs. <?php echo number_format($s['basic_salary'], 2); ?></td>
                    <td>Rs. <?php echo number_format($s['allowances'], 2); ?></td>
                    <td>Rs. <?php echo number_format($s['deductions'], 2); ?></td>
                    <td class="fw-bold">Rs. <?php echo number_format($s['net_salary'], 2); ?></td>
                    <td><?php echo $s['salary_month']; ?> <?php echo $s['salary_year']; ?></td>
                    <td><?php echo formatDate($s['payment_date']); ?></td>
                    <td><span class="badge bg-success"><?php echo $s['status']; ?></span></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($salaries)): ?>
                <tr><td colspan="8" class="text-center text-muted py-4">No records found</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
