<?php
require_once 'db_connect.php';

try {
    // Disable Foreign Key Checks to allow dropping 'users'
    $conn->exec("SET FOREIGN_KEY_CHECKS = 0");

    // Drop the table locally
    $conn->exec("DROP TABLE IF EXISTS users");

    // Recreate with correct columns
    $sql = "CREATE TABLE users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(255) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        full_name VARCHAR(100),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";

    $conn->exec($sql);

    // Re-enable Foreign Key Checks
    $conn->exec("SET FOREIGN_KEY_CHECKS = 1");

    echo "Tabel 'users' berhasil di-reset sepenuhnya (FK Checks bypassed). Struktur sekarang benar.";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>