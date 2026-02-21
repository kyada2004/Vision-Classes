<?php
$host = "localhost";
$user = "root";
$password = "";
$db = "student_db";

$conn = new mysqli($host, $user, $password, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$uploadDir = "admin/uploads/";
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

$cvName = basename($_FILES['cv']['name']);
$cvTmp = $_FILES['cv']['tmp_name'];
$cvPath = $uploadDir . $cvName;
$fileType = strtolower(pathinfo($cvPath, PATHINFO_EXTENSION));

$allowedTypes = ['pdf'];
if (!in_array($fileType, $allowedTypes)) {
    die("Invalid file type. Only PDF, DOC, and DOCX are allowed.");
}

if (!move_uploaded_file($cvTmp, $cvPath)) {
    die("Failed to upload CV.");
}

$firstName = $_POST['first_name'];
$lastName = $_POST['last_name'];
$phone = $_POST['phone'];
$service = $_POST['service'];
$address = $_POST['address'];
$degree = $_POST['degree'];
$field = $_POST['field'];

// Use prepared statement
$stmt = $conn->prepare("INSERT INTO registrations (first_name, last_name, phone, service, address, degree, field, cv_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssssss", $firstName, $lastName, $phone, $service, $address, $degree, $field, $cvPath);

if ($stmt->execute()) {
    header("Location: index.html");
    exit();
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
