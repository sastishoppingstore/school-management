<?php
/**
 * Common Functions
 */

// Check if user is admin logged in
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

// Check if teacher is logged in
function isTeacherLoggedIn() {
    return isset($_SESSION['teacher_id']) && !empty($_SESSION['teacher_id']);
}

// Redirect helper
function redirect($url) {
    if (!headers_sent()) {
        header("Location: " . $url);
    } else {
        echo '<script>window.location.href="' . $url . '";</script>';
    }
    exit();
}

// Flash message
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function showFlash() {
    $flash = getFlash();
    if ($flash) {
        $class = $flash['type'] === 'success' ? 'alert-success' : ($flash['type'] === 'error' ? 'alert-danger' : 'alert-info');
        echo '<div class="alert ' . $class . ' alert-dismissible fade show">' . $flash['message'] . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
}

// Sanitize input
function sanitize($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

// Generate unique ID
function generateId($prefix, $length = 6) {
    return $prefix . date('Y') . strtoupper(substr(uniqid(), -$length));
}

// Format date
function formatDate($date, $format = 'd M, Y') {
    return $date ? date($format, strtotime($date)) : '-';
}

// Format amount
function formatAmount($amount) {
    return number_format($amount, 2);
}

// Get counts for dashboard
function getCount($table, $condition = '1=1') {
    global $pdo;
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM {$table} WHERE {$condition}");
    return $stmt->fetch()['count'] ?? 0;
}

// Get all classes
function getClasses() {
    global $pdo;
    $stmt = $pdo->query("SELECT c.*, t.name as teacher_name FROM classes c LEFT JOIN teachers t ON c.teacher_id = t.id ORDER BY c.class_name, c.section");
    return $stmt->fetchAll();
}

// Get students by class
function getStudentsByClass($class_id, $section = null) {
    global $pdo;
    $sql = "SELECT s.*, c.class_name FROM students s LEFT JOIN classes c ON s.class_id = c.id WHERE s.class_id = ?";
    $params = [$class_id];
    if ($section) {
        $sql .= " AND s.section = ?";
        $params[] = $section;
    }
    $sql .= " AND s.status = 1 ORDER BY s.roll_number, s.name";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

// Get attendance for a date
function getAttendance($class_id, $date) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT a.*, s.name as student_name, s.roll_number FROM attendance a JOIN students s ON a.student_id = s.id WHERE a.class_id = ? AND a.date = ?");
    $stmt->execute([$class_id, $date]);
    return $stmt->fetchAll();
}

// Get fee summary
function getFeeSummary($month = null, $year = null) {
    global $pdo;
    $month = $month ?? date('F');
    $year = $year ?? date('Y');
    
    $stmt = $pdo->prepare("SELECT 
        COUNT(*) as total_payments,
        SUM(amount) as total_collected,
        status FROM payments 
        WHERE payment_month = ? AND payment_year = ? 
        GROUP BY status");
    $stmt->execute([$month, $year]);
    return $stmt->fetchAll();
}

// Upload file helper
function uploadFile($file, $directory, $allowed_types = ['jpg', 'jpeg', 'png', 'gif']) {
    if ($file['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed_types)) {
            $filename = uniqid() . '_' . time() . '.' . $ext;
            $path = $directory . '/' . $filename;
            $full_dir = __DIR__ . '/../' . $directory;
            if (!is_dir($full_dir)) {
                mkdir($full_dir, 0755, true);
            }
            if (move_uploaded_file($file['tmp_name'], $full_dir . '/' . $filename)) {
                return $path;
            }
        }
    }
    return false;
}

// Pagination helper
function paginate($total, $per_page = 20, $page = 1) {
    $total_pages = ceil($total / $per_page);
    $page = max(1, min($page, $total_pages));
    $offset = ($page - 1) * $per_page;
    return [
        'page' => $page,
        'per_page' => $per_page,
        'total_pages' => $total_pages,
        'offset' => $offset,
        'total' => $total
    ];
}

// Send WhatsApp message link
function whatsappLink($phone, $message = '') {
    $primary_phone = trim(explode(',', (string) $phone)[0]);
    $phone = preg_replace('/[^0-9]/', '', $primary_phone);
    if (substr($phone, 0, 1) === '0') {
        $phone = '92' . substr($phone, 1);
    } elseif (substr($phone, 0, 1) === '3' && strlen($phone) === 10) {
        $phone = '92' . $phone;
    }
    return 'https://wa.me/' . $phone . ($message ? '?text=' . urlencode($message) : '');
}
