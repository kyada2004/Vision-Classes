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
$password = $_POST['password'];

function checkLogin($conn, $table, $email, $password, $redirectUrl) {
    $stmt = $conn->prepare("SELECT password FROM $table WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($stored_password);
        $stmt->fetch();

        if (password_verify($password, $stored_password)) {
            echo "<script>alert('Login successful!'); window.location.href='$redirectUrl';</script>";
            $stmt->close();
            return true;
        } else {
            echo "<script>alert('Incorrect password!'); window.history.back();</script>";
            $stmt->close();
            return true;
        }
    }

    $stmt->close();
    return false;
}

// Try admin login
if (checkLogin($conn, "admin", $email, $password, "admin/index.php")) {
    $conn->close();
    exit;
}

// Try user login
if (checkLogin($conn, "users", $email, $password, "tarining page.html")) {
    $conn->close();
    exit;
}

// If no match found
echo "<script>alert('Email not found!'); window.history.back();</script>";
$conn->close();
?>
