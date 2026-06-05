<?php
$page_title = 'Gallery Management';
$active_menu = 'gallery';
require_once __DIR__ . '/includes/header.php';

$action = $_GET['action'] ?? 'list';
$id = intval($_GET['id'] ?? 0);

if ($action === 'delete' && $id > 0) {
    $stmt = $pdo->prepare("SELECT image FROM gallery WHERE id = ?");
    $stmt->execute([$id]);
    $img = $stmt->fetch();
    if ($img && file_exists(__DIR__ . '/../' . $img['image'])) {
        @unlink(__DIR__ . '/../' . $img['image']);
    }
    $pdo->prepare("DELETE FROM gallery WHERE id = ?")->execute([$id]);
    setFlash('success', 'Image deleted.');
    redirect(ADMIN_URL . 'gallery.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $category = sanitize($_POST['category'] ?? 'General');

    if (!empty($_FILES['image']['name'])) {
        $image_path = uploadFile($_FILES['image'], 'uploads/gallery');
        if ($image_path) {
            $pdo->prepare("INSERT INTO gallery (title, description, image, category, uploaded_by) VALUES (?, ?, ?, ?, ?)")
                ->execute([$title, $description, $image_path, $category, $_SESSION['admin_id']]);
            setFlash('success', 'Image uploaded successfully.');
        } else {
            setFlash('error', 'Failed to upload image.');
        }
    }
    redirect(ADMIN_URL . 'gallery.php');
}

// List images
$images = $pdo->query("SELECT g.*, a.name as uploaded_by_name FROM gallery g LEFT JOIN admins a ON g.uploaded_by = a.id ORDER BY g.created_at DESC")->fetchAll();
?>

<?php if ($action === 'add'): ?>
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="table-card">
            <div class="card-header"><h5 class="mb-0">Upload Image</h5></div>
            <div class="card-body p-4">
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Image *</label>
                        <input type="file" name="image" class="form-control" accept="image/*" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <input type="text" name="category" class="form-control" placeholder="Events, Campus, Sports, etc.">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-upload"></i> Upload</button>
                        <a href="gallery.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php else: ?>
<div class="table-card">
    <div class="card-header d-flex justify-content-between">
        <h5 class="mb-0">Gallery Images</h5>
        <a href="gallery.php?action=add" class="btn btn-sm btn-success"><i class="bi bi-plus"></i> Upload Image</a>
    </div>
    <div class="card-body p-4">
        <?php if (count($images) > 0): ?>
        <div class="row g-3">
            <?php foreach ($images as $img): ?>
            <div class="col-md-4 col-lg-3">
                <div class="card">
                    <img src="../<?php echo $img['image']; ?>" class="card-img-top" style="height:150px; object-fit:cover;" onerror="this.src='../assets/images/gallery-placeholder.jpg'">
                    <div class="card-body p-2">
                        <h6 class="card-title mb-1"><?php echo $img['title'] ?: 'Untitled'; ?></h6>
                        <span class="badge bg-secondary"><?php echo $img['category'] ?: 'General'; ?></span>
                        <div class="mt-2">
                            <a href="gallery.php?action=delete&id=<?php echo $img['id']; ?>" class="btn btn-sm btn-danger w-100" onclick="return confirm('Delete this image?')"><i class="bi bi-trash"></i> Delete</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-5">
            <i class="bi bi-images display-1 text-muted"></i>
            <p class="mt-3 text-muted">No images in gallery yet</p>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
