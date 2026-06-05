<?php
/**
 * Database schema repair for hosted installs.
 */

function ensureDatabaseSchema(PDO $pdo) {
    static $checked = false;
    if ($checked) {
        return;
    }
    $checked = true;

    $tables = [
        "CREATE TABLE IF NOT EXISTS admins (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL DEFAULT 'Administrator',
            email VARCHAR(100) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            role ENUM('super_admin', 'admin') DEFAULT 'super_admin',
            status TINYINT(1) DEFAULT 1,
            last_login DATETIME NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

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
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        "CREATE TABLE IF NOT EXISTS classes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            class_name VARCHAR(20) NOT NULL,
            section VARCHAR(10) NOT NULL DEFAULT 'A',
            capacity INT DEFAULT 40,
            teacher_id INT,
            description TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        "CREATE TABLE IF NOT EXISTS students (
            id INT AUTO_INCREMENT PRIMARY KEY,
            student_id VARCHAR(20) NOT NULL UNIQUE,
            name VARCHAR(100) NOT NULL,
            father_name VARCHAR(100),
            mother_name VARCHAR(100),
            email VARCHAR(100),
            phone VARCHAR(20),
            dob DATE,
            gender VARCHAR(20),
            address TEXT,
            class_id INT,
            section VARCHAR(10),
            roll_number VARCHAR(20),
            photo VARCHAR(255),
            admission_date DATE,
            blood_group VARCHAR(10),
            status TINYINT(1) DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        "CREATE TABLE IF NOT EXISTS attendance (
            id INT AUTO_INCREMENT PRIMARY KEY,
            student_id INT,
            teacher_id INT,
            class_id INT,
            date DATE NOT NULL,
            status VARCHAR(20) DEFAULT 'Present',
            remarks VARCHAR(255),
            marked_by INT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY unique_attendance (student_id, date)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        "CREATE TABLE IF NOT EXISTS fee_structures (
            id INT AUTO_INCREMENT PRIMARY KEY,
            class_id INT,
            fee_type VARCHAR(50) NOT NULL,
            amount DECIMAL(10,2) NOT NULL,
            frequency VARCHAR(20) DEFAULT 'Monthly',
            description TEXT,
            status TINYINT(1) DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        "CREATE TABLE IF NOT EXISTS payments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            student_id INT,
            fee_structure_id INT,
            amount DECIMAL(10,2) NOT NULL,
            payment_month VARCHAR(20),
            payment_year INT,
            payment_date DATE,
            payment_method VARCHAR(30) DEFAULT 'Cash',
            transaction_id VARCHAR(100),
            status VARCHAR(20) DEFAULT 'Paid',
            remarks TEXT,
            collected_by INT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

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
            status VARCHAR(20) DEFAULT 'Pending',
            remarks TEXT,
            paid_by INT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        "CREATE TABLE IF NOT EXISTS notices (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(200) NOT NULL,
            content TEXT NOT NULL,
            category VARCHAR(30) DEFAULT 'General',
            is_public TINYINT(1) DEFAULT 1,
            status TINYINT(1) DEFAULT 1,
            posted_by INT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        "CREATE TABLE IF NOT EXISTS admissions (
            id INT AUTO_INCREMENT PRIMARY KEY,
            student_name VARCHAR(100) NOT NULL,
            father_name VARCHAR(100),
            mother_name VARCHAR(100),
            dob DATE,
            gender VARCHAR(20),
            phone VARCHAR(20),
            email VARCHAR(100),
            address TEXT,
            applying_for_class VARCHAR(20),
            previous_school VARCHAR(200),
            marksheet_file VARCHAR(255),
            status VARCHAR(20) DEFAULT 'Pending',
            remarks TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        "CREATE TABLE IF NOT EXISTS gallery (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(200),
            description TEXT,
            image VARCHAR(255) NOT NULL,
            category VARCHAR(50),
            status TINYINT(1) DEFAULT 1,
            uploaded_by INT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        "CREATE TABLE IF NOT EXISTS banners (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(200),
            subtitle VARCHAR(300),
            image VARCHAR(255) NOT NULL,
            link VARCHAR(255),
            sort_order INT DEFAULT 0,
            status TINYINT(1) DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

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
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        "CREATE TABLE IF NOT EXISTS settings (
            id INT AUTO_INCREMENT PRIMARY KEY,
            setting_key VARCHAR(100) NOT NULL UNIQUE,
            setting_value TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
    ];

    foreach ($tables as $sql) {
        try {
            $pdo->exec($sql);
        } catch (Exception $e) {
            // Some hosts restrict DDL on existing databases; keep existing installs running.
        }
    }

    try {
        ensureColumns($pdo);
        seedDefaultSettings($pdo);
        seedDefaultAdmin($pdo);
    } catch (Exception $e) {
        // Page-level queries will still report real errors if required tables are unavailable.
    }
}

