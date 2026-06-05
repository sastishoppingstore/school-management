<?php
$page_title = 'Dashboard';
$active_menu = 'dashboard';
require_once __DIR__ . '/includes/header.php';

// Dashboard stats
$total_students = getCount('students', 'status = 1');
$total_teachers = getCount('teachers', 'status = 1');
$total_classes = getCount('classes');
$total_admissions = getCount('admissions', "status = 'Pending'");

// Monthly fee collection
$current_month = date('F');
$current_year = date('Y');
$stmt = $pdo->prepare("SELECT COALESCE(SUM(amount), 0) as total FROM payments WHERE payment_month = ? AND payment_year = ? AND status = 'Paid'");
$stmt->execute([$current_month, $current_year]);
$monthly_collection = $stmt->fetch()['total'] ?? 0;

// Today's attendance
$today = date('Y-m-d');
$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM attendance WHERE date = ? AND status = 'Present'");
$stmt->execute([$today]);
$present_today = $stmt->fetch()['total'] ?? 0;

// Recent admissions
$stmt = $pdo->query("SELECT * FROM admissions ORDER BY created_at DESC LIMIT 5");
$recent_admissions = $stmt->fetchAll();

// Recent notices
$stmt = $pdo->query("SELECT * FROM notices ORDER BY created_at DESC LIMIT 5");
$recent_notices = $stmt->fetchAll();
?>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-6 col-lg-3">
        <div class="dashboard-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-1">Total Students</h6>
                    <h3 class="mb-0"><?php echo $total_students; ?></h3>
                </div>
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-people"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="dashboard-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-1">Total Teachers</h6>
                    <h3 class="mb-0"><?php echo $total_teachers; ?></h3>
                </div>
                <div class="stat-icon bg-success bg-opacity-10 text-success">
                    <i class="bi bi-person-badge"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="dashboard-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-1">Fee Collection (<?php echo $current_month; ?>)</h6>
                    <h3 class="mb-0">Rs. <?php echo number_format($monthly_collection, 2); ?></h3>
                </div>
                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-cash-stack"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="dashboard-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-1">Present Today</h6>
                    <h3 class="mb-0"><?php echo $present_today; ?></h3>
                </div>
                <div class="stat-icon bg-info bg-opacity-10 text-info">
                    <i class="bi bi-calendar-check"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent Admission Requests -->
    <div class="col-lg-6">
        <div class="table-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-journal-plus"></i> Pending Admissions (<?php echo $total_admissions; ?>)</h5>
                <a href="admissions.php" class="btn btn-sm btn-primary">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Class</th>
                            <th>Phone</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_admissions as $adm): ?>
                        <tr>
                            <td><?php echo $adm['student_name']; ?></td>
                            <td>Class <?php echo $adm['applying_for_class']; ?></td>
                            <td><?php echo $adm['phone']; ?></td>
                            <td><?php echo formatDate($adm['created_at']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($recent_admissions)): ?>
                        <tr><td colspan="4" class="text-center text-muted">No pending admissions</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent Notices -->
    <div class="col-lg-6">
        <div class="table-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-bell"></i> Recent Notices</h5>
                <a href="notices.php" class="btn btn-sm btn-primary">Manage</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_notices as $notice): ?>
                        <tr>
                            <td><?php echo $notice['title']; ?></td>
                            <td><span class="badge bg-primary"><?php echo $notice['category']; ?></span></td>
                            <td><?php echo formatDate($notice['created_at']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($recent_notices)): ?>
                        <tr><td colspan="3" class="text-center text-muted">No notices yet</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Quick Links -->
<div class="row g-4 mt-2">
    <div class="col-12">
        <div class="dashboard-card">
            <h5><i class="bi bi-lightning"></i> Quick Actions</h5>
            <div class="row g-3 mt-2">
                <div class="col-md-3">
                    <a href="students.php?action=add" class="btn btn-outline-primary w-100 py-3">
                        <i class="bi bi-person-plus fs-4"></i><br>Add Student
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="teachers.php?action=add" class="btn btn-outline-success w-100 py-3">
                        <i class="bi bi-person-badge fs-4"></i><br>Add Teacher
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="fees.php?action=collect" class="btn btn-outline-warning w-100 py-3">
                        <i class="bi bi-cash fs-4"></i><br>Collect Fee
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="attendance.php" class="btn btn-outline-info w-100 py-3">
                        <i class="bi bi-calendar-check fs-4"></i><br>Mark Attendance
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
