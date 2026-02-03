<?php
require_once '../config/db.php';

try {
    // Delete existing admin
    $pdo->exec("DELETE FROM users WHERE email = 'admin@example.com'");

    // Create new admin
    $pass = password_hash('admin123', PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (username, email, password, role) VALUES ('admin', 'admin@example.com', '$pass', 'admin')";

    $pdo->exec($sql);

    echo "<h1>Admin Reset Successful</h1>";
    echo "<p>Admin user created.</p>";
    echo "<p>Email: <b>admin@example.com</b></p>";
    echo "<p>Password: <b>admin123</b></p>";
    echo "<br><a href='login.php'>Go to Login</a>";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>