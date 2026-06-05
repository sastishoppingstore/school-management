<?php
$page_title = 'Fee Management';
$active_menu = 'fees';
require_once __DIR__ . '/includes/header.php';

$tab = $_GET['tab'] ?? 'structure';

// Fee Structure CRUD
if ($tab === 'structure') {
    if (isset($_GET['delete_structure'])) {
        $pdo->prepare("DELETE FROM fee_structures WHERE id = ?")->execute([intval($_GET['delete_structure'])]);
        setFlash('success', 'Fee structure deleted.');
        redirect(ADMIN_URL . 'fees.php?tab=structure');
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_structure'])) {
        $class_id = intval($_POST['class_id'] ?? 0);
        $fee_type = sanitize($_POST['fee_type'] ?? '');
        $amount = floatval($_POST['amount'] ?? 0);
        $frequency = $_POST['frequency'] ?? 'Monthly';
        $description = sanitize($_POST['description'] ?? '');

        $pdo->prepare("INSERT INTO fee_structures (class_id, fee_type, amount, frequency, description) VALUES (?, ?, ?, ?, ?)")
            ->execute([$class_id, $fee_type, $amount, $frequency, $description]);
        setFlash('success', 'Fee structure added.');
        redirect(ADMIN_URL . 'fees.php?tab=structure');
    }

    $structures = $pdo->query("SELECT fs.*, c.class_name FROM fee_structures fs LEFT JOIN classes c ON fs.class_id = c.id ORDER BY c.class_name, fs.fee_type")->fetchAll();
}

// Collect Fee
if ($tab === 'collect') {
    $student_id = intval($_GET['student'] ?? 0);
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['collect_fee'])) {
        $student_id = intval($_POST['student_id'] ?? 0);
        $fee_structure_id = intval($_POST['fee_structure_id'] ?? 0) ?: null;
        $amount = floatval($_POST['amount'] ?? 0);
        $payment_month = sanitize($_POST['payment_month'] ?? date('F'));
        $payment_year = intval($_POST['payment_year'] ?? date('Y'));
        $payment_method = $_POST['payment_method'] ?? 'Cash';
        $transaction_id = sanitize($_POST['transaction_id'] ?? '');
        $remarks = sanitize($_POST['remarks'] ?? '');

        $pdo->prepare("INSERT INTO payments (student_id, fee_structure_id, amount, payment_month, payment_year, payment_date, payment_method, transaction_id, status, remarks, collected_by) VALUES (?, ?, ?, ?, ?, CURDATE(), ?, ?, 'Paid', ?, ?)")
            ->execute([$student_id, $fee_structure_id, $amount, $payment_month, $payment_year, $payment_method, $transaction_id, $remarks, $_SESSION['admin_id'] ?? 0]);
        
        setFlash('success', 'Fee collected successfully.');
        redirect(ADMIN_URL . 'fees.php?tab=collect');
    }

    // Search student
    $search = sanitize($_GET['search'] ?? '');
    $students = [];
    if ($search) {
        $stmt = $pdo->prepare("SELECT s.*, c.class_name FROM students s LEFT JOIN classes c ON s.class_id = c.id WHERE s.status = 1 AND (s.name LIKE ? OR s.student_id LIKE ?) LIMIT 10");
        $stmt->execute(["%{$search}%", "%{$search}%"]);
        $students = $stmt->fetchAll();
    }

    // Get student's fee structures
    $fee_structures = [];
    $student_details = null;
    if ($student_id > 0) {
        $stmt = $pdo->prepare("SELECT s.*, c.class_name FROM students s LEFT JOIN classes c ON s.class_id = c.id WHERE s.id = ?");
        $stmt->execute([$student_id]);
        $student_details = $stmt->fetch();
        
        if ($student_details) {
            $stmt = $pdo->prepare("SELECT * FROM fee_structures WHERE class_id = ? AND status = 1");
            $stmt->execute([$student_details['class_id']]);
            $fee_structures = $stmt->fetchAll();
        }
    }

    // Recent collections
    $recent_payments = $pdo->query("SELECT p.*, s.name as student_name, s.student_id as sid FROM payments p JOIN students s ON p.student_id = s.id ORDER BY p.created_at DESC LIMIT 20")->fetchAll();
}

