<?php
/**
 * Wafa Schools System - Automated Installer
 * Creates database tables, default admin, and config file
 */

session_start();

// Installation check removed - run freely

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db_host = trim($_POST['db_host'] ?? 'localhost');
    $db_name = trim($_POST['db_name'] ?? '');
    $db_user = trim($_POST['db_user'] ?? '');
    $db_pass = trim($_POST['db_pass'] ?? '');
    $school_name = trim($_POST['school_name'] ?? 'Wafa Schools System');
    $admin_email = trim($_POST['admin_email'] ?? 'admin@wafaschools.com');
    $admin_pass = trim($_POST['admin_pass'] ?? 'admin123');

    if (empty($db_name) || empty($db_user)) {
        $error = 'Database name and user are required.';
    } else {
        try {
            // Connect without database to create it
            $pdo = new PDO("mysql:host={$db_host};charset=utf8mb4", $db_user, $db_pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]);

            // Create database if not exists
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$db_name}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $pdo->exec("USE `{$db_name}`");

            // Create tables
            $tables = [
                // Admins table
                "CREATE TABLE IF NOT EXISTS admins (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    name VARCHAR(100) NOT NULL DEFAULT 'Administrator',
                    email VARCHAR(100) NOT NULL UNIQUE,
                    password VARCHAR(255) NOT NULL,
                    role ENUM('super_admin', 'admin') DEFAULT 'super_admin',
                    status TINYINT(1) DEFAULT 1,
                    last_login DATETIME NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB",

                // Teachers table
                "CREATE TABLE IF NOT EXISTS teachers (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    teacher_id VARCHAR(20) NOT NULL UNIQUE,
                    name VARCHAR(100) NOT NULL,
                    email VARCHAR(100) NOT NULL UNIQUE,
                    password VARCHAR(255) NOT NULL,
                    phone VARCHAR(20),
                    qualification VARCHAR(200),
                    experience VARCHAR(50),
                    subjects TEXT,
                    address TEXT,
                    photo VARCHAR(255),
                    salary DECIMAL(10,2) DEFAULT 0,
                    joining_date DATE,
                    status TINYINT(1) DEFAULT 1,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB",

                // Classes table
                "CREATE TABLE IF NOT EXISTS classes (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    class_name VARCHAR(20) NOT NULL,
                    section VARCHAR(10) NOT NULL DEFAULT 'A',
                    capacity INT DEFAULT 40,
                    teacher_id INT,
                    description TEXT,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE SET NULL
                ) ENGINE=InnoDB",

                // Students table
                "CREATE TABLE IF NOT EXISTS students (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    student_id VARCHAR(20) NOT NULL UNIQUE,
                    name VARCHAR(100) NOT NULL,
                    father_name VARCHAR(100),
                    mother_name VARCHAR(100),
                    email VARCHAR(100),
                    phone VARCHAR(20),
                    dob DATE,
                    gender ENUM('Male', 'Female', 'Other'),
                    address TEXT,
                    class_id INT,
                    section VARCHAR(10),
                    roll_number VARCHAR(20),
                    photo VARCHAR(255),
                    admission_date DATE,
                    blood_group VARCHAR(10),
                    status TINYINT(1) DEFAULT 1,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE SET NULL
                ) ENGINE=InnoDB",

                // Attendance table
                "CREATE TABLE IF NOT EXISTS attendance (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    student_id INT,
                    teacher_id INT,
                    class_id INT,
                    date DATE NOT NULL,
                    status ENUM('Present', 'Absent', 'Late', 'Leave') DEFAULT 'Present',
                    remarks VARCHAR(255),
                    marked_by INT,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
                    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE CASCADE,
                    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
                    UNIQUE KEY unique_attendance (student_id, date)
                ) ENGINE=InnoDB",

                // Fees structure table
                "CREATE TABLE IF NOT EXISTS fee_structures (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    class_id INT,
                    fee_type VARCHAR(50) NOT NULL,
                    amount DECIMAL(10,2) NOT NULL,
                    frequency ENUM('Monthly', 'Quarterly', 'Yearly') DEFAULT 'Monthly',
                    description TEXT,
                    status TINYINT(1) DEFAULT 1,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE
                ) ENGINE=InnoDB",

                // Payments table
                "CREATE TABLE IF NOT EXISTS payments (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    student_id INT,
                    fee_structure_id INT,
                    amount DECIMAL(10,2) NOT NULL,
                    payment_month VARCHAR(20),
                    payment_year INT,
                    payment_date DATE,
                    payment_method ENUM('Cash', 'Bank Transfer', 'Online', 'Cheque') DEFAULT 'Cash',
                    transaction_id VARCHAR(100),
                    status ENUM('Paid', 'Pending', 'Partial') DEFAULT 'Paid',
                    remarks TEXT,
                    collected_by INT,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
                    FOREIGN KEY (fee_structure_id) REFERENCES fee_structures(id) ON DELETE SET NULL
                ) ENGINE=InnoDB",

                // Salaries table
                "CREATE TABLE IF NOT EXISTS salaries (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    teacher_id INT,
                    basic_salary DECIMAL(10,2) NOT NULL,
                    allowances DECIMAL(10,2) DEFAULT 0,
                    deductions DECIMAL(10,2) DEFAULT 0,
                    net_salary DECIMAL(10,2) NOT NULL,
                    salary_month VARCHAR(20),
                    salary_year INT,
                    payment_date DATE,
                    status ENUM('Paid', 'Pending') DEFAULT 'Pending',
                    remarks TEXT,
                    paid_by INT,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE CASCADE
                ) ENGINE=InnoDB",

                // Notices table
                "CREATE TABLE IF NOT EXISTS notices (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    title VARCHAR(200) NOT NULL,
                    content TEXT NOT NULL,
                    category ENUM('General', 'Exam', 'Holiday', 'Admission', 'Urgent') DEFAULT 'General',
                    is_public TINYINT(1) DEFAULT 1,
                    status TINYINT(1) DEFAULT 1,
                    posted_by INT,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB",

                // Admissions table
                "CREATE TABLE IF NOT EXISTS admissions (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    student_name VARCHAR(100) NOT NULL,
                    father_name VARCHAR(100),
                    mother_name VARCHAR(100),
                    dob DATE,
                    gender ENUM('Male', 'Female', 'Other'),
                    phone VARCHAR(20),
                    email VARCHAR(100),
                    address TEXT,
                    applying_for_class VARCHAR(20),
                    previous_school VARCHAR(200),
                    marksheet_file VARCHAR(255),
                    status ENUM('Pending', 'Approved', 'Rejected') DEFAULT 'Pending',
                    remarks TEXT,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB",

                // Gallery table
                "CREATE TABLE IF NOT EXISTS gallery (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    title VARCHAR(200),
                    description TEXT,
                    image VARCHAR(255) NOT NULL,
                    category VARCHAR(50),
                    status TINYINT(1) DEFAULT 1,
                    uploaded_by INT,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB",

                // Banners table
                "CREATE TABLE IF NOT EXISTS banners (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    title VARCHAR(200),
                    subtitle VARCHAR(300),
                    image VARCHAR(255) NOT NULL,
                    link VARCHAR(255),
                    sort_order INT DEFAULT 0,
                    status TINYINT(1) DEFAULT 1,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB",

                // Results table
                "CREATE TABLE IF NOT EXISTS results (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    exam_name VARCHAR(200) NOT NULL,
                    class_name VARCHAR(50),
                    session VARCHAR(20),
                    student_name VARCHAR(100) NOT NULL,
                    roll_number VARCHAR(30),
                    total_marks INT,
                    obtained_marks INT,
                    percentage DECIMAL(5,2),
                    position INT,
                    grade VARCHAR(10),
                    status TINYINT(1) DEFAULT 1,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB",

                // Website settings table
                "CREATE TABLE IF NOT EXISTS settings (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    setting_key VARCHAR(100) NOT NULL UNIQUE,
                    setting_value TEXT,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB"
            ];

            foreach ($tables as $sql) {
                $pdo->exec($sql);
            }

            // Insert default admin
            $hashedPassword = password_hash($admin_pass, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare("INSERT IGNORE INTO admins (name, email, password, role) VALUES (?, ?, ?, 'super_admin')");
            $stmt->execute(['Administrator', $admin_email, $hashedPassword]);

            // Insert sample classes (1-12 with section A)
            $class_stmt = $pdo->prepare("INSERT IGNORE INTO classes (class_name, section, capacity, description) VALUES (?, 'A', 40, ?)");
            for ($i = 1; $i <= 12; $i++) {
                $suffix = ($i == 1) ? 'st' : (($i == 2) ? 'nd' : (($i == 3) ? 'rd' : 'th'));
                $class_stmt->execute([$i, "Class {$i}{$suffix} - Standard Curriculum"]);
            }

            // Insert default settings
            $settings = [
                ['school_name', $school_name],
                ['school_tagline', 'Excellence in Education'],
                ['school_address', 'Sharqpur Road Lahore'],
                ['school_phone', '03467356250, 03245841789'],
                ['school_email', ''],
                ['school_website', ''],
                ['school_whatsapp', '923467356250'],
                ['home_banner_title', 'Welcome to ' . $school_name],
                ['home_banner_subtitle', 'Nurturing Minds, Building Futures'],
                ['home_about_text', 'We provide quality education from Class 1 to Class 12 with experienced teachers and modern facilities.'],
                ['footer_text', 'All Rights Reserved.']
            ];
            $set_stmt = $pdo->prepare("INSERT IGNORE INTO settings (setting_key, setting_value) VALUES (?, ?)");
            foreach ($settings as $s) {
                $set_stmt->execute($s);
            }

            // Write config file
            $config_content = "<?php\n";
            $config_content .= "/**\n";
            $config_content .= " * Wafa Schools System - Configuration\n";
            $config_content .= " * Auto-generated by install.php\n";
            $config_content .= " */\n\n";
            $config_content .= "define('DB_HOST', '{$db_host}');\n";
            $config_content .= "define('DB_NAME', '{$db_name}');\n";
            $config_content .= "define('DB_USER', '{$db_user}');\n";
            $config_content .= "define('DB_PASS', '{$db_pass}');\n";
            $config_content .= "define('DB_CHARSET', 'utf8mb4');\n\n";
            $config_content .= "function detectBaseUrl() {\n";
            $config_content .= "    \$scheme = (!empty(\$_SERVER['HTTPS']) && \$_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';\n";
            $config_content .= "    \$host = \$_SERVER['HTTP_HOST'] ?? 'localhost';\n";
            $config_content .= "    \$script_dir = str_replace('\\\\', '/', dirname(\$_SERVER['SCRIPT_NAME'] ?? '/'));\n";
            $config_content .= "    \$base_path = preg_replace('#/(admin|teacher)$#', '', rtrim(\$script_dir, '/'));\n";
            $config_content .= "    return \$scheme . '://' . \$host . (\$base_path ? \$base_path . '/' : '/');\n";
            $config_content .= "}\n\n";
            $config_content .= "define('BASE_URL', detectBaseUrl());\n";
            $config_content .= "define('ADMIN_URL', BASE_URL . 'admin/');\n";
            $config_content .= "define('TEACHER_URL', BASE_URL . 'teacher/');\n\n";
            $config_content .= "define('SITE_NAME', 'Wafa Schools System');\n";
            $config_content .= "define('VERSION', '1.0.0');\n\n";
            $config_content .= "define('SCHOOL_ADDRESS', 'Sharqpur Road Lahore');\n";
            $config_content .= "define('SCHOOL_PHONE', '03467356250, 03245841789');\n";
            $config_content .= "define('SCHOOL_WHATSAPP', '923467356250');\n\n";
            $config_content .= "define('DEFAULT_SETTINGS', [\n";
            $config_content .= "    'school_name' => SITE_NAME,\n";
            $config_content .= "    'school_tagline' => 'Excellence in Education',\n";
            $config_content .= "    'school_address' => SCHOOL_ADDRESS,\n";
            $config_content .= "    'school_phone' => SCHOOL_PHONE,\n";
            $config_content .= "    'school_email' => '',\n";
            $config_content .= "    'school_website' => '',\n";
            $config_content .= "    'school_facebook' => '',\n";
            $config_content .= "    'school_whatsapp' => SCHOOL_WHATSAPP,\n";
            $config_content .= "    'home_banner_title' => 'Welcome to ' . SITE_NAME,\n";
            $config_content .= "    'home_banner_subtitle' => 'Nurturing Minds, Building Futures',\n";
            $config_content .= "    'home_about_text' => 'We provide quality education with modern facilities.',\n";
            $config_content .= "    'footer_text' => 'All Rights Reserved.',\n";
            $config_content .= "]);\n\n";
            $config_content .= "require_once __DIR__ . '/../includes/schema.php';\n\n";
            $config_content .= "session_start();\n\n";
            $config_content .= "try {\n";
            $config_content .= "    \$pdo = new PDO(\n";
            $config_content .= "        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET,\n";
            $config_content .= "        DB_USER,\n";
            $config_content .= "        DB_PASS,\n";
            $config_content .= "        [\n";
            $config_content .= "            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,\n";
            $config_content .= "            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,\n";
            $config_content .= "            PDO::ATTR_EMULATE_PREPARES => false\n";
            $config_content .= "        ]\n";
            $config_content .= "    );\n";
            $config_content .= "    ensureDatabaseSchema(\$pdo);\n";
            $config_content .= "} catch (PDOException \$e) {\n";
            $config_content .= "    die('Database connection failed: ' . \$e->getMessage());\n";
            $config_content .= "}\n\n";
            $config_content .= "function getSetting(\$key) {\n";
            $config_content .= "    global \$pdo;\n";
            $config_content .= "    try {\n";
            $config_content .= "        \$stmt = \$pdo->prepare('SELECT setting_value FROM settings WHERE setting_key = ?');\n";
            $config_content .= "        \$stmt->execute([\$key]);\n";
            $config_content .= "        \$result = \$stmt->fetch();\n";
            $config_content .= "    } catch (Exception \$e) {\n";
            $config_content .= "        \$result = false;\n";
            $config_content .= "    }\n";
            $config_content .= "    if (\$result && \$result['setting_value'] !== '') {\n";
            $config_content .= "        return \$result['setting_value'];\n";
            $config_content .= "    }\n";
            $config_content .= "    return DEFAULT_SETTINGS[\$key] ?? '';\n";
            $config_content .= "}\n";

            if (!is_dir(__DIR__ . '/config')) {
                mkdir(__DIR__ . '/config', 0755, true);
            }
            file_put_contents(__DIR__ . '/config/config.php', $config_content);

            // Create .htaccess for security
            $htaccess = "Options -Indexes\n";
            $htaccess .= "RewriteEngine On\n\n";
            $htaccess .= "# Protect sensitive files\n";
            $htaccess .= "<FilesMatch \"\\.(sql|log|ini)$\">\n";
            $htaccess .= "    Order allow,deny\n";
            $htaccess .= "    Deny from all\n";
            $htaccess .= "</FilesMatch>\n\n";
            $htaccess .= "# PHP settings\n";
            $htaccess .= "php_flag display_errors off\n";
            $htaccess .= "php_value upload_max_filesize 10M\n";
            $htaccess .= "php_value post_max_size 10M\n";

            file_put_contents(__DIR__ . '/.htaccess', $htaccess);

            $success = '<div class="alert alert-success">
                <h4 class="alert-heading">Installation Completed Successfully!</h4>
                <p>Your Wafa Schools System has been installed and is ready to use.</p>
                <hr>
                <p><strong>Admin Login:</strong></p>
                <ul>
                    <li>Email: ' . htmlspecialchars($admin_email) . '</li>
                    <li>Password: ' . htmlspecialchars($admin_pass) . '</li>
                </ul>
                <p><strong>Important:</strong> Please delete install.php immediately for security.</p>
                <div class="mt-3">
                    <a href="admin/login.php" class="btn btn-primary">Go to Admin Panel</a>
                    <a href="index.php" class="btn btn-outline-primary ms-2">View Website</a>
                </div>
            </div>';

        } catch (PDOException $e) {
            $error = 'Database Error: ' . $e->getMessage();
        } catch (Exception $e) {
            $error = 'Error: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Install - Wafa Schools System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .install-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 40px;
            max-width: 600px;
            width: 100%;
        }
        .logo-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 40px;
            color: white;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-install {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 12px 40px;
            border-radius: 25px;
            font-weight: 600;
        }
        .btn-install:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
            color: white;
        }
    </style>
