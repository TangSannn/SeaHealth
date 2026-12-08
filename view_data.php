<?php
require_once 'db_connect.php';

echo "<h1>Data User Terdaftar</h1>";

try {
    $stmt = $conn->query("SELECT id, email, created_at FROM users ORDER BY id DESC");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($users) > 0) {
        echo "<table border='1' cellpadding='10' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr style='background: #eee;'><th>ID</th><th>Email</th><th>Terdaftar Pada</th></tr>";
        foreach ($users as $u) {
            echo "<tr>";
            echo "<td>" . $u['id'] . "</td>";
            echo "<td>" . htmlspecialchars($u['email']) . "</td>";
            echo "<td>" . $u['created_at'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<h3 style='color: red;'>Belum ada user yang terdaftar.</h3>";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

echo "<br><br><a href='login.php'>Ke Halaman Login</a> | <a href='index.php'>Ke Beranda</a>";
?>