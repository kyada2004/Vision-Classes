<?php
$host = "localhost";
$dbUsername = "root";
$dbPassword = "";
$dbName = "student_db";

$conn = new mysqli($host, $dbUsername, $dbPassword, $dbName);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$email = $_POST['email'];
$password = $_POST['pswd'];
$confirm = $_POST['confirm'];

if ($password !== $confirm) {
    die("Passwords do not match.");
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
$stmt->bind_param("ss", $email, $hashedPassword);

if ($stmt->execute()) {
    header("Location: login page.html");
    exit(); 
} else {
    echo "Error saving data: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
