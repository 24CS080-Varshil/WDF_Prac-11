<?php
include("db_connect.php");

$message = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = trim($_POST['name']);
    $age = intval($_POST['age']);
    $email = trim($_POST['email']);

    $sql = "INSERT INTO students (name, age, email) VALUES ('$name', $age, '$email')";

    if ($conn->query($sql) === TRUE) {
        $message = "Student added successfully.";
    } else {
        $message = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Add Student</h2>
    <form method="POST">
        <input type="text" name="name" placeholder="Name" required><br>
        <input type="number" name="age" placeholder="Age" required><br>
        <input type="email" name="email" placeholder="Email" required><br>
        <button type="submit">Add Student</button>
    </form>
    <p><?php echo $message; ?></p>
    <a href="index.php">Back to Student List</a>
</div>
</body>
</html>
