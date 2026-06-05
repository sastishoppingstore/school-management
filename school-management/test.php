<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "PHP OK<br>";

// Test DB connection
try {
    $pdo = new PDO(
        'mysql:host=sql204.hstn.me;dbname=mseet_42064425_school;charset=utf8mb4',
        'mseet_42064425',
        'wafa4052364',
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    echo "DB Connected OK<br>";
    
    // Check tables
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo "Tables: " . (count($tables) ? implode(', ', $tables) : 'NONE - No tables found') . "<br>";
    
} catch (PDOException $e) {
    echo "DB Error: " . $e->getMessage() . "<br>";
}
