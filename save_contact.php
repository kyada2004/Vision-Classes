<?php
$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "student_db"; 

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$name = htmlspecialchars($_POST['name']);
$email = htmlspecialchars($_POST['email']);
$message = htmlspecialchars($_POST['message']);

$stmt = $conn->prepare("INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name, $email, $message);

if ($stmt->execute()) {
    $stmt->close();
    header("Location: contact us.html");
} else {
    echo "Error: " . $stmt->error;
    $stmt->close();
}

$conn->close();
?>
