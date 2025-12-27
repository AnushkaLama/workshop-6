<?php
$host = 'localhost';
$dbname = 'school_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $pdo->exec("CREATE DATABASE IF NOT EXISTS $dbname");
    
    $pdo->exec("USE $dbname");

    $sql = "CREATE TABLE IF NOT EXISTS students (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        course VARCHAR(100) NOT NULL
    )";
    $pdo->exec($sql);

    $stmt = $pdo->query("SELECT COUNT(*) FROM students");
    if ($stmt->fetchColumn() == 0) {
        $insertSql = "INSERT INTO students (name, email, course) VALUES 
        ('John Doe', 'john@example.com', 'Computer Science'),
        ('Jane Smith', 'jane@example.com', 'Mathematics'),
        ('Alice Johnson', 'alice@example.com', 'Physics'),
        ('Bob Brown', 'bob@example.com', 'Chemistry'),
        ('Charlie Davis', 'charlie@example.com', 'Biology')";
        $pdo->exec($insertSql);
    }

} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
