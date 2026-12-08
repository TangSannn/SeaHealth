<?php
require_once 'db_connect.php';

echo "<h1>Pemeriksaan Database (Users)</h1>";

try {
    $stmt = $conn->query("DESCRIBE users");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
    foreach ($columns as $col) {
        echo "<tr>";
        echo "<td>" . $col['Field'] . "</td>";
        echo "<td>" . $col['Type'] . "</td>";
        echo "<td>" . $col['Null'] . "</td>";
        echo "<td>" . $col['Key'] . "</td>";
        echo "<td>" . $col['Default'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";

    // Check if password column exists specifically
    $hasPassword = false;
    foreach ($columns as $col) {
        if ($col['Field'] === 'password')
            $hasPassword = true;
    }

    if ($hasPassword) {
        echo "<h2 style='color: green;'>✅ Kolom PASSWORD Ditemukan. Database Benar.</h2>";
    } else {
        echo "<h2 style='color: red;'>❌ Kolom PASSWORD TIDAK ADA! Silakan jalankan fix_db.php</h2>";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

echo "<br><br><a href='fix_db.php'><button style='padding: 10px 20px; font-size: 16px;'>KLIK DISINI UNTUK PERBAIKI (RESET) DATABASE</button></a>";
?>