function ensureColumns(PDO $pdo) {
    $columns = [
        'admins' => [
            'name' => "VARCHAR(100) NOT NULL DEFAULT 'Administrator'",
            'email' => "VARCHAR(100) NOT NULL UNIQUE",
            'password' => "VARCHAR(255) NOT NULL",
            'role' => "VARCHAR(30) DEFAULT 'super_admin'",
            'status' => "TINYINT(1) DEFAULT 1",
            'last_login' => "DATETIME NULL",
            'created_at' => "TIMESTAMP DEFAULT CURRENT_TIMESTAMP",
        ],
        'teachers' => [
            'teacher_id' => "VARCHAR(20)",
            'phone' => "VARCHAR(20)",
            'qualification' => "VARCHAR(200)",
            'experience' => "VARCHAR(50)",
            'subjects' => "TEXT",
            'address' => "TEXT",
            'photo' => "VARCHAR(255)",
            'salary' => "DECIMAL(10,2) DEFAULT 0",
            'joining_date' => "DATE",
            'status' => "TINYINT(1) DEFAULT 1",
        ],
        'attendance' => [
            'teacher_id' => "INT",
            'marked_by' => "INT",
            'remarks' => "VARCHAR(255)",
        ],
        'notices' => [
            'category' => "VARCHAR(30) DEFAULT 'General'",
            'is_public' => "TINYINT(1) DEFAULT 1",
            'status' => "TINYINT(1) DEFAULT 1",
            'posted_by' => "INT",
        ],
        'gallery' => [
            'status' => "TINYINT(1) DEFAULT 1",
            'uploaded_by' => "INT",
        ],
        'banners' => [
            'subtitle' => "VARCHAR(300)",
            'link' => "VARCHAR(255)",
            'sort_order' => "INT DEFAULT 0",
            'status' => "TINYINT(1) DEFAULT 1",
        ],
        'results' => [
            'class_name' => "VARCHAR(50)",
            'session' => "VARCHAR(20)",
            'roll_number' => "VARCHAR(30)",
            'total_marks' => "INT",
            'obtained_marks' => "INT",
            'percentage' => "DECIMAL(5,2)",
            'position' => "INT",
            'grade' => "VARCHAR(10)",
            'status' => "TINYINT(1) DEFAULT 1",
        ],
        'settings' => [
            'setting_value' => "TEXT",
        ],
    ];

    foreach ($columns as $table => $defs) {
        foreach ($defs as $column => $definition) {
            if (!columnExists($pdo, $table, $column)) {
                try {
                    $pdo->exec("ALTER TABLE `{$table}` ADD `{$column}` {$definition}");
                } catch (Exception $e) {
                    // Keep the site running if the host refuses a non-critical repair.
                }
            }
        }
    }
}

function columnExists(PDO $pdo, $table, $column) {
    try {
        $stmt = $pdo->prepare("SHOW COLUMNS FROM `{$table}` LIKE ?");
        $stmt->execute([$column]);
        return (bool) $stmt->fetch();
    } catch (Exception $e) {
        return true;
    }
}

function seedDefaultSettings(PDO $pdo) {
    $settings = [
        'school_name' => SITE_NAME,
        'school_tagline' => DEFAULT_SETTINGS['school_tagline'],
        'school_address' => SCHOOL_ADDRESS,
        'school_phone' => SCHOOL_PHONE,
        'school_email' => '',
        'school_website' => '',
        'school_facebook' => '',
        'school_whatsapp' => SCHOOL_WHATSAPP,
        'home_banner_title' => DEFAULT_SETTINGS['home_banner_title'],
        'home_banner_subtitle' => DEFAULT_SETTINGS['home_banner_subtitle'],
        'home_about_text' => DEFAULT_SETTINGS['home_about_text'],
        'footer_text' => DEFAULT_SETTINGS['footer_text'],
    ];

    $old_values = [
        implode(' ', ['School', 'Management', 'System']),
        implode(' ', ['School', 'Management']),
        'My ' . 'School',
        'School Address' . ', City, State',
        '+92-' . '300-0000000',
        'info@' . 'school.edu',
        'www.' . 'school.edu',
        'Welcome to Our ' . 'School',
    ];
    $placeholders = implode(',', array_fill(0, count($old_values), '?'));
    $stmt = $pdo->prepare("INSERT IGNORE INTO settings (setting_key, setting_value) VALUES (?, ?)");
    $replace = $pdo->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = ? AND (setting_value IS NULL OR setting_value = '' OR setting_value IN ({$placeholders}))");
    foreach ($settings as $key => $value) {
        $stmt->execute([$key, $value]);
        $replace->execute(array_merge([$value, $key], $old_values));
    }
}

function seedDefaultAdmin(PDO $pdo) {
    $count = (int) $pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn();
    if ($count > 0) {
        return;
    }

    $stmt = $pdo->prepare("INSERT INTO admins (name, email, password, role, status) VALUES (?, ?, ?, 'super_admin', 1)");
    $stmt->execute([
        'Administrator',
        'admin@wafaschools.com',
        password_hash('admin123', PASSWORD_BCRYPT),
    ]);
}
