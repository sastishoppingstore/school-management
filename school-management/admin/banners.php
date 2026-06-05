<?php
$page_title = 'Banner Management';
$active_menu = 'banners';
require_once __DIR__ . '/includes/header.php';

// Ensure banners table exists
$pdo->exec("CREATE TABLE IF NOT EXISTS banners (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200),
    subtitle VARCHAR(300),
    image VARCHAR(255) NOT NULL,
    link VARCHAR(255),
    sort_order INT DEFAULT 0,
    status TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB");

$action = $_GET['action'] ?? 'list';
$id = intval($_GET['id'] ?? 0);

// Delete
if ($action === 'delete' && $id > 0) {
    $stmt = $pdo->prepare("SELECT image FROM banners WHERE id = ?");
    $stmt->execute([$id]);
    $b = $stmt->fetch();
    if ($b && file_exists(__DIR__ . '/../' . $b['image'])) {
        @unlink(__DIR__ . '/../' . $b['image']);
    }
    $pdo->prepare("DELETE FROM banners WHERE id = ?")->execute([$id]);
    setFlash('success', 'Banner deleted.');
    redirect(ADMIN_URL . 'banners.php');
}

// Toggle status
if ($action === 'toggle' && $id > 0) {
    $pdo->prepare("UPDATE banners SET status = 1 - status WHERE id = ?")->execute([$id]);
    redirect(ADMIN_URL . 'banners.php');
}

// Add/Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title    = sanitize($_POST['title'] ?? '');
    $subtitle = sanitize($_POST['subtitle'] ?? '');
    $link     = sanitize($_POST['link'] ?? '');
    $sort_order = intval($_POST['sort_order'] ?? 0);

    if ($id > 0) {
        $pdo->prepare("UPDATE banners SET title=?, subtitle=?, link=?, sort_order=? WHERE id=?")
            ->execute([$title, $subtitle, $link, $sort_order, $id]);
        if (!empty($_FILES['image']['name'])) {
            $path = uploadFile($_FILES['image'], 'uploads/banners');
            if ($path) $pdo->prepare("UPDATE banners SET image=? WHERE id=?")->execute([$path, $id]);
        }
        setFlash('success', 'Banner updated.');
    } else {
        if (empty($_FILES['image']['name'])) {
            setFlash('error', 'Please select an image.');
            redirect(ADMIN_URL . 'banners.php?action=add');
        }
        $path = uploadFile($_FILES['image'], 'uploads/banners');
        if (!$path) { setFlash('error', 'Image upload failed.'); redirect(ADMIN_URL . 'banners.php?action=add'); }
        $pdo->prepare("INSERT INTO banners (title, subtitle, image, link, sort_order) VALUES (?,?,?,?,?)")
            ->execute([$title, $subtitle, $path, $link, $sort_order]);
        setFlash('success', 'Banner added.');
    }
    redirect(ADMIN_URL . 'banners.php');
}

$banner = null;
if ($action === 'edit' && $id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM banners WHERE id = ?");
    $stmt->execute([$id]);
    $banner = $stmt->fetch();
}

$banners = $pdo->query("SELECT * FROM banners ORDER BY sort_order, id")->fetchAll();
?>

<?php if ($action === 'add' || $action === 'edit'): ?>
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="table-card">
            <div class="card-header"><h5 class="mb-0"><?php echo $action === 'edit' ? 'Edit' : 'Add'; ?> Banner</h5></div>
            <div class="card-body p-4">
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Banner Image <?php echo $action === 'add' ? '*' : '(leave blank to keep)'; ?></label>
                        <input type="file" name="image" class="form-control" accept="image/*" <?php echo $action === 'add' ? 'required' : ''; ?>>
                        <?php if ($banner && $banner['image']): ?>
                        <img src="../<?php echo $banner['image']; ?>" class="mt-2 rounded" style="height:80px;">
                        <?php endif; ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control" value="<?php echo $banner['title'] ?? ''; ?>" placeholder="Banner heading">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subtitle</label>
                        <input type="text" name="subtitle" class="form-control" value="<?php echo $banner['subtitle'] ?? ''; ?>" placeholder="Banner subtext">
                    </div>
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label class="form-label">Link (optional)</label>
                            <input type="text" name="link" class="form-control" value="<?php echo $banner['link'] ?? ''; ?>" placeholder="admissions.php">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Sort Order</label>
                            <input type="number" name="sort_order" class="form-control" value="<?php echo $banner['sort_order'] ?? 0; ?>">
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Save</button>
                        <a href="banners.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php else: ?>
<div class="table-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">All Banners</h5>
        <a href="banners.php?action=add" class="btn btn-sm btn-success"><i class="bi bi-plus"></i> Add Banner</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Preview</th><th>Title</th><th>Subtitle</th><th>Order</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php foreach ($banners as $b): ?>
                <tr>
                    <td><img src="../<?php echo $b['image']; ?>" style="height:50px;width:90px;object-fit:cover;border-radius:6px;" onerror="this.style.display='none'"></td>
                    <td><?php echo $b['title'] ?: '-'; ?></td>
                    <td><?php echo $b['subtitle'] ? substr($b['subtitle'], 0, 40) . '...' : '-'; ?></td>
                    <td><?php echo $b['sort_order']; ?></td>
                    <td>
                        <a href="banners.php?action=toggle&id=<?php echo $b['id']; ?>">
                            <span class="badge bg-<?php echo $b['status'] ? 'success' : 'secondary'; ?>"><?php echo $b['status'] ? 'Active' : 'Inactive'; ?></span>
                        </a>
                    </td>
                    <td>
                        <a href="banners.php?action=edit&id=<?php echo $b['id']; ?>" class="btn btn-sm btn-warning btn-action"><i class="bi bi-pencil"></i></a>
                        <a href="banners.php?action=delete&id=<?php echo $b['id']; ?>" class="btn btn-sm btn-danger btn-action" onclick="return confirm('Delete?')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($banners)): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">No banners yet. Add your first banner!</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
