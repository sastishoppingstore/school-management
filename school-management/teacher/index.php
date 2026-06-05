<?php
$page_title = 'Teacher Dashboard';
$active_menu = 'dashboard';
require_once __DIR__ . '/includes/header.php';

$teacher_id = $_SESSION['teacher_id'];

// Get assigned class
$stmt = $pdo->prepare("SELECT c.* FROM classes c WHERE c.teacher_id = ? LIMIT 1");
$stmt->execute([$teacher_id]);
$assigned_class = $stmt->fetch();

// Stats
$total_students = 0;
if ($assigned_class) {
    $total_students = getCount('students', 'class_id = ' . $assigned_class['id'] . ' AND status = 1');
}

// Today's attendance
$today = date('Y-m-d');
$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM attendance WHERE date = ? AND teacher_id = ? AND status = 'Present'");
$stmt->execute([$today, $teacher_id]);
$present_today = $stmt->fetch()['total'] ?? 0;

// Recent attendance marked
$stmt = $pdo->prepare("SELECT a.*, s.name as student_name FROM attendance a JOIN students s ON a.student_id = s.id WHERE a.teacher_id = ? ORDER BY a.created_at DESC LIMIT 10");
$stmt->execute([$teacher_id]);
$recent_attendance = $stmt->fetchAll();
?>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="dashboard-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-1">Assigned Class</h6>
                    <h3 class="mb-0"><?php echo $assigned_class ? 'Class ' . $assigned_class['class_name'] . ' (' . $assigned_class['section'] . ')' : 'None'; ?></h3>
                </div>
                <div class="stat-icon bg-primary bg-opacity-10 text-primary" style="width:50px;height:50px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:24px;">
                    <i class="bi bi-grid"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="dashboard-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-1">Total Students</h6>
                    <h3 class="mb-0"><?php echo $total_students; ?></h3>
                </div>
                <div class="stat-icon bg-success bg-opacity-10 text-success" style="width:50px;height:50px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:24px;">
                    <i class="bi bi-people"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="dashboard-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-1">Present Today</h6>
                    <h3 class="mb-0"><?php echo $present_today; ?></h3>
                </div>
                <div class="stat-icon bg-info bg-opacity-10 text-info" style="width:50px;height:50px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:24px;">
                    <i class="bi bi-calendar-check"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="dashboard-card">
            <h5><i class="bi bi-lightning"></i> Quick Actions</h5>
            <div class="row g-3 mt-2">
                <div class="col-md-6">
                    <a href="attendance.php" class="btn btn-primary w-100 py-3">
                        <i class="bi bi-calendar-check fs-4"></i><br>Mark Attendance
                    </a>
                </div>
                <div class="col-md-6">
                    <a href="students.php" class="btn btn-success w-100 py-3">
                        <i class="bi bi-people fs-4"></i><br>View My Students
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="dashboard-card">
            <h5><i class="bi bi-person"></i> My Profile</h5>
            <div class="text-center mt-3">
                <img src="../<?php echo ($teacher_data['photo'] ?? '') ?: 'assets/images/teacher-placeholder.jpg'; ?>" class="rounded-circle mb-2" style="width:80px;height:80px;object-fit:cover;border:3px solid #0ea5e9;">
                <h6><?php echo $teacher_data['name'] ?? ''; ?></h6>
                <p class="text-muted mb-1"><?php echo $teacher_data['subjects'] ?? ''; ?></p>
                <p class="small mb-0"><i class="bi bi-envelope"></i> <?php echo $teacher_data['email'] ?? ''; ?></p>
                <p class="small"><i class="bi bi-telephone"></i> <?php echo ($teacher_data['phone'] ?? '') ?: '-'; ?></p>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