</head>
<body>
    <div class="install-card">
        <div class="logo-icon">
            <i class="bi bi-mortarboard-fill"></i>
        </div>
        <h2 class="text-center mb-1">Wafa Schools System</h2>
        <p class="text-muted text-center mb-4">Installation Wizard</p>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <?php echo $success; ?>
        <?php else: ?>
            <form method="POST" action="" id="installForm">
                <h5 class="mb-3 text-primary"><i class="bi bi-building"></i> School Information</h5>
                <div class="mb-3">
                    <label class="form-label">School Name</label>
                    <input type="text" name="school_name" class="form-control" value="Wafa Schools System" required placeholder="Enter your school name">
                </div>

                <hr class="my-4">
                <h5 class="mb-3 text-primary"><i class="bi bi-database"></i> Database Configuration</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Database Host</label>
                        <input type="text" name="db_host" class="form-control" value="sql204.hstn.me" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Database Name</label>
                        <input type="text" name="db_name" class="form-control" value="mseet_42064425_school" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Database User</label>
                        <input type="text" name="db_user" class="form-control" value="mseet_42064425" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Database Password</label>
                        <input type="password" name="db_pass" class="form-control" value="wafa4052364">
                    </div>
                </div>

                <hr class="my-4">
                <h5 class="mb-3 text-primary"><i class="bi bi-shield-lock"></i> Admin Account</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Admin Email</label>
                        <input type="email" name="admin_email" class="form-control" value="admin@wafaschools.com" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Admin Password</label>
                        <input type="text" name="admin_pass" class="form-control" value="admin123" required>
                    </div>
                </div>

                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-install btn-lg">
                        <i class="bi bi-gear"></i> Install System
                    </button>
                </div>
            </form>
        <?php endif; ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