// Fee Reports
if ($tab === 'reports') {
    $report_month = $_GET['month'] ?? date('F');
    $report_year = intval($_GET['year'] ?? date('Y'));
    
    $stmt = $pdo->prepare("SELECT 
        p.payment_month, p.payment_year,
        COUNT(*) as total_transactions,
        SUM(p.amount) as total_amount,
        p.payment_method
        FROM payments p
        WHERE p.payment_month = ? AND p.payment_year = ? AND p.status = 'Paid'
        GROUP BY p.payment_method");
    $stmt->execute([$report_month, $report_year]);
    $report_data = $stmt->fetchAll();
    
    $total_collected = array_sum(array_column($report_data, 'total_amount'));
}
?>

<ul class="nav nav-tabs mb-4">
    <li class="nav-item">
        <a class="nav-link <?php echo $tab === 'structure' ? 'active' : ''; ?>" href="fees.php?tab=structure">Fee Structure</a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo $tab === 'collect' ? 'active' : ''; ?>" href="fees.php?tab=collect">Collect Fee</a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo $tab === 'reports' ? 'active' : ''; ?>" href="fees.php?tab=reports">Reports</a>
    </li>
</ul>

<?php if ($tab === 'structure'): ?>
<!-- Fee Structure -->
<div class="row">
    <div class="col-lg-4">
        <div class="table-card">
            <div class="card-header"><h5 class="mb-0">Add Fee Structure</h5></div>
            <div class="card-body p-4">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Class</label>
                        <select name="class_id" class="form-select" required>
                            <option value="">Select</option>
                            <?php foreach (getClasses() as $c): ?>
                            <option value="<?php echo $c['id']; ?>">Class <?php echo $c['class_name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Fee Type</label>
                        <input type="text" name="fee_type" class="form-control" placeholder="Tuition Fee, Exam Fee, etc." required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Amount (Rs.)</label>
                        <input type="number" name="amount" class="form-control" step="0.01" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Frequency</label>
                        <select name="frequency" class="form-select">
                            <option value="Monthly">Monthly</option>
                            <option value="Quarterly">Quarterly</option>
                            <option value="Yearly">Yearly</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="2"></textarea>
                    </div>
                    <button type="submit" name="save_structure" class="btn btn-primary w-100"><i class="bi bi-save"></i> Save</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="table-card">
            <div class="card-header"><h5 class="mb-0">Fee Structures</h5></div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr><th>Class</th><th>Fee Type</th><th>Amount</th><th>Frequency</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($structures as $fs): ?>
                        <tr>
                            <td>Class <?php echo $fs['class_name'] ?: 'All'; ?></td>
                            <td><?php echo $fs['fee_type']; ?></td>
                            <td>Rs. <?php echo number_format($fs['amount'], 2); ?></td>
                            <td><?php echo $fs['frequency']; ?></td>
                            <td>
                                <a href="fees.php?tab=structure&delete_structure=<?php echo $fs['id']; ?>" class="btn btn-sm btn-danger btn-action" onclick="return confirm('Delete?')"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($structures)): ?>
                        <tr><td colspan="5" class="text-center text-muted py-4">No fee structures</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php elseif ($tab === 'collect'): ?>
<!-- Collect Fee -->
<div class="row">
    <div class="col-lg-4">
        <div class="table-card">
            <div class="card-header"><h5 class="mb-0">Search Student</h5></div>
            <div class="card-body p-4">
                <form method="GET">
                    <input type="hidden" name="tab" value="collect">
                    <div class="mb-3">
                        <label class="form-label">Search by Name or ID</label>
                        <input type="text" name="search" class="form-control" placeholder="Search..." value="<?php echo $search ?? ''; ?>">
                    </div>
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> Search</button>
                </form>
                
                <?php if (!empty($students)): ?>
                <div class="list-group mt-3">
                    <?php foreach ($students as $s): ?>
                    <a href="fees.php?tab=collect&student=<?php echo $s['id']; ?>" class="list-group-item list-group-item-action <?php echo $student_id == $s['id'] ? 'active' : ''; ?>">
                        <div class="d-flex justify-content-between">
                            <span><?php echo $s['name']; ?></span>
                            <small>Class <?php echo $s['class_name']; ?></small>
                        </div>
                        <small><?php echo $s['student_id']; ?></small>
                    </a>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <?php if ($student_details): ?>
        <div class="table-card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Collect Fee - <?php echo $student_details['name']; ?> (Class <?php echo $student_details['class_name']; ?>)</h5>
            </div>
            <div class="card-body p-4">
                <form method="POST">
                    <input type="hidden" name="student_id" value="<?php echo $student_id; ?>">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fee Type</label>
                            <select name="fee_structure_id" class="form-select">
                                <option value="">General Payment</option>
                                <?php foreach ($fee_structures as $fs): ?>
                                <option value="<?php echo $fs['id']; ?>"><?php echo $fs['fee_type']; ?> - Rs. <?php echo number_format($fs['amount'], 2); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Amount (Rs.) *</label>
                            <input type="number" name="amount" class="form-control" step="0.01" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Month</label>
                            <select name="payment_month" class="form-select">
                                <?php foreach (['January','February','March','April','May','June','July','August','September','October','November','December'] as $m): ?>
                                <option value="<?php echo $m; ?>" <?php echo $m === date('F') ? 'selected' : ''; ?>><?php echo $m; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Year</label>
                            <input type="number" name="payment_year" class="form-control" value="<?php echo date('Y'); ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Payment Method</label>
                            <select name="payment_method" class="form-select">
                                <option value="Cash">Cash</option>
                                <option value="Bank Transfer">Bank Transfer</option>
                                <option value="Online">Online</option>
                                <option value="Cheque">Cheque</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Transaction ID</label>
                            <input type="text" name="transaction_id" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Remarks</label>
                            <input type="text" name="remarks" class="form-control">
                        </div>
                    </div>
                    <button type="submit" name="collect_fee" class="btn btn-success"><i class="bi bi-cash"></i> Collect Fee</button>
                </form>
            </div>
        </div>
        <?php endif; ?>

        <div class="table-card">
            <div class="card-header"><h5 class="mb-0">Recent Collections</h5></div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr><th>Student</th><th>Amount</th><th>Month</th><th>Method</th><th>Date</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_payments as $p): ?>
                        <tr>
                            <td><?php echo $p['student_name']; ?> (<?php echo $p['sid']; ?>)</td>
                            <td>Rs. <?php echo number_format($p['amount'], 2); ?></td>
                            <td><?php echo $p['payment_month']; ?> <?php echo $p['payment_year']; ?></td>
                            <td><?php echo $p['payment_method']; ?></td>
                            <td><?php echo formatDate($p['payment_date']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($recent_payments)): ?>
                        <tr><td colspan="5" class="text-center text-muted py-4">No collections yet</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php else: ?>
