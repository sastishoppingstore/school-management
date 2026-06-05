<?php
$page_title = 'Notices Management';
$active_menu = 'notices';
require_once __DIR__ . '/includes/header.php';

$action = $_GET['action'] ?? 'list';
$id = intval($_GET['id'] ?? 0);

if ($action === 'delete' && $id > 0) {
    $pdo->prepare("DELETE FROM notices WHERE id = ?")->execute([$id]);
    setFlash('success', 'Notice deleted.');
    redirect(ADMIN_URL . 'notices.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title'] ?? '');
    $content = sanitize($_POST['content'] ?? '');
    $category = $_POST['category'] ?? 'General';
    $is_public = isset($_POST['is_public']) ? 1 : 0;
    $status = isset($_POST['status']) ? 1 : 0;

    if ($id > 0) {
        $pdo->prepare("UPDATE notices SET title=?, content=?, category=?, is_public=?, status=? WHERE id=?")
            ->execute([$title, $content, $category, $is_public, $status, $id]);
        setFlash('success', 'Notice updated.');
    } else {
        $pdo->prepare("INSERT INTO notices (title, content, category, is_public, status, posted_by) VALUES (?, ?, ?, ?, ?, ?)")
            ->execute([$title, $content, $category, $is_public, $status, $_SESSION['admin_id']]);
        setFlash('success', 'Notice added.');
    }
    redirect(ADMIN_URL . 'notices.php');
}

$notice = null;
if ($action === 'edit' && $id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM notices WHERE id = ?");
    $stmt->execute([$id]);
    $notice = $stmt->fetch();
}

// List notices
$notices = $pdo->query("SELECT n.*, a.name as posted_by_name FROM notices n LEFT JOIN admins a ON n.posted_by = a.id ORDER BY n.created_at DESC")->fetchAll();
?>

<?php if ($action === 'add' || $action === 'edit'): ?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="table-card">
            <div class="card-header"><h5 class="mb-0"><?php echo $action === 'edit' ? 'Edit' : 'Add'; ?> Notice</h5></div>
            <div class="card-body p-4">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Title *</label>
                        <input type="text" name="title" class="form-control" value="<?php echo $notice['title'] ?? ''; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category" class="form-select">
                            <option value="General" <?php echo ($notice['category'] ?? '') === 'General' ? 'selected' : ''; ?>>General</option>
                            <option value="Exam" <?php echo ($notice['category'] ?? '') === 'Exam' ? 'selected' : ''; ?>>Exam</option>
                            <option value="Holiday" <?php echo ($notice['category'] ?? '') === 'Holiday' ? 'selected' : ''; ?>>Holiday</option>
                            <option value="Admission" <?php echo ($notice['category'] ?? '') === 'Admission' ? 'selected' : ''; ?>>Admission</option>
                            <option value="Urgent" <?php echo ($notice['category'] ?? '') === 'Urgent' ? 'selected' : ''; ?>>Urgent</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Content *</label>
                        <textarea name="content" class="form-control" rows="6" required><?php echo $notice['content'] ?? ''; ?></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-check">
                                <input type="checkbox" name="is_public" class="form-check-input" id="is_public" <?php echo ($notice['is_public'] ?? 1) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="is_public">Show on Website</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check">
                                <input type="checkbox" name="status" class="form-check-input" id="status" <?php echo ($notice['status'] ?? 1) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="status">Active</label>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Save</button>
                        <a href="notices.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php else: ?>
<div class="table-card">
    <div class="card-header d-flex justify-content-between">
        <h5 class="mb-0">All Notices</h5>
        <a href="notices.php?action=add" class="btn btn-sm btn-success"><i class="bi bi-plus"></i> Add Notice</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Title</th><th>Category</th><th>Public</th><th>Status</th><th>Posted</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php foreach ($notices as $n): 
                    $badge_color = 'primary';
                    if ($n['category'] === 'Urgent') {
                        $badge_color = 'danger';
                    } elseif ($n['category'] === 'Exam') {
                        $badge_color = 'warning';
                    } elseif ($n['category'] === 'Holiday') {
                        $badge_color = 'success';
                    } elseif ($n['category'] === 'Admission') {
                        $badge_color = 'info';
                    }
                ?>
                <tr>
                    <td><?php echo $n['title']; ?></td>
                    <td><span class="badge bg-<?php echo $badge_color; ?>"><?php echo $n['category']; ?></span></td>
                    <td><?php echo $n['is_public'] ? '<i class="bi bi-check-circle text-success"></i>' : '<i class="bi bi-x-circle text-muted"></i>'; ?></td>
                    <td><?php echo $n['status'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>'; ?></td>
                    <td><?php echo formatDate($n['created_at']); ?></td>
                    <td>
                        <a href="notices.php?action=edit&id=<?php echo $n['id']; ?>" class="btn btn-sm btn-warning btn-action"><i class="bi bi-pencil"></i></a>
                        <a href="notices.php?action=delete&id=<?php echo $n['id']; ?>" class="btn btn-sm btn-danger btn-action" onclick="return confirm('Delete?')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($notices)): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">No notices yet</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
