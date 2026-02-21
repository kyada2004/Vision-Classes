<?php
$servername = "localhost";
$username = "root";
$password = ""; // your DB password
$dbname = "student_db"; // updated database name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = $conn->real_escape_string($_POST['email']);
  $new_password = $_POST['new_password'];
  $confirm_password = $_POST['confirm_password'];

  if ($new_password !== $confirm_password) {
    echo "<script>alert('Password is not match!');window.location.href='reset password.html'</script>". $conn->error;
  }

  // Hash the new password
  $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

  // Check if the Gmail ID exists in the user table
  $checkStmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
  $checkStmt->bind_param("s", $email);
  $checkStmt->execute();
  $checkStmt->store_result();

  if ($checkStmt->num_rows > 0) {
    $checkStmt->close();
    // Update the password
    $updateStmt = $conn->prepare("UPDATE users SET password=? WHERE email=?");
    $updateStmt->bind_param("ss", $hashed_password, $email);
    if ($updateStmt->execute()) {
        echo "<script>alert('Password update successful!'); window.location.href='login page.html';</script>";
    } else {
        echo "<script>alert('Error updating password');window.location.href='reset password.html';</script>";
    }
    $updateStmt->close();
  } else {
    $checkStmt->close();
    echo "<script>alert('Gmail ID not found.');window.location.href='reset password.html';</script>";
  }
}

$conn->close();
?>