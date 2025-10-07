<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "student_db";

$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$createDbSql = "CREATE DATABASE IF NOT EXISTS `" . $conn->real_escape_string($db) . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if (! $conn->query($createDbSql)) {
    die("Error creating database: " . $conn->error);
}

if (! $conn->select_db($db)) {
    die("Error selecting database '$db': " . $conn->error);
}

if (! $conn->set_charset('utf8mb4')) {
    error_log('Warning: could not set charset to utf8mb4: ' . $conn->error);
}

$createTableSql = "CREATE TABLE IF NOT EXISTS `students` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `age` INT NOT NULL,
    `email` VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (! $conn->query($createTableSql)) {
    die("Error creating table 'students': " . $conn->error);
}

?>

