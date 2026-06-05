<?php
$page_title = 'Notices - Wafa Schools System';
$active_page = 'notices';
require_once 'includes/header.php';

$category = $_GET['category'] ?? '';
$params = [];
$sql = "SELECT * FROM notices WHERE status = 1 AND is_public = 1";

if ($category) {
    $sql .= " AND category = ?";
    $params[] = $category;
}

$sql .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$notices = $stmt->fetchAll();
?>

<section class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <h1 class="fw-bold">School Notices</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item active">Notices</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="mb-0">All Notices</h5>
                    <div class="dropdown">
                        <button class="btn btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <?php echo $category ?: 'Filter by Category'; ?>
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="notices.php">All Categories</a></li>
                            <li><a class="dropdown-item" href="notices.php?category=General">General</a></li>
                            <li><a class="dropdown-item" href="notices.php?category=Exam">Exam</a></li>
                            <li><a class="dropdown-item" href="notices.php?category=Holiday">Holiday</a></li>
                            <li><a class="dropdown-item" href="notices.php?category=Admission">Admission</a></li>
                            <li><a class="dropdown-item" href="notices.php?category=Urgent">Urgent</a></li>
                        </ul>
                    </div>
                </div>

                <?php if (count($notices) > 0): ?>
                    <?php foreach ($notices as $notice): 
                        $badge_color = 'primary';
                        if ($notice['category'] === 'Urgent') {
                            $badge_color = 'danger';
                        } elseif ($notice['category'] === 'Exam') {
                            $badge_color = 'warning';
                        } elseif ($notice['category'] === 'Holiday') {
                            $badge_color = 'success';
                        } elseif ($notice['category'] === 'Admission') {
                            $badge_color = 'info';
                        }
                    ?>
                    <div class="notice-card mb-3">
                        <div class="d-flex justify-content-between align-items-start flex-wrap">
                            <div>
                                <span class="badge bg-<?php echo $badge_color; ?> mb-2"><?php echo $notice['category']; ?></span>
                                <h5><?php echo $notice['title']; ?></h5>
                                <p class="mb-2"><?php echo nl2br($notice['content']); ?></p>
                                <small class="text-muted">
                                    <i class="bi bi-calendar"></i> Posted on <?php echo formatDate($notice['created_at'], 'd M Y, h:i A'); ?>
                                </small>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="bi bi-bell display-1 text-muted"></i>
                        <h4 class="mt-3 text-muted">No notices found</h4>
                        <p>Check back later for updates.</p>
                    </div>
                <?php endif; ?>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-bell"></i> Notice Categories</h5>
                    </div>
                    <div class="list-group list-group-flush">
                        <a href="notices.php" class="list-group-item list-group-item-action d-flex justify-content-between <?php echo !$category ? 'active' : ''; ?>">
                            <span><i class="bi bi-grid"></i> All Notices</span>
                        </a>
                        <a href="notices.php?category=General" class="list-group-item list-group-item-action d-flex justify-content-between <?php echo $category === 'General' ? 'active' : ''; ?>">
                            <span><i class="bi bi-info-circle"></i> General</span>
                        </a>
                        <a href="notices.php?category=Exam" class="list-group-item list-group-item-action d-flex justify-content-between <?php echo $category === 'Exam' ? 'active' : ''; ?>">
                            <span><i class="bi bi-journal-text"></i> Exam</span>
                        </a>
                        <a href="notices.php?category=Holiday" class="list-group-item list-group-item-action d-flex justify-content-between <?php echo $category === 'Holiday' ? 'active' : ''; ?>">
                            <span><i class="bi bi-calendar-check"></i> Holiday</span>
                        </a>
                        <a href="notices.php?category=Admission" class="list-group-item list-group-item-action d-flex justify-content-between <?php echo $category === 'Admission' ? 'active' : ''; ?>">
                            <span><i class="bi bi-journal-plus"></i> Admission</span>
                        </a>
                        <a href="notices.php?category=Urgent" class="list-group-item list-group-item-action d-flex justify-content-between <?php echo $category === 'Urgent' ? 'active' : ''; ?>">
                            <span><i class="bi bi-exclamation-triangle"></i> Urgent</span>
                        </a>
                    </div>
                </div>

                <div class="card shadow-sm">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="bi bi-telephone"></i> Contact Office</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-1"><i class="bi bi-telephone text-primary me-2"></i> <?php echo getSetting('school_phone'); ?></p>
                        <p class="mb-0"><i class="bi bi-envelope text-primary me-2"></i> <?php echo getSetting('school_email'); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
