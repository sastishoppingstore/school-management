<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/functions.php';

if (!isAdminLoggedIn()) {
    redirect(ADMIN_URL . 'login.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Admin Panel'; ?> - Wafa Schools System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        body { background: #f8f9fa; }
        
        /* Sidebar */
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #1a1a2e 0%, #16213e 100%);
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            width: 260px;
            z-index: 1000;
            transition: all 0.3s;
        }
        .sidebar.collapsed { margin-left: -260px; }
        .sidebar-brand {
            padding: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar-menu { padding: 10px 0; }
        .sidebar-menu a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }
        .sidebar-menu a:hover, .sidebar-menu a.active {
            background: rgba(255,255,255,0.1);
            color: white;
            border-left-color: #667eea;
        }
        .sidebar-menu i { width: 25px; font-size: 18px; }
        
        /* Main Content */
        .main-content {
            margin-left: 260px;
            transition: all 0.3s;
        }
        .main-content.expanded { margin-left: 0; }
        
        /* Topbar */
        .topbar {
            background: white;
            padding: 15px 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .content-wrapper { padding: 25px; }
        
        /* Cards */
        .dashboard-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
            transition: all 0.3s;
        }
        .dashboard-card:hover { transform: translateY(-3px); box-shadow: 0 5px 25px rgba(0,0,0,0.1); }
        .stat-icon {
            width: 50px; height: 50px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 24px;
        }
        
        .table-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        .table-card .card-header {
            background: white;
            border-bottom: 1px solid #eee;
            padding: 20px 25px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar { margin-left: -260px; }
            .sidebar.show { margin-left: 0; }
            .main-content { margin-left: 0; }
        }
        
        .btn-action { padding: 5px 10px; font-size: 13px; }
        .badge-present { background: #d1fae5; color: #065f46; }
        .badge-absent { background: #fee2e2; color: #991b1b; }
        .badge-late { background: #fef3c7; color: #92400e; }
        .badge-leave { background: #dbeafe; color: #1e40af; }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <h5 class="mb-0"><i class="bi bi-mortarboard-fill"></i> Wafa Schools</h5>
            <small class="text-muted">Admin Panel</small>
        </div>
        <div class="sidebar-menu">
            <a href="index.php" class="<?php echo ($active_menu ?? '') === 'dashboard' ? 'active' : ''; ?>">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="students.php" class="<?php echo ($active_menu ?? '') === 'students' ? 'active' : ''; ?>">
                <i class="bi bi-people"></i> Students
            </a>
            <a href="teachers.php" class="<?php echo ($active_menu ?? '') === 'teachers' ? 'active' : ''; ?>">
                <i class="bi bi-person-badge"></i> Teachers
            </a>
            <a href="classes.php" class="<?php echo ($active_menu ?? '') === 'classes' ? 'active' : ''; ?>">
                <i class="bi bi-grid"></i> Classes
            </a>
            <a href="attendance.php" class="<?php echo ($active_menu ?? '') === 'attendance' ? 'active' : ''; ?>">
                <i class="bi bi-calendar-check"></i> Attendance
            </a>
            <a href="fees.php" class="<?php echo ($active_menu ?? '') === 'fees' ? 'active' : ''; ?>">
                <i class="bi bi-cash-stack"></i> Fee Management
            </a>
            <a href="salary.php" class="<?php echo ($active_menu ?? '') === 'salary' ? 'active' : ''; ?>">
                <i class="bi bi-wallet2"></i> Salary
            </a>
            <a href="reports.php" class="<?php echo ($active_menu ?? '') === 'reports' ? 'active' : ''; ?>">
                <i class="bi bi-graph-up"></i> Reports
            </a>
            <a href="notices.php" class="<?php echo ($active_menu ?? '') === 'notices' ? 'active' : ''; ?>">
                <i class="bi bi-bell"></i> Notices
            </a>
            <a href="admissions.php" class="<?php echo ($active_menu ?? '') === 'admissions' ? 'active' : ''; ?>">
                <i class="bi bi-journal-plus"></i> Admission Requests
            </a>
            <a href="gallery.php" class="<?php echo ($active_menu ?? '') === 'gallery' ? 'active' : ''; ?>">
                <i class="bi bi-images"></i> Gallery
            </a>
            <a href="banners.php" class="<?php echo ($active_menu ?? '') === 'banners' ? 'active' : ''; ?>">
                <i class="bi bi-image"></i> Banners
            </a>
            <a href="results.php" class="<?php echo ($active_menu ?? '') === 'results' ? 'active' : ''; ?>">
                <i class="bi bi-trophy"></i> Results
            </a>
            <a href="settings.php" class="<?php echo ($active_menu ?? '') === 'settings' ? 'active' : ''; ?>">
                <i class="bi bi-gear"></i> Settings
            </a>
            <a href="logout.php">
                <i class="bi bi-box-arrow-left"></i> Logout
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <!-- Topbar -->
        <div class="topbar">
            <div class="d-flex align-items-center">
                <button class="btn btn-sm btn-outline-secondary me-3 d-md-none" id="sidebarToggle">
                    <i class="bi bi-list"></i>
                </button>
                <h5 class="mb-0"><?php echo $page_title ?? 'Dashboard'; ?></h5>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="text-muted"><i class="bi bi-person-circle"></i> <?php echo $_SESSION['admin_name'] ?? 'Admin'; ?></span>
            </div>
        </div>
        
        <div class="content-wrapper">
            <?php showFlash(); ?>