<!-- Reports -->
<div class="table-card">
    <div class="card-header">
        <form method="GET" class="d-flex gap-2">
            <input type="hidden" name="tab" value="reports">
            <select name="month" class="form-select form-select-sm" style="width:150px;" onchange="this.form.submit()">
                <?php foreach (['January','February','March','April','May','June','July','August','September','October','November','December'] as $m): ?>
                <option value="<?php echo $m; ?>" <?php echo $m === $report_month ? 'selected' : ''; ?>><?php echo $m; ?></option>
                <?php endforeach; ?>
            </select>
            <input type="number" name="year" class="form-control form-control-sm" style="width:100px;" value="<?php echo $report_year; ?>" onchange="this.form.submit()">
        </form>
    </div>
    <div class="card-body p-4">
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="p-4 bg-primary bg-opacity-10 rounded text-center">
                    <h3 class="text-primary mb-1">Rs. <?php echo number_format($total_collected, 2); ?></h3>
                    <small>Total Collected</small>
                </div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr><th>Payment Method</th><th>Transactions</th><th>Amount</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($report_data as $r): ?>
                    <tr>
                        <td><?php echo $r['payment_method']; ?></td>
                        <td><?php echo $r['total_transactions']; ?></td>
                        <td>Rs. <?php echo number_format($r['total_amount'], 2); ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($report_data)): ?>
                    <tr><td colspan="3" class="text-center text-muted">No data for selected period</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
