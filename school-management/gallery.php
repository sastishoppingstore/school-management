<?php
$page_title = 'Gallery - Wafa Schools System';
$active_page = 'gallery';
require_once 'includes/header.php';

$category = $_GET['category'] ?? '';
$params = [];
$sql = "SELECT * FROM gallery WHERE status = 1";

if ($category) {
    $sql .= " AND category = ?";
    $params[] = $category;
}

$sql .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$images = $stmt->fetchAll();

// Get unique categories
$cat_stmt = $pdo->query("SELECT DISTINCT category FROM gallery WHERE status = 1 ORDER BY category");
$categories = $cat_stmt->fetchAll(PDO::FETCH_COLUMN);
?>

<section class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <h1 class="fw-bold">Photo Gallery</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item active">Gallery</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="section-title">School Gallery</h2>
            <p class="text-muted">Glimpses of school life and events</p>
        </div>

        <!-- Category Filter -->
        <div class="text-center mb-4">
            <div class="btn-group" role="group">
                <a href="gallery.php" class="btn btn-outline-primary <?php echo !$category ? 'active' : ''; ?>">All</a>
                <?php foreach ($categories as $cat): ?>
                <a href="gallery.php?category=<?php echo urlencode($cat); ?>" class="btn btn-outline-primary <?php echo $category === $cat ? 'active' : ''; ?>">
                    <?php echo $cat; ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if (count($images) > 0): ?>
        <div class="row g-4">
            <?php foreach ($images as $image): ?>
            <div class="col-md-6 col-lg-4">
                <div class="gallery-item">
                    <img src="<?php echo $image['image']; ?>" alt="<?php echo $image['title']; ?>" onerror="this.src='assets/images/gallery-placeholder.jpg'">
                    <div class="gallery-overlay">
                        <h6><?php echo $image['title']; ?></h6>
                        <?php if ($image['description']): ?>
                        <p class="mb-0 small"><?php echo $image['description']; ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-5">
            <i class="bi bi-images display-1 text-muted"></i>
            <h4 class="mt-3 text-muted">No images in gallery yet</h4>
            <p>Check back later for updates.</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
