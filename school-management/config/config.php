<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
define('DB_HOST', 'sql204.hstn.me');
define('DB_NAME', 'mseet_42064425_school');
define('DB_USER', 'mseet_42064425');
define('DB_PASS', 'wafa4052364');
define('DB_CHARSET', 'utf8mb4');

function detectBaseUrl() {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $script_dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
    $base_path = preg_replace('#/(admin|teacher)$#', '', rtrim($script_dir, '/'));
    return $scheme . '://' . $host . ($base_path ? $base_path . '/' : '/');
}

define('BASE_URL', detectBaseUrl());
define('ADMIN_URL', BASE_URL . 'admin/');
define('TEACHER_URL', BASE_URL . 'teacher/');

define('SITE_NAME', 'Wafa Schools System');
define('VERSION', '1.0.0');

define('SCHOOL_ADDRESS', 'Sharqpur Road Lahore');
define('SCHOOL_PHONE', '03467356250, 03245841789');
define('SCHOOL_WHATSAPP', '923467356250');

define('DEFAULT_SETTINGS', [
    'school_name' => SITE_NAME,
    'school_tagline' => 'Excellence in Education',
    'school_address' => SCHOOL_ADDRESS,
    'school_phone' => SCHOOL_PHONE,
    'school_email' => '',
    'school_website' => '',
    'school_facebook' => '',
    'school_whatsapp' => SCHOOL_WHATSAPP,
    'home_banner_title' => 'Welcome to ' . SITE_NAME,
    'home_banner_subtitle' => 'Nurturing Minds, Building Futures',
    'home_about_text' => 'We provide quality education with modern facilities.',
    'footer_text' => 'All Rights Reserved.',
]);

require_once __DIR__ . '/../includes/schema.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET,
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
    ensureDatabaseSchema($pdo);
} catch (PDOException $e) {
    die('Database connection failed: ' . $e->getMessage());
}

function getSetting($key) {
    global $pdo;
    try {
        $stmt = $pdo->prepare('SELECT setting_value FROM settings WHERE setting_key = ?');
        $stmt->execute([$key]);
        $result = $stmt->fetch();
    } catch (Exception $e) {
        $result = false;
    }
    if ($result && $result['setting_value'] !== '') {
        return $result['setting_value'];
    }
    return DEFAULT_SETTINGS[$key] ?? '';
}
