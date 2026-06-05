<?php
$page_title = 'Admission Requests';
$active_menu = 'admissions';
require_once __DIR__ . '/includes/header.php';

$action = $_GET['action'] ?? 'list';
$id = intval($_GET['id'] ?? 0);

// Update status
if ($action === 'update' && $id > 0 && isset($_GET['status'])) {
    $status = $_GET['status'];
    $pdo->prepare("UPDATE admissions SET status = ? WHERE id = ?")->execute([$status, $id]);
    setFlash('success', 'Admission status updated to ' . $status);
    redirect(ADMIN_URL . 'admissions.php');
}

// Delete
if ($action === 'delete' && $id > 0) {
    $pdo->prepare("DELETE FROM admissions WHERE id = ?")->execute([$id]);
    setFlash('success', 'Admission request deleted.');
    redirect(ADMIN_URL . 'admissions.php');
}

$status_filter = $_GET['status_filter'] ?? '';
$sql = "SELECT * FROM admissions WHERE 1=1";
$params = [];

if ($status_filter) {
    $sql .= " AND status = ?";
    $params[] = $status_filter;
}
$sql .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$admissions = $stmt->fetchAll();

$counts = [
    'Pending' => getCount('admissions', "status = 'Pending'"),
    'Approved' => getCount('admissions', "status = 'Approved'"),
    'Rejected' => getCount('admissions', "status = 'Rejected'")
];
?>

<div class="table-card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h5 class="mb-0">Admission Requests</h5>
        <div class="d-flex gap-2">
            <a href="admissions.php" class="btn btn-sm <?php echo !$status_filter ? 'btn-primary' : 'btn-outline-primary'; ?>">
                All (<?php echo array_sum($counts); ?>)
            </a>
            <a href="admissions.php?status_filter=Pending" class="btn btn-sm <?php echo $status_filter === 'Pending' ? 'btn-warning' : 'btn-outline-warning'; ?>">
                Pending (<?php echo $counts['Pending']; ?>)
            </a>
            <a href="admissions.php?status_filter=Approved" class="btn btn-sm <?php echo $status_filter === 'Approved' ? 'btn-success' : 'btn-outline-success'; ?>">
                Approved (<?php echo $counts['Approved']; ?>)
            </a>
            <a href="admissions.php?status_filter=Rejected" class="btn btn-sm <?php echo $status_filter === 'Rejected' ? 'btn-danger' : 'btn-outline-danger'; ?>">
                Rejected (<?php echo $counts['Rejected']; ?>)
            </a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Name</th>
                    <th>Father</th>
                    <th>Phone</th>
                    <th>For Class</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($admissions as $a): 
                    $status_badge = 'warning';
                    if ($a['status'] === 'Approved') {
                        $status_badge = 'success';
                    } elseif ($a['status'] === 'Rejected') {
                        $status_badge = 'danger';
                    }
                ?>
                <tr>
                    <td><?php echo $a['student_name']; ?></td>
                    <td><?php echo $a['father_name'] ?: '-'; ?></td>
                    <td><?php echo $a['phone']; ?></td>
                    <td>Class <?php echo $a['applying_for_class']; ?></td>
                    <td><span class="badge bg-<?php echo $status_badge; ?>"><?php echo $a['status']; ?></span></td>
                    <td><?php echo formatDate($a['created_at']); ?></td>
                    <td>
                        <?php if ($a['status'] === 'Pending'): ?>
                        <a href="admissions.php?action=update&id=<?php echo $a['id']; ?>&status=Approved" class="btn btn-sm btn-success btn-action" onclick="return confirm('Approve this application?')"><i class="bi bi-check"></i></a>
                        <a href="admissions.php?action=update&id=<?php echo $a['id']; ?>&status=Rejected" class="btn btn-sm btn-danger btn-action" onclick="return confirm('Reject this application?')"><i class="bi bi-x"></i></a>
                        <?php endif; ?>
                        <a href="admissions.php?action=delete&id=<?php echo $a['id']; ?>" class="btn btn-sm btn-danger btn-action" onclick="return confirm('Delete?')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($admissions)): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">No admission requests found</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
